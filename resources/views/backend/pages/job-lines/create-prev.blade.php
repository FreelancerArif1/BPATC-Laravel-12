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
                        <div class="col-md-10">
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

                        {{-- topic options grid --}}
                        <div class="form-group" id="customGridSection">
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

        // topic grid setup
        function insertTopicGrid() {
            $.ajax({
                url: "{{ route('admin.job.custom.options.setup.topic.option') }}",
                type: "get",
                dataType: "json",
                success: function(response) {
                    if (response.status === 1) {
                        $('#topicGridSection').append(response.html);
                    } else {
                        alert('Error: Invalid response status');
                    }
                },
                error: function(xhr, status, error) {
                    alert('AJAX Error:', status, error);
                }
            });
        }


     
        $(document).ready(function() {
       
                event.preventDefault(); 
                if ($('#year').val() === null) {
                    alert('The year field is empty');
                } else {
                    renderSelectedOptionsDropdownOnYearSelected();
                }
      

            // Setup on date
            // if (renderSelectedOptionsDropdownOnYearSelected()) {
            //     // Ensure the topic select element is populated and then show the button
            //     $('#topic-section').on('change', '#topic', function(event) {
            //         // Show the hidden button
            //         $('#btnSuboption').show();
            //         // Initialize select2 (if needed)
            //         insertWorkflow();
            //         $('.select2').select2();
            //     });
            
            // }
        });

        // function renderSelectedOptionsDropdownOnYearSelected() {
        //     $('#year').on('change', function(event) {
        //         let customOptionsDataOptionsType = @json($custom_filtered_data ?? '');
        //         let optionSelect = $('<div class="form-group">' +
        //             '<label for="custom_option_code" class="text-gray-700 fw-medium form-label">Select Option</label>' +
        //             '<select name="custom_option_code" id="custom_option_code" class="form-control" required>' +
        //                 '<option value="" disabled selected>Please select</option>' +
        //             '</select>' +
        //         '</div>');

        //         // Append options to the select element
        //         $.each(customOptionsDataOptionsType, function(index, option) {
        //             optionSelect.find('select').append(
        //                 $('<option></option>').attr('value', option.year).text(option.year)
        //             );
        //         });
                
        //         $('#customGridSection').html(optionSelect);

        //         // Bind the change event to the new select element
        //         // $('#custom_option_code').on('change', function() {
        //         //     let selectedValue = $(this).val();
        //         //     if(selectedValue === 'Topic'){
        //         //         renderSelectedOptionsDropdownOnOptionTopicSelected();
        //         //     } else if(selectedValue === 'Rules'){
        //         //         renderSelectedOptionsDropdownOnOptionRulesSelected();
        //         //     }else if(selectedValue === 'Terms'){
        //         //         renderSelectedOptionsDropdownOnOptionTermsSelected();
        //         //     }
        //         // });
        //     });
        //     return true;
        // }


        // function renderSelectedOptionsDropdownOnOptionTopicSelected() {
        //     $('#option-section').on('change', '#option', function(event) {
        //         let topicSelect = $('<div class="form-group">' +
        //             '<label for="topic" class="text-gray-700 fw-medium form-label">Select Topic</label>' +
        //             '<select name="topic" id="topic" class="form-control" required>' +
        //                 '<option value="" disabled selected>Please select</option>' +
        //             '</select>' +
        //         '</div>');

        //         // Append options to the select element
        //         $.each(customOptionsDataOptionsName, function(index, option) {
        //             topicSelect.find('select').append(
        //                 $('<option></option>').attr('value', option.name).text(option.name)
        //             );
        //         });
                
        //         $('#topic-section').html(topicSelect);
        //     });

        //     return true;
        // }
        // function renderSelectedOptionsDropdownOnOptionRulesSelected() {
        //     $('#option-section').on('change', '#option', function(event) {
        //         let topicSelect = $('<div class="form-group">' +
        //             '<label for="topic" class="text-gray-700 fw-medium form-label">Select Rules</label>' +
        //             '<select name="topic" id="topic" class="form-control" required>' +
        //                 '<option value="" disabled selected>Please select</option>' +
        //             '</select>' +
        //         '</div>');

        //         // Append options to the select element
        //         $.each(customOptionsDataOptionsWithTerms, function(index, option) {
        //             topicSelect.find('select').append(
        //                 $('<option></option>').attr('value', option.name).text(option.name)
        //             );
        //         });
                
        //         $('#topic-section').html(topicSelect);
        //     });
                
        //     return true;
        // }
        // function renderSelectedOptionsDropdownOnOptionTermsSelected() {
        //     $('#option-section').on('change', '#option', function(event) {
        //         let topicSelect = $('<div class="form-group">' +
        //             '<label for="topic" class="text-gray-700 fw-medium form-label">Select Rules</label>' +
        //             '<select name="topic" id="topic" class="form-control" required>' +
        //                 '<option value="" disabled selected>Please select</option>' +
        //             '</select>' +
        //         '</div>');

        //         // Append options to the select element
        //         $.each(customOptionsDataOptionsWithRules, function(index, option) {
        //             topicSelect.find('select').append(
        //                 $('<option></option>').attr('value', option.name).text(option.name)
        //             );
        //         });
                
        //         $('#topic-section').html(topicSelect);
        //     });
                
        //     return true;
        // }

        // function renderSelectedOptionsInputOptionAdded() {
        //     $('#option-section').on('change', '#option', function(event) {
        //         // Setup custom option value
        //         var customOptionTopicOption = @json($custom_options_data_options_name);

        //         let topicSelect = $('<div class="form-group">' +
        //             '<label for="topic" class="text-gray-700 fw-medium form-label">Select Option</label>' +
        //             '<select name="topic" id="topic" class="form-control" required>' +
        //                 '<option value="" disabled selected>Please select</option>' +
        //             '</select>' +
        //         '</div>');

        //         // Append options to the select element
        //         $.each(customOptionTopicOption, function(index, option) {
        //             topicSelect.find('select').append(
        //                 $('<option></option>').attr('value', option.name).text(option.name)
        //             );
        //         });
                
        //         $('#topic-section').html(topicSelect);
        //     });

        //     return true;
        // }
    </script>
@endsection
