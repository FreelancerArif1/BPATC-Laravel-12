<form id="EditForm" action="{{ route('suppliers.update', $supplier->id) }}" enctype="multipart/form-data" method="post">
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
                <label class="text-gray-700 fw-medium form-label">Supplier Logo</label>

                <div class="mt-3">
                    <div class="logo-preview-container">
                        <img id="edit_logo_preview" style="    width: 100px;
    border-radius: 50%;
    height: 100px;"
                            src="{{ $supplier->logo ? '/' . $supplier->logo : 'https://via.placeholder.com/150?text=No+Image' }}"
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
        <div class="row mb-3">
            <div class="col-md-6">
                <label>Vendor <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $supplier->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control"
                    value="{{ old('contact_person', $supplier->contact_person) }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $supplier->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}">
            </div>
        </div>

        {{-- <div class="row mb-3">
            <div class="col-md-12">
                <label>Website URL</label>
                <input type="url" name="website_url" class="form-control" placeholder="https://"
                    value="{{ old('website_url', $supplier->website_url) }}">
            </div>
        </div> --}}

        <div class="row mb-3">
            <div class="col-12">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $supplier->description) }}</textarea>
            </div>
        </div>
    </div>


    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="EditFormSubmitBtn" class="btn btn-primary">Update</button>
    </div>
</form>
