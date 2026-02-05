<!-- Modal -->
<div class="modal fade" id="createModal">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createForm" action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Item</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Single row with all fields -->
                    <div class="row mb-3">
                        <!-- Name -->
                        <div class="col-md-12">
                            <label class="text-gray-700 fw-medium form-label">Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- Model -->
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Model</label>
                            <input type="text" name="model" class="form-control">
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Category <span
                                    class="text-danger">*</span></label>
                            <select name="item_category_id" class="form-control" id="item_category_id" required>
                                <option value="">Select Category</option>
                                @foreach ($itemsCategory as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand (Subcategory) -->
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Brand</label>
                            <select name="subcategory_id" id="subcategory" class="form-control">
                                <option value="">Select Brand</option>
                                <!-- Options populated dynamically -->
                            </select>
                        </div>

                        <!-- Unit -->
                        <div class="col-md-6">
                            <label class="text-gray-700 fw-medium form-label">Unit <span
                                    class="text-danger">*</span></label>
                            <select name="unit" class="form-control" id="unit" required>
                                <option value="">Select Unit</option>
                                <option value="KG">KG</option>
                                <option value="PC">PC</option>
                                <option value="Gram">Gram</option>
                                <option value="Pair">Pair</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description (full width, outside the main row) -->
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
                            <label class="text-gray-700 fw-medium form-label">Description</label>
                            <textarea class="form-control" name="description" id="description" rows="5"
                                placeholder="Type description here..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="createSubmitBtn" class="btn btn-primary">Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">



        </div>
    </div>
</div>
