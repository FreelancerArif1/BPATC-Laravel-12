<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmails;
use App\Models\CallForNotice;
use App\Models\CommitteRecomendation;
use App\Models\Contract;
use App\Models\CustomOption;
use App\Models\EvaluationMarking;
use App\Models\Event;
use App\Models\Job;
use App\Models\JobCustomOptionsSetup;
use App\Models\JobParticipant;
use App\Models\JobReviewer;
use App\Models\ParticipantLog;
use App\Models\Preference;
use App\Models\User;
use App\Models\WorkflowSetup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;

class FrontendController extends Controller
{
    public function index()
    {
        // Initialize variables with empty values
        $jobs = collect();
        $testimonials = collect();
        $events = collect();
        $fiscal_years = collect();
        $topics_subtopics = null;
        $customOptions = collect();
        $jobCustomOptions = collect();

        // try {
        // Fetch data
        $jobs = Job::all();
        $testimonials = Preference::all();
        $events = Event::with('job')->get();
        $fiscal_years = CallForNotice::groupBy('fiscal_year')
            ->select('fiscal_year')
            ->orderBy('fiscal_year', 'asc')
            ->get();
        $main_topics = CustomOption::with('children')->where('name', 'Topics')->first();
        $latest_notice = CallForNotice::orderBy('created_at', 'desc')->first();
        if ($latest_notice) {
            // Decode the JSON data
            $topics = json_decode($latest_notice->topics, true);
            if ($topics) {
                // Loop through each topic and fetch the related data
                foreach ($topics as $topic) {
                    $option = CustomOption::find($topic['id']);
                    if ($option) {
                        $customOptions->push($option);
                    }
                    $resources = CustomOption::whereIn('id', $topic['resources'])->get();
                    if ($resources->isNotEmpty()) {
                        foreach ($resources as $resource) {
                            $jobCustomOptions->push($resource);
                        }
                    }
                }
            }
        }
        // } catch (\Exception $e) {
        //     // Log the error message
        //     \Log::error($e->getMessage());
        //     // Optionally, you can set a flash message to inform the user
        //     // session()->flash('error', 'An error occurred while fetching data.');
        // }
        // Prepare the data array
        $data = [
            'recentJobs' => $jobs,
            'events' => $events,
            'testimonials' => $testimonials,
            'fiscal_years' => $fiscal_years,
            'customOptions' => $customOptions,
            'jobCustomOptions' => $jobCustomOptions,
            'topics_subtopics' => $topics_subtopics,
            'main_topics' => $main_topics,
            'latest_notice' => $latest_notice,
        ];

        // Return the view with the data
        return view('frontend.pages.home.index', $data);
    }

    public function contact()
    {
        return view('frontend.pages.contact.index');
    }


    public function profile($id)
    {
        $data['user'] = Auth::user();
        $data['jobapplications'] = JobParticipant::with('application_report')->where('participant_id', Auth::user()->id)->get();
        $data['totalApplications'] = JobParticipant::where('participant_id', Auth::user()->id)->where('type', 'Application')->count();
        $data['approvedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 1)
            ->where('type', 'Application')
            ->count();
        $data['rejectedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 2)
            ->where('type', 'Application')
            ->count();
        $data['pendingApplications'] = $data['totalApplications'] - ($data['approvedApplications'] + $data['rejectedApplications']);
        // return $data;
        $data['id'] = $id;
        return view('frontend.pages.profile.index', $data);
    }

    public function editProfile(){
        $data['user'] = Auth::user();
        $data['jobapplications'] = JobParticipant::with('application_report')->where('participant_id', Auth::user()->id)->get();
        $data['totalApplications'] = JobParticipant::where('participant_id', Auth::user()->id)->where('type', 'Application')->count();
        $data['approvedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 1)
            ->where('type', 'Application')
            ->count();
        $data['rejectedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 2)
            ->where('type', 'Application')
            ->count();
        $data['pendingApplications'] = $data['totalApplications'] - ($data['approvedApplications'] + $data['rejectedApplications']);
        // return $data;
        return view('frontend.pages.profile.edit', $data);
    }

    public function view($id){
        $data['user'] = Auth::user();
        $data['jobapplication'] = JobParticipant::with('application_report')
    ->where('participant_id', Auth::user()->id)
    ->first();
        $data['totalApplications'] = JobParticipant::where('participant_id', Auth::user()->id)->where('type', 'Application')->count();
        $data['approvedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 1)
            ->where('type', 'Application')
            ->count();
        $data['rejectedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
            ->where('status', 2)
            ->where('type', 'Application')
            ->count();
        $data['pendingApplications'] = $data['totalApplications'] - ($data['approvedApplications'] + $data['rejectedApplications']);
        // return $data;
        return view('frontend.pages.profile.view', $data);
    }

    public function updateProfile(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'user_name' => 'required',
            'gender' => 'required',
            'address' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Begin a database transaction
        DB::beginTransaction();

        try {
            $user = User::find($id);
            $user->name = $request->name;
            $user->user_name = $request->user_name;
            $user->gender = $request->gender;
            $user->address = $request->address;
            if($request->hasFile('profile_image')){
                $exist = public_path($user->image);
                if(file_exists($exist)){
                    unlink($exist);
                }
                $image = $request->file('profile_image');
                $filename = time() . $image->getClientOriginalName();
                $image->move(public_path('uploads/user-images/'), $filename);
                $user->image = 'uploads/user-images/'.$filename;
            }
            if($request->password){
                if($request->password == $request->confirm_password){
                    $user->password = Hash::make($request->password);
                    $user->visible_password = $request->password;
                }else{
                    return response()->json([
                        'type' => 'error',
                        'message' => 'Password does not match',
                    ], 422);
                }
            }
            $user->save();
            DB::commit();
            $response = [
                'type' => 'success',
                'message' => 'Profile updated successfully.',
            ];
            return redirect()->route('user.profile.edit')->with($response,200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function uploadRevisedProposal(Request $request){
        $validator = Validator::make($request->all(), [
            'revised_proposal' => 'required|file|mimes:pdf|max:2048',
            'application_id' => 'required|exists:job_participants,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Begin a database transaction
        DB::beginTransaction();

        try {
            // Find the application
            $application = JobParticipant::findOrFail($request->application_id);

            if ($request->hasFile('revised_proposal')) {
                $cvOfResearcherFile = $request->file('revised_proposal');
                $cvOfResearcherFilename = time() . uniqid() . $cvOfResearcherFile->getClientOriginalName();
                $cvOfResearcherFile->move(public_path('uploads/job-proposal'), $cvOfResearcherFilename);
                $application->revised_proposal = 'uploads/job-proposal/' . $cvOfResearcherFilename;
            }
            $previous_status = WorkflowSetup::findOrFail($application->current_step);
            $current_status = WorkflowSetup::findOrFail('WS0353');
            // Save the application
            $application->current_step = $current_status->id;
            $application->save();

            // Log status update
            $log = new ParticipantLog();
            $log->participant_id = $application->id;
            $log->notice_id = $application->job_id;
            $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $application->id . ')';
            $log->status = $current_status->id;
            $log->previous_status = $previous_status->id;
            $log->note = '';
            $log->reason = '';
            $log->common_data = $application->revised_proposal;
            $log->plagiarism_percent = null;
            $log->action_by = Auth::user()->id;
            $log->save();

            // Commit the transaction
            DB::commit();

            return response()->json(['message' => 'File uploaded successfully!']);
        } catch (\Exception $e) {
            // Rollback the transaction on failure
            DB::rollback();

            return response()->json([
                'type' => 'error',
                'message' => 'File upload failed! ' . $e->getMessage(),
            ], 500);
        }
    }

    public function budgetApproveReject(Request $request){
        $validator = Validator::make($request->all(), [
            'status' => 'required',
            'budget_type' => 'required',
            'application_id' => 'required|exists:job_participants,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Find the application
            $application = JobParticipant::findOrFail($request->application_id);
            $previous_status = WorkflowSetup::findOrFail($application->current_step);
            // Save the application
            // if budget approval
            if($request->budget_type == 'budget-approval'){
                if($request->status == 'approve'){
                    $application->current_step = 'WS5428';
                    $application->budget = $application->proposed_budget;
                }elseif ($request->status == 'reject') {
                    $application->current_step = 'WS0352';
                }
                $application->save();

                $current_status = WorkflowSetup::findOrFail($application->current_step);

                // Log status update
                $log = new ParticipantLog();
                $log->participant_id = $application->id;
                $log->notice_id = $application->job_id;
                $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $application->participant->id . ')';
                $log->status = $current_status->id;
                $log->previous_status = $previous_status->id;
                $log->note = ($request->status == 'approve') ? 'Budget approved by participant.' : 'Budget rejected by participant.';
                $log->reason = $request->reason;
                $log->plagiarism_percent = $request->no_of_plagiarism_percent ?? null;
                $log->action_by = Auth::user()->id;
                $log->save();

                // Send email to the participant if an email exists
                if ($application->participant->email) {
                    $participant_email = $application->participant->email;
                    $subject = ($request->status == 'approve') ? 'Proposal has been approved' : 'Proposal has been rejected';
                    $data['participant'] = $application;
                    $data['participant_user'] = $application->participant;
                    $data['message'] = ($request->status == 'approve') ? 'Your proposal has been approved.' : 'Proposal has been rejected because of rejecting budget.';
                    $email_template = ($request->status == 'approve') ? 'proposal-approve' : 'proposal-reject';
                    SendEmails::dispatch($application, $subject, $data, $participant_email, $email_template);
                }
            }else{
                if($request->status == 'approve'){
                    $application->current_step = 'WS0360';
                }
                $application->save();
                $current_status = WorkflowSetup::findOrFail($application->current_step);

                // Log status update
                $log = new ParticipantLog();
                $log->participant_id = $application->id;
                $log->notice_id = $application->job_id;
                $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $application->participant->id . ')';
                $log->status = $current_status->id;
                $log->previous_status = $previous_status->id;
                $log->note = ($request->status == 'approve') ? 'First Installment paid to participant.' : 'Budget rejected by participant.';
                $log->reason = $request->reason ?? null;
                $log->plagiarism_percent = $request->no_of_plagiarism_percent ?? null;
                $log->action_by = Auth::user()->id;
                $log->save();
            }

            // Commit the transaction
            DB::commit();

            return response()->json(['message' => ($request->status == 'approve') ? 'Budget approved successfully!' : 'Budget rejected successfully!']);
        } catch (\Exception $e) {
            // Rollback the transaction on failure
            DB::rollback();

            return response()->json([
                'type' => 'error',
                'message' => 'Fail to proceed! ' . $e->getMessage(),
            ], 500);
        }
    }

    public function submitReport(Request $request){
        $validator = Validator::make($request->all(), [
            'report_file' => 'required|file|mimes:pdf|max:2048',
            'application_id' => 'required|exists:job_participants,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Begin a database transaction
        DB::beginTransaction();

        try {
            $criterias = $request->criteria;
            // Find the application
            $application = JobParticipant::findOrFail($request->application_id);

            $newApplication = new JobParticipant();
            $newApplication->type = 'Report';
            $newApplication->job_id = $application->job_id;
            $newApplication->topic_id = $application->topic_id;
            $newApplication->participant_id = $application->participant_id;
            $newApplication->topic_name = $application->topic_name;
            $newApplication->research_team_info = $application->research_team_info;

            $criteria = [];

            // Get the criteria fields from the request
            $criterias = $request->input('criteria_checkbox', []);

            // Dynamically populate the $criteria array based on the incoming fields
            foreach ($criterias as $key => $value) {
                // Check if the value is 'on' (i.e., the checkbox is checked)
                $criteria[$key] = ($value[0] === 'on') ? 1 : 0;
            }

            // Save the processed criteria array as JSON
            $newApplication->criteria = json_encode($criteria);

            if ($request->hasFile('report_file')) {
                $report_fileFile = $request->file('report_file');
                $report_fileFilename = time() . uniqid() . $report_fileFile->getClientOriginalName();
                $report_fileFile->move(public_path('uploads/job-proposal'), $report_fileFilename);
                $newApplication->report_file = 'uploads/job-proposal/' . $report_fileFilename;
            }
            $newApplication->created_at = now();
            $newApplication->ancestor_id = $application->id;
            $newApplication->current_step = 'WS9812';
            $newApplication->status = 1;
            // Save the new record
            $newApplication->save();

            $firstLog = new ParticipantLog();
            $firstLog->participant_id = $newApplication->id;
            $firstLog->notice_id = $newApplication->job_id;
            $firstLog->generated_text = 'New application (ID: ' . $newApplication->id . ') has been created by ' . Auth::user()->name;
            $firstLog->action_by = null;
            $firstLog->reason = '';
            $firstLog->status = 'WS9812';
            $firstLog->created_by = Auth::user()->id;
            $firstLog->save();

            // Check if all criteria are checked
            if (array_sum($criteria) != count($criteria)) {
                $previousStatus = WorkflowSetup::find('WS9812');
                $currentStatus = WorkflowSetup::find('WS0352');
                $log = new ParticipantLog();
                $log->participant_id = $newApplication->id;
                $log->notice_id = $newApplication->job_id;
                $log->generated_text = 'Application status updated from ' . $previousStatus->name . ' to ' . $currentStatus->name . ' (ID: ' . $newApplication->id . ')';
                $log->action_by = null;
                $log->reason = 'Criteria checkbox not checked!';
                $log->status = 'WS0352';
                $log->previous_status = 'WS9812';
                $log->created_by = Auth::user()->id;
                $log->save();

                $newApplication->current_step = 'WS0352';
                $newApplication->save();
            }else{
                $previousStatus = WorkflowSetup::find('WS9812');
                $currentStatus = WorkflowSetup::find('WS8415');
                $log = new ParticipantLog();
                $log->participant_id = $newApplication->id;
                $log->notice_id = $newApplication->job_id;
                $log->generated_text = 'Application status updated from ' . $previousStatus->name . ' to ' . $currentStatus->name . ' (ID: ' . $newApplication->id . ')';
                $log->action_by = null;
                $log->reason = 'All criteria checkbox are checked!';
                $log->status = 'WS8415';
                $log->previous_status = 'WS9812';
                $log->created_by = Auth::user()->id;
                $log->save();

                $newApplication->current_step = 'WS8415';
                $newApplication->save();
            }

            // Commit the transaction
            DB::commit();

            return response()->json(['message' => 'Report submited successfully!']);
        } catch (\Exception $e) {
            // Rollback the transaction on failure
            DB::rollback();

            return response()->json([
                'type' => 'error',
                'message' => 'File upload failed! ' . $e->getMessage(),
            ], 500);
        }
    }

    public function about()
    {
        return view('frontend.pages.about.index');
    }

    public function filter($id) {
        $fiscalYears = $id ? explode(',', $id) : [];

        // Start the query using the CallForNotice model
        $query = CallForNotice::query();
        $options = [];

        foreach ($fiscalYears as $filterValue) {
            if (preg_match('/^\d{4}-\d{4}$/', $filterValue)) {
                // Filter by fiscal_year
                $query->orWhere('fiscal_year', '=', $filterValue);
            } elseif (is_numeric($filterValue)) {
                $topic = CustomOption::find($filterValue);
                if($topic){
                    $options[] = $topic;
                }
            }
        }

        $topics = $query->select('topics','fiscal_year','start_date','end_date')->get();
        if($topics->isNotEmpty()){

            $allResources = [];
            foreach ($topics as $topic) {
                // Decode the 'topics' JSON field
                $decodedTopics = json_decode($topic->topics, true);

                if (is_array($decodedTopics)) {
                    foreach ($decodedTopics as $item) {
                        if (isset($item['resources'])) {
                            // Fetch resources based on the IDs
                            $resources = CustomOption::whereIn('id', $item['resources'])->get();
                            $allResources = array_merge($allResources, $resources->toArray());
                        }
                        $allResources['topic_id'] = $item['id'];
                        $allResources['start_date'] = $topic['start_date'];
                        $allResources['end_date'] = $topic['end_date'];
                    }
                }
            }
            return response()->json($allResources);
        }else{
            return response()->json($options);
        }

    }




    // public function jobDetails($id) {
    //     $job = Job::find($id);
    //     return view('frontend.pages.apply.index', compact('job'));
    // }
    public function jobPoposalStore(Request $request)
    {
        // dd($request);
        try {
            DB::beginTransaction();
            $participant = new JobParticipant();

            $user = new User();
            $user->name = $request->name;
            $user->save();

            $participant->job_id = $request->job_id;
            $participant->topic_id = $request->topic_id;
            $participant->participant_id = Auth::user()->id;
            $participant->payment_status = 0;
            $participant->status = 0;

            if ($request->hasFile('file')) {
                $image = $request->file('file');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/job-proposal'), $filename);
                $participant->file = 'uploads/job-proposal/' . $filename;
            }
            $participant->save();
            DB::commit();
            return back()->with('success', 'Your proposal saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function feeds_page_show(string $id)
    {
        // initial setup
        $data = null;
        return view('frontend.pages.feeds.feeds-page');
    }

    public function evaluationMarkingForm(Request $request)
    {
        $participant_id = Crypt::decrypt($request->evaluation);
        $evaluator_no = $request->evaluator;
        $participant = JobParticipant::with('participant')->findOrFail($participant_id);
        $existingMarking = EvaluationMarking::where('application_id', $participant_id)
                ->where('evaluatior_id', $participant->{($evaluator_no == 'first_evaluator') ? 'evaluator_one' : 'evaluator_two'})
                ->first();
        return view('frontend.pages.form.evaluation-marking-form', compact('participant', 'evaluator_no', 'existingMarking'));
    }

    public function evaluationMarkingFormStore(Request $request, $id, $evaluator_no)
    {
        DB::beginTransaction();
        try {
            $participant = JobParticipant::findOrFail($id);  // Use findOrFail to handle missing records
            $evaluatorId = $participant->{($evaluator_no == 'first_evaluator') ? 'evaluator_one' : 'evaluator_two'};
            // Check if the evaluator has already marked this participant
            $existingMarking = EvaluationMarking::where('application_id', $id)
                ->where('evaluatior_id', $evaluatorId)
                ->first();
            // If marking exists, show a message and prevent duplicate submission
            if ($existingMarking) {
                return redirect()->back()->with('error', 'You have already submitted marks for this participant.');
            }
            // Validate the form inputs
            $validated = $request->validate([
                'training_activities' => 'required|integer|min:0|max:20',
                'governance_process' => 'required|integer|min:0|max:20',
                'research_problem' => 'required|integer|min:0|max:20',
                'articulation_questions' => 'required|integer|min:0|max:20',
                'relevance_methods_questions' => 'required|integer|min:0|max:20',
            ]);
            // Create a new marking entry
            $marking = new EvaluationMarking();
            $marking->application_id = $id;
            $marking->evaluatior_id = $evaluatorId;
            $marking->evaluator_number = $evaluator_no;
            $marking->training_activities = $validated['training_activities'];
            $marking->governance_process = $validated['governance_process'];
            $marking->research_problem = $validated['research_problem'];
            $marking->articulation_questions = $validated['articulation_questions'];
            $marking->relevance_methods_questions = $validated['relevance_methods_questions'];
            $marking->total_marks = array_sum($validated);  // Calculate total marks
            $marking->comment = $request->comment ?? null;  // Calculate total marks
            $marking->save();

            // Check if more than one marking exists
            if ($participant->markings->count() > 1) {
                $previous_status = WorkflowSetup::findOrFail($participant->current_step);
                $current_status = WorkflowSetup::findOrFail('WS1579');
                // Update participant's status to next step
                $participant->current_step = 'WS1579';
                $participant->save();

                // Log status update
                $log = new ParticipantLog();
                $log->participant_id = $participant->id;
                $log->notice_id = $participant->job_id;
                $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $participant->id . ')';
                $log->status = $current_status->id;
                $log->previous_status = $previous_status->id;
                $log->note = $request->note ?? null;
                $log->action_by = null;
                $log->save();

                // Compare marks of both evaluators
                $first_evaluator_marks = $participant->markings[0]->total_marks;
                $second_evaluator_marks = $participant->markings[1]->total_marks;  // Corrected index for second evaluator

                if ($first_evaluator_marks < 50 || $second_evaluator_marks < 50) {
                    // Log rejection due to failing marks
                    $rejectionLog = new ParticipantLog();
                    $rejectionLog->participant_id = $participant->id;
                    $rejectionLog->notice_id = $participant->job_id;
                    $rejectionLog->generated_text = 'Application rejected due to failed evaluator marking.';
                    $rejectionLog->status = 'Rejected';
                    $rejectionLog->previous_status = $previous_status->id;
                    $rejectionLog->reason = 'Rejected, because of failing evaluator marking. First evaluator mark: '
                        . $first_evaluator_marks . ', Second evaluator mark: ' . $second_evaluator_marks;
                    $rejectionLog->action_by = null;
                    $rejectionLog->save();

                    // Update participant status to rejected
                    $participant->current_step = 'WS0352';
                    $participant->status = 3;
                    $participant->save();
                }
            }
            DB::commit();
            // Redirect or send response
            return redirect()->back()->with('success', 'Marks submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the error or handle it accordingly
            return redirect()->back()->with('error', 'There was an error processing the request: ' . $e->getMessage() . ' on line ' . $e->getLine());
        }
    }

    public function recomendProposalForm($id, $committee_id){
        $participant = JobParticipant::findOrFail($id);
        $committee = JobReviewer::findOrFail($committee_id);
        $existing_recomendation = CommitteRecomendation::where('application_id', $id)
            ->where('committee_id', $committee_id)
            ->first();
        return view('frontend.pages.form.recomend-form', compact('participant', 'committee', 'existing_recomendation'));
    }

    public function recomendProposal(Request $request, $id, $committee_id)
    {
        $existing_recomendation = CommitteRecomendation::where('application_id', $id)
            ->where('committee_id', $committee_id)
            ->first();
        // If marking exists, show a message and prevent duplicate submission
        if ($existing_recomendation) {
            return redirect()->back()->with('error', 'You have already recommend for this participant.');
        }
        $participant = JobParticipant::findOrFail($id);
        if($participant->type == 'Application'){
            // Validate the form inputs
            $validated = $request->validate([
                'proposed_budget' => 'required|integer|min:0',
                'signature' => 'nullable|file|mimes:png,jpg,webp,jpeg'
            ]);
        }

        DB::beginTransaction();
        try {

            $committee = JobReviewer::findOrFail($committee_id); // Renamed to $committee_id for clarity

            $recommend = new CommitteRecomendation();
            $recommend->application_id = $id;
            $recommend->committee_id = $committee->id;
            $recommend->is_recomended = 1;
            $recommend->comment = $request->comment ?? null;
            if($request->hasFile('signature')){
                $signature = $request->file('signature');
                $signaturename = time() . uniqid() . $signature->getClientOriginalName();
                $signature->move(public_path('uploads/job-proposal'), $signaturename);
                $recommend->signature = 'uploads/job-proposal/' . $signaturename;
            }
            $recommend->save();

            // Check if all committee members have recommended
            $previous_status = WorkflowSetup::findOrFail($participant->current_step);
            $current_status = WorkflowSetup::findOrFail('WS8644'); // Status for recommendation approval

            // Update participant's status
            $participant->budget = ($participant->recomendations->sum('proposed_budget') / $participant->recomendations->where('is_recomended', 1)->count());
            $participant->current_step = 'WS8644';
            $participant->save();

            // Log the status update
            $log = new ParticipantLog();
            $log->participant_id = $participant->id;
            $log->notice_id = $participant->job_id;
            $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $participant->id . ')';
            $log->status = $current_status->id;
            $log->previous_status = $previous_status->id;
            $log->note = $request->note ?? null;
            $log->action_by = auth()->id(); // Store action by authenticated user
            $log->save();

            DB::commit(); // Commit the transaction
            return redirect()->back()->with('success', 'Successfully submited!');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of an error
            return redirect()->back()->with('error', 'There was an error processing the request: ' . $e->getMessage() . ' on line ' . $e->getLine());
        }
    }

    public function notrecomendProposalForm($id, $committee_id){
        $participant = JobParticipant::findOrFail($id);
        $committee = JobReviewer::findOrFail($committee_id);
        $existing_recomendation = CommitteRecomendation::where('application_id', $id)
            ->where('committee_id', $committee_id)
            ->first();
        return view('frontend.pages.form.notrecomend-form', compact('participant', 'committee', 'existing_recomendation'));
    }

    public function notRecomendProposal(Request $request, $id, $committee_id)
    {
        $existing_recomendation = CommitteRecomendation::where('application_id', $id)
            ->where('committee_id', $committee_id)
            ->first();
        // If marking exists, show a message and prevent duplicate submission
        if ($existing_recomendation) {
            return redirect()->back()->with('error', 'You have already recommend for this participant.');
        }
        $participant = JobParticipant::findOrFail($id);
        if($participant->type == 'Application'){
            // Validate the form inputs
            $validated = $request->validate([
                'nullable' => 'required|file|mimes:png,jpg,webp,jpeg'
            ]);
        }

        DB::beginTransaction();
        try {
            $committee = JobReviewer::findOrFail($committee_id); // Renamed to $committee_id for clarity

            $recommend = new CommitteRecomendation();
            $recommend->application_id = $id;
            $recommend->committee_id = $committee->id;
            $recommend->is_recomended = 0;
            $recommend->proposed_budget = $request->proposed_budget ?? 0;
            $recommend->comment = $request->comment ?? null;
            if($request->hasFile('signature')){
                $signature = $request->file('signature');
                $signaturename = time() . uniqid() . $signature->getClientOriginalName();
                $signature->move(public_path('uploads/job-proposal'), $signaturename);
                $recommend->signature = 'uploads/job-proposal/' . $signaturename;
            }
            $recommend->save();

            // Check if all committee members have recommended
            $previous_status = WorkflowSetup::findOrFail($participant->current_step);
            $current_status = WorkflowSetup::findOrFail('WS8645'); // Status for recommendation denial

            $participant->budget = ($participant->recomendations->sum('proposed_budget') / $participant->recomendations->count());
            // Update participant's status
            $participant->current_step = 'WS8645';
            $participant->save();

            // Log the status update
            $log = new ParticipantLog();
            $log->participant_id = $participant->id;
            $log->notice_id = $participant->job_id;
            $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $participant->id . ')';
            $log->status = $current_status->id;
            $log->previous_status = $previous_status->id;
            $log->note = $request->note ?? null;
            $log->action_by = auth()->id(); // Store action by authenticated user
            $log->save();

            DB::commit(); // Commit the transaction
            return redirect()->back()->with('success', 'Successfully submited!');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of an error
            return redirect()->back()->with('error', 'There was an error processing the request: ' . $e->getMessage() . ' on line ' . $e->getLine());
        }
    }

    public function rectorApprovalFrom($id, $rector){
        $notice_id = Crypt::decrypt($id);
        $rector_id = Crypt::decrypt($rector);
        $notice = CallForNotice::findOrFail($notice_id);
        $rector = User::findOrFail($rector_id);
        return view('frontend.pages.form.rector-approvar-form', compact('notice', 'rector'));
    }

    public function rectorApprovalStore(Request $request, $id){
        $validated = $request->validate([
            'signature' => 'nullable|file|mimes:jpg,png,jpeg|max:2048', // Adjust validation rules as necessary
            'comment' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try{
            // Get the notice related to the current approval process
            $notice = CallForNotice::findOrFail($id);  // Assuming notice_id is sent with the form

            // Get all applications related to the notice and step
            $applications = $notice->applications()->where('current_step', 'WS8644')->get();

            // Loop through applications and update approval status if the checkbox was checked
            foreach ($applications as $index => $application) {
                $approveCheck = $request->input('approve_check' . ($index + 1));
                $previous_status = WorkflowSetup::findOrFail($application->current_step);
                if ($approveCheck) {
                    $application->update([
                        'current_step' => 'WS0383',  // Update status as approved
                    ]);

                    $current_status = WorkflowSetup::findOrFail('WS0383');

                    $log = new ParticipantLog();
                    $log->participant_id = $application->id;
                    $log->notice_id = $application->job_id;
                    $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $application->id . ')';
                    $log->status = $current_status->id;
                    $log->previous_status = $previous_status->id;
                    $log->note = $request->comment ?? null;
                    $log->reason = null;
                    $log->plagiarism_percent = $request->no_of_plagiarism_percent ?? null;
                    $log->action_by = 'rector';
                    $log->save();

                } else {
                    $application->update([
                        'current_step' => 'WS0352',  // Update status as rejected
                    ]);

                    $current_status = WorkflowSetup::findOrFail('WS0352');
                    $log = new ParticipantLog();
                    $log->participant_id = $application->id;
                    $log->notice_id = $application->job_id;
                    $log->generated_text = 'Application status updated from ' . $previous_status->name . ' to ' . $current_status->name . ' (ID: ' . $application->id . ')';
                    $log->status = $current_status->id;
                    $log->previous_status = $previous_status->id;
                    $log->note = null;
                    $log->reason = $request->comment ?? null;
                    $log->plagiarism_percent = $request->no_of_plagiarism_percent ?? null;
                    $log->action_by = 'rector';
                    $log->save();
                }
            }
            DB::commit();
            return redirect()->back()->with('success', 'Proposals have been reviewed and submitted successfully.');
        }catch(Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', 'There was an error processing the proposal approval: ' . $e->getMessage());
        }
    }
}
