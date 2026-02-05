@extends('backend.include.app')
@section('title', 'Event Details | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .user_image--container {
            width: 64px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex gap-3 mt-2">
            <a href="{{ route('admin.user') }}" class="h-fit-content bg-transparent border-0 text-gray-500"><i class="fa-solid fa-arrow-left"></i> Back</a>
            <h4>Event Details</h4>
        </div>

        <div class="card my-2">
            <div class="card-body pb-0">


            </div>
        </div>

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Event Participants</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body not-table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Sl No</th>
                            <th>OrderID</th>
                            <th>Pickup location</th>
                            <th>Drop location</th>
                            <th>Status</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.user.modal')
    @push('footer')
    <script type="text/javascript">
        function getusers(name = null, email = null, phone = null) {
            var table = jQuery('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('admin/user/details/get/list') }}",
                    type: 'GET',
                    data: {
                        'name': name,
                        'email': email,
                        'phone': phone,
                        'id': "{{ $user->id }}"
                    },
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                "order": [
                    [2, 'asc']
                ],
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
                        data: 'order_id',
                        name: 'order_id'
                    },
                    {
                        data: 'pickup_location',
                        name: 'pickup_location'
                    },
                    {
                        data: 'drop_location',
                        name: 'drop_location'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        "className": "text-center"
                    },
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     orderable: false,
                    //     searchable: false,
                    //     "className": "text-center w-10"
                    // },
                ]
            });
        }
        getusers();
    </script>
    @endpush
@endsection
