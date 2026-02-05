<!-- Modal -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createPreferenceForm" action="">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Event</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        {{-- <i class="fa-solid fa-xmark"></i> --}}
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{-- <div class="col-lg-6 form-group">
                            <label for="title">Event Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Event Title" required>
                        </div> --}}
                        <div class="form-group">
                            <label for="title" class="pb-2">Title</label>
                            <input type="text" id="title" name="title" class="add-input form-control" placeholder="Title" >
                        </div>
                        <div class="form-group">
                            <label for="short_description" class="pb-2">Short Description</label>
                            <input type="text" id="short_description"  name="short_description" class="add-input form-control" placeholder="Short Description" id="short_description">
                        </div>
                        <div class="col-12 pb-3 form-group">
                            <label for="description" class="pb-2">Description</label>
                            <textarea id="description" name="description" placeholder="Description" class="description form-control" rows="6"></textarea>
                        </div>
                        {{-- <div class="col-6 pb-3">
                            <label for="slug" class="pb-2">Slug</label>
                            <input type="text" name="slug" class="add-input" placeholder="Slug" value="{{ old('slug') }}">
                        </div> --}}
                        <div class="col-12 pb-3 form-group">
                            <label for="image" class="pb-2">Image</label>
                            <input type="file" id="image" name="image" class="pb-3 form-control">
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="button" id="createPreferenceBtn" class="btn btn-primary" data-check-area="modal-body">Add</button>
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
    <div class="modal-dialog  modal-dialog-centered" role="document">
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
