@extends('backend.include.app')
@section('title', 'New Requisition | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">New Requisition</h4>
        <div class="text-end mb-3">
            <a href="{{ route('admin.requisition.stock.index') }}" class="btn btn-primary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.requisition.stock.store') }}" method="POST" id="requisitionForm">
                    @csrf

                    <!-- Header Fields -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">User Name</label>
                            <select class="form-select" name="user_id" id="user_id" required>
                                <option value="">Select User</option>
                                @foreach ($user as $use)
                                    <option value="{{ $use->id }}" {{ auth()->id() == $use->id ? 'selected' : '' }}>
                                        {{ $use->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Requisition No</label>
                            <input type="text" class="form-control" value="{{ $requisitionNo }}" readonly>
                            <input type="hidden" name="requisition_no" value="{{ $requisitionNo }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Requisition Type</label>
                            <select class="form-select" name="requisition_type" id="requisition_type" required>
                                <option value="">Select Type</option>
                                <option value="Requisition">New Requisition</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Replace">Replace</option>
                                <option value="Return">Return</option>
                            </select>
                        </div>

                        <div class="col-md-3 main_service_type d-none">
                            <label class="form-label">Service Type</label>
                            <select class="form-select" name="service_type" id="service_type">
                                <option value="">Select Service</option>
                                <option value="Product">Product</option>
                                <option value="Rent">Rent</option>
                                <option value="Document">Document Service</option>
                            </select>
                        </div>
                    </div>

                    <!-- Document Service -->
                    <div class="document_fields d-none">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label>Upload Document (PDF)</label>
                                <input type="file" name="document_upload" class="form-control" accept=".pdf">
                            </div>
                            <div class="col-md-6">
                                <label>Document Query</label>
                                <input type="text" name="document_query" class="form-control"
                                    placeholder="Describe your request">
                            </div>
                        </div>
                    </div>

                    <!-- Product Section -->
                    <div id="product_items_section" class="d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0">
                                <i class="fas fa-boxes"></i> Requested Items
                            </h5>
                            <button type="button" id="addItemRow" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add Another Item
                            </button>
                        </div>

                        <div id="itemRows">
                            <div class="row g-3 align-items-end item-row border-bottom pb-3 mb-3">
                                <div class="col-md-5">
                                    <label class="form-label">Product Category <span class="text-danger">*</span></label>
                                    <select name="items[0][category_id]" class="form-select category-select">
                                        <option value="" disabled selected>-- Select Category --</option>
                                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="items[0][quantity]" class="form-control" min="1"
                                        value="1">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-danger btn-sm remove-row">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rent Section - Now Identical to Product -->
                    <div id="rent_section" class="d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-info mb-0">
                                <i class="fas fa-calendar-alt"></i> Rent Equipment
                            </h5>
                            <button type="button" id="addRentRow" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Add Another Item
                            </button>
                        </div>

                        <div id="rentRows">
                            <div class="row g-3 align-items-end rent-row border-bottom pb-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Equipment Category <span class="text-danger">*</span></label>
                                    <select name="rent_requests[0][category_id]" class="form-select rent-category-select">
                                        <option value="" disabled selected>-- Select Category --</option>
                                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Qty <span class="text-danger">*</span></label>
                                    <input type="number" name="rent_requests[0][quantity]" class="form-control"
                                        min="1" value="1">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">From <span class="text-danger">*</span></label>
                                    <input type="date" name="rent_requests[0][from_date]" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">To <span class="text-danger">*</span></label>
                                    <input type="date" name="rent_requests[0][to_date]" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger btn-sm remove-rent-row">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance -->
                    <div class="maintenance_fields d-none">
                        <h5 class="mb-3 text-warning">Maintenance Request</h5>
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label>Item to Maintain</label>
                                <select class="form-select" name="item_id_2" id="maintence_item_id">
                                    <option value="">Loading items...</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Quantity</label>
                                <input type="number" name="maintence_quantity" class="form-control" min="1">
                            </div>
                            <div class="col-md-4">
                                <label>Expected Return Date</label>
                                <input type="date" name="return_date" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-4">
                        <label class="form-label">Description / Remarks</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Provide additional details..."></textarea>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-paper-plane"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            let itemRowIndex = 1;
            let rentRowIndex = 1;

            function updateRequiredFields() {
                const service = $('#service_type').val();

                // Product fields
                const productFields = $('#product_items_section').find(
                    'select[name*="category_id"], input[name*="quantity"]');
                if (service === 'Rent' || service === 'Document') {
                    productFields.removeAttr('required');
                } else if (service === 'Product') {
                    productFields.attr('required', 'required');
                }

                // Rent fields
                const rentFields = $('#rent_section').find(
                    'select[name*="category_id"], input[name*="quantity"], input[name*="from_date"], input[name*="to_date"]'
                    );
                if (service === 'Rent') {
                    rentFields.attr('required', 'required');
                } else {
                    rentFields.removeAttr('required');
                }
            }

            $('#requisition_type').on('change', function() {
                $('.main_service_type, #product_items_section, .document_fields, .maintenance_fields, #rent_section')
                    .addClass('d-none');

                if (this.value === 'Requisition') {
                    $('.main_service_type').removeClass('d-none');
                } else if (this.value === 'Maintenance') {
                    $('.maintenance_fields').removeClass('d-none');
                    loadMaintenanceItems();
                }
                updateRequiredFields();
            });

            $('#service_type').on('change', function() {
                $('#product_items_section, .document_fields, #rent_section').addClass('d-none');

                if (this.value === 'Product') {
                    $('#product_items_section').removeClass('d-none');
                } else if (this.value === 'Document') {
                    $('.document_fields').removeClass('d-none');
                } else if (this.value === 'Rent') {
                    $('#rent_section').removeClass('d-none');
                }
                updateRequiredFields();
            });

            // Add Product Row
            $('#addItemRow').on('click', function() {
                $('#itemRows').append(`
            <div class="row g-3 align-items-end item-row border-bottom pb-3 mb-3">
                <div class="col-md-5">
                    <select name="items[${itemRowIndex}][category_id]" class="form-select category-select">
                        <option value="" disabled selected>-- Select Category --</option>
                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${itemRowIndex}][quantity]" class="form-control" min="1" value="1">
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `);
                itemRowIndex++;
                updateRequiredFields();
            });

            // Add Rent Row
            $('#addRentRow').on('click', function() {
                $('#rentRows').append(`
            <div class="row g-3 align-items-end rent-row border-bottom pb-3 mb-3">
                <div class="col-md-4">
                    <select name="rent_requests[${rentRowIndex}][category_id]" class="form-select rent-category-select">
                        <option value="" disabled selected>-- Select Category --</option>
                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="rent_requests[${rentRowIndex}][quantity]" class="form-control" min="1" value="1">
                </div>
                <div class="col-md-2">
                    <input type="date" name="rent_requests[${rentRowIndex}][from_date]" class="form-control">
                </div>
                <div class="col-md-2">
                    <input type="date" name="rent_requests[${rentRowIndex}][to_date]" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-rent-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `);
                rentRowIndex++;
                updateRequiredFields();
            });

            $(document).on('click', '.remove-row', function() {
                if ($('.item-row').length > 1) $(this).closest('.item-row').remove();
                updateRequiredFields();
            });

            $(document).on('click', '.remove-rent-row', function() {
                if ($('.rent-row').length > 1) $(this).closest('.rent-row').remove();
                updateRequiredFields();
            });

            function loadMaintenanceItems() {
                const userId = $('#user_id').val();
                if (!userId || $('#requisition_type').val() !== 'Maintenance') return;

                $.get("{{ route('requisition.items', ':userId') }}".replace(':userId', userId), function(res) {
                    let opts = '<option value="">Select Item</option>';
                    if (res.success && res.items.length) {
                        res.items.forEach(i => opts +=
                            `<option value="${i.id}">${i.name} (Qty: ${i.quantity})</option>`);
                    } else opts += '<option value="">No items assigned</option>';
                    $('#maintence_item_id').html(opts);
                });
            }

            $('#user_id').on('change', () => {
                if ($('#requisition_type').val() === 'Maintenance') loadMaintenanceItems();
            });

            $('#requisitionForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: this.action,
                    method: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: res => {
                        if (res.success) {
                            Swal.fire('Success!', res.message || 'Created!', 'success').then(
                            () => location.reload());
                        } else {
                            Swal.fire('Error', res.message || 'Failed', 'error');
                        }
                    },
                    error: () => Swal.fire('Error', 'Server error', 'error')
                });
            });

            updateRequiredFields();
        });
    </script>
@endsection
