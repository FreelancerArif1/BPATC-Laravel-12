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

        .select2-container--default .select2-selection--multiple {
            height: 37.6px !important;
        }
        .select2-container .select2-search--inline .select2-search__field {
            height: unset !important;
        }
        .select2-selection__rendered {
            line-height: 25px !important;
        }
        .select2-container .select2-selection--multiple .select2-selection__rendered {
            display: inline-block;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Research Create</h4>

        <div class="card p-4">
            <form id="createForm" action="{{ route('admin.job.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="col-sm-12">
                    <div class="server_side_error" role="alert">

                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">Add Banner</label>
                    <div class="profile_image_input--container position-relative">
                        <label class="w-100 h-100 rounded overflow-hidden bg-blue-100 cursor-pointer" for="banner">
                            <img class="w-100 h-100 object-fit-cover preview_image"
                                src="{{ asset('assets/img/ui/no-image.png') }}" alt="">
                        </label>
                        <div
                            class="profile_picture_edit_icon--container bg-white position-absolute d-flex flex-column align-items-center justify-content-center rounded-circle shadow">
                            <i class="fa-solid fa-pen text-primary text-12"></i>
                        </div>
                    </div>
                    <input type="file" id="banner" name="banner" class="d-none"
                        onchange="previewImage(this, '#createForm .preview_image')" required>
                </div>
                <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">File</label>
                    <input type="file" name="file" class="form-control" placeholder="File" required>
                </div>
                <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">Memo No</label>
                    <input type="text" name="memo_no" class="form-control" placeholder="Meno No" required>
                </div>
                {{-- <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Title" required>
                </div> --}}
                <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">Subject</label>
                    <textarea type="text" name="subject" class="form-control" placeholder="Subject" required></textarea>
                </div>
                {{-- <div class="form-group">
                    <label for="" class="text-gray-700 fw-medium form-label">Budget</label>
                    <input type="number" name="budget" class="form-control" placeholder="Budget">
                </div> --}}
                <div class="row row-cols-3">
                    <!-- Publish Date -->
                    <div class="form-group">
                        <label for="publish_date" class="text-gray-700 fw-medium form-label">Publish Date</label>
                        <input onfocus="showPicker()" type="datetime-local" name="publish_date" id="publish_date" class="form-control"
                            placeholder="Publish Date" required>
                    </div>
                
                    <!-- Start Date -->
                    <div class="form-group">
                        <label for="start_date" class="text-gray-700 fw-medium form-label">Start Date</label>
                        <input onfocus="showPicker()" type="datetime-local" name="start_date" id="start_date" class="form-control"
                            placeholder="Start Date" required>
                    </div>
                
                    <!-- End Date -->
                    <div class="form-group">
                        <label for="end_date" class="text-gray-700 fw-medium form-label">End Date</label>
                        <input onfocus="showPicker()" type="datetime-local" name="end_date" id="end_date" class="form-control"
                            placeholder="End Date" required>
                    </div>
                </div>
                
                <div class="form-group row">
                    <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
                    <div class="col-sm-4 d-flex align-items-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckDefault"
                                checked>
                        </div>
                    </div>
                </div>

                <div id="workflow__container">

                </div>
                <div class="d-flex justify-content-start">
                    <button type="button" class="btn btn-primary" onclick="insertWorkflow()">Add Workflow</button>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function insertWorkflow() {
            $.ajax({
                url: "{{ route('admin.job.create.insert.workflow') }}",
                type: "get",
                dataType: "json",
                success: function(response) {
                    $('#workflow__container').append(response.html);
                    // $('.select2').select2();
                }
            })
        }

        function addAssessment(assessmentContainer, workFlowNum) {
            $.ajax({
                url: "{{ route('admin.job.create.insert.assessment') }}",
                type: "get",
                data: {
                    workFlowNum: workFlowNum
                },
                dataType: "json",
                success: function(response) {
                    $('#' + assessmentContainer).append(response.html);
                    $('.select2').select2();
                }
            })
        }

        function addAssessmentCriteria(assessmentCriteriaContainer, assessmentTime) {
            $.ajax({
                url: "{{ route('admin.job.create.insert.assessment.criteria') }}",
                type: "get",
                data: {
                    assessmentTime: assessmentTime
                },
                dataType: "json",
                success: function(response) {
                    $('#' + assessmentCriteriaContainer).append(response.html);
                    // $('.select2').select2();
                }
            })
        }
        $(document).ready(function() {
            insertWorkflow();
            $('.select2').select2();
        })
    </script>
@endsection
