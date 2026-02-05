<form id="EditForm" action="{{ route('departments.update', $department?->id) }}" enctype="multipart/form-data"
    method="post">
    @csrf
    @method('PUT')

    <div class="modal-header">
        <h5 class="modal-title">Edit</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>

    <div class="modal-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="edit_name" class="form-label fw-medium text-gray-700">
                    Department Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="name" id="edit_name" class="form-control"
                    value="{{ old('name', $department?->name) }}" required>
            </div>

            <div class="col-md-6">
                <label for="edit_company_id" class="form-label fw-medium text-gray-700">Company</label>
                <select name="company_id" id="edit_company_id" class="form-control" required>
                    <option value="">-- Select Company --</option>
                    @if ($companies)
                        @foreach ($companies as $company)
                            <option value="{{ $company?->id }}"
                                {{ $department?->company_id == $company?->id ? 'selected' : '' }}>
                                {{ $company?->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <label for="edit_description" class="form-label fw-medium text-gray-700">
                    Description <small>(Optional)</small>
                </label>
                <textarea name="description" id="edit_description" class="form-control tinymceText" rows="5">{{ old('description', $department?->description) }}</textarea>
            </div>
        </div>
    </div>


    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="EditFormSubmitBtn" class="btn btn-primary">Update</button>
    </div>
</form>
