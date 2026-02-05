<form id="editPreferenceForm" method="POST">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Preference</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="row">
            <input type="text" name="id" hidden value="{{ $data->id }}" id="id">
            {{-- <div class="col-lg-6 form-group">
                <label for="title">Event Title</label>
                <input type="text" name="title" id="title" value="{{ $data->title }}" class="form-control" placeholder="Event Title" required>
            </div> --}}
            <div class="col-12 pb-3 form-group">
                <label for="title" class="pb-2">Title</label>
                <input type="text" name="title" id="title" class="add-input form-control" placeholder="Title"  value="{{ $data->title }}" >
            </div>
            <div class="col-12 pb-3 form-group">
                <label for="short_description" class="pb-2">Short Description</label>
                <input type="text" id="short_description" name="short_description"  class="add-input form-control" placeholder="Short Description" title="short_description" value="{{ $data->short_description }}">
            </div>
            <div class="col-12 pb-3 form-group">
                <label for="description" class="pb-2">Description</label>
                <textarea id="description" name="description" placeholder="Description" class="description form-control" rows="6">{{ $data->description }}</textarea>
            </div>
            {{-- <div class="col-12 pb-3">
                <label for="slug" class="pb-2">Slug</label>
                <input type="text" name="slug" class="add-input" placeholder="Slug" value="{{ old('slug') }}">
            </div> --}}
            <div class="col-12 pb-3 form-group">
                <label for="image" class="pb-2">Image</label>
                <input type="file" id="image" name="image" class="pb-3 form-control" onchange="previewImage(this, '#editPreferenceForm  .preference_image')" >
                <img src="{{ asset('uploads/preference-images/' . $data->image) }}" height="80px" width="80px" class="preference_image mt-1 border" alt="">
            </div>

    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="button" id="editPreferenceBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
<script>
    function previewImage(input, previewContainerSelector) {
        var preview = document.querySelector(previewContainerSelector);
   
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';  // Make sure the image is visible
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.style.display = 'none';  // Hide the image if no file is selected
        }
    }
</script>
