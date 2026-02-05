<!-- Create Department Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="createForm" action="{{ route('departments.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="text-gray-700 fw-medium form-label">
                                Department Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                required placeholder="e.g. Human Resources">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="text-gray-700 fw-medium form-label">
                                Company <span class="text-danger">*</span>
                            </label>
                            <select name="company_id" class="form-control @error('company_id') is-invalid @enderror"
                                required>
                                <option value="">Select Company</option>
                                @foreach ($companies as $id => $companyName)
                                    <option value="{{ $id }}"
                                        {{ old('company_id') == $id ? 'selected' : '' }}>
                                        {{ $companyName }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Description
                                <small>(Optional)</small></label>
                            <textarea name="description" class="form-control" rows="5"
                                placeholder="Brief description about the department...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-plus me-1"></i> Add Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="text-gray-700 fw-medium form-label">
                                Department Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="text-gray-700 fw-medium form-label">Company</label>
                            <div class="form-control bg-light" id="edit_company_display" style="height: auto;">
                                <!-- Company name displayed here (read-only) -->
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="text-gray-700 fw-medium form-label">Description
                                <small>(Optional)</small></label>
                            <textarea name="description" id="edit_description" class="form-control" rows="5"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-check me-1"></i> Update Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
