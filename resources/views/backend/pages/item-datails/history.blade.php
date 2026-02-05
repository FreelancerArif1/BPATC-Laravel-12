<style>
    .card-body {
        padding: 15px !important;
        border: none !important;
    }

    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
    }

    .timeline {
        position: relative;
        padding-left: 40px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-icon {
        position: absolute;
        left: -40px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    .timeline-content {
        margin-left: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    strong {
        font-weight: 600;
        color: #212529;
        font-size: 13px;
    }

    p,
    small,
    span {
        font-size: 13px;
    }

    .condition-note {
        font-size: 11px;
        color: #6c757d;
        font-style: italic;
    }
</style>

<div class="container timeline-container p-4">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <img src="{{ asset($item?->image) }}" class="product-image me-3" alt="Product Image">
        <div>
            <h6 class="mb-1">{{ $item?->name }} #{{ $inventory_item->id }}</h6>
            <p class="text-muted mb-0">
                {{ $itemsCategory?->name }} {{ $subcategory->name }} -
                {{ $inventory_item?->model ?? $item?->model }}
                — Serial No: {{ $inventory?->serial_no ?? 'N/A' }}
            </p>
        </div>
    </div>

    <div class="timeline">
        @php

            $relevantLogs = $logs
                ->filter(function ($log) {
                    $status = $log->current_status;
                    $type = $log->requisition_type;

                    return $status == 6 || // Purchase from Supplier
                        ($status == 2 && $type == 'Product') ||
                        ($status == 2 && $type == 'Rental') ||
                        ($status == 2 && $type == 'Return') ||
                        ($status == 1 && $type == 'Replacement') || // Replacement approval (old item marked replaced)
                        ($status == 2 && $type == 'Replacement'); // Replacement issuance (new item marked issued)
                })
                ->sortBy('action_time')
                ->values();

            $lastReturnedCondition = null;
        @endphp

        @forelse($relevantLogs as $index => $log)
            @php
                $status = $log->current_status;
                $type = $log->requisition_type;

                // Determine event type
                if ($status == 6) {
                    $iconClass = 'bg-primary';
                    $icon = 'ph ph-package';
                    $title = 'Purchased from Supplier';
                    $isPurchase = true;
                } elseif ($status == 2 && $type == 'Product') {
                    $iconClass = 'bg-success';
                    $icon = 'ph ph-user';
                    $title = 'Issued to Customer';
                    $isPurchase = false;
                } elseif (
                    ($status == 1 || $status == 2 || $status == 5) &&
                    in_array($type, ['Return', 'Replacement'])
                ) {
                    // Special handling for Return and Replacement
                    if ($type == 'Return') {
                        $iconClass = 'bg-warning';
                        $icon = 'ph ph-arrow-counter-clockwise';
                        $title = 'Returned' . ($status == 5 ? ' (Completed)' : '');
                        $isPurchase = false;
                    } else {
                        // Replacement
                        if ($status == 1) {
                            // Approval phase: old item is being replaced
                            $iconClass = 'bg-warning';
                            $icon = 'ph ph-arrow-counter-clockwise';
                            $title = 'Replaced';
                            $isPurchase = false;
                        } else {
                            // status == 2
                            // Issuance phase: new item issued as replacement
                            $iconClass = 'bg-success';
                            $icon = 'ph ph-user';
                            $title = 'Issued as Replacement';
                            $isPurchase = false;
                        }
                    }

                    // Capture condition from return/replacement (usually on approval or completion)
                    if ($log->current_condition) {
                        $lastReturnedCondition = $log->current_condition;
                    }
                } elseif ($status == 2 && $type == 'Rental') {
                    $iconClass = 'bg-success';
                    $icon = 'ph ph-calendar-check';
                    $title = 'Rental Issued';
                    $isPurchase = false;
                } else {
                    continue;
                }

                $actionTime = $log->action_time?->format('F d, Y · h:i A') ?? 'Unknown Date';
                $actionByUser = $log->actionBy?->name ?? 'Unknown User';
                $supplierName = $log->supplier_id ? $suppliers[$log->supplier_id] ?? 'Unknown Supplier' : null;
                $supplierLogo = \App\Models\Supplier::find($log->supplier_id)?->logo;

                $supplierImg = $supplierLogo ? asset($supplierLogo) : asset('assets/img/user.jpeg');
                $customerName =
                    \App\Models\User::find($log->user_id)?->name ??
                    ($log->current_product_holder ?? ($log->previous_product_holder ?? 'Unknown Customer'));
                $customerLogo = \App\Models\User::find($log->user_id)?->profile_image;
                $customerImg = $customerLogo ? asset($customerLogo) : asset('assets/img/user.jpeg');

                $unitPrice =
                    $isPurchase && $log->total_qty > 0 ? number_format($log->total_price / $log->total_qty, 2) : null;

                // Condition logic: use returned condition if this is a re-issue after return/replacement
                $displayCondition = $log->current_condition ?? 'Excellent';
                if (!$isPurchase && str_starts_with($title, 'Issued') && $lastReturnedCondition) {
                    $displayCondition = $lastReturnedCondition;
                }
            @endphp

            <div class="timeline-item">
                <div class="timeline-icon {{ $iconClass }}">
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="timeline-content card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h6 class="mb-0">{{ $title }}</h6>
                            <small class="text-muted">{{ $actionTime }}</small>
                        </div>


                        @if ($isPurchase && $supplierName)
                            <!-- Purchase -->
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ $supplierImg }}" class="avatar me-2" alt="Supplier">
                                <strong>Supplier:</strong>&nbsp;{{ $supplierName }}
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Price:</strong> BDT {{ $unitPrice }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Purchased By:</strong> {{ $actionByUser }}
                                </div>
                            </div>
                        @else
                            <!-- Issued / Returned / Replaced -->
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ $customerImg }}" class="avatar me-2" alt="Customer">
                                <strong>Customer:</strong>&nbsp;{{ $customerName }}
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Issued By:</strong> {{ $actionByUser }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Condition:</strong> {{ $displayCondition }}

                                </div>
                            </div>
                            @if ($log->total_price > 0)
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <strong>Price:</strong> BDT {{ number_format($log->total_price, 2) }}
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <p class="text-muted">No purchase, issue, or return history found for this item.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
