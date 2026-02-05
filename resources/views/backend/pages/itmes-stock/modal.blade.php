<!-- Modal -->
<div class="modal fade" id="createModal">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createForm" action="{{ route('admin.items.stock.store') }}" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12">
                        <div class="server_side_error" role="alert">

                        </div>
                    </div>
                    <div class="row">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-gray-700 fw-medium form-label">User <span
                                            class="text-danger">*</span></label>
                                    <select name="user_id" class="form-control" id="user_id" required>
                                        <option value="">Select User</option>
                                        @foreach ($user as $use)
                                            <option value="{{ $use->id }}">{{ $use->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-gray-700 fw-medium form-label">Vendor <span
                                            class="text-danger">*</span></label>
                                    <select name="supplier_id" class="form-control" id="supplier_id" required>
                                        <option value="">Select Vendor</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            {{-- <div class="form-group">
                            <label for="" class="text-gray-700 fw-medium form-label">Serial No</label>
                            <input type="text" name="serial_no" class="form-control" placeholder="Serial No" readonly>
                        </div> --}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Category</label>
                                <select name="item_category_id" class="form-control item_category_id"
                                    id="item_category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach ($itemsCategory as $itemCat)
                                        <option value="{{ $itemCat->id }}">{{ $itemCat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Product Name</label>
                                <select name="item_id" class="form-control item_id" id="item_id" required>
                                    <option value="">Select Product</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Quantity</label>
                                <input type="text" name="quantity" id="quantity" class="form-control">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Single Price</label>
                                <input type="text" name="price" id="price" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="text-gray-700 fw-medium form-label">Description</label>
                        <textarea name="description" id="description" cols="10" rows="5" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="submit" id="createSubmitBtn" class="btn btn-primary"
                        data-check-area="modal-body">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="EditForm" action="" method="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="inventory_id" id="inventory_id">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-700 fw-medium form-label">User <span
                                        class="text-danger">*</span></label>
                                <select name="user_id" class="form-control" id="user_id" required>
                                    <option value="">Select User</option>
                                    @foreach ($user as $use)
                                        {{-- Fixed variable name --}}
                                        <option value="{{ $use->id }}">{{ $use->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-700 fw-medium form-label">Vendor <span
                                        class="text-danger">*</span></label>
                                <select name="supplier_id" class="form-control" id="supplier_id" required>
                                    <option value="">Select Vendor</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-6">

                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="text-gray-700 fw-medium form-label">Description</label>
                        <textarea name="description" id="description" cols="10" rows="5" class="form-control"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Category</label>
                                <select name="item_category_id" class="form-control item_category_id"
                                    id="item_category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach ($itemsCategory as $itemCat)
                                        <option value="{{ $itemCat->id }}">{{ $itemCat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Product Name</label>
                                <select name="item_id" class="form-control item_id" id="item_id" required>
                                    <option value="">Select Product</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Quantity</label>
                                <input type="text" name="quantity" id="quantity" class="form-control">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label for="" class="text-gray-700 fw-medium form-label">Single Price</label>
                                <input type="text" name="price" id="price" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="submit" id="createSubmitBtn" class="btn btn-primary"
                        data-check-area="modal-body">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- show modal --}}
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Show Product</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                </button>
            </div>
            <table id="multipleItemStockTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Product Serial</th>
                        {{-- <th>Item Category</th> --}}
                        <th>Product Name</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- The rows will be populated by AJAX -->
                </tbody>
            </table>

        </div>
    </div>
</div>
