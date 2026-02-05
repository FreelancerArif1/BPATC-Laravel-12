@extends('backend.include.app')
@section('title', 'Workflow List | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .profile_image_input--container {
            width: 100px;
            height: 100px;
        }

        .profile_picture_edit_icon--container {
            width: 24px;
            height: 24px;
            bottom: 3px;
            right: 3px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        {{-- <h4 class="mt-2">User Management</h4> --}}

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Workflow List</h5>
                        </div>
                        @if (Helper::hasRight('user.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i>
                                Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body not-table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ResearchID</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.workflow.modal')
@endsection

@section('script')
    <script type="text/javascript">
        function getusers() {
            var table = $('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.workflow.getlist') }}",
                    type: 'GET',
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'job_id',
                        name: 'job_id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: "text-center w-10"
                    }
                ]
            });
        }
        getusers();

        $(document).on('click', '#createUserBtn', function(e) {
            e.preventDefault();
            let form = document.getElementById('createUserForm');
            var formData = new FormData(form);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('admin.workflow.store') }}",             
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
                    })
                    $('#dataTable').DataTable().destroy();
                    getusers();
                    $('#createModal').modal('hide');
                },
                error: function(xhr) {
                    let errorMessage = '';
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errorMessage += ('' + value + '<br>');
                    });
                    $('#createUserForm .server_side_error').html(
                        '<div class="alert alert-danger" role="alert">' + errorMessage +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                    );
                },
            })
        })

        $(document).on('click', '.edit_btn', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
            console.log(id);
            $.ajax({
                url: "{{ route('admin.workflow.edit', ':id') }}".replace(':id', id),
                type: "GET",
                dataType: "json", // Set dataType to json
                success: function(response) {
                    $('#editModal .modal-content').html(response.data); // Access response.data
                    $('#editModal').modal('show');
                    $('.select3').select2({
                        dropdownParent: $('#editUserForm')
                    });
                }
            });
        });


        $(document).on('click', '#editUserBtn', function(e) {
            e.preventDefault();
            let form = document.getElementById('editUserForm');
            var formData = new FormData(form);
            var id = $('#id').val();
            console.log(id);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('admin.workflow.update', ':id') }}".replace(':id', id),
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
                    })
                    $('#dataTable').DataTable().destroy();
                    getusers();
                    $('#editModal').modal('hide');
                },
                error: function(xhr) {
                    let errorMessage = '';
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errorMessage += ('' + value + '<br>');
                    });
                    $('#editUserForm .server_side_error').html(
                        '<div class="alert alert-danger" role="alert">' + errorMessage +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                    );
                },
            })
        })

        $(document).on('click', '.delete_btn', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
            console.log(id);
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
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('admin.workflow.destroy', ':id') }}".replace(':id', id),
                        type: "DELETE",
                        dataType: "json",
                        success: function(data) {
                            if (data.success) {
                                $.toast({
                                    heading: 'Success',
                                    text: data.success,
                                    position: 'top-center',
                                    icon: 'success'
                                })
                            } else {
                                $.toast({
                                    heading: 'Error',
                                    text: data.error,
                                    position: 'top-center',
                                    icon: 'error'
                                })
                            }
                            $('#dataTable').DataTable().destroy();
                            getusers();
                        }
                    })

                }
            })
        })
        $(document).ready(function() {
            $('.select2').select2({
                dropdownParent: $('#createUserForm')
            });
        })
    </script>
@endsection
