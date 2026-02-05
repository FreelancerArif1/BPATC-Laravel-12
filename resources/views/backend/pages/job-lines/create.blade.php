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
        #btnSuboption {
            display: none; /* Initially hide the button */
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Job Custom Options Setups Create</h4>

        <div class="card p-4">
            <div class="container">
                <div class="row">
                    <form id="createForm" action="{{ route('admin.job.custom.lines.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-sm-12">
                            <div class="server_side_error" role="alert">

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="year" class="text-gray-700 fw-medium form-label">Year</label>
                                    <span style="color: red">*</span>
                                    <select name="year" id="year" class="form-control" required>
                                        <option value="" disabled selected>Please select year</option>
                                        @if (isset($years_data))
                                            @foreach($years_data as $option)
                                                <option value="{{ $option->year }}">{{ $option->year }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div >
                        @php
                            $time = time();
                        @endphp

                        <div class="row">
                            {{-- Render Topics --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_code_topic" class="text-gray-700 fw-medium form-label">Available Topic</label>
                                    <span style="color: red">*</span>
                                    <div id="custom_option_code_topic_section">
                                        <select name="custom_option_code[{{ $time }}][]" id="custom_option_code_topic" class="form-control" required>
                                            <option value="" disabled selected>Please select topic</option>
                                            {{-- The options will be dynamically populated here --}}
                                        </select>
                                    </div>
                                 
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_code" class="text-gray-700 fw-medium form-label">Available Terms</label>
                                    <span style="color: red">*</span>
                                    <div id="custom_option_code_terms_section">
                                        <select name="custom_option_code[{{ $time }}][]" id="custom_option_code_terms" class="form-control" required>
                                            <option value="" disabled selected>Please select terms</option>
                                            {{-- @if (isset($terms_with_values))
                                                @foreach($terms_with_values as $option)
                                                    <option value="{{ $option['custom_option_code'] }}">{{ $option['custom_option_code'] }}</option>
                                                @endforeach
                                            @endif --}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_code" class="text-gray-700 fw-medium form-label">Available Rules</label>
                                    <span style="color: red">*</span>
                                    <select name="custom_option_code[{{ $time }}][]" id="custom_option_code_rules" class="form-control" required>
                                        <option value="" disabled selected>Please select rules</option>
                                        {{-- @if (isset($rules_with_values))
                                            @foreach($rules_with_values as $option)
                                                <option value="{{ $option['custom_option_code'] }}">{{ $option['custom_option_code'] }}</option>
                                            @endforeach
                                        @endif --}}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Render Sub Options --}}
                       
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_values_topic" class="text-gray-700 fw-medium form-label">Available Subtopic</label>
                                    <span style="color: red">*</span>
                                    <select name="custom_option_values[{{ $time }}][]" id="custom_option_values_topic" class="form-control" required multiple>
                                        <option value="" disabled selected>Please select subtopic</option>
                                        {{-- The options will be dynamically populated here --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_values" class="text-gray-700 fw-medium form-label">Available Subterms</label>
                                    <span style="color: red">*</span>
                                    <select name="custom_option_values[{{ $time }}][]" id="custom_option_values_terms" class="form-control" required multiple>
                                        <option value="" disabled selected>Please select subterms</option>
                                        {{-- @if (isset($terms_with_values))
                                            @foreach($terms_with_values as $option)
                                                <optgroup label="{{ $option['custom_option_code'] }}">
                                                    @foreach($option['custom_option_values'] as $value)
                                                        <option value="{{ $value }}">{{ $value }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        @endif --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="custom_option_values" class="text-gray-700 fw-medium form-label">Available Subrules</label>
                                    <span style="color: red">*</span>
                                    <select name="custom_option_values[{{ $time }}][]" id="custom_option_values_rules" class="form-control" required multiple>
                                        <option value="" disabled selected>Please select subrules</option>
                                        {{-- @if (isset($rules_with_values))
                                            @foreach($rules_with_values as $option)
                                                <optgroup label="{{ $option['custom_option_code'] }}">
                                                    @foreach($option['custom_option_values'] as $value)
                                                        <option value="{{ $value }}">{{ $value }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        @endif --}}
                                    </select>
                                </div>
                            </div>
                        </div>

                        
                        {{-- topic options grid --}}
                        <div class="form-group" id="customTopicGridSection">
                        </div>

                        {{-- rules options grid --}}
                        <div class="form-group" id="rulesGridSection">
                        </div>

                        {{-- rules options grid --}}
                        <div class="form-group" id="termsGridSection">
                        </div>
        
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary w-100">Add Setup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>

        
        $(document).ready(function(event) {

            $('#year').on('change', function(event) {
                renderSelectedOptionsDropdownOnYearSelected(this);
            });
            $('#custom_option_code_topic').on('change', function() {
                renderSelectedOptionsDropdownOnTopicSelected(this);
            });
            $('#custom_option_code_terms').on('change', function() {
                renderSelectedOptionsDropdownOnTermsSelected(this);
            });
            $('#custom_option_code_rules').on('change', function() {
                renderSelectedOptionsDropdownOnRulesSelected(this);
            });
    
        });

        function renderSelectedOptionsDropdownOnYearSelected(referenced_obj) {
            let selectedYear = $(referenced_obj).val();
            
            // Send an AJAX request to filter data by year
            $.ajax({
                url: "{{ route('admin.job.custom.lines.form') }}",
                method: 'GET',
                data: { year: selectedYear },
                success: function(response) {
                    // Clear existing options
                    let optionSelectTopic = $('#custom_option_code_topic');
                    let optionSelectTerms = $('#custom_option_code_terms');
                    let optionSelectRules = $('#custom_option_code_rules');

                    // Append options to the select element
                    if (response.available_topic.length > 0) {
                        $.each(response.available_topic, function(index, option) {
                            optionSelectTopic.append(
                                $('<option></option>').attr('value', option.custom_option_code).text(option.custom_option_code)
                            );
                        });
                    }
                    if (response.available_terms.length > 0) {
                        $.each(response.available_terms, function(index, option) {
                            optionSelectTerms.append(
                                $('<option></option>').attr('value', option.custom_option_code).text(option.custom_option_code)
                            );
                        });
                    }
                    if (response.available_rules.length > 0) {
                        $.each(response.available_rules, function(index, option) {
                            optionSelectRules.append(
                                $('<option></option>').attr('value', option.custom_option_code).text(option.custom_option_code)
                            );
                        });
                    }
                },
                error: function(xhr) {
                    // Handle error
                    console.log(xhr.responseText);
                }
            });

            return true;
        }

        function renderSelectedOptionsDropdownOnTopicSelected(referenced_obj) {
            let selectedTopic = $(referenced_obj).val();
            let selectedYear = $('#year').val();

            $.ajax({
                url: "{{ route('admin.job.custom.lines.form') }}",
                method: 'GET',
                data: {
                    custom_option_code_topic: selectedTopic,
                    year: selectedYear,
                },
                success: function(response) {
                    // Clear existing options
                    let optionSelect = $('#custom_option_values_topic');


                    console.log(response);

                    // Append options to the select element
                    if (response.topics_with_values.length > 0) {
                        $.each(response.topics_with_values, function(index, topic) {
                            $.each(topic.custom_option_values, function(i, value) {
                                optionSelect.append(
                                    $('<option></option>').attr('value', value).text(value)
                                );
                            });
                        });
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });

            return true;
        }
        function renderSelectedOptionsDropdownOnTermsSelected(referenced_obj) {
            let selectedTerm = $(referenced_obj).val();
            let selectedYear = $('#year').val();

            $.ajax({
                url: "{{ route('admin.job.custom.lines.form') }}",
                method: 'GET',
                data: {
                    custom_option_code_terms: selectedTerm,
                    year: selectedYear,
                },
                success: function(response) {
                    // Clear existing options
                    let optionSelect = $('#custom_option_values_terms');
         
                    if (response.terms_with_values.length > 0) {
                        $.each(response.terms_with_values, function(index, topic) {
                            $.each(topic.custom_option_values, function(i, value) {
                                optionSelect.append(
                                    $('<option></option>').attr('value', value).text(value)
                                );
                            });
                        });
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });

            return true;
        }
        function renderSelectedOptionsDropdownOnRulesSelected(referenced_obj) {
            let selectedRule = $(referenced_obj).val();
            let selectedYear = $('#year').val();

            $.ajax({
                url: "{{ route('admin.job.custom.lines.form') }}",
                method: 'GET',
                data: {
                    custom_option_code_rules: selectedRule,
                    year: selectedYear,
                },
                success: function(response) {
                    // Clear existing options
                    let optionSelect = $('#custom_option_values_rules');


                    // Append options to the select element
                    if (response.rules_with_values.length > 0) {
                        $.each(response.rules_with_values, function(index, topic) {
                            $.each(topic.custom_option_values, function(i, value) {
                                optionSelect.append(
                                    $('<option></option>').attr('value', value).text(value)
                                );
                            });
                        });
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });

            return true;
        }

    </script>
@endsection
