@extends('backend.include.app')
@section('title', 'User | ' . Helper::getSettings('application_name') ?? 'Research')
@section('css')
    <style>
        .table>:not(caption)>*>* {
            padding: 5px 5px;
        }

        .action_buttons .btn {
            display: inline-block !important;
            margin-left: 5px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        User Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage user from this page. </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 50%;">
                        <div class="input-group big-search">
                            <input name="name" id="input_search" type="text" class="form-control"
                                placeholder="Search Serial No, User, Product, Type..">
                            <span class="input-group-btn-filter">
                                <div class="btn btn-default search-btn" type="submit">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>
                                <div class="btn btn-default search-btn filter-icon">
                                    <i class="fa fa-sliders slider_icon" aria-hidden="true"></i>
                                </div>
                            </span>
                        </div>

                        <!-- FILTER BOX -->
                        <div class="filter-box">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label>Role</label>
                                    <select class="form-select" name="role" id="role">
                                        <option value="">Select Role</option>
                                        <option value="">All</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="text-end m-t-10">
                                    <div class="btn btn-secondary reset-filter">Reset</div>
                                    <div class="btn btn-primary apply-filter">Search</div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>



        {{-- table setup --}}
        <div class="card mb-3">
            <div class="d-flex justify-content-between align-items-center common_title">
                <div class="d-flex gap-3 m-0">
                    <h5>User List</h5>
                </div>
                <div class="exportButtons">
                    @if (Helper::hasRight('user.create'))
                        <button type="button" data-bs-toggle="modal" data-bs-target="#createModal"
                            class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button">
                            <i class="ph ph-plus"></i>
                            Add</button>
                    @endif
                </div>
            </div>

            <div class="card-body not-table-responsive">
                <table class="table" id="dataTable" style="width: 100%">
                    <thead>
                        <tr>
                            <th width="5%"> ID</th>
                            <th width="5%"> Name</th>
                            <th width="20%">Email</th>
                            <th width="20%">Phone</th>
                            <th width="20%">Address</th>
                            <th width="5%">Role</th>
                            <th width="5%">Status</th>
                            <th width="20%" class="action_buttons">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.user.modal')
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {

            // ==============================================
            // DataTable Initialization & Reload
            // ==============================================
            let table;

            function getusers() {
                if (table) table.destroy();

                table = $('#dataTable').DataTable({
                    destroy: true,
                    responsive: true,
                    processing: true,
                    serverSide: false,
                    ordering: false,
                    searching: false,
                    lengthChange: false,
                    info: false,
                    paging: true,
                    pagingType: 'simple_numbers',
                    ajax: {
                        url: "{{ url('admin/user/get/list') }}",
                        type: 'GET',
                        data: function(d) {
                            d.input_search = $('#input_search').val() || '';
                            d.role = $('#role').val() || '';
                        }
                    },
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'email',
                            name: 'email'
                        },
                        {
                            data: 'phone',
                            name: 'phone'
                        },
                        {
                            data: 'address',
                            name: 'address'
                        },
                        {
                            data: 'role',
                            name: 'role'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            className: "text-center"
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'action_buttons'
                        }
                    ]
                });

                table.buttons().container().appendTo('.exportButtons');
            }

            // Initial load
            getusers();

            // Search with debounce
            $('#input_search').on('keyup', function() {
                clearTimeout($(this).data('timer'));
                $(this).data('timer', setTimeout(function() {
                    table.ajax.reload();
                }, 300));
            });

            // Role filter (if you have a role dropdown)
            $('#role').on('change', function() {
                table.ajax.reload();
            });


            // ==============================================
            // Create User (AJAX Form Submit)
            // ==============================================
            $(document).on('click', '#createUserBtn', function(e) {
                e.preventDefault();

                let go_next_step = true;
                if ($(this).attr('data-check-area')) {
                    go_next_step = check_validation_Form('#createModal .' + $(this).attr(
                    'data-check-area'));
                }

                if (go_next_step) {
                    let form = document.getElementById('createUserForm');
                    let formData = new FormData(form);

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#createUserForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            });
                            table.ajax.reload();
                            $('#createModal').modal('hide');
                            form.reset();
                            $('.preview_image').attr('src',
                                '{{ asset('assets/img/ui/no-image.png') }}');
                        },
                        error: function(xhr) {
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += value + '<br>';
                            });
                            $('#createUserForm .server_side_error').html(
                                `<div class="alert alert-danger alert-dismissible" role="alert">
                            ${errorMessage}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>`
                            );
                        }
                    });
                }
            });


            // ==============================================
            // Edit User (Load Modal via AJAX)
            // ==============================================
            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).data('id');

                $.ajax({
                    url: "{{ url('/admin/user/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');

                        // Re-initialize Select2 if used
                        $('.select3').select2({
                            dropdownParent: $('#editUserForm')
                        });

                        // Load departments based on selected company (if exists)
                        let companyId = $('#edit_company_id').val();
                        if (companyId) {
                            loadDepartments(companyId, '#edit_department_id', $(
                                '#edit_department_id').data('selected'));
                        }
                    }
                });
            });

            // Update User
            $(document).on('click', '#editUserBtn', function(e) {
                e.preventDefault();

                let go_next_step = true;
                if ($(this).attr('data-check-area')) {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }

                if (go_next_step) {
                    let form = document.getElementById('editUserForm');
                    let formData = new FormData(form);

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editUserForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            });
                            table.ajax.reload();
                            $('#editModal').modal('hide');
                        },
                        error: function(xhr) {
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += value + '<br>';
                            });
                            $('#editUserForm .server_side_error').html(
                                `<div class="alert alert-danger alert-dismissible" role="alert">
                            ${errorMessage}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>`
                            );
                        }
                    });
                }
            });


            // ==============================================
            // Delete User
            // ==============================================
            $(document).on('click', '.delete_btn', function(e) {
                e.preventDefault();
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('/admin/user/delete/') }}/" + id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data.success) {
                                    $.toast({
                                        heading: 'Success',
                                        text: data.success,
                                        position: 'top-center',
                                        icon: 'success'
                                    });
                                } else {
                                    $.toast({
                                        heading: 'Error',
                                        text: data.error,
                                        position: 'top-center',
                                        icon: 'error'
                                    });
                                }
                                table.ajax.reload();
                            }
                        });
                    }
                });
            });


            // ==============================================
            // Change Password Modal
            // ==============================================
            $(document).on('click', '.change_password', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                $('#changePasswordModal #user_id').val(id);
                $('#changePasswordModal form')[0].reset();
                $('#changePasswordModal .server_side_error').empty();
                $('#changePasswordModal').modal('show');
            });

            $(document).on('click', '#changePasswordBtn', function(e) {
                e.preventDefault();
                let form = document.getElementById('changePasswordForm');
                let formData = new FormData(form);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: $('#changePasswordForm').attr('action'),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            position: 'top-center',
                            icon: 'success'
                        });
                        $('#changePasswordModal').modal('hide');
                    },
                    error: function(xhr) {
                        let errorMessage = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += value + '<br>';
                        });
                        $('#changePasswordForm .server_side_error').html(
                            `<div class="alert alert-danger alert-dismissible" role="alert">
                        ${errorMessage}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`
                        );
                    }
                });
            });


            // ==============================================
            // Profile Image Preview
            // ==============================================
            function previewImage(input, previewSelector) {
                if (input.files && input.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewSelector).attr('src', e.target.result);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Apply to both modals
            $(document).on('change', '#profile_image, #edit_profile_image', function() {
                let selector = $(this).closest('.modal').find('.preview_image');
                previewImage(this, selector);
            });


            // ==============================================
            // Dynamic Department Loading (Create & Edit)
            // ==============================================
            function loadDepartments(companyId, targetSelect, selectedId = null) {
                if (!companyId) {
                    $(targetSelect).html('<option value="">Select Department</option>');
                    return;
                }

                $.ajax({
                    url: '{{ route('admin.departments.by-company') }}',
                    type: 'GET',
                    data: {
                        company_id: companyId
                    },
                    success: function(departments) {
                        let options = '<option value="">Select Department</option>';
                        departments.forEach(dept => {
                            let selected = selectedId == dept.id ? 'selected' : '';
                            options +=
                                `<option value="${dept.id}" ${selected}>${dept.name}</option>`;
                        });
                        $(targetSelect).html(options);
                    }
                });
            }

            // Create Modal
            $(document).on('change', '#create_company_id', function() {
                loadDepartments($(this).val(), '#create_department_id');
            });

            // Edit Modal (after loaded)
            $(document).on('change', '#edit_company_id', function() {
                loadDepartments($(this).val(), '#edit_department_id');
            });

        });
    </script>
@endsection
