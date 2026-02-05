@extends('backend.include.app')
@section('title', 'User Profile | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
            <h4>User Profile</h4>
        </div>

        <div class="card my-2">
            <div class="card-body pb-0">
                <div class="mb-3 d-flex gap-3">
                    <div class="user_image--container aspect-ratio-1x1 rounded-circle overflow-hidden">
                        <img class="w-100 h-100 object-fit-cover" src="{{ asset($user->profile_image_path) }}" alt="">
                    </div>
                    <div class="d-flex flex-column justify-content-between">
                        <h6 class="text-24 text-gray-900 fw-semibold m-0">{{ $user->name }}</h6>
                        <p class="fw-medium text-gray-900">{{ $user->id }}</p>
                    </div>
                </div>

                <div class="fw-medium mb-3">
                    <p><span class="text-gray-600">Email: </span><span>{{ $user->email }}</span></p>
                    <p><span class="text-gray-600">Phone: </span><span>{{ $user->phone }}</span></p>
                    <p><span class="text-gray-600">Gender: </span><span>{{ $user->gender }}</span></p>
                    <p><span class="text-gray-600">Address: </span><span>{{ $user->address }}</span></p>
                </div>

                <div class="mb-3 fw-medium">
                    <p class="d-flex align-items-center gap-2">
                        <span class="text-gray-600">Status: </span>
                        <span class="text-24">
                            @if ($user->status == 1)
                                <i class="fa-solid fa-toggle-on text-primary"></i>
                            @else
                                <i class="fa-solid fa-toggle-off text-gray-600"></i>
                            @endif
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Total Service</h5>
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
