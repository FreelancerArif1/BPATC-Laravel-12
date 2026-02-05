@extends('backend.include.app')

@section('title', $department->name . ' | Department Details')

@section('css')
    <style>
        .detail-label {
            font-weight: 600;
            color: #495057;
            width: 180px;
        }

        .detail-value {
            color: #212529;
        }

        .card-header {
            background-color: #f8f9fa;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .badge-company {
            font-size: 0.95rem;
            padding: 8px 16px;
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
                        Department Details
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            View complete information about this department.
                        </small>
                    </h4>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Department Details Card -->
        <div class="card">
            <div class="card-header">
                {{ $department->name }}
                <span class="badge bg-primary badge-company float-end">
                    {{ $department->company->name ?? 'No Company Assigned' }}
                </span>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="detail-label">Department Name</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value"><strong>{{ $department->name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Company</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">

                            {{ $department->company->name ?? 'Not Assigned' }}

                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Description</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            @if ($department->description)
                                {!! nl2br(e($department->description)) !!}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Created On</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            {{ $department->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Last Updated</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            {{ $department->updated_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                </table>

                <div class="mt-4 text-end">
                    <a href="javascript:void(0)" class="btn btn-warning edit_btn me-2 mb-2" data-id="{{ $department->id }}"
                        data-name="{{ $department->name }}" data-company_name="{{ $department->company->name ?? 'N/A' }}"
                        data-description="{{ $department->description ?? '' }}">
                        <i class="fa fa-edit me-1"></i> Edit Department
                    </a>
                </div>
            </div>

            <div class="card-footer text-end">
                <small class="text-muted">
                    Department ID: {{ $department->id }}
                </small>
            </div>
        </div>
    </div>
    @include('backend.pages.departments.modal')
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.edit_btn').on('click', function() {
                let data = $(this).data();

                $('#editForm').attr('action', "{{ url('departments') }}/" + data.id);

                $('#edit_name').val(data.name);
                $('#edit_company_display').text(data.company_name);
                $('#edit_description').val(data.description);

                $('#editModal').modal('show');
            });
        });
    </script>
@endsection
