@extends('backend.include.app')
@section('title', 'Event List | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css">
@endsection
@section('content')
    <div class="container-fluid px-4">
        {{-- <h4 class="mt-2">User Management</h4> --}}

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Events</h5>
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
                            <th>Research Name</th>
                            <th>Event Name</th>
                            <th>Banner</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.event.modal')
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js">
    </script>
    <script type="text/javascript">
       $('.datetimepicker').datetimepicker({
            // format: 'y-m-d',
        });
        function getDatatable() {
            console.log(5)
            var table = $('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.events.getlist') }}",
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
                        data: 'tender_title',
                        name: 'tender_title'
                    },
                    {
                        data: 'event_title',
                        name: 'event_title'
                    },
                    {
                        data: 'banner',
                        name: 'banner'
                    },
                    {
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'end_date',
                        name: 'end_date'
                    },
                    {
                        data: 'location',
                        name: 'location'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
        getDatatable();

        $(document).on('click', '#createUserBtn', function(e) {
            e.preventDefault();
            let form = document.getElementById('createUserForm');
            var formData = new FormData(form);

            var isValid = true;
            $(form).find(':input[required]').each(function() {
                if ($(this).val().trim() === '') {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!isValid) {
                return false;
            }
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('admin.events.store') }}',
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log(response.type);
                    $.toast({
                        heading: response.status,
                        text: response.message,
                        position: 'top-center',
                        icon: 'success'
                    })
                    $('#dataTable').DataTable().destroy();
                    getDatatable();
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
            $.ajax({
                url: "{{ route('admin.events.edit', ':id') }}".replace(':id', id),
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
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('admin.events.update', ':id') }}".replace(':id', id),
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
                    getDatatable();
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
                        url: "{{ route('admin.events.destroy', ':id') }}".replace(':id', id),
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
                            getDatatable();
                        }
                    })

                }
            })
        })
        $(document).ready(function() {
            $('.select2').select2({
                dropdownParent: $('#createUserForm')
            });
            $(document).ready(function() {
            $('#flexSwitchCheckChecked').on('change', function() {
                if ($(this).is(':checked')) {
                    $('input[name="status"]').val(1); // Set value to 1 when checked
                } else {
                    $('input[name="status"]').val(0); // Set value to 0 when unchecked
                }
            });
        });
        })

        // bannerscript

        $(document).ready(function() {
        $('#banner').on('change', function() {
            var input = $(this)[0];
            var file = input.files[0];

            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#banner-preview').attr('src', e.target.result);
                    $('#banner-preview').show();
                    $('#remove-banner').show();
                }
                reader.readAsDataURL(file);
            }
        });

        $('#remove-banner').on('click', function() {
            $('#banner-preview').hide();
            $('#remove-banner').hide();
            $('#banner').val('');
        });
    });
    </script>
@endsection
