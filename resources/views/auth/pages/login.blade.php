@extends('auth.include.app')
@section('title', 'Login')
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
    <h5 class="text-center w-100 mb-3">Login to {{ $Helper->getSettings('application_name') ?? 'BPATC' }}
    </h5>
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
    <form class="w-100" method="post" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">
                {{ trans('language.label_email') }} <span class="text-danger">*</span>
            </label>
            <input type="email" class="form-control" id="email" name="email"
                placeholder="{{ trans('language.label_email') }}" required>
        </div>

        <div class="mb-3 position-relative">
            <label for="password" class="form-label">
                {{ trans('language.label_password') }} <span class="text-danger">*</span>
            </label>
            <input type="password" class="form-control" id="password" name="password"
                placeholder="{{ trans('language.label_password') }}" required>

            <div class="position-absolute top-70 end-0 translate-middle-y me-2">
                <button type="button" class="btn btn-link p-0 eye-icon-btn">
                    <i class="fa-regular fa-eye-slash"></i>
                </button>
            </div>
        </div>

        <div class="mb-3 text-start">
            <a class="small" href="{{ url('reset-password') }}">
                {{ trans('language.label_forgot_password') }}?
            </a>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            {{ trans('language.login') }}
        </button>
    </form>

@endsection
