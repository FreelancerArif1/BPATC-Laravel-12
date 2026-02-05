@extends('backend.include.app')
@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6">
                <div class="card shadow border-0 rounded-lg mt-4">
                    <div class="card-header">
                        <h4 class="text-center my-2">{{ trans('language.label_change_password') }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.change.password') }}" class="p-3" method="post">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    {{ trans('language.label_current_password') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    {{ trans('language.label_new_password') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    {{ trans('language.label_new_password_again') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                {{ trans('language.btn_update_password') }}
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
