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
                    <div class="card-header border-white fw-bold">User Profile <a href="{{route('user.profile.edit')}}" class="text-white"><i class="fa-solid fa-pen-to-square"></i></a></div>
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
                        <p class="m-0 text-dark ps-2 fw-bold">Team members</p>
                        {{-- <p class="m-0 bg_success px-2 py-1 rounded-pill fw-bold">{{ $totalApplications }} users</p> --}}
                        <p class="m-0 bg_success px-2 py-1 rounded-pill fw-bold">Applications</p>
                    </div>
                    <div class="table-responsive">
                        <table class="data_talbe">
                            <tr>
                                <th>SL</th>
                                <th>Type</th>
                                <th>Topic</th>
                                <th>Apply Date</th>
                                <th>Proposed Budget</th>
                                <th>Budget</th>
                                <th>Step</th>
                                <th>Status</th>
                                <th>View</th>
                            </tr>
                            @foreach ($jobapplications as $application)
                                <tr>
                                    <td>{{ $application->id }}</td>
                                    <td>{{ $application->type }}</td>
                                    <td>{{ $application->topic_name }}</td>
                                    <td>{{ $application->created_at }}</td>
                                    <td class="text-center">
                                        {{ ($application->proposed_budget > 0) ? $application->proposed_budget . ' TK' : '-' }}
                                    </td>
                                    <td class="text-center">
                                        {{ ($application->budget > 0) ? $application->budget . ' TK' : '-' }}
                                    </td>
                                    <td>
                                        <span class="badge text-white"
                                            style="background-color: {{ $application->current_status->color }}">{{ $application->current_status->name }}</span>
                                    </td>
                                    <td>
                                        @if ($application->status == 0)
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif ($application->status == 1)
                                            <span class="badge bg-success">Approved</span>
                                        @elseif ($application->status == 2)
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="d-flex align-items-center">
                                        @if ($application->current_step == 'WS8641' && $application->revised_proposal == null)
                                            {{-- <a href="" class="fileUploadButton"><i class="fa-solid fa-cloud-arrow-up"></i></a> --}}
                                            <a href="" class="fileUploadButton btn btn-primary"><small style="font-size: 9px">Revised Proposal</small></a>
                                        @endif
                                        @if ($application->current_step == 'WS0356')
                                            <a href="" class="fileUploadButton"><i class="fa-solid fa-cloud-arrow-up"></i></a>
                                        @endif
                                        @if ($application->current_step == 'WS7062' && !$application->application_report || ($application->current_step == 'WS0360' || $application->curren_step == 'WS0359'))
                                            <a href="" class="reportSubmitButton" title="Upload revised Proposal"><span class="badge bg-success">Upload Revised Proposal</span></a>
                                            {{-- <a href="" class="reportSubmitButton btn btn-primary"><small style="font-size: 9px;white-space: nowrap">Submit Report</small></a> --}}
                                        @endif
                                        @if ($application->current_step == 'WS0383')
                                            <a href="" title="Approve or Reject Budget" data-type="budget-approval" class="budgetBtn"><i class="fa-solid fa-check"></i></a>
                                        @endif
                                        &nbsp; @if ($application->current_step == 'WS0359')

                                            <a href="" title="Approve or Reject Budget" data-type="first-instalment-done" class="budgetBtn"><i class="fa-solid fa-check"></i></a>
                                        @endif
                                        <a href="{{ route('front.user.view', ['id' => $id]) }}" title="View">
                                            <span class="badge bg-danger">View</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('click', '.fileUploadButton', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Upload Revised Proposal',
                html: `
                    <input type="file" id="revised_proposal" accept=".pdf" class="swal2-input" />
                    <input type="hidden" id="application_id" value="${$(this).closest('tr').find('td').first().text()}" />
                `,
                showCancelButton: true,
                confirmButtonText: 'Upload',
                preConfirm: () => {
                    const fileInput = Swal.getPopup().querySelector('#revised_proposal');
                    const applicationId = Swal.getPopup().querySelector('#application_id').value;

                    if (!fileInput.files[0]) {
                        Swal.showValidationMessage('Please select a PDF file.');
                        return false;
                    }

                    if (fileInput.files[0].type !== 'application/pdf') {
                        Swal.showValidationMessage('Only PDF files are allowed.');
                        return false;
                    }

                    return {
                        file: fileInput.files[0],
                        application_id: applicationId
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('revised_proposal', result.value.file);
                    formData.append('application_id', result.value.application_id);

                    // AJAX call to upload the file
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('front.user.upload.revised.proposal') }}", // Your upload endpoint
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire('Success!', response.message, 'success');
                            location.reload();
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON.errors;
                            let errorMessage = 'Error uploading file:';
                            for (let key in errors) {
                                errorMessage += `\n- ${errors[key].join(', ')}`;
                            }
                            Swal.fire('Error!', errorMessage, 'error');
                        }
                    });
                }
            });
        });

        $(document).on('click', '.budgetBtn', function(e) {
            e.preventDefault();

            // Get the application ID from the closest 'tr'
            let application_id = $(this).closest('tr').find('td').first().text().trim();
            let budget_type = $(this).attr('data-type');

            // Declare variables for title and confirm button text
            let title_text = '';
            let confirm_button_text = '';
            let deny_button_text = 'Reject'; // Default deny button text

            // Set title and confirm button text based on the budget type
            if (budget_type === 'first-instalment-done') {
                title_text = 'Do you get the first Instalment?';
                confirm_button_text = 'First Instalment Taken';
                deny_button_text = ''; // No deny button needed here
            } else {
                title_text = 'Do you want to approve the budget?';
                confirm_button_text = 'Approve';
            }

            // Confirm the budget approval or rejection
            Swal.fire({
                title: title_text,
                showDenyButton: budget_type !== 'first-instalment-done',  // Show deny button only if not first instalment
                showCancelButton: true,
                confirmButtonText: confirm_button_text,
                denyButtonText: budget_type !== 'first-instalment-done' ? 'Reject' : '',
                denyButtonColor: '#d33',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#aaa',
            }).then((result) => {
                if (result.isConfirmed) {
                    approveReject(application_id, 'approve', budget_type);
                } else if (result.isDenied) {
                    approveReject(application_id, 'reject', budget_type);
                }
            });
        });


        function approveReject(application_id, status, budget_type) {
            let formData = new FormData();
            formData.append('application_id', application_id);
            formData.append('status', status);
            formData.append('budget_type', budget_type);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content') // Correctly getting the CSRF token from the meta tag
                },
                url: "{{ route('front.user.budget.approve.reject') }}", // Your upload endpoint
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    Swal.fire('Success!', response.message, 'success');
                    location.reload();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = 'Error:';
                    for (let key in errors) {
                        errorMessage += `\n- ${errors[key].join(', ')}`;
                    }
                    Swal.fire('Error!', errorMessage, 'error');
                }
            });
        }

        $(document).on('click', '.reportSubmitButton', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Report Submit',
                html: `
                    <div class="col-lg-12 text-left">
                        <b class="text-dark">Criteria you follow</b>
                        <div class="contact__input--container">
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="title_checkbox" type="checkbox" id="title_checkbox">
                                <label class="form-check-label text-dark" for="title_checkbox">
                                    Title
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="introduction_checkbox" type="checkbox" id="introduction_checkbox">
                                <label class="form-check-label text-dark" for="introduction_checkbox">
                                    Introduction
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="objectives_checkbox" type="checkbox" id="objectives_checkbox">
                                <label class="form-check-label text-dark" for="objectives_checkbox">
                                    Objectives
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="rationale_checkbox" type="checkbox" id="rationale_checkbox">
                                <label class="form-check-label text-dark" for="rationale_checkbox">
                                    Rationale
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="scope_of_study_checkbox" type="checkbox" id="scope_of_study_checkbox">
                                <label class="form-check-label text-dark" for="scope_of_study_checkbox">
                                    Scope of the study
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="methodology_checkbox" type="checkbox" id="methodology_checkbox">
                                <label class="form-check-label text-dark" for="methodology_checkbox">
                                    Methodology
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="timeline_checkbox" type="checkbox" id="timeline_checkbox">
                                <label class="form-check-label text-dark" for="timeline_checkbox">
                                    Timeline
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="budget_checkbox" type="checkbox" id="budget_checkbox">
                                <label class="form-check-label text-dark" for="budget_checkbox">
                                    Budget
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input criteria_checkbox" name="references_checkbox" type="checkbox" id="references_checkbox">
                                <label class="form-check-label text-dark" for="references_checkbox">
                                    References
                                </label>
                            </div>
                        </div>
                    </div>
                    <input type="file" id="report_file" accept=".pdf" class="swal2-input" />
                    <input type="hidden" id="application_id" value="${$(this).closest('tr').find('td').first().text()}" />
                `,
                showCancelButton: true,
                confirmButtonText: 'Submit Report',
                preConfirm: () => {
                    const file = Swal.getPopup().querySelector('#report_file');
                    const applicationId = Swal.getPopup().querySelector('#application_id').value;
                    const checkboxes = Swal.getPopup().querySelectorAll('.criteria_checkbox');
                    let allChecked = true;
                    let selectedCriteria = [];

                    // Check if all checkboxes are checked and collect the selected criteria
                    checkboxes.forEach(checkbox => {
                        if (!checkbox.checked) {
                            allChecked = false;
                        } else {
                            selectedCriteria.push(checkbox.name); // Add checkbox name to the list
                        }
                    });

                    if (!allChecked) {
                        Swal.showValidationMessage('Please check all criteria checkboxes.Otherwise your report will be rejected!');
                        return false;
                    }

                    if (!file.files[0]) {
                        Swal.showValidationMessage('Please select a PDF file.');
                        return false;
                    }
                    if (file.files[0].type !== 'application/pdf') {
                        Swal.showValidationMessage('Only PDF files are allowed.');
                        return false;
                    }
                    return {
                        file: file.files[0],
                        application_id: applicationId,
                        criteria: selectedCriteria
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('report_file', result.value.file);
                    formData.append('application_id', result.value.application_id);
                    result.value.criteria.forEach(criteria => {
                        formData.append('criteria[]', criteria); // Send as an array
                    });

                    // AJAX call to upload the file
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Correctly getting the CSRF token from the meta tag
                        },
                        url: "{{ route('front.user.submit.report') }}", // Your upload endpoint
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire('Success!', response.message, 'success');
                            location.reload();
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON.errors;
                            let errorMessage = 'Error uploading file:';
                            for (let key in errors) {
                                errorMessage += `\n- ${errors[key].join(', ')}`;
                            }
                            Swal.fire('Error!', errorMessage, 'error');
                        }
                    });
                }
            });
        });
    </script>
@endsection
