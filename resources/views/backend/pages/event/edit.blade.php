<form id="editUserForm" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Workflow</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="row">
            <input type="text" name="id" hidden value="{{ $event->id }}" id="id">
            <div class="col-lg-6 form-group">
                <label for="title">Event Title</label>
                <input type="text" name="title" value="{{ $event->title }}" id="title" class="form-control" placeholder="Event Title" required>
            </div>
            <div class="col-lg-6 form-group">
                <label for="job_id">Research</label>
                <select name="job_id" id="job_id" class="form-control" required>
                    <option value="" selected>Select Research</option>
                    @foreach ($jobs as $job)
                        <option value="{{ $job->id }}" {{ $event->job_id == $job->id ? 'selected' : '' }}>{{ $job->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-12 form-group">
                <label for="description">Description</label>
                <textarea name="description" value="" class="form-control" id="description" cols="30" rows="10">{{ $event->description }}</textarea>
            </div>
            <div class="col-lg-6 form-group">
                <label for="start_date">Start Date-Time</label>
                <input type="text" name="start_date" value="{{ $event->start_date }}" class="form-control datetimepicker" id="start_date" placeholder="Start Date" required>
            </div>
            <div class="col-lg-6 form-group">
                <label for="end_date">End Date-Time</label>
                <input type="text" name="end_date" value="{{ $event->end_date }}" class="form-control datetimepicker" id="end_date" placeholder="End Date" required>
            </div>
            <div class="col-lg-12 form-group">
                <label for="location">Location</label>
                <input type="text" name="location" value="{{ $event->location }}" id="location" class="form-control"
                    placeholder="Event Location" required>
            </div>
            <div class="col-lg-6 form-group">
                <label for="banner">Banner</label>
                @if ($event->banner)
                <img src="{{ asset('uploads/eventBanner/'. $event->banner) }}" alt="Event Banner" id="banner-preview" style="max-width: 100%; display: block;">
                <button type="button" class="btn btn-danger mt-2" id="remove-banner">Remove Banner</button>
                @else
                <img src="#" alt="Event Banner" id="banner-preview" style="max-width: 100%; display: none;">
                <button type="button" class="btn btn-danger mt-2" id="remove-banner" style="display: none;">Remove Banner</button>
                @endif
                <input type="file" name="banner" id="banner" class="form-control" placeholder="Banner">
            </div>

            <div class="col-lg-6 form-group">
                <label for="status">Status</label>
                <div class="form-check form-switch">
                    <input type="hidden" name="status" value="{{ $event->status }}"> <!-- Hidden field to store the status -->
                    <input class="form-check-input" name="status_checkbox" type="checkbox" id="flexSwitchCheckChecked" {{ $event->status == 1 ? 'checked' : '' }}>
                </div>
            </div>

    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="button" id="editUserBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
