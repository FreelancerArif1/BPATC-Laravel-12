@extends('backend.include.app')
@section('title', 'Participants | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
        .swal2-input[type=number]{
            max-width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Participants Management</h4>

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Participants List</h5>
                        </div>
                        {{-- @if (Helper::hasRight('participant.create'))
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
                            <th>Date</th>
                            <th>Participant</th>
                            <th>Research</th>
                            <th>Topic</th>
                            <th>File</th>
                            <th>Current Step</th>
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
@endsection

@section('script')
    <script type="text/javascript">
        function getDatatable(name = null, email = null, phone = null) {
            var table = jQuery('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.participant.rejection.list') }}",
                    type: 'get',
                    data: {
                        'name': name,
                        'email': email,
                        'phone': phone,
                        'type': 'Application',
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
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'participant_id',
                        name: 'participant_id'
                    },
                    {
                        data: 'job_id',
                        name: 'job_id'
                    },
                    {
                        data: 'topic_id',
                        name: 'topic_id'
                    },
                    {
                        data: 'file',
                        name: 'file'
                    },
                    {
                        data: 'current_step',
                        name: 'current_step',
                        "className": "text-center"
                    },
                    {
                        data: 'status',
                        name: 'status',
                        "className": "text-center"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        "className": "text-center w-15"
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
                        url: "{{ route('admin.participant.delete') }}",
                        type: "post",
                        data: {
                            id: id
                        },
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
