@extends('frontend.include.app')
@section('title', 'Apply | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .contact__form--container {
            padding: 20px;
        }
        .form-check .form-check-input:checked{
            background-color: #609513 !important;
        }
    </style>
@endsection
@section('content')
    <section class="job-blog__section position-relative pt-5 pb-5 border-bottom-right-rounded border-bottom-left-rounded"
        id="blogDetailes1">
        <div class="job-blog__overlay"></div>
        <div class="container blogDetailes1">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-12 text-lg-start text-center">
                    <div class="job-blog__content mt-5 mt-lg-0">
                        <div class="mb-3 d-flex justify-content-start align-items-start btn-left__arrow">
                            <button class="btn text-white back-btn" onclick="history.back()"><i class="fa-solid fa-arrow-left mt-1 me-2"></i> Back </button>
                        </div>
                        <div class="mt-3">
                            <h3 class="mb-3 mt-2 pb-1 text-lg-center justify-content-center heading-title">
                                {{ $sub_topic->name }}</h3>
                        </div>

                        <div class="p-4 text-center mx-auto">
                            <p class="mb-lg-4 pb-lg-3 mb-4 text-center heading-paragraph justify-content-center">Operators
                                can deploy any scheduler they desire on existing switches through programmable packet
                                schedulers: they tag packets with ranks (which indicate their priority) and schedule them in
                                the order of these ranks.
                            </p>
                        </div>
                        <div class="date-setup__section text-center">
                            <div class="d-flex justify-content-around align-items-center">
                                <div class="col-lg-8">
                                    <div class="text-white research-sec__date d-inline">
                                        <i class="fa-solid fa-calendar-minus"></i><span class="fs-14 ms-2">Apply Start Date:
                                            {{ date('d/m/Y', strtotime($job->start_date)) }}</span>
                                    </div>
                                    <div class="text-white research-sec__date d-inline ms-4">
                                        <i class="fa-solid fa-calendar-minus"></i><span class="fs-14 ms-2">Apply End Date:
                                            {{ date('d/m/Y', strtotime($job->end_date)) }}</span>
                                    </div>
                                    <div class="d-inline">
                                        <a href="{{ route('jobs.call.for.notice', $job->id) }}"
                                            class="btn btn-download pt-1 pb-1 ps-3 pe-3 ms-2"><i
                                                class="fa-solid fa-download me-1"></i>Download</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form class="row justify-content-center" id="applicationForm" action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data">
            <div class="col-lg-10 col-10 pb-3 mb-5">
                @csrf
                <div class="contact__form--container p-3 mt-lg-0 mt-5 rounded">
                    <h4 class="mainContactTitle text-white">Apply</h4>
                    <hr class="text-white fs-2">
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                    <input type="hidden" name="topic_id" value="{{ $sub_topic->id }}">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-2">
                                <label for="name" class="form-label">Research Topic Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Write your name here" value="{{ $sub_topic->name }}" readonly>
                                @if ($errors->has('name'))
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="mb-2">
                                <label for="formFile" class="form-label">Proposal File <span class="text-danger">*</span></label>
                                <input class="form-control custom-file-input" type="file" name="proposal_file" accept="application/pdf" id="formFile" required>
                                @if ($errors->has('proposal_file'))
                                    <span class="text-danger">{{ $errors->first('proposal_file') }}</span>
                                @endif
                            </div>
                            <div class="mb-2">
                                <label for="file" class="form-label">CV of Researcher's <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="cv_of_researcher" accept="application/pdf" required>
                                @if ($errors->has('cv_of_researcher'))
                                    <span class="text-danger">{{ $errors->first('cv_of_researcher') }}</span>
                                @endif
                            </div>
                            <div class="mb-2">
                                <label for="file" class="form-label">Research Team <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="research_team" accept="application/pdf" required>
                                @if ($errors->has('research_team'))
                                    <span class="text-danger">{{ $errors->first('research_team') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-3 col-2 pb-3">
                            <b class="text-white">Criteria For Proposal</b>
                            <div class="contact__input--container">
                                @if($criterias)
                                    @foreach ($criterias as $key => $val)
                                        <div class="form-check">
                                            <input class="form-check-input criteria_checkbox" name="criteria_checkbox[{{$val}}][]" type="checkbox" id="{{$val}}_checkbox">
                                            <label class="form-check-label text-white" for="{{$val}}_checkbox">
                                                {{ ucwords(str_replace('_', ' ', $val)) }}
                                            </label>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mb-0">
                            <label for="" class="text-white">Add research team details:</label>
                            <a href="" onclick="addRow('team_area', this, event);" class="rounded border border-white"><i
                                    class="fa-solid fa-plus br-5 p-1 fw-bold text-white"></i></a>
                        </div>
                        <div class="col-lg-12">
                            <div class="d-flex gap-1 team_area mt-1">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="team_name[]" placeholder="Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="team_designation[]" placeholder="Designation" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="team_phone[]" placeholder="Phone" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" name="team_email[]" placeholder="Email" autocomplete="off">
                                </div>
                                <div class="form-group align-items-center d-flex">
                                    <a href="" onclick="removeRow(this, event);"
                                        class="bg-danger rounded border border-danger"><i
                                            class="fa-solid fa-xmark p-1 br-5 text-white"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 text-center">
                    <button type="submit" class="btn btn-outline-success btn-apply text-white fs-6 rounded pt-1 pb-1 ps-3 pe-3">Apply</button>
                </div>
            </div>
        </form>
    </section>
@endsection
@section('script')
    <script>
        document.getElementById('applicationForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission
            let unchecked = false;

            // Select all checkboxes within the form
            const checkboxes = document.querySelectorAll('.criteria_checkbox');

            // Check if all checkboxes are checked
            checkboxes.forEach(function(checkbox) {
                if (!checkbox.checked) {
                    unchecked = true; // If any checkbox is unchecked
                }
            });

            if (unchecked) {
                // If not all checkboxes are checked, show SweetAlert
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Submission',
                    text: 'Your application will be rejected af you don\'t select all criteria !',
                });
            } else {
                // If all checkboxes are checked, submit the form
                document.getElementById('applicationForm').submit();
            }
        });

        function addRow(className, element, event) {
            event.preventDefault();

            // Get the first row element in the team_area
            var row = document.querySelector('.' + className).cloneNode(true);

            // Clear the input values in the cloned row
            row.querySelectorAll('input').forEach(input => input.value = '');

            // Append the cloned row to the container
            document.querySelector('.' + className).parentNode.appendChild(row);
        }

        function removeRow(element, event) {
            event.preventDefault();

            // Only remove the row if there is more than one row present
            if (document.querySelectorAll('.team_area').length > 1) {
                element.closest('.team_area').remove();
            }
        }
        // $('.back-btn').click(function(){
        //     window.location.href = "{{route('/')}}"
        // })
    </script>
@endsection
