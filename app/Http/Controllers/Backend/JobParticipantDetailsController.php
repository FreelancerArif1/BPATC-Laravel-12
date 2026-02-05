<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmails;
use App\Models\AssessmentCriteriaResult;
use App\Models\CallForNotice;
use App\Models\Job;
use App\Models\JobOutcome;
use App\Models\JobParticipant;
use App\Models\JobReviewer;
use App\Models\ParticipantLog;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class JobParticipantDetailsController extends Controller
{
    public function details($id)
    {
        $job_participant = JobParticipant::find($id);
        // dd($job_participant);

        return view('backend.pages.job-participant.details', compact('job_participant'));
    }


    public function reviewerReview(Request $request)
    {
        try {
            DB::beginTransaction();
            $result = AssessmentCriteriaResult::where([['criteria_id', $request->criteria_id], ['participant_id', $request->participant_id], ['reviewer_id', Auth::user()->id]])->first();
            if (!$result) {
                $result = new AssessmentCriteriaResult();
            }

            $result->job_id = $request->job_id;
            $result->workflow_id = $request->workflow_id;
            $result->assessment_id = $request->assessment_id;
            $result->criteria_id = $request->criteria_id;
            $result->reviewer_id = Auth::user()->id;
            $result->participant_id = $request->participant_id;
            $result->mark = $request->mark;
            $result->save();

            $workflow = Workflow::whereHas('assessments.criterias', function ($query) use ($request) {
                $query->where('id', $request->criteria_id);
            })->with('assessments.criterias')->first();

            $workflow_done = 1;
            $pass = 1;
            foreach ($workflow->assessments as $assessment) {
                $reviewers = JobReviewer::where('assessment_id', $assessment->id)->get();
                foreach ($assessment->criterias as $criteria) {
                    foreach ($reviewers as $reviewer) {
                        $newResult = AssessmentCriteriaResult::where([['participant_id', $request->participant_id], ['reviewer_id', $reviewer->reviewer_id], ['criteria_id', $criteria->id]])->first();
                        if (!$newResult) {
                            $workflow_done = 0;
                        } elseif ($newResult->mark < $criteria->passing_marks) {
                            $pass = 0;
                        }
                    }
                }
            }

            if ($workflow_done) {
                $job_outcome = JobOutcome::where([['job_participant_id', $request->job_participant_id], ['workflow_id', $workflow->id]])->first();
                if (!$job_outcome) {
                    $job_outcome = new JobOutcome();
                }
                $job_outcome->job_participant_id = $request->job_participant_id;
                $job_outcome->workflow_id = $workflow->id;
                if ($pass) {
                    $job_outcome->status = 2;

                    $nextWorkflow = Workflow::where([['order', '>', $workflow->order], ['job_id', $request->job_id]])->orderBy('order')->first();
                    if ($nextWorkflow) {
                        $new_job_outcome = new JobOutcome();
                        $new_job_outcome->job_participant_id = $request->job_participant_id;
                        $new_job_outcome->workflow_id = $nextWorkflow->id;
                        $new_job_outcome->status = 0;
                        $new_job_outcome->save();

                        $job_participant = JobParticipant::find($request->job_participant_id);
                        $job_participant->current_step = $nextWorkflow->id;
                        $job_participant->status = 0;
                        $job_participant->save();
                    } else {
                        $job_participant = JobParticipant::find($request->job_participant_id);
                        $job_participant->status = 1;
                        $job_participant->save();
                    }
                } else {
                    $job_outcome->status = 1;
                    $job_participant = JobParticipant::find($request->job_participant_id);
                    $job_participant->status = 2;
                    $job_participant->save();
                }
                $job_outcome->save();
            }

            DB::commit();

            $response = [
                'status' => 1,
                'msg' => 'Marked successfully.'
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            DB::rollBack();
            $response = [
                'status' => 1,
                'msg' => $e->getMessage()
            ];
            return response()->json($response);
        }
    }

    public function reports(){
        $jobs = Job::all();
        $participants = User::all();
        $steps = WorkflowSetup::orderBy('order_number', 'asc')->get();
        $data = [
            'jobs' => $jobs,
            'participants' => $participants,
            'steps' => $steps,
        ];
        return view('backend.pages.participant.reports', $data);
    }

    public function reportupdate(Request $request){
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
            'no_of_plagiarism_percent' => 'nullable|integer|max:100',
            'evaluator_one' => 'nullable|exists:job_reviewers,id',
            'evaluator_two' => 'nullable|exists:job_reviewers,id',
            'rapporteur_report' => 'nullable|file|mimes:pdf',
            'note' => 'nullable|string',
            'reason' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::transaction(function () use ($request) {
                $participant = JobParticipant::findOrFail($request->id); // Fail if not found
                $previous_status = WorkflowSetup::findOrFail($participant->current_step);
                $current_status = WorkflowSetup::findOrFail($request->status);

                // Update participant's status
                $participant->current_step = $request->status;
                $participant->save();

                // Log status update
                $log = new ParticipantLog();
                $log->participant_id = $participant->id;
                $log->notice_id = $participant->job_id;
                $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $participant->id . ')';
                $log->status = $current_status->id;
                $log->previous_status = $previous_status->id;
                $log->note = $request->note;
                $log->reason = $request->reason;
                $log->plagiarism_percent = $request->no_of_plagiarism_percent ?? null;
                $log->action_by = Auth::user()->id;
                $log->save();

                // Plagiarism check
                if ($request->status == 'WS7328' && isset($request->no_of_plagiarism_percent) && $request->no_of_plagiarism_percent > 20) {
                    $log = new ParticipantLog();
                    $log->participant_id = $participant->id;
                    $log->notice_id = $participant->job_id;
                    $log->generated_text = 'Application rejected due to ' . $request->no_of_plagiarism_percent . '% Plagiarism';
                    $log->status = 'Rejected';
                    $log->previous_status = $previous_status->id;
                    $log->note = $request->note;
                    $log->reason = 'Rejected, because of ' . $request->no_of_plagiarism_percent . '% Plagiarism';
                    $log->action_by = Auth::user()->id;
                    $log->save();

                    // Update participant status to rejected
                    $participant->current_step = 'WS0353'; // Rejected step
                    $participant->status = 3; // Rejected
                    $participant->save();

                    if ($participant->participant->email) {
                        $participant_email = $participant->participant->email;
                        $subject = 'Report has been rejected';
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['message'] = 'Your report has been rejected because of ' . $request->no_of_plagiarism_percent . '% Plagiarism.';
                        SendEmails::dispatch($participant, $subject, $data, $participant_email, 'proposal-reject');
                    }
                }

                // Assign evaluators
                if ($request->status == 'WS7221') {
                    $participant->evaluator_one = $request->evaluator_one;
                    $participant->evaluator_two = $request->evaluator_two;
                    $participant->save();

                    // Send email to first evaluator
                    if ($participant->first_evaluator) {
                        $first_evaluator_email = $participant->first_evaluator->email;
                        $subject = 'Assigned as Evaluator';
                        $data['evaluator'] = $participant->first_evaluator;
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['form_link'] = route('front.evaluation.marking.form') . '?evaluation=' . Crypt::encrypt($participant->id) . '&evaluator=first_evaluator';

                        if ($first_evaluator_email) {
                            SendEmails::dispatch($participant, $subject, $data, $first_evaluator_email, 'assign-evaluator');
                        }
                    }

                    // Send email to second evaluator
                    if ($participant->secound_evaluator) {
                        $secound_evaluator_email = $participant->secound_evaluator->email;
                        $subject = 'Assigned as Evaluator';
                        $data['evaluator'] = $participant->secound_evaluator;
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['form_link'] = route('front.evaluation.marking.form') . '?evaluation=' . Crypt::encrypt($participant->id) . '&evaluator=secound_evaluator';

                        if ($secound_evaluator_email) {
                            SendEmails::dispatch($participant, $subject, $data, $secound_evaluator_email, 'assign-evaluator');
                        }
                    }
                }

                // rapporteur_report upload
                if($request->status == 'WS8641'){
                    if ($request->hasFile('rapporteur_report')) {
                        $rapporteur_reportFile = $request->file('rapporteur_report');
                        $rapporteur_reportFilename = time() . uniqid() . $rapporteur_reportFile->getClientOriginalName();
                        $rapporteur_reportFile->move(public_path('uploads/job-proposal'), $rapporteur_reportFilename);
                        $participant->rapporteur_report = 'uploads/job-proposal/' . $rapporteur_reportFilename;
                    }
                    $participant->is_upload_revised_proposal = ($request->notify_user == 1)? 1 : 0; // Rejected
                    $participant->save();

                    if($participant->is_upload_revised_proposal == 1){
                        if($participant->participant->email){
                            $participant_email = $participant->participant->email;
                            $subject = 'Repporteur report has beed uploaded';
                            $data['participant'] = $participant;
                            $data['participant_user'] = $participant->participant;
                            $data['message'] = 'A Repporteur report has beed uploaded after the seminar. Please check and upload a revise proposal.';
                            SendEmails::dispatch($participant, $subject, $data, $participant_email, 'repporteur-report');
                            // try {
                            //     Helper::sendEmail($participant_email, $subject, $data, 'repporteur-report');
                            // } catch (\Exception $e) {
                            //     Log::error('Failed to send email to participient for Repporteur: ' . $e->getMessage());
                            // }
                        }
                    }
                }

                // send email to BRC committe 
                if($request->status == 'WS8017'){
                    if($participant->notice->committee){
                        $subject = 'Recomend proposal & Repporteur report';
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['markings'] = $participant->markings;
                        $data['message'] = 'A Report and Repporteur report has beed sended to you to recommen or not. Please check and give your opinion.';
                        // if ($participant->notice->committee) {
                        //     foreach ($participant->notice->committee as $member) {
                        //         $data['committee'] = $member;
                        //         Helper::sendEmail($member->email, $subject, $data, 'repporteur-report-for-committee');
                        //     }
                        // }
                        SendEmails::dispatch($participant, $subject, $data, '', 'repporteur-report-for-committee');
                    }
                }

                // rector approve 
                if($request->status == 'WS0383'){
                    $participant->status = 1;
                    $participant->save();
                }

                // budget approve 
                if($request->status == 'WS5428'){
                    $participant_email = $participant->participant->email;
                    $subject = 'Budget approved';
                    $data['participant'] = $participant;
                    $data['participant_user'] = $participant->participant;
                    SendEmails::dispatch($participant, $subject, $data, $participant_email, 'budget-approve');
                }

                // workorder 
                if($request->status == 'WS7062'){
                    $participant_email = $participant->participant->email;
                    $subject = 'Approve & Work order';
                    $data['participant'] = $participant;
                    $data['participant_user'] = $participant->participant;
                    SendEmails::dispatch($participant, $subject, $data, $participant_email, 'work-order');
                }
            });

            return response()->json([
                'status' => 1,
                'msg' => 'Job updated successfully.',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error updating job: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'status' => 0,
                'msg' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
