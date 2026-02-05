@extends('frontend.include.app')
@section('css')
    <style scoped>
        .bg_green {
            background: #449D44;
        }

        .profile_img {
            height: 100px;
            width: 100px;
            object-fit: cover;
        }

        .card_gradi {
            background: rgb(70, 159, 56);
            background: radial-gradient(circle, rgba(70, 159, 56, 1) 0%, rgba(3, 58, 44, 1) 100%);
        }

        .bg_success {
            background-color: rgba(51, 118, 51, 0.25);
            color: #337633;
        }

        .senond_section {
            background: #449D44;
            border-radius: 20px;
            color: white;
        }

        .senond_section li {
            border-bottom: 1px solid #ffffff;
            padding: 15px 20px 15px 20px;
        }

        .senond_section li:last-child {
            border-bottom: none;
        }

        .senond_section p {
            margin: 0;
            color: white;
            font-weight: 500;
        }

        .data_talbe table,
        .data_talbe td,
        .data_talbe th {
            border-bottom: 1px solid #c6c4c4 !important;
            text-align: left;
            color: #6B7280;
        }

        .data_talbe table {
            border-collapse: collapse;
            width: 100%;
        }

        .data_talbe th,
        .data_talbe td {
            padding: 15px;
        }

        .data_talbe tr:last-child td {
            border-bottom: 0 !important;
        }

        .bg-success {
            background: #449D44 !important;
        }
        .swal2-html-container{
            text-align: left !important;
        }

        .swal2-html-container .form-check .form-check-input:checked {
            background-color: #609513;
            border-color: #609513 !important;
        }
    </style>
@endsection
@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-12 col-md-12 col-md-3 col-lg-3">
                <div class="card border-white rounded-3 text-white mb-3 bg_green">
                    <div class="card-header border-white fw-bold">User Profile <a href="#" class="text-white"><i class="fa-solid fa-pen-to-square"></i></a></div>
                    <div class="card-body text-white">
                        <div class="text-center">
                            <img src="{{ $user->profile_image ? asset($user->profile_image) : asset('assets/img/users/user.jpg') }}" class="rounded-circle profile_img"
                                alt="Profile Image">
                        </div>
                        <div class="mt-3">
                            <table class="table table-borderless text-white">
                                <tr>
                                    <td>Name</td>
                                    <td>: {{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td>Designation</td>
                                    <td>: {{ $user->designation }}</td>
                                </tr>
                                <tr>
                                    <td>Deployed ID</td>
                                    <td>: {{ $user->id }}</td>
                                </tr>
                                <tr>
                                    <td>Institute</td>
                                    <td>: {{ $user->institute }}</td>
                                </tr>
                            </table>
                        </div>
                        <p class="card-text text-white"></p>
                    </div>
                </div>
                <div class="border border-white senond_section">
                    <ul class="list-unstyled">
                        <li class="fw-bold">Pages</li>
                        <li>
                            <a href="#" type="button" class="d-flex justify-content-between align-items-center">
                                <p>ERP Home</p>
                                <i class="fa-solid fa-angle-right text-white"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('/')}}" type="button" class="d-flex justify-content-between align-items-center">
                                <p>Choose Your Research</p>
                                <i class="fa-solid fa-angle-right text-white"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('admin.logout')}}" type="button" class="d-flex justify-content-between align-items-center">
                                <p>Log out</p>
                                <i class="fa-solid fa-angle-right text-white"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-md-12 col-md-3 col-lg-9 mt_5_mid">
                <div class="row row-cols-2 row-cols-sm-2 row-cols-md-2 row-cols-lg-4 g-3">
                    <div class="col">
                        <div class="border border-white rounded-2 p-2 card_gradi">
                            <p class="m-0 text-white fw-bold">Apply</p>
                            <p class="m-0 text-white fw-bold">{{ $totalApplications }}</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border border-white rounded-2 p-2 card_gradi">
                            <p class="m-0 text-white fw-bold">Approved</p>
                            <p class="m-0 text-white fw-bold">{{ $approvedApplications }}</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border border-white rounded-2 p-2 card_gradi">
                            <p class="m-0 text-white fw-bold">Pending</p>
                            <p class="m-0 text-white fw-bold">{{ $pendingApplications }}</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border border-white rounded-2 p-2 card_gradi">
                            <p class="m-0 text-white fw-bold">Rejected</p>
                            <p class="m-0 text-white fw-bold">{{ $rejectedApplications }}</p>
                        </div>
                    </div>
                </div>
                <div class="border border-white rounded-3 mt-3 bg-white">
                    <div class="p-2 d-flex gap-3 align-items-center">
                        <p class="m-0 text-dark ps-2 fw-bold">Apply Date: {{$jobapplication->created_at}}</p>
                        {{-- <p class="m-0 bg_success px-2 py-1 rounded-pill fw-bold">{{ $totalApplications }} users</p> --}}
                        {{-- <p class="m-0 bg_success px-2 py-1 rounded-pill fw-bold">Applications</p> --}}
                    </div>
                    <div class="p-3">
                        <div class="m-0 mt-5">
                            <div class="row g-5 mb-11">
                                <div class="col-12">
                                    <label class="pb-2 fs-5 text-gray-600">Topic :</label>
                                    <span class="fs-5 text-gray-800">{{ $jobapplication->topic_name }}</span> <br>


                                    <label class="pb-2 fs-5 text-gray-600">Type :</label>
                                    <span class="fs-5 text-gray-800">
                                        {{ $jobapplication->type }}
                                    </span> <br>
                                    <label class="pb-2 fs-5 text-gray-600">Proposed Budget :</label>
                                    <span class="fs-5 text-gray-800">
                                        {{ $jobapplication->proposed_budget }}
                                    </span><br>
                                    <label class="pb-2 fs-5 text-gray-600">Budget :</label>
                                    <span class="fs-5 text-gray-800">
                                        {{ $jobapplication->budget }}
                                    </span><br>
                                </div>
                         </div>
                            <div class="flex-grow-1">
                                {{-- <table class="table border-bottom-2">
                                    <thead>
                                        <tr class="border-bottom fs-6 fw-bolder text-muted">
                                            <th class="min-w-175px pb-2">{{ __('messages.bill.item_name') }}</th>
                                            <th class="min-w-175px pb-2">Lot No</th>
                                            <th class="min-w-70px text-end pb-2">{{ __('messages.bill.qty') }}</th>
                                            <th class="min-w-80px text-end pb-2">{{ __('messages.bill.amount') }}</th>
                                            <th class="min-w-80px text-end pb-2">{{ __('messages.purchase_medicine.tax') }}</th>
                                            <th class="min-w-70px text-end pb-2">{{ __('messages.bill.price') }}</th>
                                            <th class="min-w-70px text-end pb-2">{{ __('messages.return.type') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                            <tr class="text-gray-700 fs-5 text-end">
                                                <td class="d-flex align-items-center pt-6 text-gray-700">
                                                Na
                                                </td>
                                                <td class="pt-6 text-gray-700 text-start"></td>
                                                <td class="pt-6 text-gray-700"></td>
                                                <td class="pt-6 text-gray-700"></td>
                                                <td class="pt-6 text-gray-700"></td>
                                                <td class="pt-6 text-gray-700"></td>
                                                <td class="pt-6 text-gray-700"></td>

                                            </td>
                                            </tr>
                                    </tbody>
                                </table> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection
