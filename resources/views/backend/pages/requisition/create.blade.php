@extends('backend.include.app')
@section('title', 'New Requisition | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('content')
    <div class="container-fluid px-4">

        <div class="text-end mb-3">
            <div class="row">
                <div class="col-md-6">
                    <h4 class="mt-2 text-start">New Requisition</h4>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('admin.requisition.stock.index') }}" class="btn btn-primary"><i
                            class="ph ph-arrow-left"></i>
                        Back</a>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-body">
                <form class="p-3" action="{{ route('admin.requisition.stock.store') }}" method="POST"
                    id="requisitionForm" enctype="multipart/form-data">
                    @csrf

                    <!-- Header Fields -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">User <span class="text-danger">*</span></label>
                            <select class="form-select" name="user_id" id="user_id" required>
                                <option value="">Select User</option>
                                @foreach ($user as $use)
                                    <option value="{{ $use->id }}" {{ auth()->id() == $use->id ? 'selected' : '' }}>
                                        {{ $use->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Requisition No</label>
                            <input type="text" class="form-control" value="{{ $requisitionNo }}" readonly>
                            <input type="hidden" name="requisition_no" value="{{ $requisitionNo }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Requisition Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="requisition_type" id="requisition_type" required>
                                <option value="">Select Type</option>
                                <option value="Product">Product</option>
                                <option value="Rental">Rental</option>
                                <option value="Printing Job">Printing Job</option>
                                <option value="Replacement">Replacement</option>
                                <option value="Return">Return</option>
                                <option value="Hiring Requisition">Hiring Requisition</option>
                            </select>
                        </div>
                    </div>

                    <!-- Product Section -->
                    <div id="new_purchase_section" class="requisition-section d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0">Requested Items</h5>
                            <button type="button" id="addItemRow" class="btn btn-primary btn-sm">Add Item</button>
                        </div>
                        <div id="itemRows">
                            <div class="row g-3 align-items-end item-row pb-3 mb-3">
                                <div class="col-md-6">
                                    <label>Category <span class="text-danger">*</span></label>
                                    <select name="items[0][category_id]" class="form-select category-select" required>
                                        <option value="" disabled selected>-- Select Category --</option>
                                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="items[0][quantity]" class="form-control" min="1"
                                        value="1" required>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rental Section -->
                    <div id="rental_section" class="requisition-section d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-info mb-0">Rental Equipment</h5>
                            <button type="button" id="addRentRow" class="btn btn-success btn-sm">Add Item</button>
                        </div>
                        <div id="rentRows">
                            <div class="row g-3 align-items-end rent-row pb-3 mb-3">
                                <div class="col-md-4">
                                    <label>Category <span class="text-danger">*</span></label>
                                    <select name="rent_requests[0][category_id]" class="form-select rent-category-select"
                                        required>
                                        <option value="" disabled selected>-- Select Category --</option>
                                        @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Qty <span class="text-danger">*</span></label>
                                    <input type="number" name="rent_requests[0][quantity]" class="form-control"
                                        min="1" value="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label>From Date <span class="text-danger">*</span></label>
                                    <input type="date" name="rent_requests[0][from_date]" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label>To Date <span class="text-danger">*</span></label>
                                    <input type="date" name="rent_requests[0][to_date]" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Printing Job Section -->
                    <div id="printing_section" class="requisition-section d-none">
                        <h5 class="text-success mb-3">Printing Job Request</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label>Upload Document <span class="text-danger">*</span></label>
                                <input type="file" name="document_upload" class="form-control"
                                    accept=".pdf,.doc,.docx" required>
                            </div>

                            <div class="col-md-6">
                                <label>
                                    Number of Pages <span class="text-danger">*</span>

                                    {{-- Show Total Price only if user is admin --}}
                                    @if (auth()->user()->role == '1')
                                        {{-- Adjust this check based on your actual admin logic --}}
                                        <b class="total_price" style="display: none;">
                                            (Total Price: <span class="display_price"
                                                style="color: #000; font-weight: bold;">0</span> ৳)
                                        </b>
                                    @endif
                                </label>

                                {{-- Hidden input to store calculated price (always submitted) --}}
                                <input type="hidden" name="total_price" id="total_price" value="0">

                                {{-- Visible input for number of pages --}}
                                <input type="number" name="printing_pages" class="form-control page_number"
                                    min="1" value="{{ old('printing_pages') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label>Paper Size <span class="text-danger">*</span></label>
                                <select name="paper_size" class="form-select page_size" required>

                                    <option data-size_price="{{ $printingprice?->page_size_a4_price ?? 0 }}"
                                        value="A4">A4</option>
                                    <option data-size_price="{{ $printingprice?->page_size_a3_price ?? 0 }}"
                                        value="A3">A3</option>
                                    <option data-size_price="{{ $printingprice?->page_size_letter_price ?? 0 }}"
                                        value="Letter">Letter</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Print Type <span class="text-danger">*</span></label>
                                <select name="is_color" class="form-select print_type" required>
                                    <option data-type_price="{{ $printingprice?->black_and_white_price ?? 0 }}"
                                        value="0">Black & White</option>
                                    <option data-type_price="{{ $printingprice?->colored_price ?? 0 }}" value="1">
                                        Color</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Print Sides <span class="text-danger">*</span></label>
                                <select name="is_double_sided" class="form-select side_price" required>
                                    <option data-side_price="{{ $printingprice?->single_side_price ?? 0 }}"
                                        value="0">Single Sided</option>
                                    <option data-side_price="{{ $printingprice?->double_side_price ?? 0 }}"
                                        value="1">Double Sided</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Replacement Section (Updated to match Return Section exactly) -->
                    <div id="replacement_section" class="requisition-section d-none mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-exchange-alt me-2"></i>Replacement Request
                            </h5>
                            <button type="button" id="addReplaceRow" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus me-1"></i>Add Another Item
                            </button>
                        </div>
                        <div id="replaceRows">
                            <!-- Initial Row -->
                            <div class="replace-row row g-3 align-items-end pb-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Item to Replace <span class="text-danger">*</span>
                                    </label>
                                    <select name="replace_items[0][equipment_approved_id]"
                                        class="form-select replace-item-select" required>
                                        <option value="">-- Select Item to Replace --</option>
                                        <!-- Options loaded via AJAX -->
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Replace Quantity <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="replace_items[0][quantity]"
                                        class="form-control replace-qty" min="1" max="1" value="1"
                                        required>
                                    <small class="text-danger max-error d-none">
                                        Cannot exceed remaining quantity!
                                    </small>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">
                                        Condition <span class="text-danger">*</span>
                                    </label>
                                    <select name="replace_items[0][condition]" class="form-select replace-condition"
                                        required>
                                        <option value="" disabled selected>-- Select --</option>
                                        <option value="excellent">Excellent</option>
                                        <option value="good">Good</option>
                                        <option value="average">Average</option>
                                        <option value="damaged">Damaged</option>
                                    </select>
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-replace-row">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Return Section -->
                    <div id="return_section" class="requisition-section d-none mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-undo-alt me-2"></i>Return Item(s)
                            </h5>

                            <div class="text-end mb-3">
                                <button type="button" id="addReturnRow" class="btn btn-warning btn-sm">
                                    <i class="fas fa-plus me-1"></i>Add Another Item
                                </button>
                            </div>
                        </div>




                        <div id="returnRows">
                            <!-- Initial Row (will be cloned by JS) -->
                            <div class="return-row row g-3 align-items-end pb-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Item to Return <span class="text-danger">*</span>
                                    </label>
                                    <select name="return_items[0][equipment_approved_id]"
                                        class="form-select return-item-select" required>
                                        <option value="">-- Select Item to Return --</option>
                                        <!-- Options loaded via AJAX -->
                                    </select>

                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Return Quantity <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="return_items[0][quantity]"
                                        class="form-control return-qty" min="1" max="1" value="1"
                                        required>
                                    <small class="text-danger max-error d-none">
                                        Cannot exceed remaining quantity!
                                    </small>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">
                                        Condition <span class="text-danger">*</span>
                                    </label>
                                    <select name="return_items[0][condition]" class="form-select return-condition"
                                        required>
                                        <option value="excellent">Excellent</option>
                                        <option value="good">Good</option>
                                        <option value="average">Average</option>
                                        <option value="damaged">Damaged</option>
                                    </select>
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-return-row">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hiring Requisition Section -->
                    <div id="hiring_section" class="requisition-section d-none">
                        <h5 class="text-purple mb-3">Hiring Requisition</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label>Job Title <span class="text-danger">*</span></label>
                                <input type="text" name="hiring[job_title]" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label>Min Salary</label>
                                <input type="number" name="hiring[salary_min]" class="form-control" step="0.01">
                            </div>
                            <div class="col-md-3">
                                <label>Max Salary</label>
                                <input type="number" name="hiring[salary_max]" class="form-control" step="0.01">
                            </div>
                            <div class="col-md-6">
                                <label>Employment Type</label>
                                <select name="hiring[employment_type]" class="form-select">
                                    <option value="full-time">Full Time</option>
                                    <option value="contract">Contract</option>
                                    <option value="intern">Intern</option>
                                    <option value="freelance">Freelance</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-check mt-4">
                                    <input type="checkbox" name="hiring[laptop_required]" value="1"
                                        class="form-check-input">
                                    Laptop Required
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Common Description -->
                    <div class="mt-5">
                        <label class="form-label">Purpose / Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" required
                            placeholder="Explain why this requisition is needed..."></textarea>
                    </div>

                    <div class="text-end mt-4">

                        <button type="submit" class="btn btn-success btn-lg px-5">Submit Requisition</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.total_price').hide();

            // Indexes for dynamic rows
            let itemRowIndex = 1;
            let rentRowIndex = 1;
            let returnRowIndex = 1;
            let replaceRowIndex = 1;

            // ─────────────────────────────────────────────────────
            // Load Assigned Items (shared for Return & Replacement)
            // ─────────────────────────────────────────────────────
            function loadUserAssignedItems(selectors = []) {
                const userId = $('#user_id').val();
                if (!userId) {
                    selectors.forEach(sel => $(sel).html('<option value="">-- Select User First --</option>'));
                    return;
                }

                const url = `/admin/requisition-form/requisition-items/${userId}`;

                $.get(url, function(res) {
                    let opts = '<option value="">-- Select Item --</option>';

                    if (res.success && res.items && res.items.length > 0) {
                        res.items.forEach(item => {
                            if (item.quantity_remaining > 0) {
                                opts += `
                                    <option value="${item.id}"
                                    data-inventory-items-id="${item.inventory_items_id}"
                                            data-max="${item.quantity_remaining}"
                                            data-serial="${item.serial_no || 'N/A'}">
                                        ${item.name}
                                        (Serial: ${item.serial_no || 'N/A'} | 
                                         Remaining: ${item.quantity_remaining} of ${item.quantity_issued})
                                    </option>`;
                            }
                        });
                    }

                    if (opts === '<option value="">-- Select Item --</option>') {
                        opts += '<option value="" disabled>No assignable/returnable items found</option>';
                    }

                    selectors.forEach(sel => $(sel).html(opts));
                }).fail(() => {
                    selectors.forEach(sel => $(sel).html('<option value="">Failed to load items</option>'));
                });
            }

            // ─────────────────────────────────────────────────────
            // Requisition Type Change
            // ─────────────────────────────────────────────────────
            $('#requisition_type').on('change', function() {
                const type = $(this).val();
                $('.requisition-section').addClass('d-none');

                // Reset all required attributes first
                $('[required]').removeAttr('required');

                switch (type) {
                    case 'Product':
                        $('#new_purchase_section').removeClass('d-none');
                        $('#new_purchase_section').find('select, input[type=number]').attr('required',
                            true);
                        break;

                    case 'Rental':
                        $('#rental_section').removeClass('d-none');
                        $('#rental_section').find('input, select').attr('required', true);
                        break;

                    case 'Printing Job':
                        $('#printing_section').removeClass('d-none');
                        $('#printing_section').find('[required]').attr('required', true);
                        break;

                    case 'Replacement':
                        $('#replacement_section').removeClass('d-none');
                        loadUserAssignedItems(['.replace-item-select']);
                        $('#replacement_section').find('[required]').attr('required', true);
                        break;

                    case 'Return':
                        $('#return_section').removeClass('d-none');
                        loadUserAssignedItems(['.return-item-select']);
                        $('#return_section').find('[required]').attr('required', true);
                        break;

                    case 'Hiring Requisition':
                        $('#hiring_section').removeClass('d-none');
                        $('#hiring_section').find('[name="hiring[job_title]"]').attr('required', true);
                        break;
                }
            });

            // ─────────────────────────────────────────────────────
            // User Change → Reload assigned items for Return/Replacement
            // ─────────────────────────────────────────────────────
            $('#user_id').on('change', function() {
                const type = $('#requisition_type').val();
                if (type === 'Return') {
                    loadUserAssignedItems(['.return-item-select']);
                } else if (type === 'Replacement') {
                    loadUserAssignedItems(['.replace-item-select']);
                }
            });

            // ─────────────────────────────────────────────────────
            // Add Product Row
            // ─────────────────────────────────────────────────────
            $('#addItemRow').on('click', function() {
                const html = `
                    <div class="row g-3 align-items-end item-row pb-3 mb-3">
                        <div class="col-md-6">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="items[${itemRowIndex}][category_id]" class="form-select" required>
                                <option value="" disabled selected>-- Select Category --</option>
                                @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="items[${itemRowIndex}][quantity]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                        </div>
                    </div>`;
                $('#itemRows').append(html);
                itemRowIndex++;
            });

            // ─────────────────────────────────────────────────────
            // Add Rental Row
            // ─────────────────────────────────────────────────────
            $('#addRentRow').on('click', function() {
                const html = `
                    <div class="row g-3 align-items-end rent-row pb-3 mb-3">
                        <div class="col-md-4">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="rent_requests[${rentRowIndex}][category_id]" class="form-select" required>
                                <option value="" disabled selected>-- Select Category --</option>
                                @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Qty <span class="text-danger">*</span></label>
                            <input type="number" name="rent_requests[${rentRowIndex}][quantity]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <label>From Date <span class="text-danger">*</span></label>
                            <input type="date" name="rent_requests[${rentRowIndex}][from_date]" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>To Date <span class="text-danger">*</span></label>
                            <input type="date" name="rent_requests[${rentRowIndex}][to_date]" class="form-control" required>
                        </div>
                        <div class="col-md-12 text-end mt-2">
                            <button type="button" class="btn btn-danger btn-sm remove-rent-row">Remove</button>
                        </div>
                    </div>`;
                $('#rentRows').append(html);
                rentRowIndex++;
            });

            // ─────────────────────────────────────────────────────
            // Add Return Row
            // ─────────────────────────────────────────────────────
            $('#addReturnRow').on('click', function() {
                const html = `
                    <div class="return-row row g-3 align-items-end pb-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Item to Return <span class="text-danger">*</span></label>
                            <select name="return_items[${returnRowIndex}][equipment_approved_id]" 
                                    class="form-select return-item-select" required>
                                <option value="">Loading assigned items...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Return Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="return_items[${returnRowIndex}][quantity]" 
                                   class="form-control return-qty" min="1" value="1" required>
                            <small class="text-danger max-error d-none">Cannot exceed remaining quantity!</small>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                            <select name="return_items[${returnRowIndex}][condition]" 
                                    class="form-select return-condition" required>
                                <option value="" disabled selected>-- Select --</option>
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="average">Average</option>
                                <option value="damaged">Damaged</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-return-row">
                             Remove
                            </button>
                        </div>
                    </div>`;
                $('#returnRows').append(html);

                const newSelect = $('#returnRows .return-item-select').last();
                loadUserAssignedItems([newSelect]);

                returnRowIndex++;
            });

            // ─────────────────────────────────────────────────────
            // Add Replacement Row (identical logic to Return)
            // ─────────────────────────────────────────────────────
            $('#addReplaceRow').on('click', function() {
                const html = `
                    <div class="replace-row row g-3 align-items-end pb-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Item to Replace <span class="text-danger">*</span></label>
                            <select name="replace_items[${replaceRowIndex}][equipment_approved_id]" 
                                    class="form-select replace-item-select" required>
                                <option value="">Loading assigned items...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Replace Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="replace_items[${replaceRowIndex}][quantity]" 
                                   class="form-control replace-qty" min="1" value="1" required>
                            <small class="text-danger max-error d-none">Cannot exceed remaining quantity!</small>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                            <select name="replace_items[${replaceRowIndex}][condition]" 
                                    class="form-select replace-condition" required>
                                <option value="" disabled selected>-- Select --</option>
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="average">Average</option>
                                <option value="damaged">Damaged</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-replace-row">
                                 Remove
                            </button>
                        </div>
                    </div>`;
                $('#replaceRows').append(html);

                const newSelect = $('#replaceRows .replace-item-select').last();
                loadUserAssignedItems([newSelect]);

                replaceRowIndex++;
            });

            // ─────────────────────────────────────────────────────
            // Remove Rows (prevent removing last row)
            // ─────────────────────────────────────────────────────
            $(document).on('click', '.remove-row, .remove-rent-row, .remove-return-row, .remove-replace-row',
                function() {
                    const container = $(this).closest(
                        '[id$="Rows"]'); // itemRows, rentRows, returnRows, replaceRows
                    if (container.find('.row').length > 1 || container.find('.return-row, .replace-row')
                        .length > 1) {
                        $(this).closest('.row, .return-row, .replace-row, .rent-row').remove();
                    }
                });

            // ─────────────────────────────────────────────────────
            // Quantity validation on item select (Return & Replacement)
            // ─────────────────────────────────────────────────────
            $(document).on('change', '.return-item-select, .replace-item-select', function() {
                const $selected = $(this).find(':selected');
                const max = parseInt($selected.data('max')) || 1;

                const $qtyInput = $(this).closest('.return-row, .replace-row').find(
                    '.return-qty, .replace-qty');
                const $error = $(this).closest('.return-row, .replace-row').find('.max-error');

                $qtyInput.attr('max', max);
                if (parseInt($qtyInput.val()) > max) {
                    $qtyInput.val(max);
                }
                $error.toggleClass('d-none', parseInt($qtyInput.val()) <= max);
            });

            // ─────────────────────────────────────────────────────
            // Form Submission via AJAX
            // ─────────────────────────────────────────────────────
            $('#requisitionForm').on('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                formData.append('status', 'submitted');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Success!', res.message ||
                                    'Requisition submitted successfully!', 'success')
                                .then(() => window.location =
                                    "{{ route('admin.requisition.stock.index') }}");
                        } else {
                            Swal.fire('Error', res.message || 'Validation failed', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                    }
                });
            });

            // ─────────────────────────────────────────────────────
            // Initial load if page loads with user & type already selected
            // ─────────────────────────────────────────────────────
            const initialType = $('#requisition_type').val();
            const initialUser = $('#user_id').val();

            if (initialUser) {
                if (initialType === 'Return') {
                    loadUserAssignedItems(['.return-item-select']);
                } else if (initialType === 'Replacement') {
                    loadUserAssignedItems(['.replace-item-select']);
                }
            }
        });


        //Printing price calculation
        $(document).on('change', '.page_number, .page_size, .print_type, .side_price', function() {
            let page_number = parseFloat($('.page_number').val()) || 0;
            let sizePrice = parseFloat($('.page_size').find(':selected').data('size_price')) || 0;
            let typePrice = parseFloat($('.print_type').find(':selected').data('type_price')) || 0;
            let sidePrice = parseFloat($('.side_price').find(':selected').data('side_price')) || 0;
            let total = (sizePrice + typePrice + sidePrice) * page_number;
            total = parseFloat(total.toFixed(2));
            $('.total_price').show();
            $('.display_price').html(total);
            $('#total_price').val(total);
        });
    </script>
@endsection
