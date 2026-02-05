{{-- Suboptions Workflow Setup --}}
<div id="workflow_{{ $time }}" class="p-3 mb-3 row border rounded">
    <div class="col-12">
        <h5 class="mb-4">Sub Options Workflow</h5>

        <div class="container">
            <div class="row">
                <div class="col-8" id="dynamic-fields-container">
                    <!-- Initial form group -->
                    <div class="form-group d-flex align-items-center">
                        <label for="" class="text-gray-700 fw-medium form-label mr-2">Option Name</label>
                        <input type="text" name="custom_option_value[{{ $time }}]" class="form-control mr-2" placeholder="Topic Name" required>
                        <button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>
                        <button type="button" class="btn btn-success ms-2" id="btnAddField"><i class="fa-solid fa-plus"></i></button>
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
        // add field button click event
        $('#btnAddField').on('click', function() {
            var time = Date.now(); 
            // create a new form group
            var newField = $('<div class="form-group d-flex">' +
                '<label for="" class="text-gray-700 fw-medium form-label mr-2">Topic Name</label>' +
                '<input type="text" name="custom_option_value[' + time + ']" class="form-control mr-2" placeholder="Field Name" required>' +
                '<button type="button" class="btn btn-primary btn-remove ms-3"><i class="fa-solid fa-minus"></i></button>' + 
                '</div>');
            $('#dynamic-fields-container').append(newField);
        });

        // Remove field button click event (delegated to dynamically added buttons)
        $('#dynamic-fields-container').on('click', '.btn-remove', function() {
            $(this).closest('.form-group').remove(); 
        });
    });
</script>
