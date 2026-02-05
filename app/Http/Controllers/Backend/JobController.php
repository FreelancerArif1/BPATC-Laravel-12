<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentCriteria;
use App\Models\CustomOption;
use App\Models\Job;
use App\Models\JobCustomOptionsSetup;
use App\Models\JobLine;
use App\Models\JobReviewer;
use App\Models\User;
use App\Models\Workflow;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class JobController extends Controller
{
    public function index(){
        return view('backend.pages.job.index');
    }
    public function getList(Request $request){

        $data = Job::all();
        return DataTables::of($data)

        ->editColumn('banner', function ($row) {
            return ($row->banner) ? '<img height="40" src="'.asset($row->banner).'" alt="profile image">' : '<img class="profile-img" src="'.asset('assets/img/no-img.jpg').'" alt="profile image">';
        })
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return '<span class="badge bg-success-200 text-success-700 rounded-pill w-80">Active</span>';
            }else{
                return '<span class="badge bg-gray-200 text-gray-600 rounded-pill w-80">Inactive</span>';
            }
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            if (Helper::hasRight('job.edit')) {
                $btn = $btn . '<a href="'.route('admin.job.details', ['id' => $row->id]).'" data-id="'.$row->id.'" class="btn btn-sm text-gray-900"><i class="fa-solid fa-arrow-right"></i></a>';
            }
            if (Helper::hasRight('job.edit')) {
                $btn = $btn . '<a href="'.route('admin.job.call.for.notice.setup', ['id' => $row->id]).'" title="Call for notice setup" class="btn btn-sm text-gray-900"><i class="fa-solid fa-gears"></i></a>';
            }
            if (Helper::hasRight('job.edit')) {
                $btn = $btn . '<a href="" data-id="'.$row->id.'" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
            }
            if (Helper::hasRight('job.delete')) {
                $btn = $btn . '<a class="delete_btn btn btn-sm text-gray-900" data-id="'.$row->id.'" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['banner','status','action'])->make(true);
    }
    public function create(){
        return view('backend.pages.job.create');
    }

    // new setup create file
    public function createnew(){
        return view('backend.pages.jobnew.create');
    }

    public function insertWorkFlow() {
        $time = time();
        $html = view('backend.pages.job.insert_workflow', compact('time'))->render();
        $response = [
            'status' => 1,
            'html' => $html
        ];
        return response()->json($response);
    }
    public function insertAssessment(Request $request) {
        $time = time();
        $workFlowNum = $request->workFlowNum;
        $reviewers = User::all();
        $html = view('backend.pages.job.insert_assessment', compact('time', 'workFlowNum', 'reviewers'))->render();
        $response = [
            'status' => 1,
            'html' => $html,
            'time' => $time
        ];
        return response()->json($response);
    }


    // new setup for the assestment
    public function insertAssessmentNew(Request $request) {
        $time = time();
        $workFlowNum = $request->workFlowNum;
        $reviewers = User::all();
        $html = view('backend.pages.jobnew.insert_assessment', compact('time', 'workFlowNum', 'reviewers'))->render();
        $response = [
            'status' => 1,
            'html' => $html,
            'time' => $time
        ];
        return response()->json($response);
    }


    public function insertAssessmentCriteria(Request $request) {
        $time = time();
        $assessmentTime = $request->assessmentTime;
        $html = view('backend.pages.job.insert_assessment_criteria', compact('time', 'assessmentTime'))->render();
        $response = [
            'status' => 1,
            'html' => $html
        ];
        return response()->json($response);
    }
    public function store(Request $request){
        // return $request;

        $data = $request->all();
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'budget' => 'required',
            'budget' => 'required',
            'banner' => 'required|image|mimes:jpg,png|max:20480'
		]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();
            $job = new Job();
            $job->title = $request->title;
            $job->description = $request->description;
            $job->budget = $request->budget;
            $job->publish_date = $request->publish_date;
            $job->start_date = $request->start_date;
            $job->end_date = $request->end_date;
            $job->status  = ($request->status) ? 1 : 0;

            if ($request->hasFile('banner')) {
                $image = $request->file('banner');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/job-images'), $filename);
                $job->banner = 'uploads/job-images/' . $filename;
            }
            if ($request->hasFile('file')) {
                $image = $request->file('file');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/job-file'), $filename);
                $job->file = 'uploads/job-file/' . $filename;
            }
            $job->save();


            $workflows = [];

            foreach ($data['workflow_name'] as $workflowId => $workflowName) {
                $workflow = [
                    "workflow_name" => $workflowName,
                    "workflow_description" => $data['workflow_description'][$workflowId] ?? null,
                    "workflow_order" => $data['workflow_order'][$workflowId] ?? null,
                    "has_assessment" => $data['has_assessment'][$workflowId] ?? null,
                    "assessments" => []
                ];

                if (isset($data['assessment_name'][$workflowId])) {
                    foreach ($data['assessment_name'][$workflowId] as $assessmentId => $assessmentName) {
                        $assessment = [
                            "assessment_name" => $assessmentName,
                            "assessment_description" => isset($data['assessment_description'][$workflowId][$assessmentId]) ? $data['assessment_description'][$workflowId][$assessmentId] : '',
                            "assessment_reviewers" => isset($data['assessment_reviewers'][$workflowId][$assessmentId]) ? $data['assessment_reviewers'][$workflowId][$assessmentId] : [],
                            "criterias" => []
                        ];

                        if (isset($data['criteria_name'][$assessmentId])) {
                            foreach ($data['criteria_name'][$assessmentId] as $index => $criteriaName) {
                                $criteria = [
                                    "criteria_name" => $criteriaName,
                                    "criteria_marks" => $data['criteria_marks'][$assessmentId][$index] ?? null,
                                    "criteria_passing_marks" => $data['criteria_passing_marks'][$assessmentId][$index] ?? null
                                ];
                                $assessment['criterias'][] = $criteria;
                            }
                        }

                        $workflow['assessments'][] = $assessment;
                    }
                }

                $workflows[] = $workflow;
            }
            // return $workflows;

            $applyWorkflow = new Workflow();
            $applyWorkflow->name = 'Applied';
            $applyWorkflow->description = 'If someone applied.';
            $applyWorkflow->order = 0;
            $applyWorkflow->job_id = $job->id;
            $applyWorkflow->save();

            foreach ($workflows as $workflow) {
                $newWorkflow = new Workflow();
                $newWorkflow->name = $workflow['workflow_name'];
                $newWorkflow->description = $workflow['workflow_description'];
                $newWorkflow->order = $workflow['workflow_order'];
                $newWorkflow->job_id = $job->id;
                $newWorkflow->save();

                foreach ($workflow['assessments'] as $assessment) {
                    $newAssessment = new Assessment();
                    $newAssessment->workflow_id = $newWorkflow->id;
                    $newAssessment->job_id = $job->id;
                    $newAssessment->name = $assessment['assessment_name'];
                    $newAssessment->description = $assessment['assessment_description'];
                    $newAssessment->reviewers = json_encode($assessment['assessment_reviewers']);
                    $newAssessment->save();

                    foreach ($assessment['assessment_reviewers'] as $reviewer_id) {
                        $newReviewr = new JobReviewer();
                        $newReviewr->job_id = $job->id;
                        $newReviewr->assessment_id = $newAssessment->id;
                        $newReviewr->reviewer_id = $reviewer_id;
                        $newReviewr->status = 1;
                        $newReviewr->save();
                    }

                    foreach ($assessment['criterias'] as $criteria) {
                        $newCriteria = new AssessmentCriteria();
                        $newCriteria->assessment_id = $newAssessment->id;
                        $newCriteria->workflow_id = $newWorkflow->id;
                        $newCriteria->job_id = $job->id;
                        $newCriteria->name = $criteria['criteria_name'];
                        $newCriteria->total_marks = $criteria['criteria_marks'];
                        $newCriteria->passing_marks = $criteria['criteria_passing_marks'];
                        $newCriteria->save();
                    }
                }
            }

            DB::commit();
            return back()->with('success', 'Saved successfully.');
            // $response = [
            //     'status' => 1,
            //     'msg' => 'Job created successfully.',
            // ];
            // return response()->json($response, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ];
        }
    }
    public function edit(Request $request){
        $job = Job::find($request->id);

        $data = [
            'job' => $job,
        ];

        return view('backend.pages.job.edit', $data);
    }
    public function update(Request $request){
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'budget' => 'required',
            'banner' => 'image|mimes:jpg,png|max:20480'
		]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();
            $job = Job::find($request->id);

            $job->title = $request->title;
            $job->description = $request->description;
            $job->budget = $request->budget;
            $job->publish_date = $request->publish_date;
            $job->start_date = $request->start_date;
            $job->end_date = $request->end_date;
            $job->status  = ($request->status) ? 1 : 0;

            if ($request->hasFile('banner')) {
                if ($job->banner != Null && file_exists(public_path($job->banner))) {
                    unlink(public_path($job->banner));
                }
                $image = $request->file('banner');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/user-images'), $filename);
                $job->banner = 'uploads/user-images/' . $filename;
            }
            if ($request->hasFile('file')) {
                if ($job->file != Null && file_exists(public_path($job->file))) {
                    unlink(public_path($job->file));
                }
                $image = $request->file('file');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/job-file'), $filename);
                $job->file = 'uploads/job-file/' . $filename;
            }

            $job->save();
            DB::commit();
            $response = [
                'status' => 1,
                'msg' => 'Job updated successfully.',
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
    public function delete(Request $request){
        try {
            $job = Job::find($request->id);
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

    /* Details */
    public function details($id) {
        $job = Job::find($id);
        // return $job;
        return view('backend.pages.job.details');
    }

    public function callForNoticeSetup($id){
        $job = Job::find($id);
        $years = CustomOption::whereNull('ancestor_id')->select('year')->distinct()->get();
        $parent_options = CustomOption::whereNull('ancestor_id')->get();

        return view('backend.pages.job.call-for-notice-setup', compact('job', 'years', 'parent_options'));
    }

    public function getChildOptions(Request $request){
        $parent_options = JobCustomOptionsSetup::select('ancestor_custom_option_code','year')
        ->where('year', $request->year)
        ->distinct()
        ->with(['ancestorCustomOption.children.children'])
        ->get();

            // $response = [
            //     'status' => 1,
            //     'msg' => 'Job updated successfully.',
            //     'parent_options' => $parent_options,
            //     'year' => $request->year,
            // ];
            // return response()->json($response, 200);
        return view('backend.pages.job.include.child-option-checkbox', compact('parent_options'));
    }


    public function callForNoticeStore(Request $request, $id){

        $childOptions = $request->input('child_option', []);
        $resources = $request->input('resources', []);
        $serial_code = $request->input('serial_code');

        //  dd($request->all());

        foreach ($childOptions as $childOptionId) {
            $child_option = CustomOption::find($childOptionId);
            // Check if resources for the childOptionId exist and are in an array format
            if (isset($resources[$childOptionId]) && is_array($resources[$childOptionId])) {
                $resourceIds = $resources[$childOptionId];
                $resourceValues = JobCustomOptionsSetup::whereIn('id', $resourceIds)->pluck('id')->toArray();
                $customOptionValues = !empty($resourceValues) ? json_encode($resourceValues) : null;
            } else {
                $customOptionValues = null;
            }

            Jobline::create([
                'job_id' => $id,
                'year' => $request->input('year'),
                'custom_option_id' => $child_option->ancestor_id,
                'child_option_id' => $child_option->id,
                'custom_option_values' => $customOptionValues,
                'serial_code' => $serial_code
            ]);

           
        }
        return redirect()->back()->with('success', 'Data saved successfully!');
    }
}

