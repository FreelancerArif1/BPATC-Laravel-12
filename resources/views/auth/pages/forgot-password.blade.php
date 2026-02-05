@extends('auth.include.app')
@section('title', 'Reset Password')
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
    <h5 class="text-center w-100 mb-3">Reset password</h5>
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
    <form class="w-100" action="{{ url('reset-otp-send') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="inputEmail" class="form-label">
                {{ trans('language.label_email') }} <span class="text-danger">*</span>
            </label>
            <input type="email" class="form-control" id="inputEmail" name="email" placeholder="name@example.com"
                required>
        </div>

        <div class="mb-0">
            <button type="submit" class="btn btn-primary w-100">
                {{ trans('language.btn_send_otp') }}
            </button>
        </div>
    </form>


    {{-- <div class="my-3 text-center">
        <p class="mb-0">Don’t have an account? <a href="{{ route('register') }}" class="text-primary">Register</a></p>
    </div> --}}

@endsection
