<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\Department;
use App\Models\Region;
use App\Models\Role;
use App\Models\State;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        $depertments = Department::all();
        $roles = Role::all();
        $data = [
            'roles' => $roles,
            'companies' => $companies,
            'depertments' => $depertments
        ];
        return view('backend.pages.user.index', $data);
    }

    public function getList(Request $request)
    {
        $search = $request->input_search;
        $data = User::query()
            ->orderByDesc('created_at')
            ->when($search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });

        if ($request->role) {
            $data->where(function ($query) use ($request) {
                $query->where('role', $request->role);
            });
        }


        return Datatables::of($data)

            ->editColumn('profile_image', function ($row) {
                return ($row->profile_image) ? '<img class="profile-img" src="' . asset('uploads/user-images/' . $row->profile_image) . '" alt="profile image">' : '<img class="profile-img" src="' . asset('assets/img/no-img.jpg') . '" alt="profile image">';
            })

            ->editColumn('name', function ($row) {
                return '<a href="' . route('admin.user.details', ['id' => $row->id]) . '">' . $row->name . '</a>';
            })

            ->editColumn('role', function ($row) {
                return optional($row->roles)->name;
            })

            ->editColumn('status', function ($row) {
                if ($row->status == 1) {
                    return '<span class="badge bg-success-200 text-success-700 rounded-pill w-80">Active</span>';
                } else {
                    return '<span class="badge bg-gray-200 text-gray-600 rounded-pill w-80">Inactive</span>';
                }
            })

            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<button type="button" href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm btn-primary edit-btn"><i class="ph ph-note-pencil"></i></button>';
                }
                // if (Helper::hasRight('user.edit')) {
                //     $btn = $btn . '<a class="change_password btn btn-sm text-gray-900 mx-1 " data-id="'.$row->id.'" href="" title="Change Password"><i class="fa-solid fa-key"></i></a>';
                // }
                if (Helper::hasRight('user.delete')) {
                    $btn = $btn . '<button type="button" class="delete_btn btn btn-sm btn-primary edit-btn delete-btn" data-id="' . $row->id . '" href=""><i class="ph ph-trash"></i></button>';
                }
                return $btn;
            })
            ->rawColumns(['profile_image', 'name', 'role', 'status', 'action'])->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:50',
            'phone' => [
                'required',
                'unique:users,phone,NULL,id,deleted_at,NULL',
                'regex:/^(?:\+?88)?01[3-9]\d{8}$/', // Bangladesh phone number
            ],
            'company_id' => 'required|exists:companies,id',

            'gender' => 'required|string|in:male,female,other',
        ], [
            'phone.unique' => 'This phone number has already been taken.',
            'phone.regex' => 'Please enter a valid phone number. eg: +880-**********',
        ]);


        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->gender = $request->gender;
        $user->address = $request->address;
        $user->designation = $request->designation;
        $user->user_name = $request->user_name;

        $user->password = Hash::make($request->password);
        $user->visible_password = $request->password;

        $user->status = ($request->status) ? 1 : 0;
        $user->role = $request->role;
        $user->company_id = $request->company_id;
        $user->department_id = $request->department_id;

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = time() . uniqid() . $image->getClientOriginalName();
            $image->move(public_path('uploads/user-images'), $filename);
            $user->profile_image = 'uploads/user-images/' . $filename;
        }
        if ($user->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'User created successfully.',
            ]);
        }
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::all();

        $data = [
            'user' => $user,
            'roles' => $roles,
            'companies' => Company::all(),
            'depertments' => Department::all(),
        ];

        return view('backend.pages.user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:50',
            'phone' => [
                'required',
                'regex:/^(?:\+?88)?01[3-9]\d{8}$/', // Bangladesh phone number
            ],
            'gender' => 'required|string|in:male,female,other',
            'company_id' => 'required|exists:companies,id',

        ], [

            'phone.regex' => 'Please enter a valid phone number. eg: +880-**********',
        ]);


        $user = User::find($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->gender = $request->gender;
        $user->address = $request->address;
        $user->date_of_birth = $request->date_of_birth;
        $user->designation = $request->designation;
        $user->user_name = $request->user_name;

        $user->password = Hash::make($request->password);
        $user->visible_password = $request->password;

        $user->status = ($request->status) ? 1 : 0;
        $user->role = $request->role;
        $user->company_id = $request->company_id;
        $user->department_id = $request->department_id;

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image != Null && file_exists(public_path($user->profile_image))) {
                unlink(public_path($user->profile_image));
            }
            $image = $request->file('profile_image');
            $filename = time() . uniqid() . $image->getClientOriginalName();
            $image->move(public_path('uploads/user-images'), $filename);
            $user->profile_image = 'uploads/user-images/' . $filename;
        }

        if ($user->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'User updated successfully.',
            ]);
        } else {
            return response()->json([
                'type' => 'success',
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            if ($user->profile_image != Null && file_exists(public_path($user->profile_image))) {
                unlink(public_path($user->profile_image));
            }
            $user->delete();
            return json_encode(['success' => 'User deleted successfully.']);
        } else {
            return json_encode(['error' => 'User not found.']);
        }
    }

    public function changePassword(Request $request)
    {
        $validator = $request->validate([
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required'
        ]);

        $user = User::find($request->user_id);
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            return response()->json([
                'type' => 'success',
                'message' => 'User password changed successfully.',
            ]);
        } else {
            return response()->json([
                'type' => 'error',
                'message' => 'User not found.',
            ]);
        }
    }

    public function userDetails($id)
    {
        $user = User::find($id);
        $regions = Region::all();
        $data = [
            'user' => $user,
            'regions' => $regions
        ];
        return view('backend.pages.user.user_details', $data);
    }
}
