{{-- Suboptions Workflow Setup --}}
<div class="card p-4">
    <div class="container-fluid px-4">
        <div class="row">
            {{-- button section for next grid rules section --}}
            <div class="col-md-12 text-end">
                <div class="form-group mt-4">
                    <button type="button" class="btn btn-primary btn-remove ms-3" id="btnRulesGrid"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
            <div id="workflow_{{ $time }}" class="p-3 mb-3 row ">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="ancestor_custom_option_code" class="text-gray-700 fw-medium form-label">Option</label>
                        <select name="ancestor_custom_option_code[{{ $time}}]" id="ancestor_custom_code_topic" class="form-control" required>
                            <option value="" disabled selected>Please select option</option>
                            @if (isset($custom_options_data_options_with_topic))
                                @foreach($custom_options_data_options_with_topic as $option)
                                    <option value="{{ $option->value }}">{{ $option->value }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

            

                {{-- available topics --}}
                <div class="row">
                    <div class="col-md-10" id="topic-section"></div>
                    {{-- button section for next grid rules section --}}
                    <div id="displayTopicAddBtn" style="display: none" class="col-md-2 mt-3">
                        <button type="button" class="btn btn-primary btn-remove ms-3 mt-3" id="btnTopicAddOption"><i class="fa-solid fa-plus"></i></button>
                    </span>
                </div>
             
               
                {{-- Suboption Select Section --}}
                <div class="suboptionTopicSelectFields" style="display: none">
                    <h5 class="mb-4">Add Topics Here</h5>
                    <div class="container">
                        <div class="row">
                            <div class="col-8" id="dynamic-fields-container-topic">
                                <!-- Initial form group -->
                                <div class="form-group d-flex align-items-center">
                                    <label for="" class="text-gray-700 fw-medium form-label mr-2">Topic Name</label>
                                    <input type="text" name="custom_option_values[{{ $time }}][]" class="form-control mr-2" placeholder="Topic Name" required>
                                    <button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>
                                    <button type="button" class="btn btn-success ms-2" id="btnTopciField"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    
                </div>
            </div>
        </div>
        
    </div>

<style>
    .form-group {
        margin-bottom: 15px;
    }
    .form-label {
        flex: 0 0 150px;
        max-width: 150px;
    }
    .form-control {
        flex: 1 1 auto;
    }
    .btn-remove {
        flex: 0 0 auto;
    }
</style>
<script>
    $(document).ready(function(){
        let customOptionsDataOptionsName = @json($custom_options_data_options_with_topic_name);
        console.log(customOptionsDataOptionsName);
        $('#ancestor_custom_code_topic').on('change', function(event) {
            renderSelectedOptionsDropdownOnOptionTopicSelected(event, customOptionsDataOptionsName);
            $('#displayTopicAddBtn').css('display', 'block');
            $('#btnTopicAddOption').on('click', function(event){
                $('.suboptionTopicSelectFields').toggle();
            })
            $('#btnRulesGrid').on('click', function(event){
                event.preventDefault(); 
                console.log(11);
                insertRulesGrid();
            });
        });

        // rules grid setup
        function insertRulesGrid() {
            $.ajax({
                url: "{{ route('admin.job.custom.options.setup.rules.option') }}",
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
        
        function renderSelectedOptionsDropdownOnOptionTopicSelected(event, customOptionsDataOptionsName) {
            let ancestorCustomCode = {{ $time }};

            let topicSelect = $('<div class="form-group">' +
                '<label for="custom_option_code" class="text-gray-700 fw-medium form-label">Select Topic</label>' +
                '<select name="custom_option_code[' + {{ $time }} + '][]" id="custom_option_code" class="form-control" required>' +
                    '<option value="" disabled selected>Please select</option>' +
                '</select>' +
            '</div>');

            // Append options to the select element
            $.each(customOptionsDataOptionsName, function(index, option) {
                topicSelect.find('select').append(
                    $('<option></option>').attr('value', option.name).text(option.name)
                );
            });
            
            $('#topic-section').html(topicSelect);
            return true;
        }


        // add field button click event
        $('#btnTopciField').on('click', function() {
            let ancestorCustomCode = {{ $time }};
            // create a new form group
            var newField = $('<div class="form-group d-flex">' +
                '<label for="" class="text-gray-700 fw-medium form-label mr-2">Topic Name</label>' +
                '<input type="text" name="custom_option_values[' + {{ $time }} + '][]" class="form-control mr-2" placeholder="Field Name" required>' +
                '<button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>' + 
                '</div>');
            $('#dynamic-fields-container-topic').append(newField);
        });

        // Remove field button click event (delegated to dynamically added buttons)
        $('#dynamic-fields-container-topic').on('click', '.btn-remove', function() {
            $(this).closest('.form-group').remove(); 
        });
    });

    
</script>
