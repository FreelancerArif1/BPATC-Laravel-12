<!-- Create User Modal -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createUserForm" action="{{ route('admin.user.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add User</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12">
                        <div class="server_side_error" role="alert"></div>
                    </div>

                    <!-- Profile Image -->
                    <div class="form-group row mb-4">
                        <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Profile Picture</label>
                        <div class="col-sm-10">
                            <div class="profile_image_input--container position-relative d-inline-block">
                                <!-- Clickable Preview Wrapper -->
                                <label
                                    class="profile-preview-wrapper rounded-circle overflow-hidden bg-light d-block cursor-pointer shadow-sm"
                                    for="profile_image" style="width: 140px; height: 140px;">
                                    <img class="preview_image w-100 h-100 object-fit-cover rounded-circle"
                                        src="{{ asset('assets/img/ui/no-image.png') }}" alt="User Profile Picture">
                                </label>

                                <!-- Edit Icon Overlay (bottom-right) -->
                                <div class="profile_picture_edit_icon--container position-absolute bg-white rounded-circle shadow d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px; bottom: 8px; right: 8px;">
                                    <i class="fa-solid fa-pen text-primary"></i>
                                </div>

                                <!-- Hidden File Input -->
                                <input type="file" id="profile_image" name="profile_image" class="d-none"
                                    accept="image/*" onchange="previewImage(this, '#createModal .preview_image')">
                            </div>
                        </div>
                    </div>

                    <!-- Name & Phone -->
                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Full Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Phone No. <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Phone No." required>
                        </div>
                    </div>

                    <!-- Email & Username -->
                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">User Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="user_name" class="form-control" placeholder="User Name"
                                required>
                        </div>
                    </div>

                    <!-- Password & Designation -->
                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Password <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Designation <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="designation" class="form-control" placeholder="Designation"
                                required>
                        </div>
                    </div>

                    <!-- Company & Department -->
                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Company <span
                                    class="text-danger">*</span></label>
                            <select name="company_id" id="create_company_id" class="form-control" required>
                                <option value="">Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Department </label>
                            <select name="department_id" id="create_department_id" class="form-control">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                    </div>

                    <!-- Gender & Role -->
                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Gender <span
                                    class="text-danger">*</span></label>
                            <select name="gender" class="form-control" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="text-gray-700 fw-medium form-label">Role <span
                                    class="text-danger">*</span></label>
                            <select name="role" class="form-control" required>
                                <option value="">Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group mb-3">
                        <label class="text-gray-700 fw-medium form-label">Address</label>
                        <textarea name="address" class="form-control" rows="4" placeholder="Address"></textarea>
                    </div>

                    <!-- Status -->
                    <div class="form-group row mb-3">
                        <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
                        <div class="col-sm-10 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status" id="createStatus"
                                    checked>
                                <label class="form-check-label" for="createStatus">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="createUserBtn" class="btn btn-primary">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="editUserForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit User</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Same structure as create, with edit_ prefixed IDs -->
                    <div class="form-group row mb-4">
                        <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Image</label>
                        <div class="col-sm-10">
                            <div class="profile_image_input--container position-relative">
                                <label class="w-50 h-50 rounded-circle overflow-hidden bg-blue-100 cursor-pointer"
                                    for="edit_profile_image">
                                    <img class="w-100 h-100 object-fit-cover preview_image"
                                        src="{{ asset('assets/img/ui/no-image.png') }}" alt="Preview"
                                        id="edit_preview_image">
                                </label>
                                <div
                                    class="profile_picture_edit_icon--container bg-white position-absolute d-flex flex-column align-items-center justify-content-center rounded-circle shadow">
                                    <i class="fa-solid fa-pen text-primary text-12"></i>
                                </div>
                            </div>
                            <input type="file" id="edit_profile_image" name="profile_image" class="d-none"
                                onchange="previewImage(this, '#editModal .preview_image')">
                        </div>
                    </div>

                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label>Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone No. <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="edit_phone" class="form-control" required>
                        </div>
                    </div>

                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>User Name <span class="text-danger">*</span></label>
                            <input type="text" name="user_name" id="edit_user_name" class="form-control"
                                required>
                        </div>
                    </div>

                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label>Password <small>(Leave blank to keep current)</small></label>
                            <input type="password" name="password" class="form-control"
                                placeholder="New password (optional)">
                        </div>
                        <div class="form-group">
                            <label>Designation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" id="edit_designation" class="form-control"
                                required>
                        </div>
                    </div>

                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label>Company <span class="text-danger">*</span></label>
                            <select name="company_id" id="edit_company_id" class="form-control" required>
                                <option value="">Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Department <span class="text-danger">*</span></label>
                            <select name="department_id" id="edit_department_id" class="form-control" required>
                                <option value="">Select Department</option>
                            </select>
                        </div>
                    </div>

                    <div class="row row-cols-2 mb-3">
                        <div class="form-group">
                            <label>Gender <span class="text-danger">*</span></label>
                            <select name="gender" id="edit_gender" class="form-control" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Role <span class="text-danger">*</span></label>
                            <select name="role" id="edit_role" class="form-control" required>
                                <option value="">Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Address</label>
                        <textarea name="address" id="edit_address" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="form-group row mb-3">
                        <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
                        <div class="col-sm-10 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status" id="editStatus">
                                <label class="form-check-label" for="editStatus">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
