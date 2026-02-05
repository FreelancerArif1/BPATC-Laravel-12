{{-- Workflow Timeline Section --}}

<style>
    strong {
        font-weight: 500;
    }
</style>
<section class="">
    <div class="card shadow-sm border-0">
        <div class="card-header" style="background: #5a974c3b;">
            <b class="card-title mb-0" style="color: #333">
                <i class="ph ph-timeline me-2"></i> <span style="color: #333">Workflow timeline</span>
                <span class="badge bg-light text-dark ms-2">
                    Step {{ $requisition->current_step }} of {{ $requisition->total_steps }}:
                    {{ $requisition->current_step_name ?? 'Pending' }}
                </span>
            </b>
        </div>
        <div class="card-body p-0">
            @if ($requisition->activityLogs->count() > 0)
                <div class="timeline-container position-relative p-3">
                    <!-- Vertical Timeline Line -->
                    <div class="timeline-line position-absolute start-1 translate-middle-x bg-primary opacity-25"
                        style="width: 4px; height: calc(100% - 40px); top: 20px; z-index: 1;"></div>

                    @foreach ($requisition->activityLogs->sortBy('created_at') as $index => $log)
                        @php
                            $isApproved = $log->current_status === 1;
                            $isRejected = $log->current_status === 3;
                            $isCurrent =
                                $index == $requisition->activityLogs->count() - 1 && $requisition->is_approved == 0;
                            $isIssued = $log->current_status == 2;

                            $borderColor = $isApproved
                                ? 'border-success'
                                : ($isRejected
                                    ? 'border-danger'
                                    : 'border-warning');
                            $icon = $isApproved ? 'check-circle' : ($isRejected ? 'x-circle' : 'clock');
                            $iconColor = $isApproved ? 'text-success' : ($isRejected ? 'text-danger' : 'text-warning');
                        @endphp

                        <div class="timeline-item position-relative mb-3">
                            <!-- Timeline Dot -->
                            <div class="timeline-dot position-absolute start-1 translate-middle-x {{ $iconColor }} bg-white border border-3 shadow-sm"
                                style="width: 20px; height: 20px; border-radius: 50%; z-index: 2; top: 10px;">
                                <i
                                    class="ph ph-{{ $icon }} fs-5 position-absolute top-50 start-50 translate-middle"></i>
                            </div>

                            <!-- Timeline Content -->
                            <div
                                class="timeline-content bg-white rounded-3 p-3 shadow-sm {{ $borderColor }} border-start border-2 ms-5">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="mb-1 fw-bold-changed text-dark">
                                            <i class="ph ph-{{ $icon }} {{ $iconColor }} me-2"></i>
                                            {{ $log->workflowSetup->step_name ??
                                                ($log->current_status == 0
                                                    ? 'Initial Requisition'
                                                    : ($log->current_status == 1
                                                        ? 'Approved'
                                                        : ($log->current_status == 2
                                                            ? 'Items Issued'
                                                            : ($log->status === 'rejected'
                                                                ? 'Rejected'
                                                                : 'Processed')))) }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="ph ph-calendar me-1"></i>
                                            {{ $log->created_at->format('d M Y, h:i A') }}
                                            @if ($log->user)
                                                <br>
                                                <i class="ph ph-user me-1"></i>
                                                User: <strong>{{ $log->user->name }}</strong>
                                                @if ($log->actionBy)
                                                    <i class="ph ph-shield-check ms-4 me-1"></i>
                                                    Action By: <strong>{{ $log->actionBy->name }}</strong>
                                                @endif
                                            @endif
                                        </small>
                                    </div>

                                    <div>
                                        @if ($isCurrent)
                                            <span class="badge bg-warning text-dark">Current Step</span>
                                        @elseif ($isIssued)
                                            <span class="badge bg-info">Issued</span>
                                        @elseif ($isApproved)
                                            <span class="badge bg-success">Approved</span>
                                        @elseif ($isRejected)
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">In Progress</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Notes / Description -->
                                @if ($log->description)
                                    <p class="mb-3 text-dark">{{ $log->description }}</p>
                                @endif

                                @if ($log->note)
                                    <div class="alert alert-info py-2 px-3 small mb-3">
                                        <strong>Note:</strong> {{ $log->note }}
                                    </div>
                                @endif

                                @if ($log->reason)
                                    <div class="alert alert-danger py-2 px-3 small mb-3">
                                        <strong>Reason:</strong> {{ $log->reason }}
                                    </div>
                                @endif

                                <!-- TYPE-SPECIFIC CONTENT -->
                                @switch($requisition->requisition_type)
                                    @case('Product')
                                    @case('Replacement')
                                        {{-- Requested Items: Show only before issuance --}}
                                        @if (!$isIssued && $requisition->items->isNotEmpty())
                                            <div class="bg-light p-3 rounded border-start border-primary border-2 mb-4">
                                                <h6 class=" fw-bold-changed mb-3">
                                                    <i class="ph ph-clipboard-text me-2"></i>
                                                    Requested Items
                                                </h6>
                                                <div class="row g-3">
                                                    @foreach ($requisition->items as $reqItem)
                                                        <div class="col-md-6 col-lg-4">
                                                            <div
                                                                class="bg-white p-3 rounded shadow-sm border d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <div class="fw-semibold">{{ $reqItem->itemCategory->name }}
                                                                    </div>
                                                                    @if ($reqItem->item_name)
                                                                        <small
                                                                            class="text-muted">{{ $reqItem->item_name }}</small>
                                                                    @endif
                                                                </div>
                                                                <span class="badge bg-primary">Qty:
                                                                    {{ $reqItem->quantity }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Physical Items Issued: Show only on issuance step --}}
                                        @if ($isIssued && $requisition->approvedItems->isNotEmpty())
                                            <div
                                                class="bg-success bg-opacity-10 p-3 rounded border-start border-success border-2">
                                                <h6 class="text-success fw-bold-changed mb-4">
                                                    <i class="ph ph-package me-2"></i>
                                                    Physical Items Issued
                                                    <span
                                                        class="badge bg-success ms-2">{{ $requisition->approvedItems->count() }}
                                                        item(s)</span>
                                                </h6>
                                                <div class="row g-4">
                                                    @foreach ($requisition->approvedItems as $approved)
                                                        @if ($approved->multiplestockItems)
                                                            @php
                                                                $stock = $approved->multiplestockItems;
                                                                $item = $stock->itemStock?->item;
                                                            @endphp
                                                            <div class="col-md-6 col-lg-4">
                                                                <div class="card border-success shadow-sm h-100">
                                                                    <div class="card-body">
                                                                        <div class="p-3">
                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                <h6 class="fw-bold-changed text-success mb-0">
                                                                                    {{ $item?->name ?? 'Unknown Item' }}
                                                                                </h6>
                                                                                <span class="badge bg-dark small">Serial:
                                                                                    {{ $stock->item_number ?? 'N/A' }}</span>
                                                                            </div>
                                                                            <div class="small text-muted">
                                                                                <i class="ph ph-tag me-1"></i>
                                                                                {{ $item?->itemCategory?->name ?? 'N/A' }}
                                                                            </div>
                                                                            <div
                                                                                class="d-flex justify-content-between small text-muted mt-2">
                                                                                <span><i
                                                                                        class="ph ph-calendar-check me-1"></i>{{ $approved->issued_at?->format('d M Y') }}</span>
                                                                                <span>Qty: {{ $approved->quantity }}</span>
                                                                            </div>
                                                                            @if ($approved->condition)
                                                                                <div class="mt-3">
                                                                                    <span
                                                                                        class="badge bg-info text-dark">Condition:
                                                                                        {{ ucfirst($approved->condition) }}</span>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @break

                                    @case('Rental')
                                        @if ($requisition->rentRequests->isNotEmpty())
                                            <div class="bg-info bg-opacity-10 p-3 rounded border-start border-info border-2">
                                                <h6 class="text-info fw-bold-changed mb-3">
                                                    <i class="ph ph-calendar-blank me-2"></i>Rental Schedule
                                                </h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Category</th>
                                                                <th>Quantity</th>
                                                                <th>From</th>
                                                                <th>To</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($requisition->rentRequests as $rent)
                                                                <tr>
                                                                    <td>{{ $rent->category->name ?? 'N/A' }}</td>
                                                                    <td>{{ $rent->quantity }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($rent->from_date)->format('d M Y') }}
                                                                    </td>
                                                                    <td>{{ \Carbon\Carbon::parse($rent->to_date)->format('d M Y') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    @break

                                    @case('Return')
                                        @if ($requisition->returnItems->isNotEmpty())
                                            <div
                                                class="bg-warning bg-opacity-10 p-3 rounded border-start border-warning border-2">
                                                <h6 class="text-warning fw-bold-changed mb-3">
                                                    <i class="ph ph-arrow-bend-left-up me-2"></i>Items to be Returned
                                                </h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Item</th>
                                                                <th>Serial</th>
                                                                <th>Qty</th>
                                                                <th>Condition</th>
                                                                <th>Remarks</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($requisition->returnItems as $return)
                                                                @php
                                                                    $approved = $return->equipmentApproved;
                                                                    $name =
                                                                        $approved?->multiplestockItems?->itemStock
                                                                            ?->item?->name ?? 'Unknown';
                                                                    $serial =
                                                                        $approved?->multiplestockItems?->item_number ??
                                                                        'N/A';
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $name }}</td>
                                                                    <td>{{ $serial }}</td>
                                                                    <td>{{ $return->return_quantity }}</td>
                                                                    <td>{{ ucfirst($return->condition) }}</td>
                                                                    <td>{{ $return->remarks ?? '-' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    @break

                                    @case('Printing Job')
                                        @if ($requisition->doc)
                                            <div
                                                class="bg-white bg-opacity-10 p-3 rounded border-start border-secondary border-2">
                                                <h6 class="text-black fw-bold-changed mb-3">
                                                    <i class="ph ph-printer me-2"></i>Printing Job Details
                                                </h6>
                                                <div class="row g-3 small">
                                                    <div class="col-md-6"><strong>File:</strong>
                                                        {{ $requisition->doc->original_name }}</div>
                                                    <div class="col-md-6"><strong>Pages:</strong>
                                                        {{ $requisition->doc->pages }}</div>
                                                    <div class="col-md-6"><strong>Paper Size:</strong>
                                                        {{ $requisition->doc->paper_size }}</div>
                                                    <div class="col-md-6"><strong>Color:</strong>
                                                        {{ $requisition->doc->is_color ? 'Yes' : 'No' }}</div>
                                                    <div class="col-md-6"><strong>Double Sided:</strong>
                                                        {{ $requisition->doc->is_double_sided ? 'Yes' : 'No' }}</div>
                                                    <div class="col-md-6"><strong>Price:</strong>
                                                        ৳{{ $requisition->doc->total_price }}</div>
                                                    @if ($requisition->doc->instructions)
                                                        <div class="col-12 mt-2">
                                                            <strong>Instructions:</strong><br>
                                                            <em>{{ $requisition->doc->instructions }}</em>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @break

                                    @case('Hiring Requisition')
                                        @if ($requisition->hiring)
                                            @php $h = $requisition->hiring; @endphp
                                            <div
                                                class="bg-purple bg-opacity-10 p-3 rounded border-start border-purple border-2">
                                                <h6 class="text-purple fw-bold-changed mb-3">
                                                    <i class="ph ph-briefcase me-2"></i>Hiring requisition details
                                                </h6>
                                                <div class="row g-3 small">
                                                    <div class="col-md-6"><b>Job title:</b> {{ $h->job_title }}</div>
                                                    <div class="col-md-6"><b>Type:</b>
                                                        {{ ucwords(str_replace('-', ' ', $h->employment_type)) }}</div>
                                                    <div class="col-md-6"><b>Salary range:</b>
                                                        @if ($h->salary_min || $h->salary_max)
                                                            ৳{{ number_format($h->salary_min ?? 0) }} -
                                                            ৳{{ number_format($h->salary_max ?? 0) }}
                                                        @else
                                                            Not specified
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6"><b>Laptop required:</b>
                                                        <span
                                                            class="badge bg-{{ $h->laptop_required ? 'success' : 'secondary' }}">
                                                            {{ $h->laptop_required ? 'Yes' : 'No' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @break
                                @endswitch

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="ph ph-clock fs-1 mb-3"></i>
                    <p>No workflow activity recorded yet.</p>
                    <small>This requisition is awaiting initial processing.</small>
                </div>
            @endif
        </div>
    </div>
</section>
