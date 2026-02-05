<form id="editForm">
    @csrf
    <input type="hidden" name="id" value="{{ $job_participant->id }}">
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
            <label for="" class="text-gray-700 fw-medium form-label">Researches</label>
            <select name="job_id" class="form-control" id="job_id" required>
                <option value="">Select Research</option>
                @foreach ($jobs as $job)
                    <option {{ $job_participant->job_id == $job->id ? 'selected' : '' }} value="{{ $job->id }}">{{ $job->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Participants</label>
            <select name="participant_id" class="form-control" id="participant_id" required>
                <option value="">Select Participant</option>
                @foreach ($participants as $participant)
                    <option {{ $job_participant->participant_id == $participant->id ? 'selected' : '' }} value="{{ $participant->id }}">{{ $participant->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">File</label>
            <input type="file" name="file" class="form-control" placeholder="File">
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="editSubmitBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
