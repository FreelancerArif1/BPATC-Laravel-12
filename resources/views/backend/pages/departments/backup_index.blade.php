@extends('backend.include.app')

@section('title', 'Departments | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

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
                        Departments Management
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            Manage all departments from this page.
                        </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 70%;">
                        <div class="input-group big-search">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="Search by department name...">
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
                <div class="d-flex gap-3 m-0">
                    <h5>Departments List</h5>
                </div>
                <div class="exportButtons">
                    <button class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm add_button"
                        data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="ph ph-plus"></i> Add
                    </button>
                </div>
            </div>

            <div class="card-body not-table-responsive">
                <table id="dataTable" class="table table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department Name</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created At</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $index => $department)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $department->name }}</strong></td>
                                <td>
                                    {{ $department->company->name ?? 'No Company' }}
                                </td>
                                <td>{{ $department->company->email }}</td>
                                <td>{{ $department->company->phone }}</td>
                                <td>{{ $department->created_at->format('d M Y') }}</td>
                                <td class="action_buttons">
                                    <a href="{{ route('departments.show', $department) }}" title="View" class="text-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="text-warning edit_btn" title="Edit"
                                        data-id="{{ $department->id }}" data-name="{{ $department->name }}"
                                        data-company_name="{{ $department->company->name ?? 'N/A' }}"
                                        data-description="{{ $department->description ?? '' }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <a href="javascript:void(0)" title="Delete" class="text-danger delete_btn">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No departments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.pages.departments.modal')
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // === ENHANCED SEARCH FILTER ===
            $('#searchInput').on('keyup', function() {
                let searchValue = $(this).val().toLowerCase().trim();

                let visibleRows = 0;

                $('#dataTable tbody tr').each(function() {
                    let row = $(this);

                    // Skip the "No departments found" row if it exists
                    if (row.hasClass('no-results-row')) {
                        return;
                    }

                    let departmentName = row.find('td:nth-child(2)').text().toLowerCase();
                    let companyName = row.find('td:nth-child(3)').text().toLowerCase();
                    let companyEmail = row.find('td:nth-child(4)').text().toLowerCase();
                    let companyPhone = row.find('td:nth-child(5)').text().toLowerCase();

                    let fullText = departmentName + ' ' + companyName + ' ' + companyEmail + ' ' +
                        companyPhone;

                    if (fullText.indexOf(searchValue) > -1) {
                        row.show();
                        visibleRows++;
                    } else {
                        row.hide();
                    }
                });

                // Show "No results" message if no match
                if (visibleRows === 0 && searchValue !== '') {
                    if ($('#noResultsRow').length === 0) {
                        $('#dataTable tbody').append(
                            '<tr id="noResultsRow" class="no-results-row"><td colspan="7" class="text-center text-muted py-4">No departments found matching your search.</td></tr>'
                        );
                    }
                } else {
                    $('#noResultsRow').remove();
                }
            });

            // Edit Button - Fill Modal
            $('.edit_btn').on('click', function() {
                let data = $(this).data();

                $('#editForm').attr('action', "{{ url('admin/vendor-organization/departments') }}/" + data
                    .id);

                $('#edit_name').val(data.name);
                $('#edit_company_display').text(data.company_name); // Read-only display
                $('#edit_description').val(data.description);
                $('#edit_company_id').val(data.company_id);

                $('#editModal').modal('show');
            });

            // Delete Confirmation
            $('.delete_btn').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This department will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
