@extends('backend.include.app')

@section('title', $company->name . ' | Company Details')

@section('css')
    <style>
        .detail-label {
            font-weight: 600;
            color: #495057;
            width: 150px;
        }

        .detail-value {
            color: #212529;
        }

        .card-header {
            background-color: #f8f9fa;
            font-size: 1.1rem;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4">
        <!-- Page Header -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 p-3">
                        Company Details
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            View complete information about this company.
                        </small>
                    </h4>
                    <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Company Details Card -->
        <div class="card">
            <div class="card-header">
                {{ $company->name }}
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <table class="table table-borderless">
                            <tr>
                                <td class="detail-label">Company Name</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value"><strong>{{ $company->name }}</strong></td>
                            </tr>
                            <tr>
                                <td class="detail-label">Email</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    @if ($company->email)
                                        <a href="mailto:{{ $company->email }}">{{ $company->email }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Phone</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    @if ($company->phone)
                                        <a href="tel:{{ $company->phone }}">{{ $company->phone }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Website</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    @if ($company->website_url)
                                        <a href="{{ $company->website_url }}" target="_blank" rel="noopener noreferrer">
                                            {{ $company->website_url }}
                                            <i class="fa fa-external-link-alt ms-1"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Address</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    {{ $company->address ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Description</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    @if ($company->description)
                                        {!! nl2br(e($company->description)) !!}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Created On</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    {{ $company->created_at->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="detail-label">Last Updated</td>
                                <td class="detail-value">:</td>
                                <td class="detail-value">
                                    {{ $company->updated_at->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <!-- Company Logo Display -->
                        <div class="text-center mt-4 mt-lg-0">
                            @if ($company->logo)
                                <img src="{{ asset($company->logo) }}" alt="{{ $company->name }} Logo"
                                    class="rounded-circle shadow-lg mt-2"
                                    style="width: 200px; height: 200px; object-fit: cover; border: 8px solid #fff;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg"
                                    style="width: 200px; height: 200px; border: 8px solid #fff;">
                                    <i class="fa fa-building text-muted fa-5x"></i>
                                </div>
                                <p class="mt-3 text-muted small">No Logo Uploaded</p>
                            @endif
                        </div>

                        <div class="mt-4">
                            <a href="javascript:void(0)" class="btn btn-warning edit_btn me-2"
                                data-id="{{ $company->id }}" data-name="{{ $company->name }}"
                                data-phone="{{ $company->phone }}" data-email="{{ $company->email }}"
                                data-website_url="{{ $company->website_url }}" data-address="{{ $company->address }}"
                                data-description="{{ $company->description ?? '' }}">
                                <i class="fa fa-edit"></i> Edit Company
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <small class="text-muted">
                    Company ID: {{ $company->id }}
                </small>
            </div>
        </div>
    </div>

    @include('backend.pages.companies.modal')
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // Reuse the same edit logic as in index page
            $('.edit_btn').on('click', function() {
                let data = $(this).data();

                let updateUrl = "{{ url('companies') }}/" + data.id;
                // If you have a prefix, change to:
                // let updateUrl = "{{ url('vendor-organization/companies') }}/" + data.id;

                $('#editForm').attr('action', updateUrl);

                $('#edit_name').val(data.name);
                $('#edit_phone').val(data.phone);
                $('#edit_email').val(data.email);
                $('#edit_website_url').val(data.website_url || '');
                $('#edit_address').val(data.address || '');
                $('#edit_description').val(data.description || '');

                $('#editModal').modal('show');
            });
        });
    </script>
@endsection
