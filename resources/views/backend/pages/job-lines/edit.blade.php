<form id="editForm">
    @csrf
    <input type="hidden" name="id" value="{{ $job->id }}">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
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
            <label for="" class="text-gray-700 fw-medium col-form-label">Add Image</label>
                <div class="profile_image_input--container position-relative">
                    <label class="w-100 h-100 overflow-hidden bg-blue-100 cursor-pointer"
                        for="edit_profile_image">
                        <img class="w-100 h-100 object-fit-cover preview_image"
                            src="{{ $job->banner ? asset($job->banner) : asset('assets/img/ui/no-image.png') }}" alt="">
                        <input type="file" id="edit_profile_image" name="banner"
                            class="form-control d-none" placeholder="Name" onchange="previewImage(this, '#editForm .preview_image')">
                    </label>
                    <div
                        class="profile_picture_edit_icon--container bg-white position-absolute d-flex flex-column align-items-center justify-content-center rounded-circle shadow">
                        <i class="fa-solid fa-pen text-primary text-12"></i>
                    </div>
                </div>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">File</label>
            <input type="file" name="file" class="form-control" placeholder="File">
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Title</label>
            <input type="text" name="title" value="{{ $job->title }}" class="form-control" placeholder="Title" required>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Description</label>
            <textarea type="text" name="description" class="form-control" placeholder="Description" required>{{ $job->description }}</textarea>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Budget</label>
            <input type="number" name="budget" value="{{ $job->budget }}" class="form-control" placeholder="Budget" required>
        </div>
        <div class="row row-cols-3">
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">Publish Date</label>
                <input onfocus="showPicker()" type="date" name="publish_date" value="{{ $job->publish_date }}" class="form-control"
                    placeholder="Publish Date" required>
            </div>
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">Start Date</label>
                <input onfocus="showPicker()" type="datetime-local" name="start_date" value="{{ $job->start_date }}" class="form-control"
                    placeholder="Start Date" required>
            </div>
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">End Date</label>
                <input onfocus="showPicker()" type="datetime-local" name="end_date" value="{{ $job->end_date }}" class="form-control"
                    placeholder="End Date" required>
            </div>
        </div>
        <div class="form-group  row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
            <div class="col-sm-4 d-flex align-items-center">
                <div class="form-check form-switch">
                    <input {{ $job->status ? 'checked' : '' }} class="form-check-input" type="checkbox" name="status"
                        id="flexSwitchCheckDefault">
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="editSubmitBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
