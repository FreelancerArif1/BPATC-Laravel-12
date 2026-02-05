<!-- Create Company Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="createForm" action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Circular Logo Upload (Click to Upload) -->
                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <label class="text-gray-700 fw-medium form-label">Company Logo
                            </label>
                            <div class="mt-3">
                                <div class="logo-preview-container">
                                    <img id="create_logo_preview" src="https://via.placeholder.com/150?text=No+Image"
                                        class="logo-preview">
                                    <div class="logo-overlay">
                                        <div>
                                            <i class="fa fa-camera fa-lg mb-1"></i><br>
                                            Click to Upload
                                        </div>
                                    </div>
                                </div>
                                <input type="file" name="logo" id="create_logo" class="d-none" accept="image/*">
                                @error('logo')
                                    <div class="text-danger mt-2 small">{{ $message }}</div>
                                @enderror

                            </div>
                        </div>
                    </div>

                    <!-- Row 1: Name & Phone -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="text-gray-700 fw-medium form-label">Company Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                required placeholder="e.g. ABC Corporation Ltd.">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="text-gray-700 fw-medium form-label">Phone <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="phone"
                                class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"
                                required placeholder="e.g. +880 17xx xxxxxx">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Email & Website -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                required placeholder="e.g. info@abc.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Website URL
                            </label>
                            <input type="url" name="website_url" class="form-control"
                                value="{{ old('website_url') }}" placeholder="https://www.abc.com">
                        </div>
                    </div>

                    <!-- Row 3: Address -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Address </label>
                            <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <!-- Row 4: Description -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Description
                            </label>
                            <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        Add Company
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Company Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Circular Logo Upload (Click to Change) -->
                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <label class="text-gray-700 fw-medium form-label">Company Logo
                            </label>
                            <div class="mt-3">
                                <div class="logo-preview-container">
                                    <img id="edit_logo_preview" src="https://via.placeholder.com/150?text=No+Image"
                                        class="logo-preview">
                                    <div class="logo-overlay">
                                        <div>
                                            <i class="fa fa-camera fa-lg mb-1"></i><br>
                                            Click to Change
                                        </div>
                                    </div>
                                </div>
                                <input type="file" name="logo" id="edit_logo" class="d-none"
                                    accept="image/*">

                            </div>
                        </div>
                    </div>

                    <!-- Row 1: Name & Phone -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="text-gray-700 fw-medium form-label">Company Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="text-gray-700 fw-medium form-label">Phone <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="phone" id="edit_phone" class="form-control" required>
                        </div>
                    </div>

                    <!-- Row 2: Email & Website -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Website URL
                            </label>
                            <input type="url" name="website_url" id="edit_website_url" class="form-control">
                        </div>
                    </div>

                    <!-- Row 3: Address -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Address <small></small></label>
                            <textarea name="address" id="edit_address" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Row 4: Description -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Description
                                <small></small></label>
                            <textarea name="description" id="edit_description" class="form-control" rows="5"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-check me-1"></i> Update Company
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">



        </div>
    </div>
</div>
