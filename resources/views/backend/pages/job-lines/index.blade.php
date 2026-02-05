@extends('backend.include.app')
@section('title', 'Researches | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .profile_image_input--container {
            height: 200px;
        }

        .profile_picture_edit_icon--container {
            width: 24px;
            height: 24px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Job Custom Options Setup Management</h4>

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Job Custom Options Setup List</h5>
                        </div>
                        {{-- @if (Helper::hasRight('user.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i>
                                Add</button>
                        @endif --}}
                    </div>
                </div>
            </div>
            <div class="card-body not-table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Sl No</th>
                            <th>Anchesor</th>
                            <th>JoResearchb ID</th>
                            <th>Title</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.job-custom-options-setup.modal')
@endsection

@section('script')
    <script type="text/javascript">
        function getDatatable(name = null, email = null, phone = null) {
            var table = jQuery('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.job.list') }}",
                    type: 'get',
                    data: {
                        'name': name,
                        'email': email,
                        'phone': phone
                    },
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        "className": "text-center"
                    },
                    {
                        data: 'banner',
                        name: 'banner'
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        "className": "text-center w-10"
                    },
                ]
            });
        }
        getDatatable();

        $(document).on('click', '#filterBtn', function(e) {
            e.preventDefault();
            let name = $('#filter_form #name').val();
            let email = $('#filter_form #email').val();
            let phone = $('#filter_form #phone').val();

            $('#dataTable').DataTable().destroy();
            getDatatable(name, email, phone);
        })
        $(document).on('click', '#createSubmitBtn', function(e) {
            e.preventDefault();
            let go_next_step = true;
            if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                go_next_step = check_validation_Form('#createModal .' + $(this).attr('data-check-area'));
            }
            if (go_next_step == true) {
                let form = document.getElementById('createForm');
                var formData = new FormData(form);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('admin.job.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status) {
                            $.toast({
                                heading: 'Success',
                                text: response.msg,
                                position: 'top-center',
                                icon: 'success'
                            })
                        } else {
                            $.toast({
                                heading: 'Error',
                                text: response.msg,
                                position: 'top-center',
                                icon: 'error'
                            })
                        }
                        $('#dataTable').DataTable().destroy();
                        getDatatable();
                        $('#createModal').modal('hide');
                    },
                    error: function(xhr) {
                        let errorMessage = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += ('' + value + '<br>');
                        });
                        $('#createForm .server_side_error').html(
                            '<div class="alert alert-danger" role="alert">' + errorMessage +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                        );
                    },
                })
            }
        })
        $(document).on('click', '.edit_btn', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
            $.ajax({
                url: "{{ route('admin.job.edit') }}",
                type: "GET",
                data: {id: id},
                dataType: "html",
                success: function(data) {
                    $('#editModal .modal-content').html(data);
                    $('#editModal').modal('show');
                    $('.select3').select2({
                        dropdownParent: $('#editForm')
                    });
                }
            })
        });

        $(document).on('click', '#editSubmitBtn', function(e) {
            e.preventDefault();
            let go_next_step = true;
            if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
            }
            if (go_next_step == true) {
                let form = document.getElementById('editForm');
                var formData = new FormData(form);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('admin.job.update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status) {
                            $.toast({
                                heading: 'Success',
                                text: response.msg,
                                position: 'top-center',
                                icon: 'success'
                            })
                        } else {
                            $.toast({
                                heading: 'Error',
                                text: response.msg,
                                position: 'top-center',
                                icon: 'error'
                            })
                        }
                        $('#dataTable').DataTable().destroy();
                        getDatatable();
                        $('#editModal').modal('hide');
                    },
                    error: function(xhr) {
                        let errorMessage = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += ('' + value + '<br>');
                        });
                        $('#editForm .server_side_error').html(
                            '<div class="alert alert-danger" role="alert">' + errorMessage +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                        );
                    },
                })
            }
        })

        $(document).on('click', '.delete_btn', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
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
                        url: "{{ route('admin.job.delete') }}",
                        type: "post",
                        data: {id: id},
                        dataType: "json",
                        success: function(response) {
                            if (response.status) {
                                $.toast({
                                    heading: 'Success',
                                    text: response.msg,
                                    position: 'top-center',
                                    icon: 'success'
                                })
                            } else {
                                $.toast({
                                    heading: 'Error',
                                    text: response.msg,
                                    position: 'top-center',
                                    icon: 'error'
                                })
                            }
                            $('#dataTable').DataTable().destroy();
                            getDatatable();
                        }
                    })

                }
            })
        })
    </script>
@endsection
