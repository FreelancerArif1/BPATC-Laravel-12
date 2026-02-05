<form id="EditForm" action="{{ route('companies.update', $company->id) }}" enctype="multipart/form-data" method="post">
    @csrf
    @method('PUT')

    <div class="modal-header">
        <h5 class="modal-title">Edit</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>

    <div class="modal-body">
        <!-- Circular Logo Upload -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <label class="text-gray-700 fw-medium form-label">Company Logo</label>

                <div class="mt-3">
                    <div class="logo-preview-container">
                        <img id="edit_logo_preview" style="    width: 100px;
    border-radius: 50%;
    height: 100px;"
                            src="{{ $company->logo ? '/' . $company->logo : 'https://via.placeholder.com/150?text=No+Image' }}"
                            class="logo-preview">
                        <div class="logo-overlay">
                            <div>
                                <i class="fa fa-camera fa-lg mb-1"></i><br>
                                Click to Upload
                            </div>
                        </div>
                    </div>

                    <input type="file" name="logo" id="edit_logo" accept="image/*">

                    @error('logo')
                        <div class="text-danger mt-2 small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Row 1: Name & Phone -->
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="text-gray-700 fw-medium form-label">
                    Company Name <span class="text-danger">*</span>
                </label>

                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $company->name) }}" required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <input type="hidden" id="{{ $company->id }}">
                <input type="hidden" name="_method" value="PUT">
            </div>

            <div class="col-md-4">
                <label class="text-gray-700 fw-medium form-label">
                    Phone <span class="text-danger">*</span>
                </label>

                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $company->phone) }}" required>

                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Row 2: Email & Website -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="text-gray-700 fw-medium form-label">
                    Email <span class="text-danger">*</span>
                </label>

                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $company->email) }}" required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="text-gray-700 fw-medium form-label">Website URL</label>

                <input type="url" name="website_url" class="form-control"
                    value="{{ old('website_url', $company->website_url) }}">
            </div>
        </div>

        <!-- Row 3: Address -->
        <div class="row mb-3">
            <div class="col-12">
                <label class="text-gray-700 fw-medium form-label">Address</label>

                <textarea name="address" class="form-control" rows="3">{{ old('address', $company->address) }}</textarea>
            </div>
        </div>

        <!-- Row 4: Description -->
        <div class="row mb-3">
            <div class="col-12">
                <label class="text-gray-700 fw-medium form-label">Description</label>

                <textarea name="description" class="form-control" rows="5">{{ old('description', $company->description) }}</textarea>
            </div>
        </div>
    </div>


    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="EditFormSubmitBtn" class="btn btn-primary">Update</button>
    </div>
</form>
