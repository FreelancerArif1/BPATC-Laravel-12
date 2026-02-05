<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmails;
use App\Models\EvaluationMarking;
use App\Models\Job;
use App\Models\JobOutcome;
use App\Models\JobParticipant;
use App\Models\JobReviewer;
use App\Models\ParticipantLog;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowSetup;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class ParticipantController extends Controller
{
    public function index()
    {
        $jobs = Job::all();
        $participants = User::all();
        $steps = WorkflowSetup::orderBy('order_number', 'asc')->get();
        $data = [
            'jobs' => $jobs,
            'participants' => $participants,
            'steps' => $steps,
        ];
        return view('backend.pages.participant.index', $data);
    }

    public function getRejectedParticipant()
    {
        $jobs = Job::all();
        $participants = User::all();
        $steps = WorkflowSetup::where('id','WS0352')->orderBy('order_number', 'asc')->get();
        $data = [
            'jobs' => $jobs,
            'participants' => $participants,
            'steps' => $steps,
        ];
        return view('backend.pages.participant-rejection.index', $data);
    }

    public function getRejectedParticipantList(Request $request)
    {

        $data = JobParticipant::where('current_step','WS0352')->where('type', $request->type);
        // $data = JobParticipant::where('type', $request->type);

        return DataTables::of($data)

            ->editColumn('banner', function ($row) {
                return ($row->banner) ? '<img height="40" src="' . asset($row->banner) . '" alt="profile image">' : '<img class="profile-img" src="' . asset('assets/img/no-img.jpg') . '" alt="profile image">';
            })
            ->editColumn('created_at', function ($row) {
                return date('d-m-Y', strtotime($row->created_at));
            })
            ->editColumn('job_id', function ($row) {
                return $row->notice->subject ?? 'n/a';
            })
            ->editColumn('topic_id', function ($row) {
                return $row->topic->name ?? 'n/a';
            })
            ->editColumn('participant_id', function ($row) {
                return $row->participant->name ?? 'n/a';
            })
            ->editColumn('current_step', function ($row) {
                return '<span class="badge text-light rounded-pill w-80" style="background-color: ' . $row->current_status->color . ';">' . $row->current_status->name . '</span>';
            })
            ->editColumn('status', function ($row) {
                if ($row->status == 0) {
                    return '<span class="badge bg-warning text-warning-700 rounded-pill w-80">Pending</span>';
                } else if ($row->status == 1) {
                    return '<span class="badge bg-success-200 text-gray-600 rounded-pill w-80">Active</span>';
                } else {
                    return '<span class="badge bg-danger-200 text-danger-600 rounded-pill w-80">Rejected</span>';
                }
            })
            ->editColumn('file', function ($row) {
                return '<a href="/' . $row->file . '" target="_blank" class="badge bg-success-200 text-success-700 rounded-pill w-80"><i class="fa-solid fa-file-pdf"></i></a>';
            })
            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('participant.edit') && $row->current_step != 'WS0352') {
                    if(($row->type == 'Application' && $row->current_step == 'WS8641' && $row->revised_proposal == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else if(($row->type == 'Report' && $row->current_step == 'WS8641' && $row->revised_report_file == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else if(($row->type == 'Report' && $row->current_step == 'WS1579' && $row->final_report_file == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else{
                        $btn = $btn . '<a href="" data-id="' . $row->id . '" title="Change status" data-status="' . $row->current_step . '" class="changeStatus btn btn-success me-1 btn-sm text-gray-900"><i class="fa-solid fa-arrow-right"></i></a>';
                    }
                }
                if (Helper::hasRight('participant.view')) {
                    $btn = $btn . '<a href="' . route('admin.job.participant.details.index', ['id' => $row->id]) . '" data-id="' . $row->id . '" class="btn btn-info btn-sm text-gray-900"><i class="fa-solid fa-eye"></i></a>';
                }
                // if (Helper::hasRight('participant.edit')) {
                //     $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
                // }
                if (Helper::hasRight('participant.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-danger btn-sm text-gray-900" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['banner', 'created_at', 'status', 'action', 'current_step', 'file'])->make(true);
    }

    public function getList(Request $request)
    {

        // $data = JobParticipant::where('current_step','WS9812')->where('type', $request->type);
        $data = JobParticipant::where('type', $request->type)->orderBy('created_at','DESC');

        return DataTables::of($data)

            ->editColumn('banner', function ($row) {
                return ($row->banner) ? '<img height="40" src="' . asset($row->banner) . '" alt="profile image">' : '<img class="profile-img" src="' . asset('assets/img/no-img.jpg') . '" alt="profile image">';
            })
            ->editColumn('created_at', function ($row) {
                return date('d-m-Y', strtotime($row->created_at));
            })
            ->editColumn('job_id', function ($row) {
                return $row->notice->subject ?? 'n/a';
            })
            ->editColumn('topic_id', function ($row) {
                return $row->topic->name ?? 'n/a';
            })
            ->editColumn('participant_id', function ($row) {
                return $row->participant->name ?? 'n/a';
            })
            ->editColumn('current_step', function ($row) {
                return '<span class="badge text-light rounded-pill w-80" style="background-color: ' . $row->current_status->color . ';">' . $row->current_status->name . '</span>';
            })
            ->editColumn('status', function ($row) {
                if ($row->status == 0) {
                    return '<span class="badge bg-warning text-warning-700 rounded-pill w-80">Pending</span>';
                } else if ($row->status == 1) {
                    return '<span class="badge bg-success-200 text-gray-600 rounded-pill w-80">Active</span>';
                } else {
                    return '<span class="badge bg-danger-200 text-danger-600 rounded-pill w-80">Rejected</span>';
                }
            })
            ->editColumn('file', function ($row) {
                return '<a href="/' . $row->file . '" target="_blank" class="badge bg-success-200 text-success-700 rounded-pill w-80"><i class="fa-solid fa-file-pdf"></i></a>';
            })
            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('participant.edit') && $row->current_step != 'WS0352') {
                    if(($row->type == 'Application' && $row->current_step == 'WS8641' && $row->revised_proposal == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else if(($row->type == 'Report' && $row->current_step == 'WS8641' && $row->revised_report_file == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else if(($row->type == 'Report' && $row->current_step == 'WS1579' && $row->final_report_file == null)){
                        $btn = $btn . '<a href="" title="Change status" class="btn btn-default me-1 btn-sm text-gray-900" disabled><i class="fa-solid fa-arrow-right"></i></a>';
                    }else{
                        $btn = $btn . '<a href="" data-id="' . $row->id . '" title="Change status" data-status="' . $row->current_step . '" class="changeStatus btn btn-success me-1 btn-sm "><i class="fa-solid fa-arrow-right"></i></a>';
                    }
                }
                if (Helper::hasRight('participant.view')) {
                    $btn = $btn . '<a href="' . route('admin.job.participant.details.index', ['id' => $row->id]) . '" data-id="' . $row->id . '" class="btn btn-info me-1 text-light btn-sm "><i class="fa-solid fa-eye"></i></a>';
                }
                // if (Helper::hasRight('participant.edit')) {
                //     $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
                // }
                if (Helper::hasRight('participant.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-danger btn-sm " data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['banner', 'created_at', 'status', 'action', 'current_step', 'file'])->make(true);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_id' => 'required',
            'participant_id' => 'required',
            'file' => 'required|max:20480'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();
            $participant = new JobParticipant();
            $nextWorkflow = Workflow::where([['order', '>', 0], ['job_id', $request->job_id]])->orderBy('order')->first();

            $participant->job_id = $request->job_id;
            $participant->participant_id = $request->participant_id;
            $participant->payment_status = 0;
            $participant->current_step = $nextWorkflow->id;
            $participant->status = 0;

            if ($request->hasFile('file')) {
                $image = $request->file('file');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/job-proposal'), $filename);
                $participant->file = 'uploads/job-proposal/' . $filename;
            }

            $participant->save();

            $workflow = Workflow::where([['job_id', $request->job_id], ['order', 0]])->first();
            $job_outcome = new JobOutcome();
            $job_outcome->job_participant_id = $participant->id;
            $job_outcome->workflow_id = $workflow->id;
            $job_outcome->status = 2;
            $job_outcome->save();

            $job_outcome = new JobOutcome();
            $job_outcome->job_participant_id = $participant->id;
            $job_outcome->workflow_id = $nextWorkflow->id;
            $job_outcome->status = 0;
            $job_outcome->save();

            DB::commit();
            $response = [
                'status' => 1,
                'msg' => 'Job created successfully.',
            ];
            return response()->json($response, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            $response = [
                'status' => 0,
                'msg' => $e->getMessage(),
            ];
            return response()->json($response, 500);
        }
    }

    public function edit(Request $request)
    {
        $job_participant = JobParticipant::find($request->id);
        $jobs = Job::all();
        $participants = User::all();
        $data = [
            'job_participant' => $job_participant,
            'jobs' => $jobs,
            'participants' => $participants,
        ];
        return view('backend.pages.participant.edit', $data);
    }

    public function getStepByNotice(Request $request, $id)
    {
        $participant = JobParticipant::find($id);
        $steps = Workflow::where('job_id', $participant->job_id)->where('type', $request->type)->orderBy('order', 'asc')->get(); // or however you get the steps
        $evaluator_one = $participant->evaluator_one ?? null;
        $evaluator_two = $participant->evaluator_two ?? null;
        $all_users = User::with('roles')->where('role', '!=', 3)->get();
        return response()->json([
            'steps' => $steps,
            'evaluators' => $participant->notice->evaluators,
            'evaluator_one' => JobReviewer::find($evaluator_one) ?? null,
            'evaluator_two' => JobReviewer::find($evaluator_two) ?? null,
            'all_users' => $all_users ?? null
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
            'no_of_plagiarism_percent' => 'nullable|integer|max:100',
            'evaluator_one' => 'nullable|exists:job_reviewers,id',
            'evaluator_two' => 'nullable|exists:job_reviewers,id',
            'rapporteur_report' => 'nullable|file|mimes:pdf',
            'evaluator_one_pdf' => 'nullable|file|mimes:pdf',
            'evaluator_two_pdf' => 'nullable|file|mimes:pdf',
            'note' => 'nullable|string',
            'reason' => 'nullable|string',
            'marking_evaluator_one' => 'nullable|exists:job_reviewers,id',
            'evaluator_one_marks' => 'nullable|integer|max:100',
            'marking_evaluator_two' => 'nullable|exists:job_reviewers,id',
            'evaluator_two_marks' => 'nullable|integer|max:100',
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
                    $participant->current_step = 'WS0352'; // Rejected step
                    $participant->status = 3; // Rejected
                    $participant->save();

                    if ($participant->participant->email) {
                        $participant_email = $participant->participant->email;
                        $subject = 'Proposal has been rejected';
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['message'] = 'Your proposal has been rejected because of ' . $request->no_of_plagiarism_percent . '% Plagiarism.';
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

                // evaluator marked
                if($request->status == 'WS1579'){
                    // first evaluator
                    $first_evaluator_average_marks =  $request->evaluator_one_marks / 5;
                    $marking = new EvaluationMarking();
                    $marking->application_id = $participant->id;
                    $marking->evaluatior_id = $request->marking_evaluator_one;
                    $marking->evaluator_number = 'first_evaluator';
                    $marking->training_activities = $first_evaluator_average_marks;
                    $marking->governance_process = $first_evaluator_average_marks;
                    $marking->research_problem = $first_evaluator_average_marks;
                    $marking->articulation_questions = $first_evaluator_average_marks;
                    $marking->relevance_methods_questions = $first_evaluator_average_marks;
                    $marking->total_marks = $request->evaluator_one_marks;  // Calculate total marks
                    $marking->comment = $request->note;
                    if ($request->hasFile('evaluator_one_pdf')) {
                        $evaluator_one_pdfFile = $request->file('evaluator_one_pdf');
                        $evaluator_one_pdfFilename = time() . uniqid() . $evaluator_one_pdfFile->getClientOriginalName();
                        $evaluator_one_pdfFile->move(public_path('uploads/evaluator_marks_pdf/evaluator_one_pdf'), $evaluator_one_pdfFilename);
                        $marking->evaluator_one_pdf = 'uploads/evaluator_marks_pdf/evaluator_one_pdf/' . $evaluator_one_pdfFilename;
                    }
                    $marking->save();

                    // 2nd evaluator
                    $secound_evaluator_average_marks =  $request->evaluator_two_marks / 5;
                    $secound_marking = new EvaluationMarking();
                    $secound_marking->application_id = $participant->id;
                    $secound_marking->evaluatior_id = $request->marking_evaluator_two;
                    $secound_marking->evaluator_number = 'secound_evaluator';
                    $secound_marking->training_activities = $secound_evaluator_average_marks;
                    $secound_marking->governance_process = $secound_evaluator_average_marks;
                    $secound_marking->research_problem = $secound_evaluator_average_marks;
                    $secound_marking->articulation_questions = $secound_evaluator_average_marks;
                    $secound_marking->relevance_methods_questions = $secound_evaluator_average_marks;
                    $secound_marking->total_marks = $request->evaluator_two_marks;  // Calculate total marks
                    $secound_marking->comment = $request->note;
                    if ($request->hasFile('evaluator_two_pdf')) {
                        $evaluator_two_pdfFile = $request->file('evaluator_two_pdf');
                        $evaluator_two_pdfFilename = time() . uniqid() . $evaluator_two_pdfFile->getClientOriginalName();
                        $evaluator_two_pdfFile->move(public_path('uploads/evaluator_marks_pdf/evaluator_two_pdf'), $evaluator_two_pdfFilename);
                        $secound_marking->evaluator_two_pdf = 'uploads/evaluator_marks_pdf/evaluator_two_pdf/' . $evaluator_two_pdfFilename;
                    }
                    $secound_marking->save();

                    if ($request->evaluator_one_marks < 50 || $request->evaluator_two_marks < 50) {
                        // Log rejection due to failing marks
                        $rejectionLog = new ParticipantLog();
                        $rejectionLog->participant_id = $participant->id;
                        $rejectionLog->notice_id = $participant->job_id;
                        $rejectionLog->generated_text = 'Application rejected due to failed evaluator marking.';
                        $rejectionLog->status = 'Rejected';
                        $rejectionLog->previous_status = $previous_status->id;
                        $rejectionLog->reason = 'Rejected, because of failing evaluator marking. First evaluator mark: '
                            . $request->evaluator_one_marks . ', Second evaluator mark: ' . $request->evaluator_two_marks;
                        $rejectionLog->action_by = Auth::user()->id;
                        $rejectionLog->save();

                        // Update participant status to rejected
                        $participant->current_step = 'WS0352';
                        $participant->status = 3;
                        $participant->save();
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

                    // if($participant->is_upload_revised_proposal == 1){
                        if($participant->participant->email){
                            $participant_email = $participant->participant->email;
                            $subject = 'Repporteur report has beed uploaded';
                            $data['participant'] = $participant;
                            $data['participant_user'] = $participant->participant;
                            $data['message'] = 'A Repporteur report has beed uploaded after the seminar. Please check and upload a revise report.';
                            SendEmails::dispatch($participant, $subject, $data, $participant_email, 'repporteur-report');
                            SendEmails::dispatch($participant, $subject, $data, '', 'repporteur-report-to-team');
                        }
                    // }
                }
                // not attend the seminar
                if($request->status == 'WS8642'){

                    $participant->current_step = 'WS0352'; // Rejected step
                    $participant->status = 3; // Rejected
                    $participant->save();

                }
                // send email to BRC committe
                if($request->status == 'WS8017'){
                    $participant->proposed_budget = $request->proposed_budget ?? 0;
                    $participant->save();

                    if($participant->notice->committee){
                        $subject = 'Recomend proposal & Repporteur report';
                        $data['participant'] = $participant;
                        $data['participant_user'] = $participant->participant;
                        $data['markings'] = $participant->markings;
                        $data['proposed_budget'] = $participant->proposed_budget;
                        $data['message'] = 'A Proposal and Repporteur report has beed sended to you to recommen or not. Please check and give your opinion.';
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
                    $participant->budget-> $participant->proposed_budget ?? 0;
                    $participant->save();

                    $participant_email = $participant->participant->email;
                    $subject = 'Budget approved';
                    $data['participant'] = $participant;
                    $data['participant_user'] = $participant->participant;
                    SendEmails::dispatch($participant, $subject, $data, $participant_email, 'budget-approve');
                }

                // Send departments
                if($request->status == 'WS0358'){
                    $subject = 'Researcher Proposal';
                    $data['participant'] = $participant;
                    $data['message'] = 'All documents and budget are send to you, please check.';
                    if($request->concern_researcher){
                        $concern_researcher = User::findOrFail($request->concern_researcher);
                        $data['participant_user'] = $concern_researcher;
                        $data['teams'] = json_decode($participant->research_team_info, true);
                        if($concern_researcher->email){
                            SendEmails::dispatch($participant, $subject, $data, $concern_researcher->email, 'send-repartments');
                        }
                    }
                    if($request->rector_ps){
                        $rector_ps = User::findOrFail($request->rector_ps);
                        $data['participant_user'] = $rector_ps;
                        $data['teams'] = json_decode($participant->research_team_info, true);
                        if($rector_ps->email){
                            SendEmails::dispatch($participant, $subject, $data, $rector_ps->email, 'send-repartments');
                        }
                    }
                    if($request->dd_finance){
                        $dd_finance = User::findOrFail($request->dd_finance);
                        $data['participant_user'] = $dd_finance;
                        $data['teams'] = json_decode($participant->research_team_info, true);
                        if($dd_finance->email){
                            SendEmails::dispatch($participant, $subject, $data, $dd_finance->email, 'send-repartments');
                        }
                    }
                    if($request->dd_admin){
                        $dd_admin = User::findOrFail($request->dd_admin);
                        $data['participant_user'] = $dd_admin;
                        $data['teams'] = json_decode($participant->research_team_info, true);
                        if($dd_admin->email){
                            SendEmails::dispatch($participant, $subject, $data, $dd_admin->email, 'send-repartments');
                        }
                    }
                    if($request->researcher_md_director){
                        $researcher_md_director = User::findOrFail($request->researcher_md_director);
                        $data['participant_user'] = $researcher_md_director;
                        $data['teams'] = json_decode($participant->research_team_info, true);
                        if($researcher_md_director->email){
                            SendEmails::dispatch($participant, $subject, $data, $researcher_md_director->email, 'send-repartments');
                        }
                    }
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


    public function delete(Request $request)
    {
        try {
            $job = JobParticipant::find($request->id);
            if (!$job) {
                $response = [
                    'status' => 0,
                    'msg' => 'No job found.',
                ];
                return response()->json($response, 500);
            }
            $job->delete();
            $response = [
                'status' => 1,
                'msg' => 'Job deleted successfully.',
            ];
            return response()->json($response, 200);
        } catch (\Exception $e) {
            $response = [
                'status' => 0,
                'msg' => $e->getMessage(),
            ];
            return response()->json($response, 500);
        }
    }
}
