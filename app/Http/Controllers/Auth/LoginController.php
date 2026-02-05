<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:user',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->user_name = Helper::generateUsername($request->name);
        $user->email = $request->email;
        $user->role = 2;
        $user->password = Hash::make($request->password);
        $user->status = 0;
        if ($user->save()) {
            $subject = 'Register confirmation';
            $data['user'] = $user;
            $data['message'] = 'Thank you for registering on ' . Helper::getSettings('application_name') . '! We\'re excited to have you as part of our community.';
            if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                Helper::sendEmail($user->email, $subject, $data, 'registration-confirmation');
            }
            return redirect()->back()->with('message', 'Your registration successfully complete!');
        } else {
            return redirect()->back()->withErrors(['error' => 'Something went wrong.']);
        }
    }

    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $user = User::where('email', $request->email)->first();

        // if ($user && $user->status == 1) {
        if (Auth::attempt($credentials)) {
            $authUser = Auth()->user()->role;
            if ($authUser == 3) {
                return redirect()->route('/');
            } else {
                return redirect()->route('admin.index');
            }
        } else {
            return redirect()->back()->withErrors(['error' => 'Invalid credentials.']);
        }
        // }else{
        //     return redirect()->back()->withErrors(['error' => 'Your account is not active yet!.']);
        // }

    }

    public function logout(Request $request)
    {
        if (Session::get('session_id') != null || Session::forget('user_id') != null) {
            $carts = Helper::getCart();
            if ($carts) {
                Cart::where(function ($query) {
                    $query->where('session_id', Session::get('session_id'))
                        ->orwhere('user_id', Session::get('user_id'));
                })->delete();

                Session::forget('user_id');
                Session::forget('session_id');
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }

    public function adminProfile()
    {
        $user = Auth::user();
        return view('backend.auth.profile', compact('user'));
    }

    public function adminProfileUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_image' => 'nullable|image:png,jpg,jpeg,gif,webp,',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->address = $request->address;
        $user->gender = $request->gender;
        $user->date_of_birth = $request->date_of_birth;
        $user->designation = $request->designation;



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
            return redirect()->back()->with('success', 'Your profile has been updated.');
        } else {
            return redirect()->back()->withErrors(['error' => 'Something went wrong.']);
        }
    }

    public function adminProfileSetting()
    {
        $user = Auth::user();
        return view('backend.auth.setting', compact('user'));
    }

    public function adminChangePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::find(Auth::user()->id);
        if (Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->password);
            if ($user->save()) {
                return redirect()->back()->with('success', 'Password has been changed.');
            } else {
                return redirect()->back()->withErrors(['error' => 'Something went wrong.']);
            }
        } else {
            return redirect()->back()->withErrors(['error' => 'Current password not match.']);
        }
    }


    public function externalLogin(Request $request)
    {
        // Validate the external request using the custom method
        if (!$this->verifyExternalRequest($request)) {
            return redirect('login')->withErrors(['error' => 'Invalid token or employee code.']);
        }

        $employee_code = $request->query('empcode');

        // Call the external API to fetch participant data
        $participant_response = Http::withToken('HDat@lAdm!n!@#')->get('http://erp.abpc.com/api/user_info', [
            'user_type' => 'employee',
            'user_unique_id' => $employee_code,
        ]);

        if (!$participant_response->successful()) {
            return redirect('login')->withErrors(['error' => 'Invalid credentials or external request failed.']);
        }

        $participant_data = $participant_response->json();

        // Extract data from participant response
        $email = data_get($participant_data, 'email');
        $name = trim(data_get($participant_data, 'name', ''));
        $password = data_get($participant_data, 'password', 'password');
        $phone = '+880' . preg_replace('/\D/', '', data_get($participant_data, 'phone', ''));
        $gender = strtolower(data_get($participant_data, 'gender', ''));

        // Check if the user already exists
        $user = User::where('email', $email)->first();

        try {
            DB::beginTransaction();

            if ($user) {
                // Log in the existing user
                Auth::login($user);
                DB::commit();
                return redirect()->intended('/');
            }

            // Create a new user
            $user = new User();
            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make($password);
            $user->phone = $phone;
            $user->gender = $gender;
            $user->status = 0;

            if ($user->save()) {
                Auth::login($user);
                DB::commit();
                return redirect()->intended('/');
            }

            DB::rollBack();
            return redirect('login')->withErrors(['error' => 'User creation failed.']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect('login')->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }




    private function verifyExternalRequest(Request $request)
    {
        $token = $request->query('token');
        $employee_code = $request->query('empcode');


        if (!$token || !$employee_code) {
            return false; // Invalid if either parameter is missing
        }

        // Generate the hash using the Laravel Hash facade
        // Note: Laravel's Hash::make generates a unique hash each time, so it can't be directly compared.
        // Instead, the original hash should be stored and verified with Hash::check.
        $expectedHash = Hash::make("@#bpatcherp#@"); // This is how the hash is generated
        // Check if the provided token matches the generated hash
        if (Hash::check('@#bpatcherp#@', $token)) {
            return true;
        }

        return false;
    }
}
