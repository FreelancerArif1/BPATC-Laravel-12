@extends('backend.include.app')
@section('title', 'Participants Reports | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
        <h4 class="mt-2">Participants Reports Management</h4>

        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Participants Reports List</h5>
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
    @include('backend.pages.participant.modal')
@endsection

@section('script')
    <script type="text/javascript">
        function getDatatable(name = null, email = null, phone = null) {
            var table = jQuery('#dataTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.participant.list') }}",
                    type: 'get',
                    data: {
                        'name': name,
                        'email': email,
                        'phone': phone,
                        'type': 'Report',
                    },
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                order: [[1, 'desc']],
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

        $(document).on('click', '.changeStatus', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
            let status = $(this).attr('data-status');

            // Make an AJAX call to get all statuses
            $.ajax({
                url: "{{ route('admin.participant.get.steps', '') }}/" + id, // Replace with your API route
                type: 'GET',
                data: {
                    type: "Report"
                },
                dataType: 'json',
                success: function(response) {
                    var all_status = response.steps;
                    var evaluators = response.evaluators;

                    // Find the index of the current status in the array
                    let currentIndex = all_status.findIndex(step => step.flow_id === status);

                    let options = '';
                    // Static condition for "WS1579": Show the next two steps as options
                    // if (status === 'WS1579') {
                    //     if (currentIndex !== -1 && currentIndex < all_status.length - 2) {
                    //         let nextTwoSteps = all_status.slice(currentIndex + 1, currentIndex +
                    //             3); // Get the next 2 steps
                    //         nextTwoSteps.forEach(step => {
                    //             options +=
                    //                 `<option value="${step.flow_id}">${step.name}</option>`;
                    //         });
                    //     }
                    // } else if (status == 'WS8641') {
                    //     let nextStep = (currentIndex !== -1 && currentIndex < all_status.length - 1) ?
                    //         all_status[currentIndex + 2] : null;

                    //     if (nextStep) {
                    //         options += `<option value="${nextStep.flow_id}">${nextStep.name}</option>`;
                    //     }
                    // } else {
                        // Normal flow: Check if the current status exists in the array and is not the last one
                        let nextStep = (currentIndex !== -1 && currentIndex < all_status.length - 1) ?
                            all_status[currentIndex + 1] : null;

                        if (nextStep) {
                            options += `<option value="${nextStep.flow_id}">${nextStep.name}</option>`;
                        }
                    // }

                    // Add the Reject option
                    // options += `<option value="WS0352">Reject</option>`;

                    let evaluators_options = evaluators.map(evaluator =>
                        `<option value="${evaluator.id}">${evaluator.name}</option>`).join('');

                    Swal.fire({
                        title: 'Update Status',
                        html: `
                            <div class="form-group text-start">
                                <label for="current_status">Current Status <span class="text-danger">*</span></label>
                                <select id="current_status" class="form-control swal2-select mt-1 mb-1" required>
                                    <option value="">Select status</option>
                                    ${options}
                                </select>
                            </div>
                            <div class="form-group text-start dynamic_fields WS7328_fields" style="display:none;">
                                <label for="no_of_plagiarism_percent">Percent of Plagiarism</label>
                                <input id="no_of_plagiarism_percent" class="form-control swal2-input mt-1 mb-1" placeholder="Enter percent of Plagiarism" />
                            </div>
                            <div class="form-group text-start dynamic_fields WS7221_fields" style="display:none;">
                                <label for="">First Evaluators</label>
                                <select id="evaluator_one" class="form-control swal2-select mt-1 mb-1" required>
                                    <option value="">Select evaluator</option>
                                    ${evaluators_options}
                                </select>
                            </div>
                            <div class="form-group text-start dynamic_fields WS7221_fields" style="display:none;">
                                <label for="">Second Evaluators</label>
                                <select id="evaluator_two" class="form-control swal2-select mt-1 mb-1" required>
                                    <option value="">Select evaluator</option>
                                    ${evaluators_options}
                                </select>
                            </div>
                            <div class="form-group text-start dynamic_fields WS8641_fields" style="display:none;">
                                <label for="rapporteur_report">Rapporteur Report</label>
                                <input id="rapporteur_report" type="file" accept="application/pdf" class="form-control swal2-input mt-1 mb-1" />

                                <label for="is_upload_revised_proposal"><input type="checkbox" id="is_upload_revised_proposal" /> Allow participient to upload revised proposal</label>
                            </div>
                            <div class="form-group text-start">
                                <label for="note">Note</label>
                                <textarea id="note" class="swal2-textarea mt-1 mb-1" rows="2" placeholder="Enter note" required></textarea>
                            </div>
                            <div class="form-group text-start dynamic_fields WS0352_fields" style="display:none;">
                                <label for="reason">Reason for Rejection</label>
                                <textarea id="reason" class="swal2-textarea mt-1 mb-1" rows="2" placeholder="Enter reason"></textarea>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                        preConfirm: () => {
                            const current_status = Swal.getPopup().querySelector(
                                '#current_status').value;
                            const note = Swal.getPopup().querySelector('#note').value;
                            const reason = Swal.getPopup().querySelector('#reason').value;
                            const no_of_plagiarism_percent = Swal.getPopup().querySelector(
                                '#no_of_plagiarism_percent').value;
                            const evaluator_one = Swal.getPopup().querySelector(
                                '#evaluator_one').value;
                            const evaluator_two = Swal.getPopup().querySelector(
                                '#evaluator_two').value;
                            const rapporteur_report = Swal.getPopup().querySelector(
                                '#rapporteur_report').files[0];
                            const notify_user = Swal.getPopup().querySelector(
                                '#is_upload_revised_proposal').checked;

                            // Validation logic
                            let errors = [];

                            if (!current_status) {
                                errors.push('Please select a status.');
                            }

                            // Validate no_of_plagiarism_percent as an integer
                            if (no_of_plagiarism_percent && !Number.isInteger(Number(
                                    no_of_plagiarism_percent))) {
                                errors.push('Percent of Plagiarism must be an integer.');
                            }

                            // Check if evaluators are required
                            if ($('.WS7221_fields').is(':visible')) {
                                if (!evaluator_one) {
                                    errors.push('First Evaluator is required.');
                                }
                                if (!evaluator_two) {
                                    errors.push('Second Evaluator is required.');
                                }
                            }

                            // Validate rapporteur_report is PDF
                            if (rapporteur_report && rapporteur_report.type !==
                                'application/pdf') {
                                errors.push('Rapporteur Report must be a PDF file.');
                            }

                            // Check for HTML or script tags in note and reason
                            const htmlRegex = /<\/?[^>]+(>|$)/;
                            if (htmlRegex.test(note)) {
                                errors.push('Note cannot contain HTML.');
                            }
                            if (htmlRegex.test(reason)) {
                                errors.push('Reason cannot contain HTML.');
                            }

                            if (errors.length > 0) {
                                Swal.showValidationMessage(errors.join('<br>'));
                                return false;
                            }

                            return {
                                current_status,
                                note,
                                reason,
                                no_of_plagiarism_percent,
                                evaluator_one,
                                evaluator_two,
                                rapporteur_report,
                                notify_user
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let formData =
                        new FormData(); // Use FormData object to handle form data properly
                            formData.append('id', id);
                            formData.append('status', result.value.current_status);
                            formData.append('note', result.value.note);
                            formData.append('reason', result.value.reason);
                            formData.append('no_of_plagiarism_percent', result.value
                                .no_of_plagiarism_percent || '');
                            formData.append('evaluator_one', result.value.evaluator_one || '');
                            formData.append('evaluator_two', result.value.evaluator_two || '');
                            formData.append('notify_user', result.value.notify_user ? 1 : 0);
                            formData.append('type', 'Report');

                            if (result.value
                                .rapporteur_report) { // Append the file if it's available
                                formData.append('rapporteur_report', result.value
                                    .rapporteur_report);
                            }
                            // Update status via AJAX
                            updateStatus(formData); // Update status via AJAX
                            $('#dataTable').DataTable().destroy();
                            getDatatable();
                        }
                    });

                    // Show/hide the reason field based on the current status selection
                    $(document).on('change', '#current_status', function() {
                        let selectedStatus = $(this).val();
                        $('.dynamic_fields').hide();
                        $('.' + selectedStatus + '_fields').show();
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to fetch status steps', 'error');
                }
            });
        });


        function updateStatus(formData) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('admin.participant.report.update') }}",
                type: 'POST',
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting the content type
                success: function(response) {
                    Swal.fire('Success', 'Status updated successfully', 'success');
                },
                error: function(error) {
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            });
        }
    </script>
@endsection
