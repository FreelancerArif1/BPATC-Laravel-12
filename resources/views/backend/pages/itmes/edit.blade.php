<form id="EditForm" action="{{ route('admin.items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="modal-header">
        <h5 class="modal-title">Edit Item</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>

    <div class="modal-body">
        <div class="row mb-3">

            <!-- Name -->
            <div class="col-md-12">
                <label class="form-label fw-medium">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}"
                    required>
            </div>

            <!-- Model -->
            <div class="col-md-6">
                <label class="form-label fw-medium">Model</label>
                <input type="text" name="model" class="form-control" value="{{ old('model', $item->model) }}">
            </div>

            <!-- Category -->
            <div class="col-md-6">
                <label class="form-label fw-medium">Category <span class="text-danger">*</span></label>
                <select name="item_category_id" id="item_category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($itemsCategory as $category)
                        <option value="{{ $category->id }}"
                            {{ old('item_category_id', $item->item_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Brand / Subcategory -->
            <div class="col-md-6">
                <label class="form-label fw-medium">Brand</label>
                <select name="subcategory_id" id="subcategory" class="form-control">
                    <option value="">Select Brand</option>
                    @foreach ($sub_categories as $sub)
                        <option value="{{ $sub->id }}"
                            {{ old('subcategory_id', $item->subcategory_id) == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Unit -->
            <div class="col-md-6">
                <label class="form-label fw-medium">Unit <span class="text-danger">*</span></label>
                <select name="unit" id="unit" class="form-control" required>
                    <option value="">Select Unit</option>
                    @foreach (['KG', 'PC', 'Gram', 'Pair'] as $unit)
                        <option value="{{ $unit }}" {{ old('unit', $item->unit) == $unit ? 'selected' : '' }}>
                            {{ $unit }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Description -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="text-gray-700 fw-medium form-label">Image</label>
                <div class="mb-2">
                    <img class="img-thumbnail preview-image"
                        src="{{ !empty($item->image) && file_exists(public_path($item->image))
                            ? asset($item->image)
                            : asset('assets/img/no-img.jpg') }}">
                </div>
                <input type="file" name="image" class="form-control image-input" accept="image/*">
            </div>
            <div class="col-6">
                <label class="form-label fw-medium">Description</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $item->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="EditFormSubmitBtn" class="btn btn-primary">Update</button>
    </div>
</form>
