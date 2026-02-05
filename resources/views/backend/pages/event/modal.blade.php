<!-- Modal -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createUserForm" action="">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Event</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        {{-- <i class="fa-solid fa-xmark"></i> --}}
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 form-group">
                            <label for="title">Event Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Event Title" required>
                        </div>
                        <div class="col-lg-6 form-group">
                            <label for="job_id">Research</label>
                            <select name="job_id" id="job_id" class="form-control" required>
                                <option value="" selected>Select Research</option>
                                @foreach ($jobs as $job)
                                <option value="{{ $job->id }}">{{ $job->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-12 form-group">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control" id="description" cols="30" rows="10"></textarea>
                        </div>
                        <div class="col-lg-6 form-group">
                            <label for="start_date">Start Date-Time</label>
                            <input type="text" name="start_date" class="form-control datetimepicker" id="start_date" placeholder="Start Date" required>
                        </div>
                        <div class="col-lg-6 form-group">
                            <label for="end_date">End Date-Time</label>
                            <input type="text" name="end_date" class="form-control datetimepicker" id="end_date" placeholder="End Date" required>
                        </div>
                        <div class="col-lg-12 form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" id="location" class="form-control"
                                placeholder="Event Location" required>
                        </div>
                        <div class="col-lg-6 form-group">
                            <label for="banner">Banner</label>
                            <input type="file" name="banner" id="banner" class="form-control" placeholder="Banner">
                        </div>

                        <div class="col-lg-6 form-group">
                            <label for="status">Status</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="status" value="0"> <!-- Hidden field to set default value -->
                                <input class="form-check-input" name="status_checkbox" type="checkbox" id="flexSwitchCheckChecked" checked>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="button" id="createUserBtn" class="btn btn-primary"
                        data-check-area="modal-body">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="changePasswordForm" action="{{ route('admin.user.changepassword') }}" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change User Password</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12">
                        <div class="server_side_error" role="alert">

                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="form-group ">
                        <label for="">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Confirm Password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="user_id" id="user_id" value="">
                    <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="button" id="changePasswordBtn" class="btn btn-primary"
                        data-check-area="modal-body">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
