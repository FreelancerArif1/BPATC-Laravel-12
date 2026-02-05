<form id="approveRequisitionForm" method="POST">
    @csrf
    <input type="hidden" name="requisitions_id" value="{{ $requisition->id }}">
    <input type="hidden" name="user_id" value="{{ $requisition->user_id }}">

    <div class="modal-header">
        <h5 class="modal-title">
            Approve Requisition: {{ $requisition->requisition_no }}
            <span class="badge bg-light text-dark ms-2 fs-6">
                {{ $requisition->requisition_type }}
            </span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>User:</strong> {{ $requisition->user->name }}
            </div>
            <div class="col-md-6 text-end">
                <strong>Total Required:</strong>
                <span class="badge bg-info fs-5">{{ $totalQuantity }}</span>
            </div>
        </div>

        @forelse($requestedCategories as $catId => $data)
            @php
                $category = $data['category'];
                $requiredQty = $data['required_qty'];
                $items = $availableItems[$catId] ?? collect();
                $isRent = $requisition->service_type === 'Rent';
                $isReplacement = $requisition->requisition_type === 'Replacement';
                $rentItem = $isRent ? $requisition->rentRequests->where('item_category_id', $catId)->first() : null;

                // Use 'replacement_items' for Replacement, 'assigned_items' for others
                $fieldPrefix = $isReplacement ? 'replacement_items' : 'assigned_items';
            @endphp

            <div class="card mb-4 {{ $items->count() < $requiredQty ? 'border-danger' : 'border-success' }} shadow-sm">
                <div
                    class="card-header {{ $items->count() < $requiredQty ? 'bg-danger text-white' : 'bg-gradient bg-light' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="fs-5">{{ $category->name }}</strong>
                            <span class="mx-2">×</span>
                            <span class="badge bg-white text-dark">{{ $requiredQty }}</span>
                            @if ($isRent && $rentItem)
                                <br>
                                <small class="text-white-50">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($rentItem->from_date)->format('d M Y') }}
                                    to
                                    {{ \Carbon\Carbon::parse($rentItem->to_date)->format('d M Y') }}
                                </small>
                            @endif
                            @if ($isReplacement)
                                <br>
                                <small class="text-warning">
                                    <i class="fas fa-exchange-alt"></i> Replacement Requisition
                                </small>
                            @endif
                        </div>
                        @if ($items->count() < $requiredQty)
                            <span class="badge bg-light text-danger fs-6">
                                Only {{ $items->count() }} available ({{ $requiredQty - $items->count() }} short)
                            </span>
                        @else
                            <span class="badge bg-success">
                                {{ $items->count() }} available
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    @if ($items->isEmpty())
                        <div class="alert alert-danger mb-0 text-center">
                            <i class="fas fa-exclamation-triangle"></i>
                            No stock available for <strong>{{ $category->name }}</strong>
                        </div>
                    @else
                        @for ($i = 0; $i < $requiredQty; $i++)
                            <div class="mb-3">
                                <label class="form-label small text-muted fw-semibold">
                                    Item #{{ $i + 1 }} — {{ $category->name }}
                                    @if ($isReplacement)
                                        <span class="text-warning">(Replacement)</span>
                                    @endif
                                </label>
                                <select name="{{ $fieldPrefix }}[{{ $catId }}][]"
                                    data-category="{{ $catId }}" class="form-select select2-dynamic" required>
                                    <option value="">-- Choose Physical Item --</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->itemStock->item->name }}
                                            (SN: {{ $item->item_number }})
                                            @if ($item->quantity > 1)
                                                — {{ $item->quantity }} units available
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endfor
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-warning text-center">
                <i class="fas fa-info-circle"></i>
                No items found in this requisition.
            </div>
        @endforelse
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancel
        </button>
        <button type="submit" class="btn btn-success px-5" id="submitApprovalBtn">
            <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
            <i class="fas fa-check"></i> Issue Items
        </button>
    </div>
</form>

<style>
    .select2-results__option[aria-disabled="true"] {
        display: none !important;
    }

    .card-header.bg-gradient {
        background: linear-gradient(90deg, #f8f9fa 0%, #e9ecef 100%);
    }
</style>
