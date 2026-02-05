@extends('auth.include.app')
@section('title', 'Change Password')
@section('content')
    <style>
        .login_from {
            background: #3480251a;
            margin: 60px;
            border-radius: 10px;
            min-height: 60vh;
        }

        .top-70 {
            top: 70%
        }

        label,
        a,
        small,
        .fa-regular {
            color: #333 !important;
        }
    </style>
    <h5 class="text-center w-100 mb-3">Change Password</h5>
    @if ($errors->any())
        <div class="alert alert-danger w-100">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (Session::has('message'))
        <div class="alert alert-success alert-dismissible w-100">
            <p class="mb-0">{{ Session::get('message') }}</p>
        </div>
    @endif
    <form class="w-100" action="{{ url('change-password') }}" method="post">
        @csrf

        <!-- Hidden Email -->
        <input type="hidden" name="email" value="{{ $email ?? '' }}">

        <!-- OTP -->
        <div class="mb-3">
            <label for="otp" class="form-label">
                {{ trans('language.label_otp') }} <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="otp" name="otp" placeholder="234897" required>
        </div>

        <!-- New Password -->
        <div class="mb-3 position-relative">
            <label for="password" class="form-label">
                {{ trans('language.label_new_password') }} <span class="text-danger">*</span>
            </label>
            <input type="password" class="form-control" id="password" name="password"
                placeholder="{{ trans('language.label_new_password') }}" required>

            <div class="position-absolute top-70 end-0 translate-middle-y me-2">
                <button type="button" class="btn btn-link p-0 eye-icon-btn" data-target="#password">
                    <i class="fa-regular fa-eye-slash"></i>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 position-relative">
            <label for="password_confirmation" class="form-label">
                {{ trans('language.label_confirm_password') }} <span class="text-danger">*</span>
            </label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                placeholder="{{ trans('language.label_confirm_password') }}" required>

            <div class="position-absolute top-70 end-0 translate-middle-y me-2">
                <button type="button" class="btn btn-link p-0 eye-icon-btn" data-target="#password_confirmation">
                    <i class="fa-regular fa-eye-slash"></i>
                </button>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary w-100">
            {{ trans('language.btn_change_password') }}
        </button>
    </form>

    {{-- 
    <div class="my-3 text-center">
        <p class="mb-0">Don’t have an account? <a href="{{ route('register') }}" class="text-primary">Register</a></p>
    </div> --}}

@endsection
