<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Models\CustomOption;
use Illuminate\Http\Request;
use App\Models\CallForNotice;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmails;
use Illuminate\Support\Facades\File;
use App\Models\JobCustomOptionsSetup;
use App\Models\JobReviewer;
use App\Models\Workflow;
use App\Models\WorkflowSetup;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CallForNoticeController extends Controller
{
    public function index()
    {
        $data = CallForNotice::all();
        $rectors = User::where('role', 4)->get();
        return view('backend.pages.call-for-notice.index', compact('data', 'rectors'));
    }

    public function getList()
    {

        $data = CallForNotice::whereNull('ancestor_id');

        return DataTables::of($data)
            ->editColumn('memo_no', function ($row) {
                return $row->memo_no ?? 'N/A';
            })
            ->editColumn('fiscal_year', function ($row) {
                return $row->fiscal_year ?? 'N/A';
            })
            ->editColumn('subject', function ($row) {
                return $row->subject ?? 'N/A';
            })
            ->editColumn('authorized_by', function ($row) {
                return $row->authorized_by ?? 'N/A';
            })

            ->addColumn('action', function ($row) {
                $btn = '';

                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.set.workflow',['id' => $row->id]).'" title="Setup Workflow" class="setStepsBtn btn btn-info me-1 btn-sm "><i class="fa-solid fa-timeline"></i></a>';
                }
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.assign.evaluators',['id' => $row->id, 'type' => 'Research Committee']).'" title="Assign Research Committee" class="assignEvaluatorBtn btn me-1 btn-info btn-sm "><i class="fa-solid fa-users-gear"></i></a>';
                }
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.assign.evaluators', ['id' => $row->id, 'type' => 'Evaluators']).'" title="Assign Evaluators" class="assignEvaluatorBtn btn btn-info btn-sm me-1 "><i class="fa-solid fa-user-check"></i></a>';
                }
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.change.criteria', ['id' => $row->id]).'" title="Criteria" class="changeCriteriaBtn btn btn-info me-1 btn-sm "><i class="fa-solid fa-circle-check"></i></a>';
                }

                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.edit', $row->id).'" class="btn btn-primary me-1 btn-sm "><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('user.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-danger btn-sm me-1 " data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="'.route('admin.call.for.notice.send.email.to.rector', ['id' => $row->id]).'" title="Send Email to Rector" class="SendEmailToRectorBtn btn btn-success btn-sm "><i class="fa-solid fa-envelope"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['prev_step', 'current_step', 'next_step', 'action'])->make(true);
    }


    public function getChildOptions(Request $request)
    {
        $custom_options = CustomOption::whereNull('ancestor_id')
            ->with(['children' => function ($query) use ($request) {
                $query->where('year', $request->year)
                    ->with(['resource' => function ($query2) use ($request) {
                        $query2->where('year', $request->year);
                    }]);
            }])->get();


        $parent_options = JobCustomOptionsSetup::select('ancestor_custom_option_code', 'year')
            ->where('year', $request->year)
            ->distinct()
            ->with(['ancestorCustomOption' => function ($query) use ($request) {
                $query->where('year', $request->year);
            }, 'ancestorCustomOption.children.children'])
            ->get();
        return view('backend.pages.call-for-notice.include.child-option-checkbox2', compact('parent_options', 'custom_options'));
    }



    public function create_old()
    {
        $available_years = CustomOption::select('year')->distinct()->get();
        $custom_options_data_options_type = CustomOption::whereNull('ancestor_id')->select('year')->distinct()->get();
        $custom_options_data_options_name = CustomOption::whereNull('ancestor_id')->get();
        $authorized_by = User::where('status', 1)->get();
        return view('backend.pages.call-for-notice.create', compact('available_years', 'custom_options_data_options_type', 'custom_options_data_options_name',  'authorized_by'));
    }

    public function create()
    {
        $path = resource_path('json/formFields.json');

        // Check if the file exists
        if (File::exists($path)) {
            // Get the contents of the file
            $json = File::get($path);

            // Decode the JSON data
            $formFields_array = json_decode($json, true);

            $formFields = [];

            foreach ($formFields_array as $row) {
                if ($row['field_type'] == 'Parent Options') {
                    // Fetch parent options from the CustomOption model
                    $parentOptions = CustomOption::where('type', 'default')->whereNull('ancestor_id')->get();

                    // Iterate through each parent option and generate the new array structure
                    foreach ($parentOptions as $option) {
                        $formFields[] = [
                            "field_type" => $option->name,
                            "type" => "select",
                            "placeholder" => "",
                            "model" => "CustomOption",
                            "required" => true,
                            "data_type" => "dynamicData",
                        ];
                    }
                } else {
                    // Add other fields to the new form fields array
                    $formFields[] = $row;
                }
            }

            $form_setup = CustomOption::where('type', 'form_setup')->first();

            $default_fields = json_decode($form_setup->value, true);

            // Pass the form fields to the view
            return view('backend.pages.call-for-notice.create-new', compact('formFields', 'default_fields'));
        } else {
            abort(404, 'Form fields file not found.');
        }
    }

    public function generateDynamicContent(Request $request)
    {
        $field_dropdown_value = $request->field_dropdown_value;
        $field_name = $request->field_name ?? '';
        $data_index = $request->data_index;
        $field_name = Helper::getFieldObject($field_name);
        if ($field_dropdown_value) {
            $path = resource_path('json/formFields.json');
            if (File::exists($path)) {
                $json = File::get($path);
                $formFields_array = json_decode($json, true);
                $formFields = [];

                // Iterate over the original form fields array
                foreach ($formFields_array as $row) {
                    if ($row['field_type'] == 'Parent Options') {
                        // Fetch parent options from the CustomOption model
                        $parentOptions = CustomOption::whereNull('ancestor_id')->get();

                        // Generate new form fields for each parent option
                        foreach ($parentOptions as $option) {
                            $formFields[] = [
                                "field_type" => $option->name,
                                "type" => "select",
                                "placeholder" => "",
                                "model" => "CustomOption",
                                "required" => true,
                                "data_type" => "dynamicData",
                            ];
                        }
                    } else {
                        // Add the existing form fields to the new formFields array
                        $formFields[] = $row;
                    }
                }
                // Find the field that matches the dropdown value
                $matchedField = collect($formFields)->firstWhere('field_type', $field_dropdown_value);

                if ($matchedField) {
                    $editable_data = null;
                    if($request->editable_id != null){
                        $editable_data = CallForNotice::findOrFail($request->editable_id);
                    }
                    switch ($matchedField['field_type']) {
                        case 'Title':
                            return view('backend.pages.call-for-notice.dynamic-components.title-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Text Field':
                            return view('backend.pages.call-for-notice.dynamic-components.text-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Date':
                            return view('backend.pages.call-for-notice.dynamic-components.date-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Date Time':
                            return view('backend.pages.call-for-notice.dynamic-components.date-time-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Parent Options':
                            $parent_options = CustomOption::where('type', 'default')->whereNull('ancestor_id')->get();
                            return view('backend.pages.call-for-notice.dynamic-components.parent-options', compact('parent_options', 'data_index', 'field_name', 'editable_data'));
                        case 'Authorized By':
                            $users = User::all();
                            return view('backend.pages.call-for-notice.dynamic-components.authorized-by-field', compact('users', 'matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'File':
                            return view('backend.pages.call-for-notice.dynamic-components.file-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Test Area':
                            return view('backend.pages.call-for-notice.dynamic-components.text-area-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Rich Text':
                            return view('backend.pages.call-for-notice.dynamic-components.rich-text-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        case 'Multiple Text':
                            return view('backend.pages.call-for-notice.dynamic-components.multiple-text-field', compact('matchedField', 'data_index', 'field_name', 'editable_data'));
                        default:
                            $parent_options = CustomOption::where('type', 'default')->whereNull('ancestor_id')->get();
                            $parent = CustomOption::where('name', $field_dropdown_value)->first();
                            return view('backend.pages.call-for-notice.dynamic-components.parent-options', compact('parent', 'parent_options', 'matchedField', 'data_index', 'field_name', 'editable_data'));
                    }
                } else {
                    $response = [
                        'status' => 401,
                        'response' => 'Field not found!',
                    ];
                    return response()->json($response, 200);
                }
            } else {
                $response = [
                    'status' => 401,
                    'response' => 'Field json not found!',
                ];
                return response()->json($response, 200);
            }
        } else {
            $response = [
                'status' => 401,
                'response' => 'Data missing',
            ];
            return response()->json($response, 200);
        }
    }

    public function getChildContent(Request $request)
    {
        $parent = CustomOption::find($request->options);
        if ($parent) {
            return view('backend.pages.call-for-notice.include.child-options', compact('parent'));
        } else {
            $response = [
                'status' => 401,
                'response' => 'Data missing',
            ];
            return response()->json($response, 200);
        }
    }

    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'memo_no' => 'required',
            'subject' => 'required',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Start the transaction to ensure all-or-nothing data saving
            DB::transaction(function () use ($request) {
                if ($request->form_type == 'fixed_data_form') {

                    $topics = [];
                    $rules = [];

                    // Process topics if they exist
                    if (!empty($request->topics)) {
                        foreach ($request->topics as $index => $option) {
                            // Handle cases where resources exist for topics
                            $topics[] = [
                                'id' => $option,
                                'resources' => $request->resources[$option] ?? [],  // Ensure resources are an array
                            ];
                        }
                    }

                    // Process rules if they exist
                    if (!empty($request->rules)) {
                        foreach ($request->rules as $index => $option) {
                            // Handle cases where resources exist for rules
                            $rules[] = [
                                'id' => $option,
                                'resources' => $request->resources[$option] ?? [],  // Ensure resources are an array
                            ];
                        }
                    }

                    // Find or create a new CallForNotice instance
                    $callForNotice = new CallForNotice();

                    // Handle authorized signature file upload
                    if ($request->hasFile('authorized_signature')) {
                        $authorizedSignature = $request->file('authorized_signature');
                        $authorizedSignatureName = time() . '_' . preg_replace('/\s+/', '_', $authorizedSignature->getClientOriginalName());
                        $authorizedSignature->move(public_path('uploads/signatures'), $authorizedSignatureName);
                        $callForNotice->authorized_signature = $authorizedSignatureName;
                    }
                    // Fill the CallForNotice instance with other form data
                    $callForNotice->memo_no = $request->memo_no;
                    $callForNotice->publish_date = $request->publish_date;
                    $callForNotice->start_date = $request->apply_date_start; // Fixed start date field name
                    $callForNotice->end_date = $request->apply_date_end;     // Fixed end date field name
                    $callForNotice->subject = $request->subject;
                    $callForNotice->heading = $request->heading ?? null;
                    $callForNotice->descriptions = $request->descriptions ?? null;
                    $callForNotice->fiscal_year = $request->fiscal_year;
                    $callForNotice->topics = json_encode($topics, JSON_UNESCAPED_UNICODE);
                    $callForNotice->rules = json_encode($rules, JSON_UNESCAPED_UNICODE);
                    $callForNotice->authorized_by = $request->authorized_by;
                    $callForNotice->cc_to = json_encode($request->cc_to ?? [], JSON_UNESCAPED_UNICODE); // Default to empty array if no cc_to data
                    if ($request->hasFile('pdf_file')) {
                        $pdf_file = $request->file('pdf_file');
                        $extension = strtolower($pdf_file->getClientOriginalExtension()); // Get the extension and convert to lowercase
                        if ($extension == 'pdf') {
                            $pdf_fileName = time() . '_' . preg_replace('/\s+/', '_', $pdf_file->getClientOriginalName());
                            $pdf_file->move(public_path('uploads/files'), $pdf_fileName);
                            $callForNotice->pdf_file = $pdf_fileName;
                        }
                    }
                    $callForNotice->created_by = auth()->user()->id;

                    // Save the CallForNotice instance
                    $callForNotice->save();
                }
                // else {
                //     $ancestorId = null;
                //     // Retrieve inputs
                //     $fieldTypes = $request->input('field_type_hidden');
                //     $keys = $request->input('key');
                //     $values = $request->input('value');
                //     $resources = $request->input('resources') ?? [];

                //     // Ensure the arrays are indexed correctly
                //     for ($index = 0; $index < count($fieldTypes); $index++) {
                //         $fieldType = $fieldTypes[$index] ?? null;

                //         // Check if $keys[$index] exists and is valid
                //         $key = $keys[$index] ?? null;
                //         $valuesArray = $values[$index] ?? [];

                //         if (is_null($key) || !is_array($valuesArray)) {
                //             throw new \Exception("Invalid key or value at index $index");
                //         }

                //         $structuredValues = [];

                //         // Process each value
                //         foreach ($valuesArray as $valueIndex => $value) {
                //             $entry = [];
                //             $file = $request->file("value")[$index][$valueIndex] ?? null;

                //             if ($file) {
                //                 // Handle file upload, store file and save its path
                //                 $fileName = time() . '_' . $file->getClientOriginalName();
                //                 $file->move(public_path('uploads/files'), $fileName);
                //                 $entry['value'] = $fileName;
                //                 $entry['type'] = 'file';
                //             } else {
                //                 // Handle as text or other data if not a file
                //                 $entry['value'] = $value;
                //                 $entry['type'] = 'text';
                //             }

                //             // Handle resources if available
                //             if (!empty($resources) && isset($resources[$index][$valueIndex])) {
                //                 $entry['resources'] = $resources[$index][$valueIndex];
                //             }

                //             // Add the entry to the structured values array
                //             $structuredValues[] = $entry;
                //         }

                //         // Create an associative array where the key is the field name and the value is the structured array
                //         $valueToStore = [
                //             $key => $structuredValues
                //         ];

                //         // Store the data in the database
                //         $callForNotice = new CallForNotice();
                //         $callForNotice->memo_no = $request->input('memo_no');
                //         $callForNotice->subject = $request->input('subject');
                //         $callForNotice->field_type = $fieldType;
                //         $callForNotice->key = $key;
                //         $callForNotice->value = json_encode($valueToStore, JSON_UNESCAPED_UNICODE);
                //         $callForNotice->ancestor_id = $ancestorId;
                //         $callForNotice->publish_date = $request->input('publish_date');
                //         $callForNotice->start_date = $request->input('apply_date_start');
                //         $callForNotice->end_date = $request->input('apply_date_end');
                //         $callForNotice->save();

                //         // Set ancestor_id for the next entries
                //         if ($ancestorId === null) {
                //             $ancestorId = $callForNotice->id;
                //         }
                //     }
                // }
            });


            // Redirect back with a success message
            return redirect()->back()->with('success', 'Data saved successfully.');
        } catch (\Exception $e) {
            Log::error('Error saving data: ' . $e->getMessage());
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred while saving the data.' . $e->getMessage());
        }
    }



    public function edit(Request $request)
    {
        $call_for_notice = CallForNotice::where('id', $request->id)->firstOrFail();

        $path = resource_path('json/formFields.json');

        // Check if the file exists
        if (File::exists($path)) {
            // Get the contents of the file
            $json = File::get($path);

            // Decode the JSON data
            $formFields_array = json_decode($json, true);

            $formFields = [];

            foreach ($formFields_array as $row) {
                if ($row['field_type'] == 'Parent Options') {
                    // Fetch parent options from the CustomOption model
                    $parentOptions = CustomOption::where('type', 'default')->whereNull('ancestor_id')->get();

                    // Iterate through each parent option and generate the new array structure
                    foreach ($parentOptions as $option) {
                        $formFields[] = [
                            "field_type" => $option->name,
                            "type" => "select",
                            "placeholder" => "",
                            "model" => "CustomOption",
                            "required" => true,
                            "data_type" => "dynamicData",
                        ];
                    }
                } else {
                    // Add other fields to the new form fields array
                    $formFields[] = $row;
                }
            }

            $form_setup = CustomOption::where('type', 'form_setup')->first();

            $default_fields = json_decode($form_setup->value, true);

            return view('backend.pages.call-for-notice.edit', compact('call_for_notice', 'formFields', 'default_fields'));
        }
    }

    public function update(Request $request, $id)
    {
        // validate the request
        $validator = Validator::make($request->all(), [
            'fiscal_year' => 'required',
            'memo_no' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // find the existing CallForNotice record
            $callForNotice = CallForNotice::findOrFail($id);

            if ($request->form_type == 'fixed_data_form') {

                $topics = [];
                $rules = [];

                // Process topics if they exist
                if (!empty($request->topics)) {
                    foreach ($request->topics as $index => $option) {
                        // Handle cases where resources exist for topics
                        $topics[] = [
                            'id' => $option,
                            'resources' => $request->resources[$option] ?? [],  // Ensure resources are an array
                        ];
                    }
                }

                // Process rules if they exist
                if (!empty($request->rules)) {
                    foreach ($request->rules as $index => $option) {
                        // Handle cases where resources exist for rules
                        $rules[] = [
                            'id' => $option,
                            'resources' => $request->resources[$option] ?? [],  // Ensure resources are an array
                        ];
                    }
                }

                // Handle file upload if a new file is provided
                if ($request->hasFile('authorized_signature')) {
                    // Delete the old file if it exists
                    if (File::exists(public_path('uploads/signatures/' . $callForNotice->authorized_signature))) {
                        File::delete(public_path('uploads/signatures/' . $callForNotice->authorized_signature));
                    }

                    $authorizedSignature = $request->file('authorized_signature');
                    $authorizedSignatureName = time() . '_' . $authorizedSignature->getClientOriginalName();
                    $authorizedSignature->move(public_path('uploads/signatures'), $authorizedSignatureName);
                    $callForNotice->authorized_signature = $authorizedSignatureName;
                }

                // Update the CallForNotice record
                $callForNotice->memo_no = $request->memo_no;
                $callForNotice->publish_date = $request->publish_date;
                $callForNotice->start_date = $request->apply_date_start; // Fixed start date field name
                $callForNotice->end_date = $request->apply_date_end;
                $callForNotice->subject = $request->subject;
                $callForNotice->heading = $request->heading ?? null;
                $callForNotice->descriptions = $request->descriptions ?? null;
                $callForNotice->fiscal_year = $request->fiscal_year;
                $callForNotice->topics = json_encode($topics);
                $callForNotice->rules = json_encode($rules);
                $callForNotice->authorized_by = $request->authorized_by;
                $ccToArray = array_filter($request->cc_to, function($value) {
                    return !empty($value);  // This will remove any empty values from the array
                });
                $callForNotice->cc_to = json_encode($ccToArray);
                $callForNotice->created_by = auth()->user()->id;
                $callForNotice->save();

                DB::commit(); // Commit the transaction

                return redirect()->back()->with('success', 'Call for Notice updated successfully.');
            }
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return redirect()->back()->with('error', 'Failed to update Call for Notice. Please try again.');
        }
    }


    public function destroy(Request $request)
    {

        try {
            $call_for_notice = CallForNotice::findOrFail($request->id);
            if (!$call_for_notice) {
                $response = [
                    'status' => 0,
                    'msg' => 'No custom option found.',
                ];
                return response()->json($response, 500);
            }

            $call_for_notice->delete();
            $response = [
                'status' => 1,
                'msg' => 'Call for Notice deleted successfully.',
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

    public function getAssignEvaluators($id, $type){
        $call_for_notice = CallForNotice::findOrFail($id);
        $evaluators = JobReviewer::where('type', $type)->where('job_id', $call_for_notice->id)->get();
        return view('backend.pages.call-for-notice.assign-valuators-form', compact('call_for_notice', 'evaluators', 'type'));
    }

    public function assignEvaluatorsUpdate(Request $request, $id){
        $data = $request->all();
        $call_for_notice = CallForNotice::findOrFail($id);
        JobReviewer::where('type', $request->type)->where('job_id', $call_for_notice->id)->delete();

        for ($i=0; $i < count($request->name); $i++) {
            if(!empty($request->name[$i])){
                $evaluator = new JobReviewer();
                $evaluator->type = $request->type;
                $evaluator->job_id = $call_for_notice->id;
                $evaluator->name = $request->name[$i];
                $evaluator->email = $request->email[$i];
                $evaluator->phone = $request->phone[$i];
                $evaluator->designation = $request->designation[$i];
                if ($data['is_admin'] == $i) {
                    $evaluator->is_admin = 1;
                } else {
                    $evaluator->is_admin = 0;
                }
                $evaluator->save();
            }
        }
        return redirect()->back()->with('success', $request->type.' assigned successfully.');
    }

    public function setWorkflow($id){
        $call_for_notice = CallForNotice::findOrFail($id);
        $flows = Workflow::where('job_id', $call_for_notice->id)->where('type', 'Application')->orderBy('order', 'asc')->get();
        $reportFlows = Workflow::where('job_id', $call_for_notice->id)->where('type', 'Report')->orderBy('order', 'asc')->get();
        $workflows = WorkflowSetup::orderBy('order_number', 'asc')->get();
        return view('backend.pages.call-for-notice.set-workflow', compact('call_for_notice', 'flows', 'workflows', 'reportFlows'));
    }

    public function setWorkflowStore(Request $request, $id){
        $call_for_notice = CallForNotice::findOrFail($id);
        Workflow::where('job_id', $call_for_notice->id)->delete();

        for ($i=0; $i < count($request->flow); $i++) {
            if(!empty($request->flow[$i])){
                $flow_setup = WorkflowSetup::find($request->flow[$i]);
                $flow = new Workflow();
                $flow->type = 'Application';
                $flow->flow_id = $flow_setup->id;
                $flow->name = $flow_setup->name;
                $flow->description = $flow_setup->description;
                $flow->order = $i + 1;
                $flow->color = $flow_setup->color;
                $flow->job_id = $call_for_notice->id;
                $flow->save();
            }
        }

        for ($j=0; $j < count($request->report_flow); $j++) {
            if(!empty($request->report_flow[$j])){
                $report_flow_setup = WorkflowSetup::find($request->report_flow[$j]);
                $report_flow = new Workflow();
                $report_flow->type = 'Report';
                $report_flow->flow_id = $report_flow_setup->id;
                $report_flow->name = $report_flow_setup->name;
                $report_flow->description = $report_flow_setup->description;
                $report_flow->order = $j + 1;
                $report_flow->color = $report_flow_setup->color;
                $report_flow->job_id = $call_for_notice->id;
                $report_flow->save();
            }
        }
        return redirect()->back()->with('success', 'Flow set successfully.');
    }

    public function sendEmailToRector(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'rector' => 'required|exists:user,id',
            'note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $rector = User::findOrFail($request->rector);
            $notice = CallForNotice::findOrFail($id);

            if ($rector->email) {
                $participant_email = $rector->email;
                $subject = 'Proposal approval needed';
                $data['participant'] = $participant_email;
                $data['participant_user'] = $rector;
                $data['applications'] = $notice->applications;
                $data['note'] = $request->note ?? '';
                $data['message'] = 'Please find below the list of applications submitted for the notice titled <strong>'.$notice->subject.'</strong>';
                $data['form_link'] = route('front.proposal.rector.approval', ['id' => Crypt::encrypt($notice->id), 'rector' => Crypt::encrypt($rector->id)]);

                SendEmails::dispatch($notice, $subject, $data, $participant_email, 'rector-approval');
            }
            // Commit the transaction
            DB::commit();

            return response()->json(['message' => 'Email send successfully!']);
        }catch (\Exception $e) {
            // Rollback the transaction on failure
            DB::rollback();

            return response()->json([
                'type' => 'error',
                'message' => 'Fail to proceed! ' . $e->getMessage(),
            ], 500);
        }
    }

    public function changeCriteriaModal($id){
        $notice = CallForNotice::findOrFail($id);
        $criterias = json_decode($notice->criterias);
        return view('backend.pages.call-for-notice.set-criteria', compact('notice', 'criterias'));
    }

    public function updateCriteria(Request $request, $id){
        $notice = CallForNotice::findOrFail($id);
        $criterias = [];
        foreach ($request->criteria as $key => $value) {
            if(!empty($value)){
                array_push($criterias, trim(strtolower(str_replace(' ', '_', $value))));
            }
        }
        $notice->criterias = json_encode($criterias);
        $notice->save();
        return redirect()->back()->with('success', 'Criteria set successfully.');
    }
}
