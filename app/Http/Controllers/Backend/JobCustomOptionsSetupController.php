<?php

namespace App\Http\Controllers\Backend;

use App\Models\CustomOption;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JobCustomOptionsSetup;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Helpers\Helper;

class JobCustomOptionsSetupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.pages.job-custom-options-setup.index');
    }

    public function getList(Request $request){

        $data = JobCustomOptionsSetup::all();
        return DataTables::of($data)
        ->editColumn('ancestor_custom_option_code', function($row){
            return $row->ancestorCustomOption->name ?? 'N/A';
        })

        ->editColumn('custom_option_code', function($row){
            return $row->customOption->name ?? 'N/A';
        })
        ->editColumn('custom_option_values', function($row){
            return $row->custom_option_values ?? 'N/A';
        })

        ->addColumn('action', function ($row) {
            $btn = '';
            // if (Helper::hasRight('job.edit')) {
            //     $btn = $btn . '<a href="'.route('admin.job.details', ['id' => $row->id]).'" data-id="'.$row->id.'" class="btn btn-sm text-gray-900"><i class="fa-solid fa-arrow-right"></i></a>';
            // }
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ancestor_id = '';
        $available_years = CustomOption::select('year')->distinct()->get();
        $custom_options_data_options_type = CustomOption::whereNull('ancestor_id')->select('year')->distinct()->get();
        $custom_options_data_options_name = CustomOption::whereNull('ancestor_id')->get();
        $distinct_values = CustomOption::whereNull('ancestor_id')->get()->unique('value');
                                            
        return view(
            'backend.pages.job-custom-options-setup.create', 
            compact('available_years', 'custom_options_data_options_type', 'distinct_values'));
    }


    public function getChildResource(Request $request){
        $child_options = CustomOption::where('ancestor_id', $request->id)->where('year', $request->year)->get();

        return response()->json([
            'data' => $child_options,
            'status' => 200,
            ]
        );
    }

    public function generateChildOptions(Request $request){
        $custom_option = CustomOption::find($request->custom_option_code);
        return view('backend.pages.job-custom-options-setup.child-option', compact('custom_option'));
    }

    public function insertTopicGridSection() {
        $time = time();
        $custom_options_data_options_with_topic = CustomOption::whereNull('ancestor_id')
                                                ->where('value', '=', 'Topic')->select('value')->distinct()->get();

        $custom_options_data_options_with_topic_name = CustomOption::whereNotNull('ancestor_id')
                                                ->where('value', '=', 'Topic')->select('name')->distinct()->get();
        $html = view('backend.pages.job-custom-options-setup.insert_topic_section',
                compact('time', 'custom_options_data_options_with_topic', 'custom_options_data_options_with_topic_name'))->render();
        $response = [
            'status' => 1,
            'html' => $html
        ];
        return response()->json($response);
    }

    public function insertRulesGridSection() {
        $time = time();
        $custom_options_data_options_with_rule = CustomOption::whereNull('ancestor_id')
                                                ->where('value', '=', 'Rules')->select('value')->distinct()->get();

        $custom_options_data_options_with_rules_name = CustomOption::whereNotNull('ancestor_id')
                                                ->where('value', '=', 'Rules')->select('name')->distinct()->get();
        $html = view('backend.pages.job-custom-options-setup.insert_rules_section',
                compact('time', 'custom_options_data_options_with_rule', 'custom_options_data_options_with_rules_name'))->render();
        $response = [
            'status' => 1,
            'html' => $html
        ];
        return response()->json($response);
    }

    public function insertTermsGridSection() {
        $time = time();
        $custom_options_data_options_with_term = CustomOption::whereNull('ancestor_id')
                                                ->where('value', '=', 'Terms')->select('value')->distinct()->get();

        $custom_options_data_options_with_terms_name = CustomOption::whereNotNull('ancestor_id')
                                                ->where('value', '=', 'Terms')->select('name')->distinct()->get();
        $html = view('backend.pages.job-custom-options-setup.insert_terms_section',
                compact('time', 'custom_options_data_options_with_term', 'custom_options_data_options_with_terms_name'))->render();
        $response = [
            'status' => 1,
            'html' => $html
        ];
        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
       // Validate the incoming request data
        $validated = $request->validate([
            'years' => 'required|array',
            'parent_options' => 'required|array',
            'child_options' => 'required|array',
        ]);

        foreach ($request['years'] as $index => $year) {
            $newWorkflow = new JobCustomOptionsSetup();
            $newWorkflow->year = $year;
            $newWorkflow->ancestor_custom_option_code =$request['parent_options'][$index];
            $newWorkflow->custom_option_code = $request['child_options'][$index];
            $newWorkflow->custom_option_values = $request['child_option_values'][$index] ?? null;
            $newWorkflow->save(); 
        }

        return response()->json(['message' => 'Resource setup saved successfully.'], 200);
    }

    function generate_job_id(){
        // Generate a unique ID
        $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $custom_option_id = 'JCO' . $randomNumber;
        return  $custom_option_id;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $job_custom = JobCustomOptionsSetup::find($request->id);

        $data = [
            'job_custom' => $job_custom,
        ];

        return view('backend.pages.job-custom-options-setup.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
    
        // validation
        $validator = Validator::make($request->all(), [
            'child_option_values' => 'required|string',
		]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }


        // fetch existing records
        $foundCustomSetup = JobCustomOptionsSetup::find($request->id);

        $foundCustomSetup->year = $foundCustomSetup->year;
        $foundCustomSetup->ancestor_custom_option_code = $foundCustomSetup->ancestor_custom_option_code;
        $foundCustomSetup->custom_option_code = $foundCustomSetup->custom_option_code;
        $foundCustomSetup->custom_option_values = $request->input('child_option_values');
        $foundCustomSetup->save();

        // Store the IDs of workflows to keep
        // $workflowIdsToKeep = [];


        // foreach ($data['custom_option_value'] as $workflowId => $workflowName) {
        //     // finding the workflow
        //     $existingWorkflow = $existingWorkflows->firstWhere('id', $workflowId);

        //     if ($existingWorkflow) {
        //         $existingWorkflow->year = $data['year'];
        //         $existingWorkflow->ancestor_custom_option_code = $data['option'];
        //         $existingWorkflow->custom_option_code = $data['topic'];
        //         $existingWorkflow->custom_option_values = $workflowName;
        //         $existingWorkflow->save();
        //         $workflowIdsToKeep[] = $existingWorkflow->id;
        //     }
        // }
        $response = [
            'status' => 1,
            'msg' => 'Resource setup updated successfully.',
        ];
        return response()->json($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request){
        try {
            $job_custom = JobCustomOptionsSetup::find($request->id);
            if (!$job_custom) {
                $response = [
                    'status' => 0,
                    'msg' => 'No job custom option found.',
                ];
                return response()->json($response, 500);
            }
            $job_custom->delete();
            $response = [
                'status' => 1,
                'msg' => 'Resource setup deleted successfully.',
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
