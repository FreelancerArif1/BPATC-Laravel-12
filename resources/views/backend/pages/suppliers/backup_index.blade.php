@extends('backend.include.app')

@section('title', 'Suppliers | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('css')
    <style>
        .action_buttons a {
            margin: 0 5px;
            font-size: 14px;
        }

        .table th {
            background-color: #f8f9fa;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        Suppliers Management
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            Manage all suppliers from this page.
                        </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 70%;">
                        <div class="input-group big-search">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="Search by supplier name, email, phone...">
                            <span class="input-group-btn-filter">
                                <div class="btn btn-default search-btn">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="d-flex justify-content-between align-items-center common_title">
                <h5>Suppliers List</h5>
                <div class="exportButtons">
                    <button class="btn btn-outline-primary btn-sm add_button" data-bs-toggle="modal"
                        data-bs-target="#createModal">
                        <i class="ph ph-plus"></i> Add
                    </button>
                </div>
            </div>

            <div class="card-body not-table-responsive">
                <table id="dataTable" class="table table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Supplier Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Website</th>
                            <th>Created At</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $supplier->name }}</strong></td>
                                <td>{{ $supplier->contact_person ?? '-' }}</td>
                                <td>{{ $supplier->email ?? '-' }}</td>
                                <td>{{ $supplier->phone ?? '-' }}</td>
                                <td>
                                    @if ($supplier->website_url)
                                        <a href="{{ $supplier->website_url }}" target="_blank" class="text-primary">
                                            {{ Str::limit($supplier->website_url, 30) }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $supplier->created_at->format('d M Y') }}</td>
                                <td class="action_buttons">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="text-info"><i
                                            class="fa fa-eye"></i></a>
                                    <a href="javascript:void(0)" class="text-warning edit_btn" data-id="{{ $supplier->id }}"
                                        data-name="{{ $supplier->name }}"
                                        data-contact_person="{{ $supplier->contact_person ?? '' }}"
                                        data-email="{{ $supplier->email ?? '' }}"
                                        data-phone="{{ $supplier->phone ?? '' }}"
                                        data-website_url="{{ $supplier->website_url ?? '' }}"
                                        data-address="{{ $supplier->address ?? '' }}"
                                        data-description="{{ $supplier->description ?? '' }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                        style="display:inline;">
                                        @csrf @method('DELETE')
                                        <a href="javascript:void(0)" class="text-danger delete_btn"><i
                                                class="fa fa-trash"></i></a>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No suppliers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.pages.suppliers.modal')
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Enhanced Search
            $('#searchInput').on('keyup', function() {
                let value = $(this).val().toLowerCase().trim();
                let visible = 0;

                $('#dataTable tbody tr').each(function() {
                    let row = $(this);
                    if (row.hasClass('no-results')) return;

                    let text = row.text().toLowerCase();
                    if (text.indexOf(value) > -1) {
                        row.show();
                        visible++;
                    } else {
                        row.hide();
                    }
                });

                if (visible === 0 && value !== '') {
                    if ($('#noResults').length === 0) {
                        $('#dataTable tbody').append(
                            '<tr id="noResults" class="no-results"><td colspan="8" class="text-center text-muted py-4">No suppliers found matching your search.</td></tr>'
                        );
                    }
                } else {
                    $('#noResults').remove();
                }
            });

            // Edit Modal Fill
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

            // Delete Confirmation
            $('.delete_btn').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This supplier will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
@endsection
