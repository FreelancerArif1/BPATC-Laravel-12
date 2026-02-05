@extends('backend.include.app')

@section('title', 'Companies | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('css')
    <style>
        .logo-preview-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .logo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px dashed #dee2e6;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s;
        }

        .logo-preview-container:hover .logo-preview {
            border-color: #0d6efd;
        }

        .logo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.4);
            opacity: 0;
            transition: opacity 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            text-align: center;
            padding: 10px;
        }

        .logo-preview-container:hover .logo-overlay {
            opacity: 1;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        Companies Management
                        <br>
                        <small style="font-size: 13px; color: #000000a3;">
                            Manage all companies and organizations from this page.
                        </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 70%;">
                        <div class="input-group big-search">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="Search by company name, email, phone...">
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
                    <h5>Companies List</h5>
                </div>
                <div class="exportButtons">
                    <button class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm add_button"
                        data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="ph ph-plus"></i> Add
                    </button>
                </div>
            </div>

            <div class="card-body">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Website</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $index => $company)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $company->name }}</strong></td>
                                <td>{{ $company->email }}</td>
                                <td>{{ $company->phone }}</td>
                                <td>
                                    @if ($company->website_url)
                                        <a href="{{ $company->website_url }}" target="_blank" class="text-primary">
                                            {{ Str::limit($company->website_url, 30) }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ Str::limit($company->description ?? '-', 50) }}</td>
                                <td>{{ $company->created_at->format('d M Y') }}</td>
                                <td class="action_buttons">
                                    <a href="{{ route('companies.show', $company) }}" title="View" class="text-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="text-warning edit_btn" title="Edit"
                                        data-id="{{ $company->id }}" data-name="{{ $company->name }}"
                                        data-phone="{{ $company->phone }}" data-email="{{ $company->email }}"
                                        data-website_url="{{ $company->website_url }}"
                                        data-address="{{ $company->address }}"
                                        data-description="{{ $company->description ?? '' }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('companies.destroy', $company) }}" method="POST"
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
                                <td colspan="8" class="text-center text-muted py-4">
                                    No companies found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create/Edit Company Modal -->
    @include('backend.pages.companies.modal')


@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Click on circular preview to trigger file upload (both create & edit modals)
            $('.logo-preview-container').on('click', function() {
                $(this).closest('.text-center').find('input[type="file"]').trigger('click');
            });

            // Preview new uploaded image in Create Modal
            $('#create_logo').on('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    $('#create_logo_preview').attr('src', URL.createObjectURL(e.target.files[0]));
                }
            });

            // Preview new uploaded image in Edit Modal
            $('#edit_logo').on('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    $('#edit_logo_preview').attr('src', URL.createObjectURL(e.target.files[0]));
                }
            });

            // Edit button click – populate modal with company data
            $('.edit_btn').on('click', function() {
                let data = $(this).data();


                let updateUrl = "{{ url('admin/vendor-organization/companies') }}/" + data.id;

                $('#editForm').attr('action', updateUrl);

                // Fill form fields
                $('#edit_name').val(data.name);
                $('#edit_phone').val(data.phone);
                $('#edit_email').val(data.email);
                $('#edit_website_url').val(data.website_url || '');
                $('#edit_address').val(data.address || '');
                $('#edit_description').val(data.description || '');

                // Show current logo in edit modal preview
                let logoSrc = data.logo ?
                    '{{ asset('storage') }}/' + data.logo :
                    'https://via.placeholder.com/150?text=No+Image';
                $('#edit_logo_preview').attr('src', logoSrc);

                // Open modal
                $('#editModal').modal('show');
            });



            // Delete confirmation
            $('.delete_btn').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This company will be permanently deleted!",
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
