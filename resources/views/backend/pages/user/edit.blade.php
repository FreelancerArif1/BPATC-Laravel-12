<form id="editUserForm" action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>

    <div class="modal-body">
        <div class="col-sm-12 mb-3">
            <div class="server_side_error" role="alert"></div>
        </div>

        <!-- Profile Image -->
        <div class="form-group row mb-4">
            <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Profile Picture</label>
            <div class="col-sm-10">
                <div class="profile_image_input--container position-relative d-inline-block">
                    <!-- Clickable Label Triggering File Input -->
                    <label
                        class="profile-preview-wrapper rounded-circle overflow-hidden bg-light d-block cursor-pointer shadow-sm"
                        for="edit_profile_image" style="width: 140px; height: 140px;">
                        <img class="preview_image w-100 h-100 object-fit-cover rounded-circle"
                            src="{{ $user->current_profile_image ? asset($user->current_profile_image) : asset('assets/img/ui/no-image.png') }}"
                            alt="User Profile Picture">
                    </label>

                    <!-- Edit Icon Overlay -->
                    <div class="profile_picture_edit_icon--container position-absolute bg-white rounded-circle shadow d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px; bottom: 8px; right: 8px;">
                        <i class="fa-solid fa-pen text-primary"></i>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" id="edit_profile_image" name="profile_image" class="d-none" accept="image/*"
                        onchange="previewImage(this, '#editUserForm .preview_image')">
                </div>
            </div>
        </div>

        <!-- Full Name & Phone -->
        <div class="row row-cols-2 mb-3">
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control"
                    required>
            </div>
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Phone No.</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
            </div>
        </div>

        <!-- Email & Username -->
        <div class="row row-cols-2 mb-3">
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">User Name</label>
                <input type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}"
                    class="form-control">
            </div>
        </div>

        <!-- Password & Designation -->
        <div class="row row-cols-2 mb-3">
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Password <small>(Leave blank to keep
                        current)</small></label>
                <input type="password" name="password" class="form-control" placeholder="New password only">
            </div>
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Designation</label>
                <input type="text" name="designation" value="{{ old('designation', $user->designation) }}"
                    class="form-control">
            </div>
        </div>

        <!-- Company & Department -->
        <div class="row row-cols-2 mb-3">
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Company</label>
                <select name="company_id" id="edit_company_id" class="form-control">
                    <option value="">Select Company</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Department</label>
                <select name="department_id" id="edit_department_id" class="form-control">
                    <option value="">Select Department</option>
                    <!-- Filled dynamically via AJAX -->
                </select>
            </div>
        </div>

        <!-- Gender & Role -->
        <div class="row row-cols-2 mb-3">
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female
                    </option>
                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label class="text-gray-700 fw-medium form-label">Role</label>
                <select name="role" class="form-control">
                    <option value="">Select Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ old('role', $user->role) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Address -->
        <div class="form-group mb-3">
            <label class="text-gray-700 fw-medium form-label">Address</label>
            <textarea name="address" class="form-control" rows="4">{{ old('address', $user->address) }}</textarea>
        </div>

        <!-- Status -->
        <div class="form-group row mb-3">
            <label class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
            <div class="col-sm-10 d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="editStatus"
                        {{ old('status', $user->status) ? 'checked' : '' }}>
                    <label class="form-check-label" for="editStatus">Active</label>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="editUserBtn" class="btn btn-primary" data-check-area="modal-body">Update
            User</button>
    </div>
</form>

<!-- Success/Error Messages -->
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: `@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach`,
        });
    </script>
@endif
