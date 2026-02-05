@extends('backend.include.app')

@section('title', $supplier->name . ' | Supplier Details')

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
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4">
        <!-- Page Header -->
        <div class="card mb-3 p-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        Supplier Details
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            View complete information about this supplier.
                        </small>
                    </h4>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier Details Card -->
        <div class="card">
            <div class="card-header">
                {{ $supplier->name }}
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="detail-label">Supplier Name</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value"><strong>{{ $supplier->name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Contact Person</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            {{ $supplier->contact_person ?? '<span class="text-muted">-</span>' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Email</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            @if ($supplier->email)
                                <a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Phone</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            @if ($supplier->phone)
                                <a href="tel:{{ $supplier->phone }}">{{ $supplier->phone }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Website</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            @if ($supplier->website_url)
                                <a href="{{ $supplier->website_url }}" target="_blank" rel="noopener noreferrer">
                                    {{ $supplier->website_url }}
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
                            {{ $supplier->address ?? '<span class="text-muted">-</span>' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Description</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            @if ($supplier->description)
                                {!! nl2br(e($supplier->description)) !!}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Created On</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            {{ $supplier->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="detail-label">Last Updated</td>
                        <td class="detail-value">:</td>
                        <td class="detail-value">
                            {{ $supplier->updated_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                </table>

                <div class="mt-4 text-end mb-2">
                    <a href="javascript:void(0)" class="btn btn-warning edit_btn me-2" data-id="{{ $supplier->id }}"
                        data-name="{{ $supplier->name }}" data-contact_person="{{ $supplier->contact_person ?? '' }}"
                        data-email="{{ $supplier->email ?? '' }}" data-phone="{{ $supplier->phone ?? '' }}"
                        data-website_url="{{ $supplier->website_url ?? '' }}"
                        data-address="{{ $supplier->address ?? '' }}"
                        data-description="{{ $supplier->description ?? '' }}">
                        <i class="fa fa-edit me-1"></i> Edit Supplier
                    </a>
                </div>
            </div>

            <div class="card-footer text-end">
                <small class="text-muted">
                    Supplier ID: {{ $supplier->id }}
                </small>
            </div>
        </div>
    </div>
    @include('backend.pages.suppliers.modal')
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.edit_btn').on('click', function() {
                let data = $(this).data();

                $('#editForm').attr('action', "{{ url('admin/vendor-organization/suppliers') }}/" + data
                    .id);

                $('#edit_name').val(data.name);
                $('#edit_contact_person').val(data.contact_person);
                $('#edit_email').val(data.email);
                $('#edit_phone').val(data.phone);
                $('#edit_website_url').val(data.website_url);
                $('#edit_address').val(data.address);
                $('#edit_description').val(data.description);

                $('#editModal').modal('show');
            });
        });
    </script>
@endsection
