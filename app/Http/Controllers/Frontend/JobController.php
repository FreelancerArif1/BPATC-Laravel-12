<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Job;
use App\Models\Event;
use App\Models\CustomOption;
use Illuminate\Http\Request;
use App\Models\CallForNotice;
use App\Models\JobParticipant;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\JobCustomOptionsSetup;
use App\Models\ParticipantLog;
use App\Models\WorkflowSetup;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    // public function index_prev()
    // {
    //     $all_jobs = Job::all();
    //     $data = [
    //         'all_jobs' => $all_jobs,
    //     ];
    //     return view('frontend.pages.research.research-page', $data);
    // }

    public function index()
    {
        $jobs = Job::all();
        $fiscal_years = CallForNotice::GroupBy('fiscal_year')->select('fiscal_year')->orderBy('fiscal_year', 'asc')->get();
        $topics_subtopics = CallForNotice::where('fiscal_year', $fiscal_years[0]->fiscal_year)->first();
        $topics = json_decode($topics_subtopics->topics, true);

        // initialize arrays to hold the data
        $customOptions = null;
        $jobCustomOptions = [];

        // loop through each topic and fetch the related data
        foreach ($topics as $topic) {
            $option = CustomOption::find($topic['id']);
            $resources = JobCustomOptionsSetup::whereIn('id', $topic['resources'])->get();

            $customOptions = $option;
            $jobCustomOptions = $resources;
        }
        $data = [
            'recentJobs' => $jobs,
            'fiscal_years' => $fiscal_years,
            'customOptions' => $customOptions,
            'jobCustomOptions' => $jobCustomOptions,
            'topics_subtopics' => $topics_subtopics,
        ];
        return view('frontend.pages.research.research-page', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|exists:custom_options,name',
            'proposal_file' => 'required|file|mimes:pdf',
            'cv_of_researcher' => 'required|file|mimes:pdf',
            'research_team' => 'required|file|mimes:pdf',
            'team_name' => 'required|array|min:1',  // Ensure at least one team member
            'team_phone.*' => 'distinct',  // Ensure phones are unique within the form submission
            'team_email.*' => 'distinct',  // Ensure emails are unique within the form submission
        ], [
            'name.exists' => 'The selected name does not exist.', // Custom error message
            'team_name.required' => 'At least one team member is required.',
            'team_phone.*.distinct' => 'Each team phone number must be unique.',
            'team_email.*.distinct' => 'Each team email must be unique.',
        ]);
    
        // Check that at least one of team_name, team_phone, or team_email fields has been filled in
        $teamNames = $request->input('team_name');
        $teamPhones = $request->input('team_phone');
        $teamEmails = $request->input('team_email');
    
        $hasValidTeam = false;
        foreach ($teamNames as $key => $name) {
            if (!empty($name) || !empty($teamPhones[$key]) || !empty($teamEmails[$key])) {
                $hasValidTeam = true;
                break;
            }
        }
    
        if (!$hasValidTeam) {
            return redirect()->back()->withErrors(['At least one team member\'s information (name, phone, or email) is required.'])->withInput();
        }
    
        // Additional validation for applying more than twice
        $existingApplications = JobParticipant::where('job_id', $request->job_id)
            ->where('topic_id', $request->topic_id)
            ->where('participant_id', Auth::user()->id)
            ->count();
    
        if ($existingApplications >= 2) {
            return redirect()->back()->withErrors(['You can only apply twice for the same job and topic.']);
        }
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Create a new JobParticipant instance
            $participant = new JobParticipant();
            $participant->job_id = $request->job_id;
            $participant->topic_id = $request->topic_id;
            $participant->topic_name = $request->name ?? null;
            $participant->participant_id = Auth::user()->id;
            $participant->payment_status = 0;
            $participant->status = 0;

            // Handle file uploads
            if ($request->hasFile('proposal_file')) {
                $proposalFile = $request->file('proposal_file');
                $filename = time() . uniqid() . $proposalFile->getClientOriginalName();
                $proposalFile->move(public_path('uploads/job-proposal'), $filename);
                $participant->proposal_file = 'uploads/job-proposal/' . $filename;
            }

            if ($request->hasFile('cv_of_researcher')) {
                $cvOfResearcherFile = $request->file('cv_of_researcher');
                $cvOfResearcherFilename = time() . uniqid() . $cvOfResearcherFile->getClientOriginalName();
                $cvOfResearcherFile->move(public_path('uploads/job-proposal'), $cvOfResearcherFilename);
                $participant->cv_of_researcher = 'uploads/job-proposal/' . $cvOfResearcherFilename;
            }

            if ($request->hasFile('research_team')) {
                $researchTeamFile = $request->file('research_team');
                $researchTeamFilename = time() . uniqid() . $researchTeamFile->getClientOriginalName();
                $researchTeamFile->move(public_path('uploads/job-proposal'), $researchTeamFilename);
                $participant->research_team = 'uploads/job-proposal/' . $researchTeamFilename;
            }

            // Combine research team data into JSON format
            $teamData = [];
            if ($request->has('team_name') && is_array($request->input('team_name'))) {
                $teamNames = $request->input('team_name');
                $teamPhones = $request->input('team_phone');
                $teamEmails = $request->input('team_email');
                $teamDesignations = $request->input('team_designation');

                foreach ($teamNames as $key => $name) {
                    $teamData[] = [
                        'name' => $name,
                        'phone' => $teamPhones[$key] ?? null,
                        'email' => $teamEmails[$key] ?? null,
                        'designation' => $teamDesignations[$key] ?? null
                    ];
                }
            }
            $participant->research_team_info = json_encode($teamData);

            $criteria = [];
            $criterias = $request->input('criteria_checkbox', []);
            foreach ($criterias as $key => $value) {
                $criteria[$key] = ($value[0] === 'on') ? 1 : 0;
            }
            $participant->criteria = json_encode($criteria);

            $participant->current_step = 'WS9812';
            // $participant->status = 'WS9812';
            $participant->save();

            // Log the creation of the participant
            $firstLog = new ParticipantLog();
            $firstLog->participant_id = $participant->id;
            $firstLog->notice_id = $participant->job_id;
            $firstLog->generated_text = 'New application (ID: ' . $participant->id . ') has been created by ' . Auth::user()->name;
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
                $log->participant_id = $participant->id;
                $log->notice_id = $participant->job_id;
                $log->generated_text = 'Application status updated from ' . $previousStatus->name . ' to ' . $currentStatus->name . ' (ID: ' . $participant->id . ')';
                $log->action_by = null;
                $log->reason = 'Criteria checkbox not checked!';
                $log->status = 'WS0352';
                $log->previous_status = 'WS9812';
                $log->created_by = Auth::user()->id;
                $log->save();

                $participant->current_step = 'WS0352';
                $participant->save();
            }else{
                $previousStatus = WorkflowSetup::find('WS9812');
                $currentStatus = WorkflowSetup::find('WS8415');
                $log = new ParticipantLog();
                $log->participant_id = $participant->id;
                $log->notice_id = $participant->job_id;
                $log->generated_text = 'Application status updated from ' . $previousStatus->name . ' to ' . $currentStatus->name . ' (ID: ' . $participant->id . ')';
                $log->action_by = null;
                $log->reason = 'All criteria checkbox are checked!';
                $log->status = 'WS8415';
                $log->previous_status = 'WS9812';
                $log->created_by = Auth::user()->id;
                $log->save();

                $participant->current_step = 'WS8415';
                $participant->save();
            }
            
            DB::commit();
            return back()->with('success', 'Your proposal saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, Request $request)
    {
        $request_fields = $request->all();
        // dd($request_fields);
        if ($request_fields['fiscal_year'] && $request_fields['fiscal_year']) {
            $job = CallForNotice::find($id);
            $sub_topic = CustomOption::find($request->sub_topic);
            $criterias = json_decode($job->criterias);
            if (Auth::check()) {
                $userID = Auth::user()->id;
                $ifExist = JobParticipant::where('participant_id', $userID)
                    ->where('job_id', $id)
                    ->first();
                $status = $ifExist ? "true" : "false";
            } else {
                $status = "guest";
            }
            if (Auth::check()) {
                return view('frontend.pages.job.show', compact('job', 'status', 'sub_topic', 'criterias'));
            } else {
                return view('frontend.pages.job.show', compact('job', 'status', 'sub_topic', 'criterias'));
            }
        }
        // $job = Job::find($id);
        // $sub_topic = JobCustomOptionsSetup::find($request->sub_topic);

        // if (Auth::check()) {
        //     $userID = Auth::user()->id;
        //     $ifExist = JobParticipant::where('participant_id', $userID)
        //         ->where('job_id', $id)
        //         ->first();
        //     $status = $ifExist ? "true" : "false";
        // } else {
        //     $status = "guest";
        // }
        // dd($job, $sub_topic, $request->all());
        // if(Auth::check()) {
        //     return view('frontend.pages.job.details', compact('job', 'status', 'sub_topic'));
        // } else {
        //     return view('frontend.pages.job.details', compact('job', 'status', 'sub_topic'));
        // }

    }

    public function callForNotice($job_id)
    {
        $job = CallForNotice::find($job_id);
        $topics = json_decode($job->topics, true);
        $rules = json_decode($job->rules, true);
        // initialize arrays to hold the data
        $customOptions = null;
        $jobCustomOptions = [];

        $all_rules = [];
        // loop through each topic and fetch the related data
        foreach ($topics as $topic) {
            $option = CustomOption::find($topic['id']);
            $resources = JobCustomOptionsSetup::whereIn('id', $topic['resources'])->get();
            $customOptions = $option;
            $jobCustomOptions = $resources;
        }

        foreach ($rules as $rule) {
            $parent_rule = CustomOption::find($rule['id']);
            $rule_resource = JobCustomOptionsSetup::whereIn('id', $rule['resources'])->get();

            $all_rules[] = [
                'parent_rule' => $parent_rule,
                'child_rules' => $rule_resource
            ];
        }

        $cc_to = json_decode($job->cc_to, true);
        return view('frontend.pages.job.call-for-notice-pdf', compact('job', 'customOptions', 'jobCustomOptions', 'all_rules', 'cc_to'));
    }

    public function printCallForNotice($job_id)
    {
        $job = Job::find($job_id);
        $job_lines = $job->joblines;
        $grouped_job_lines = $job_lines->groupBy('group_id')->map(function ($group) {
            return $group->first();
        });
        $terms_job_lines = $job_lines->filter(function ($line) {
            return $line->child->value == 'Terms';
        });

        return view('frontend.pages.job.call-for-notice-print', compact('job', 'grouped_job_lines', 'terms_job_lines'));
    }



    public function downloadCallForNotice($job_id)
    {
        $job = Job::find($job_id);

        if (!$job) {
            return abort(404, 'Call for notice not found.');
        }

        // path to the file you want to download
        $filePath = 'path/to/your/file.pdf';
        // Check if the file exists
        if (!Storage::exists($filePath)) {
            return abort(404, 'File not found.');
        }

        // stream the file to the user for download
        return Storage::download($filePath, 'Call-For-Notice.pdf');
    }
    public function all_research_page()
    {

        $all_jobs = Job::all();
        $data = [
            'all_jobs' => $all_jobs,
        ];
        return view('frontend.pages.research.research-page', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
