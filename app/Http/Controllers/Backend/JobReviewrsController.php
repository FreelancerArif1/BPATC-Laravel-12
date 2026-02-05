<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobReviewer;
use App\Models\User;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class JobReviewrsController extends Controller
{
    public function index(){
        $jobs = Job::all();
        $reviewers = User::all();
        $data = [
            'jobs' => $jobs,
            'reviewers' => $reviewers,
        ];
        return view('backend.pages.job-reviewer.index', $data);
    }

    public function getList(Request $request){

        $data = JobReviewer::all();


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
        ->editColumn('file', function ($row) {
            return '<a href="/'.$row->file.'" target="_blank" class="badge bg-success-200 text-success-700 rounded-pill w-80"><i class="fa-solid fa-file-pdf"></i></a>';
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            if (Helper::hasRight('job_reviewer.edit')) {
                $btn = $btn . '<a href="" data-id="'.$row->id.'" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
            }
            if (Helper::hasRight('job_reviewer.delete')) {
                $btn = $btn . '<a class="delete_btn btn btn-sm text-gray-900" data-id="'.$row->id.'" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['banner','status','action', 'file'])->make(true);
    }

    public function store(Request $request){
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
            $participant = new JobReviewer();

            $participant->job_id = $request->job_id;
            $participant->participant_id = $request->participant_id;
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

    public function edit(Request $request){
        $job = JobReviewer::find($request->id);

        $data = [
            'job' => $job,
        ];

        return view('backend.pages.job-reviewer.edit', $data);
    }

    public function update(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required|unique:user,phone,NULL,id,deleted_at,NULL',
            'gender' => 'required',
            'address' => 'required',
            'banner' => 'required|image|mimes:jpg,png|max:20480'
		], [
            'phone.unique' => 'This phone number has already been taken.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();
            $job = JobReviewer::find($request->id);

            $job->name = $request->name;
            $job->email = $request->email;
            $job->phone = $request->phone;
            $job->gender = $request->gender;
            $job->region = $request->region;
            $job->country = $request->country;
            $job->state = $request->state;
            $job->city = $request->city;
            $job->address = $request->address;
            $job->status  = ($request->status) ? 1 : 0;

            $job->save();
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

    public function delete(Request $request){
        try {
            $job = JobReviewer::find($request->id);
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
