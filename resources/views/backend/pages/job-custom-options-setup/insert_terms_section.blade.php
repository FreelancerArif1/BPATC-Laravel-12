{{-- Suboptions Workflow Setup --}}
<div class="card p-4 mt-3">
    <div class="container-fluid px-4">
        <div id="workflow_{{ $time }}" class="p-3 mb-3 row ">
            <div class="col-md-10">
                <div class="form-group">
                    <label for="ancestor_custom_option_code" class="text-gray-700 fw-medium form-label">Option</label>
                    <select name="ancestor_custom_option_code[{{ $time}}]" id="ancestor_custom_code_terms" class="form-control" required>
                        <option value="" disabled selected>Please select option</option>
                  
                        @if (isset($custom_options_data_options_with_term))
                            @foreach($custom_options_data_options_with_term as $option)
                                <option value="{{ $option->value }}">{{ $option->value }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            {{-- button section for next grid rules section --}}
            {{-- <div class="col-md-2 mt-2">
                <div class="form-group mt-4">
                    <button type="button" class="btn btn-primary btn-remove ms-3" id="btnTermsGrid"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div> --}}

             {{-- available topics --}}
             <div class="row">
                <div class="col-md-10" id="terms-section"></div>
                {{-- button section for next grid rules section --}}
                <div id="displayTermAddBtn" style="display: none" class="col-md-2 mt-3">
                    <button type="button" class="btn btn-primary btn-remove ms-3 mt-3" id="btnRulesTermOption"><i class="fa-solid fa-plus"></i></button>
                </span>
            </div>

            
            <div class="suboptionTermsSelectFields" style="display: none">
                <h5 class="mb-4">Add Terms Here</h5>

                <div class="container">
                    <div class="row">
                        <div class="col-8" id="dynamic-fields-container-term">
                            <!-- Initial form group -->
                            <div class="form-group d-flex align-items-center">
                                <label for="" class="text-gray-700 fw-medium form-label mr-2">Terms Name</label>
                                <input type="text" name="custom_option_values[{{ $time }}][]" class="form-control mr-2" placeholder="Terms Name" required>
                                <button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>
                                <button type="button" class="btn btn-success ms-2" id="btnTermAddField"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
                    {{-- <div class="form-group">
                        <label for="" class="text-gray-700 fw-medium form-label">Workflow Description</label>
                        <input type="text" name="workflow_description[{{ $time }}]" class="form-control"
                            placeholder="Workflow Description" required>
                    </div> --}}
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
        let customOptionsDataOptionsName = @json($custom_options_data_options_with_terms_name);
        console.log(customOptionsDataOptionsName);
        $('#ancestor_custom_code_terms').on('change', function(event) {
            console.log(1111);
            $('#displayTermAddBtn').css('display', 'block');
            $('#btnRulesTermOption').on('click', function(event){
                $('.suboptionTermsSelectFields').toggle();
            })
            renderSelectedOptionsDropdownOnOptionTermsSelected(event, customOptionsDataOptionsName);
        });

        function renderSelectedOptionsDropdownOnOptionTermsSelected(event, customOptionsDataOptionsName) {
            let ancestorCustomCode = {{ $time }};
            let topicSelect = $('<div class="form-group">' +
                '<label for="custom_option_code" class="text-gray-700 fw-medium form-label">Select Term</label>' +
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
            
            $('#terms-section').html(topicSelect);
            return true;
        }

       


        // add field button click event
        $('#btnTermAddField').on('click', function() {
            // create a new form group
            var newField = $('<div class="form-group d-flex">' +
                '<label for="" class="text-gray-700 fw-medium form-label mr-2">Term Name</label>' +
                '<input type="text" name="custom_option_values[' + {{ $time }} + '][]" class="form-control mr-2" placeholder="Field Name" required>' +
                '<button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>' + 
                '</div>');
            $('#dynamic-fields-container-term').append(newField);
        });

        // Remove field button click event (delegated to dynamically added buttons)
        $('#dynamic-fields-container-term').on('click', '.btn-remove', function() {
            $(this).closest('.form-group').remove(); 
        });
    });


</script>
