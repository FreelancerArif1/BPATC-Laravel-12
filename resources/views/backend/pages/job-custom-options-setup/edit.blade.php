<form id="editForm">
    @csrf
    <input type="hidden" name="id" value="{{ $job_custom->id }}">
 
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Resource Setup</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="col-sm-12">
            <div class="server_side_error" role="alert">

            </div>
        </div>
     
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Parent Resource</label>
            <input type="text" name="parent_options" class="form-control" value="{{ $job_custom->ancestorCustomOption->value }}" readonly>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Child Resource</label>
            <input type="text" name="child_options" value="{{ $job_custom->customOption->name }}" class="form-control" readonly required>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Title</label>
            <input type="text" name="child_option_values" value="{{ $job_custom->custom_option_values }}" class="form-control"  required>
        </div>
       
    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="editSubmitBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
