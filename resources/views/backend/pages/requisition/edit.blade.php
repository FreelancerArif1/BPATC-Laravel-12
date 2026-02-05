@extends('backend.include.app')
@section('title', 'Edit Requisition | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('content')
    <div class="container-fluid px-4">
        <div class="text-end mb-3">
            <div class="row">
                <div class="col-md-6">
                    <h4 class="mt-2 text-start">Edit Requisition</h4>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('admin.requisition.stock.index') }}" class="btn btn-primary">
                        <i class="ph ph-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form class="p-3" action="{{ route('admin.requisition.stock.update', $requisition->id) }}" method="POST"
                    id="updateRequisitionForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Header Fields -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">User <span class="text-danger">*</span></label>
                            <select class="form-select" name="user_id" id="user_id" required>
                                <option value="">Select User</option>
                                @foreach ($user as $use)
                                    <option value="{{ $use->id }}"
                                        {{ $requisition->user_id == $use->id ? 'selected' : '' }}>
                                        {{ $use->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Requisition No</label>
                            <input type="text" class="form-control" value="{{ $requisition->requisition_no }}" readonly>
                            <input type="hidden" name="requisition_no" value="{{ $requisition->requisition_no }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Requisition Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="requisition_type" id="requisition_type" required>
                                <option value="">Select Type</option>
                                <option value="Product" {{ $requisition->requisition_type == 'Product' ? 'selected' : '' }}>
                                    Product</option>
                                <option value="Rental" {{ $requisition->requisition_type == 'Rental' ? 'selected' : '' }}>
                                    Rental</option>
                                <option value="Printing Job"
                                    {{ $requisition->requisition_type == 'Printing Job' ? 'selected' : '' }}>Printing Job
                                </option>
                                <option value="Replacement"
                                    {{ $requisition->requisition_type == 'Replacement' ? 'selected' : '' }}>Replacement
                                </option>
                                <option value="Return" {{ $requisition->requisition_type == 'Return' ? 'selected' : '' }}>
                                    Return</option>
                                <option value="Hiring Requisition"
                                    {{ $requisition->requisition_type == 'Hiring Requisition' ? 'selected' : '' }}>Hiring
                                    Requisition</option>
                            </select>
                        </div>
                    </div>

                    <!-- Product Section -->
                    <div id="new_purchase_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Product' ? 'd-none' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0">Requested Items</h5>
                            <button type="button" id="addItemRow" class="btn btn-primary btn-sm">Add Item</button>
                        </div>
                        <div id="itemRows">
                            @if ($requisition->requisition_type == 'Product' && $requisition->items->count() > 0)
                                @foreach ($requisition->items as $index => $item)
                                    <div class="row g-3 align-items-end item-row border-bottom pb-3 mb-3">
                                        <div class="col-md-6">
                                            <label>Category <span class="text-danger">*</span></label>
                                            <select name="items[{{ $index }}][category_id]" class="form-select"
                                                required>
                                                <option value="">-- Select Category --</option>
                                                @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $item->item_category_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Quantity <span class="text-danger">*</span></label>
                                            <input type="number" name="items[{{ $index }}][quantity]"
                                                class="form-control" min="1" value="{{ $item->quantity }}" required>
                                        </div>
                                        <div class="col-md-1">
                                            @if ($loop->index > 0)
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-row">Remove</button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row g-3 align-items-end item-row border-bottom pb-3 mb-3">
                                    <div class="col-md-6">
                                        <select name="items[0][category_id]" class="form-select" required>
                                            <option value="" disabled selected>-- Select Category --</option>
                                            @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="items[0][quantity]" class="form-control" min="1"
                                            value="1" required>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Rental Section -->
                    <div id="rental_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Rental' ? 'd-none' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-info mb-0">Rental Equipment</h5>
                            <button type="button" id="addRentRow" class="btn btn-success btn-sm">Add Item</button>
                        </div>
                        <div id="rentRows">
                            @if ($requisition->rentRequests->count() > 0)
                                @foreach ($requisition->rentRequests as $index => $rent)
                                    <div class="row g-3 align-items-end rent-row border-bottom pb-3 mb-3">
                                        <div class="col-md-4">
                                            <select name="rent_requests[{{ $index }}][category_id]"
                                                class="form-select" required>
                                                <option value="">-- Select Category --</option>
                                                @foreach (\App\Models\ItemCategory::whereNull('parent_id')->orderBy('name')->get() as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $rent->item_category_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="number" name="rent_requests[{{ $index }}][quantity]"
                                                class="form-control" min="1" value="{{ $rent->quantity }}"
                                                required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="date" name="rent_requests[{{ $index }}][from_date]"
                                                class="form-control" value="{{ $rent->from_date }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="date" name="rent_requests[{{ $index }}][to_date]"
                                                class="form-control" value="{{ $rent->to_date }}" required>
                                        </div>
                                        @if ($loop->index > 0)
                                            <div class="col-md-12 text-end mt-2">
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-rent-row">Remove</button>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <div class="row g-3 align-items-end rent-row border-bottom pb-3 mb-3">
                                    <div class="col-md-4"><select name="rent_requests[0][category_id]"
                                            class="form-select" required>
                                            <option value="" disabled selected>-- Select Category --</option>...
                                        </select></div>
                                    <div class="col-md-2"><input type="number" name="rent_requests[0][quantity]"
                                            class="form-control" min="1" value="1" required></div>
                                    <div class="col-md-3"><input type="date" name="rent_requests[0][from_date]"
                                            class="form-control" required></div>
                                    <div class="col-md-3"><input type="date" name="rent_requests[0][to_date]"
                                            class="form-control" required></div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Printing Job Section -->
                    <div id="printing_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Printing Job' ? 'd-none' : '' }}">
                        <h5 class="text-success mb-3">Printing Job Request</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label>Current Document</label><br>
                                @if ($requisition->doc && $requisition->doc->file_path)
                                    <a href="{{ asset('storage/' . $requisition->doc->file_path) }}" target="_blank">
                                        View Current Document ({{ $requisition->doc->original_name }})
                                    </a>
                                @else
                                    <span>No document uploaded</span>
                                @endif
                                <br><br>
                                <label>Replace Document (optional)</label>
                                <input type="file" name="document_upload" class="form-control"
                                    accept=".pdf,.doc,.docx">
                            </div>
                            <div class="col-md-6">
                                <label>Number of Pages <b class="total_price">(Total Price: <span
                                            class="display_price">0</span>)</b></label>
                                <input type="hidden" name="total_price" id="total_price">
                                <input type="number" name="printing_pages" class="form-control page_number"
                                    min="1" value="{{ $requisition->doc->pages ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label>Paper Size</label>
                                <select name="paper_size" class="form-select page_size" required>
                                    <option value="A4"
                                        data-size_price="{{ $printingprice?->page_size_a4_price ?? 0 }}"
                                        {{ ($requisition->doc->paper_size ?? '') == 'A4' ? 'selected' : '' }}>A4</option>
                                    <option value="A3"
                                        data-size_price="{{ $printingprice?->page_size_a3_price ?? 0 }}"
                                        {{ ($requisition->doc->paper_size ?? '') == 'A3' ? 'selected' : '' }}>A3</option>
                                    <option value="Letter"
                                        data-size_price="{{ $printingprice?->page_size_letter_price ?? 0 }}"
                                        {{ ($requisition->doc->paper_size ?? '') == 'Letter' ? 'selected' : '' }}>Letter
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Print Type</label>
                                <select name="is_color" class="form-select print_type" required>
                                    <option value="0"
                                        data-type_price="{{ $printingprice?->black_and_white_price ?? 0 }}"
                                        {{ ($requisition->doc->is_color ?? 0) == 0 ? 'selected' : '' }}>Black & White
                                    </option>
                                    <option value="1" data-type_price="{{ $printingprice?->colored_price ?? 0 }}"
                                        {{ ($requisition->doc->is_color ?? 0) == 1 ? 'selected' : '' }}>Color</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Print Sides</label>
                                <select name="is_double_sided" class="form-select side_price" required>
                                    <option value="0"
                                        data-side_price="{{ $printingprice?->single_side_price ?? 0 }}"
                                        {{ ($requisition->doc->is_double_sided ?? 0) == 0 ? 'selected' : '' }}>Single Sided
                                    </option>
                                    <option value="1"
                                        data-side_price="{{ $printingprice?->double_side_price ?? 0 }}"
                                        {{ ($requisition->doc->is_double_sided ?? 0) == 1 ? 'selected' : '' }}>Double Sided
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Return Section -->
                    <div id="return_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Return' ? 'd-none' : '' }} mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-undo-alt me-2"></i>Return Item(s)
                            </h5>
                            <button type="button" id="addReturnRow" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus me-1"></i>Add Another Item
                            </button>
                        </div>

                        <div id="returnRows">
                            @if ($requisition->requisition_type == 'Return' && $requisition->returnItems->count() > 0)
                                @foreach ($requisition->returnItems as $index => $returnItem)
                                    <div class="return-row row g-3 align-items-end border-bottom pb-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Item to Return <span
                                                    class="text-danger">*</span></label>
                                            <select name="return_items[{{ $index }}][equipment_approved_id]"
                                                class="form-select return-item-select" required>
                                                <option value="">-- Select Item to Return --</option>
                                                <!-- Options will be loaded via JS, but pre-select the saved one -->
                                            </select>
                                            <input type="hidden" name="return_items[{{ $index }}][id]"
                                                value="{{ $returnItem->id }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Return Quantity <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" name="return_items[{{ $index }}][quantity]"
                                                class="form-control return-qty" min="1"
                                                value="{{ $returnItem->return_quantity }}" required>
                                            <small class="text-danger max-error d-none">Cannot exceed remaining
                                                quantity!</small>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                                            <select name="return_items[{{ $index }}][condition]"
                                                class="form-select return-condition" required>
                                                <option value="excellent"
                                                    {{ $returnItem->condition == 'excellent' ? 'selected' : '' }}>Excellent
                                                </option>
                                                <option value="good"
                                                    {{ $returnItem->condition == 'good' ? 'selected' : '' }}>Good</option>
                                                <option value="average"
                                                    {{ $returnItem->condition == 'average' ? 'selected' : '' }}>Average
                                                </option>
                                                <option value="damaged"
                                                    {{ $returnItem->condition == 'damaged' ? 'selected' : '' }}>Damaged
                                                </option>
                                                <option value="unknown"
                                                    {{ $returnItem->condition == 'unknown' ? 'selected' : '' }}>Unknown
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            @if ($loop->index > 0 || $requisition->returnItems->count() > 1)
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-return-row">Remove</button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <div class="return-row row g-3 align-items-end border-bottom pb-3 mb-3">
                                    <div class="col-md-4">
                                        <select name="return_items[0][equipment_approved_id]"
                                            class="form-select return-item-select" required>
                                            <option value="">-- Select Item to Return --</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="return_items[0][quantity]"
                                            class="form-control return-qty" min="1" value="1" required>
                                        <small class="text-danger max-error d-none">Cannot exceed remaining
                                            quantity!</small>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="return_items[0][condition]" class="form-select return-condition"
                                            required>
                                            <option value="" disabled selected>-- Select --</option>
                                            <option value="excellent">Excellent</option>
                                            <option value="good">Good</option>
                                            <option value="average">Average</option>
                                            <option value="damaged">Damaged</option>
                                            <option value="unknown">Unknown</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Replacement Section -->
                    <div id="replacement_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Replacement' ? 'd-none' : '' }} mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-exchange-alt me-2"></i>Replacement Request
                            </h5>
                            <button type="button" id="addReplaceRow" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus me-1"></i>Add Another Item
                            </button>
                        </div>

                        <div id="replaceRows">
                            @if ($requisition->requisition_type == 'Replacement' && $requisition->replacementItems->count() > 0)
                                @foreach ($requisition->replacementItems as $index => $replaceItem)
                                    <div class="replace-row row g-3 align-items-end border-bottom pb-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Item to Replace <span
                                                    class="text-danger">*</span></label>
                                            <select name="replace_items[{{ $index }}][equipment_approved_id]"
                                                class="form-select replace-item-select" required>
                                                <option value="">-- Select Item to Replace --</option>
                                                <!-- Pre-select via JS -->
                                            </select>
                                            <input type="hidden" name="replace_items[{{ $index }}][id]"
                                                value="{{ $replaceItem->id }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Replace Quantity <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" name="replace_items[{{ $index }}][quantity]"
                                                class="form-control replace-qty" min="1"
                                                value="{{ $replaceItem->quantity }}" required>
                                            <small class="text-danger max-error d-none">Cannot exceed remaining
                                                quantity!</small>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                                            <select name="replace_items[{{ $index }}][condition]"
                                                class="form-select replace-condition" required>
                                                <option value="" disabled selected>-- Select --</option>
                                                <option value="excellent"
                                                    {{ $replaceItem->condition == 'excellent' ? 'selected' : '' }}>
                                                    Excellent</option>
                                                <option value="good"
                                                    {{ $replaceItem->condition == 'good' ? 'selected' : '' }}>Good</option>
                                                <option value="average"
                                                    {{ $replaceItem->condition == 'average' ? 'selected' : '' }}>Average
                                                </option>
                                                <option value="damaged"
                                                    {{ $replaceItem->condition == 'damaged' ? 'selected' : '' }}>Damaged
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            @if ($loop->index > 0 || $requisition->replacementItems->count() > 1)
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-replace-row">Remove</button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="replace-row row g-3 align-items-end border-bottom pb-3 mb-3">
                                    <div class="col-md-4">
                                        <select name="replace_items[0][equipment_approved_id]"
                                            class="form-select replace-item-select" required>
                                            <option value="">-- Select Item to Replace --</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="replace_items[0][quantity]"
                                            class="form-control replace-qty" min="1" value="1" required>
                                        <small class="text-danger max-error d-none">Cannot exceed remaining
                                            quantity!</small>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="replace_items[0][condition]" class="form-select replace-condition"
                                            required>
                                            <option value="" disabled selected>-- Select --</option>
                                            <option value="excellent">Excellent</option>
                                            <option value="good">Good</option>
                                            <option value="average">Average</option>
                                            <option value="damaged">Damaged</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Hiring Requisition Section -->
                    <div id="hiring_section"
                        class="requisition-section {{ $requisition->requisition_type != 'Hiring Requisition' ? 'd-none' : '' }}">
                        <h5 class="text-purple mb-3">Hiring Requisition</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <input type="text" name="hiring[job_title]" class="form-control"
                                    value="{{ $requisition->hiring?->job_title ?? '' }}" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="hiring[salary_min]" class="form-control" step="0.01"
                                    value="{{ $requisition->hiring?->salary_min ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="hiring[salary_max]" class="form-control" step="0.01"
                                    value="{{ $requisition->hiring?->salary_max ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <select name="hiring[employment_type]" class="form-select">
                                    <option value="full-time"
                                        {{ ($requisition->hiring?->employment_type ?? '') == 'full-time' ? 'selected' : '' }}>
                                        Full Time</option>
                                    <option value="contract"
                                        {{ ($requisition->hiring?->employment_type ?? '') == 'contract' ? 'selected' : '' }}>
                                        Contract</option>
                                    <option value="intern"
                                        {{ ($requisition->hiring?->employment_type ?? '') == 'intern' ? 'selected' : '' }}>
                                        Intern</option>
                                    <option value="freelance"
                                        {{ ($requisition->hiring?->employment_type ?? '') == 'freelance' ? 'selected' : '' }}>
                                        Freelance</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-check mt-4">
                                    <input type="checkbox" name="hiring[laptop_required]" value="1"
                                        class="form-check-input"
                                        {{ $requisition->hiring?->laptop_required ? 'checked' : '' }}>
                                    Laptop Required
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-5">
                        <label class="form-label">Purpose / Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ $requisition->description }}</textarea>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5">Update Requisition</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Row indexes for dynamic adding
            let itemRowIndex = {{ $requisition->items->count() > 0 ? $requisition->items->count() : 1 }};
            let rentRowIndex =
                {{ $requisition->rentRequests->count() > 0 ? $requisition->rentRequests->count() : 1 }};
            let returnRowIndex =
                {{ $requisition->returnItems->count() > 0 ? $requisition->returnItems->count() : 1 }};
            let replaceRowIndex =
                {{ $requisition->replacementItems->count() > 0 ? $requisition->replacementItems->count() : 1 }};

            // ─────────────────────────────────────────────────────
            // Load Assigned Items (Return & Replacement)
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

                    if (res.success && res.items?.length > 0) {
                        res.items.forEach(item => {
                            if (item.quantity_remaining > 0) {
                                opts += `<option value="${item.id}"
                                    data-max="${item.quantity_remaining}"
                                    data-serial="${item.serial_no || 'N/A'}">
                                ${item.name} (Serial: ${item.serial_no || 'N/A'} | Remaining: ${item.quantity_remaining})
                            </option>`;
                            }
                        });
                    }

                    if (opts === '<option value="">-- Select Item --</option>') {
                        opts += '<option value="" disabled>No returnable/replaceable items found</option>';
                    }

                    selectors.forEach(sel => $(sel).html(opts));

                    // Pre-select saved values after loading
                    preselectSavedItems();
                }).fail(() => {
                    selectors.forEach(sel => $(sel).html('<option value="">Failed to load items</option>'));
                });
            }

            // ─────────────────────────────────────────────────────
            // Pre-select saved Return/Replacement items
            // ─────────────────────────────────────────────────────
            function preselectSavedItems() {
                @if ($requisition->requisition_type == 'Return')
                    @foreach ($requisition->returnItems as $index => $item)
                        $('.return-item-select').eq({{ $index }}).val('{{ $item->equipment_approved_id }}')
                            .trigger('change');
                    @endforeach
                @endif

                @if ($requisition->requisition_type == 'Replacement')
                    @foreach ($requisition->replacementItems as $index => $item)
                        $('.replace-item-select').eq({{ $index }}).val(
                            '{{ $item->equipment_approved_id }}').trigger('change');
                    @endforeach
                @endif
            }

            // ─────────────────────────────────────────────────────
            // Show/Hide Sections + Manage Required Fields
            // ─────────────────────────────────────────────────────
            function updateSectionVisibility() {
                const type = $('#requisition_type').val();

                // Hide all sections
                $('.requisition-section').addClass('d-none');

                // Remove required from ALL fields first
                $('#updateRequisitionForm').find('input, select').removeAttr('required');

                // Show selected section and re-add required only to visible fields
                switch (type) {
                    case 'Product':
                        $('#new_purchase_section').removeClass('d-none');
                        $('#new_purchase_section').find('input, select').attr('required', true);
                        break;

                    case 'Rental':
                        $('#rental_section').removeClass('d-none');
                        $('#rental_section').find('input, select').attr('required', true);
                        break;

                    case 'Printing Job':
                        $('#printing_section').removeClass('d-none');
                        $('#printing_section').find('input, select').attr('required', true);
                        $('.total_price').show();
                        break;

                    case 'Replacement':
                        $('#replacement_section').removeClass('d-none');
                        $('#replacement_section').find('input, select').attr('required', true);
                        loadUserAssignedItems(['.replace-item-select']);
                        break;

                    case 'Return':
                        $('#return_section').removeClass('d-none');
                        $('#return_section').find('input, select').attr('required', true);
                        loadUserAssignedItems(['.return-item-select']);
                        break;

                    case 'Hiring Requisition':
                        $('#hiring_section').removeClass('d-none');
                        $('#hiring_section').find('input[name="hiring[job_title]"]').attr('required', true);
                        break;
                }
            }

            $('#requisition_type').on('change', updateSectionVisibility);

            // ─────────────────────────────────────────────────────
            // User Change → Reload Return/Replacement Items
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
            // Add Rows (Product, Rental, Return, Replacement)
            // ─────────────────────────────────────────────────────
            $('#addItemRow').on('click', function() {
                const html = `
            <div class="row g-3 align-items-end item-row border-bottom pb-3 mb-3">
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

            $('#addRentRow').on('click', function() {
                const html = `
            <div class="row g-3 align-items-end rent-row border-bottom pb-3 mb-3">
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

            $('#addReturnRow').on('click', function() {
                const html = `
            <div class="return-row row g-3 align-items-end border-bottom pb-3 mb-3">
                <div class="col-md-4">
                    <label>Item to Return <span class="text-danger">*</span></label>
                    <select name="return_items[${returnRowIndex}][equipment_approved_id]" class="form-select return-item-select" required>
                        <option value="">-- Select Item --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Return Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="return_items[${returnRowIndex}][quantity]" class="form-control return-qty" min="1" value="1" required>
                    <small class="text-danger max-error d-none">Cannot exceed remaining!</small>
                </div>
                <div class="col-md-2">
                    <label>Condition <span class="text-danger">*</span></label>
                    <select name="return_items[${returnRowIndex}][condition]" class="form-select return-condition" required>
                        <option value="" disabled selected>-- Select --</option>
                        <option value="excellent">Excellent</option>
                        <option value="good">Good</option>
                        <option value="average">Average</option>
                        <option value="damaged">Damaged</option>
                        <option value="unknown">Unknown</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-return-row">Remove</button>
                </div>
            </div>`;
                $('#returnRows').append(html);
                loadUserAssignedItems([$('#returnRows .return-item-select').last()]);
                returnRowIndex++;
            });

            $('#addReplaceRow').on('click', function() {
                const html = `
            <div class="replace-row row g-3 align-items-end border-bottom pb-3 mb-3">
                <div class="col-md-4">
                    <label>Item to Replace <span class="text-danger">*</span></label>
                    <select name="replace_items[${replaceRowIndex}][equipment_approved_id]" class="form-select replace-item-select" required>
                        <option value="">-- Select Item --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Replace Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="replace_items[${replaceRowIndex}][quantity]" class="form-control replace-qty" min="1" value="1" required>
                    <small class="text-danger max-error d-none">Cannot exceed remaining!</small>
                </div>
                <div class="col-md-2">
                    <label>Condition <span class="text-danger">*</span></label>
                    <select name="replace_items[${replaceRowIndex}][condition]" class="form-select replace-condition" required>
                        <option value="" disabled selected>-- Select --</option>
                        <option value="excellent">Excellent</option>
                        <option value="good">Good</option>
                        <option value="average">Average</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-replace-row">Remove</button>
                </div>
            </div>`;
                $('#replaceRows').append(html);
                loadUserAssignedItems([$('#replaceRows .replace-item-select').last()]);
                replaceRowIndex++;
            });

            // ─────────────────────────────────────────────────────
            // Remove Rows (keep at least one)
            // ─────────────────────────────────────────────────────
            $(document).on('click', '.remove-row, .remove-rent-row, .remove-return-row, .remove-replace-row',
                function() {
                    const $row = $(this).closest('.item-row, .rent-row, .return-row, .replace-row');
                    const container = $row.parent();
                    if (container.children().length > 1) {
                        $row.remove();
                    }
                });

            // ─────────────────────────────────────────────────────
            // Quantity Validation (Return & Replacement)
            // ─────────────────────────────────────────────────────
            $(document).on('change', '.return-item-select, .replace-item-select', function() {
                const $select = $(this);
                const max = parseInt($select.find(':selected').data('max')) || 1;
                const $qty = $select.closest('.return-row, .replace-row').find('.return-qty, .replace-qty');
                const $error = $select.closest('.return-row, .replace-row').find('.max-error');

                $qty.attr('max', max);
                if (parseInt($qty.val()) > max) {
                    $qty.val(max);
                }
                $error.toggleClass('d-none', parseInt($qty.val()) <= max);
            });

            // ─────────────────────────────────────────────────────
            // Form Submission
            // ─────────────────────────────────────────────────────
            $('#updateRequisitionForm').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Success!', res.message ||
                                    'Requisition updated successfully!', 'success')
                                .then(() => {
                                    if (res.redirect) {
                                        window.location.href = res.redirect;
                                    } else {
                                        location.reload();
                                    }
                                });
                        } else {
                            Swal.fire('Error', res.message || 'Validation failed', 'error');
                        }
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || 'Something went wrong.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });

            // ─────────────────────────────────────────────────────
            // Initial Load
            // ─────────────────────────────────────────────────────
            updateSectionVisibility(); // Show correct section + manage required
            $('#user_id').trigger('change'); // Load items if Return/Replacement
            $('.page_number, .page_size, .print_type, .side_price').trigger('change'); // Price calc
        });
    </script>

    <!-- Printing Price Calculation -->
    <script>
        $(document).on('change keyup', '.page_number, .page_size, .print_type, .side_price', function() {
            const page = parseFloat($('.page_number').val()) || 0;
            const size = parseFloat($('.page_size').find(':selected').data('size_price')) || 0;
            const type = parseFloat($('.print_type').find(':selected').data('type_price')) || 0;
            const side = parseFloat($('.side_price').find(':selected').data('side_price')) || 0;

            const total = parseFloat(((size + type + side) * page).toFixed(2));

            $('.total_price').show();
            $('.display_price').html(total);
            $('#total_price').val(total);
        });
    </script>
@endsection
