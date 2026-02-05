<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Models\JobCustomOption;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\JobCustomOptionsSetup;

class JobCustomOptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $years_data = JobCustomOptionsSetup::select('year')->distinct()->orderBy('year')->get();

        if ($years_data->isNotEmpty()) {
            $years = $years_data->pluck('year')->toArray();
            $available_topic = JobCustomOptionsSetup::whereIn('year', $years)
                                            ->select('custom_option_code')
                                            ->distinct()
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Term-%')
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Rule-%')
                                            ->get();
            
            $available_terms = JobCustomOptionsSetup::whereIn('year', $years)
                                            ->select('custom_option_code')
                                            ->distinct()
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Topic-%')
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Rule-%')
                                            ->get();
                                            
            $available_rules = JobCustomOptionsSetup::whereIn('year', $years)
                                            ->select('custom_option_code')
                                            ->distinct()
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Topic-%')
                                            ->where(DB::raw('custom_option_code'), 'NOT LIKE', 'Term-%')
                                            ->get();
            $topics_with_values = [];
            $terms_with_values = [];
            $rules_with_values = [];

            // For each topic, fetch the associated custom_option_values
            foreach ($available_topic as $topic) {
                $custom_option_code = $topic->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', $custom_option_code)
                                                            ->whereIn('year', $years)
                                                            ->select('custom_option_values')
                                                            ->distinct()
                                                            ->get()
                                                            ->pluck('custom_option_values')
                                                            ->toArray();

                $topics_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            foreach ($available_terms as $topic) {
                $custom_option_code = $topic->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', $custom_option_code)
                                                            ->whereIn('year', $years)
                                                            ->select('custom_option_values')
                                                            ->distinct()
                                                            ->get()
                                                            ->pluck('custom_option_values')
                                                            ->toArray();

                $terms_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            foreach ($available_rules as $topic) {
                $custom_option_code = $topic->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', $custom_option_code)
                                                            ->whereIn('year', $years)
                                                            ->select('custom_option_values')
                                                            ->distinct()
                                                            ->get()
                                                            ->pluck('custom_option_values')
                                                            ->toArray();

                $rules_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            // dd($rules_with_values, $terms_with_values);
        }

        return view('backend.pages.job-lines.create-prev2', compact('years_data', 'available_topic', 'topics_with_values', 'terms_with_values', 'rules_with_values'));
    }

    // setup feature job lines 
    public function createCopy(Request $request)
    {
        // Get distinct years for the dropdown
        $years_data = JobCustomOptionsSetup::select('year')->distinct()->orderBy('year')->get();

        if ($request->ajax()) {
            $filtered_year = $request->input('year');
            $custom_option_code_topic = $request->input('custom_option_code_topic');
            $custom_option_code_terms = $request->input('custom_option_code_terms');
            $custom_option_code_rules = $request->input('custom_option_code_rules');

            // Initialize response arrays
            $available_topic = [];
            $available_terms = [];
            $available_rules = [];
            $topics_with_values = [];
            $terms_with_values = [];
            $rules_with_values = [];

            // If the request is to filter by year
            if ($filtered_year) {
                $available_topic = JobCustomOptionsSetup::where('year', $filtered_year)
                    ->select('custom_option_code')
                    ->distinct()
                    ->where('custom_option_code', 'NOT LIKE', 'Term-%')
                    ->where('custom_option_code', 'NOT LIKE', 'Rule-%')
                    ->get();

                $available_terms = JobCustomOptionsSetup::where('year', $filtered_year)
                    ->select('custom_option_code')
                    ->distinct()
                    ->where('custom_option_code', 'NOT LIKE', 'Topic-%')
                    ->where('custom_option_code', 'NOT LIKE', 'Rule-%')
                    ->get();

                $available_rules = JobCustomOptionsSetup::where('year', $filtered_year)
                    ->select('custom_option_code')
                    ->distinct()
                    ->where('custom_option_code', 'NOT LIKE', 'Topic-%')
                    ->where('custom_option_code', 'NOT LIKE', 'Term-%')
                    ->get();

                // filter setup
                if ($custom_option_code_topic) {
                    return $this->get_filtered_on_topic_setup($request, $filtered_year, $available_topic);
                }
                if ($custom_option_code_terms) {
                    return $this->get_filtered_on_terms_setup($request, $filtered_year, $available_terms);
                }
                if ($custom_option_code_rules) {
                    return $this->get_filtered_on_rules_setup($request, $filtered_year, $available_rules);
                }

                return response()->json([
                    'available_topic' => $available_topic,
                    'available_terms' => $available_terms,
                    'available_rules' => $available_rules,
                    'topics_with_values' => $topics_with_values,
                    'terms_with_values' => $terms_with_values,
                    'rules_with_values' => $rules_with_values,
                ]);
            }
        }

        return view('backend.pages.job-lines.create', compact('years_data'));
    }

    public function get_filtered_on_topic_setup(Request $request, $filtered_year, $available_topic)
    {
        $custom_option_code_topic = $request->input('custom_option_code_topic');
        $topics_with_values = [];

        // If the request is to filter by custom_option_code_topic
        if ($custom_option_code_topic && $filtered_year) {
            foreach ($available_topic as $topic) {
                $custom_option_code = $topic->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', 'LIKE', $custom_option_code_topic)
                    ->where('year', $filtered_year)
                    ->select('custom_option_values')
                    ->distinct()
                    ->get()
                    ->pluck('custom_option_values')
                    ->toArray();

                $topics_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            return response()->json([
                'topics_with_values' => $topics_with_values,
            ]);
        }
    }

    public function get_filtered_on_terms_setup(Request $request, $filtered_year, $available_terms)
    {
        $custom_option_code_terms = $request->input('custom_option_code_terms');
        $terms_with_values = [];

        // If the request is to filter by custom_option_code_topic
        if ($custom_option_code_terms && $filtered_year) {
            foreach ($available_terms as $terms) {
                $custom_option_code = $terms->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', 'LIKE', $custom_option_code_terms)
                    ->where('year', $filtered_year)
                    ->select('custom_option_values')
                    ->distinct()
                    ->get()
                    ->pluck('custom_option_values')
                    ->toArray();

                $terms_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            return response()->json([
                'terms_with_values' => $terms_with_values,
            ]);
        }
    }

    public function get_filtered_on_rules_setup(Request $request, $filtered_year, $available_rules)
    {
        $custom_option_code_rules = $request->input('custom_option_code_rules');
        $rules_with_values = [];

        // If the request is to filter by custom_option_code_topic
        if ($custom_option_code_rules && $filtered_year) {
            foreach ($available_rules as $rules) {
                $custom_option_code = $rules->custom_option_code;

                $custom_option_values = JobCustomOptionsSetup::where('custom_option_code', 'LIKE', $custom_option_code_rules)
                    ->where('year', $filtered_year)
                    ->select('custom_option_values')
                    ->distinct()
                    ->get()
                    ->pluck('custom_option_values')
                    ->toArray();

                $rules_with_values[] = [
                    'custom_option_code' => $custom_option_code,
                    'custom_option_values' => $custom_option_values,
                ];
            }

            return response()->json([
                'rules_with_values' => $rules_with_values,
            ]);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $custom_option_id = $this->generate_job_id(); // Generate a unique custom_option_id

        if (isset($data['custom_option_code']) && isset($data['custom_option_values'])) {
            foreach ($data['custom_option_code'] as $key => $customOptionCodes) {
                $customOptionValues = $data['custom_option_values'][$key];
                if (is_array($customOptionCodes) && is_array($customOptionValues)) {
                    foreach ($customOptionCodes as $customOptionCode) {
                        foreach ($customOptionValues as $customOptionValue) {
                            $newWorkflow = new JobCustomOption();

                            // assign values to model attributes
                            $newWorkflow->custom_option_id = $custom_option_id;
                            $newWorkflow->custom_option_code = $customOptionCode;
                            $newWorkflow->custom_option_values = $customOptionValue;

                            // save the model instance
                            $newWorkflow->save();
                        }
                    }
                }
            }
        }

        return back()->with('success', 'Saved successfully.');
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
    public function show($id)
    {
        //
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
