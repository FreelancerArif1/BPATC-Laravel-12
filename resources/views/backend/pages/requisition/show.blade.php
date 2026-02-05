@extends('backend.include.app')

@section('title', 'Requisition View | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('content')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                font-size: 12pt;
                line-height: 1.6;
            }

            .page-break {
                page-break-before: always;
            }
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.7;
            color: #000;
        }

        .container-main {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mb-4 {
            margin-bottom: 30px;
        }

        .mb-3 {
            margin-bottom: 20px;
        }

        .mt-4 {
            margin-top: 40px;
        }

        .header-logo img {
            height: 100px;
            margin-bottom: 15px;
        }

        .org-name {
            font-size: 28px;
            font-weight: bold;
            margin: 15px 0 10px;
        }

        .org-address {
            font-size: 16px;
            margin: 8px 0;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0 0px;
            padding-bottom: 8px;
            border-bottom: 2px solid #000;
            display: inline-block;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dotted #ccc;
        }

        .info-label {
            width: 30%;
            min-width: 200px;
        }

        .info-value {
            width: 70%;
            text-align: right;
        }

        .item-list {
            margin-top: 10px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .item-row:last-child,
        .info-row:last-child {
            border-bottom: none;
        }

        .bg-secondary {
            background-color: #b1b1b1 !important;
        }


        .item-main {
            flex: 1;
        }

        .item-details {
            text-align: right;
            min-width: 200px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .badge-secondary {
            background-color: #e2e3e5;
            color: #41464b;
        }

        .two-col {
            display: flex;
            gap: 40px;
            margin-top: 15px;
        }

        .col-half {
            flex: 1;
        }

        p {
            margin: 8px 0;
        }
    </style>

    <div class="container-fluid px-4">
        <!-- Screen Only Buttons -->
        <div class="card mb-5 p-3">
            <div class="card-body">
                <div class="mb-4 no-print">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h4 class="mb-0">Requisition View</h4>
                        <div>
                            <a href="{{ route('admin.requisition.stock.index') }}"
                                class="btn btn-sm btn-outline-primary me-2">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button onclick="printRequisition()" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-print"></i> PDF
                            </button>
                        </div>
                    </div>
                </div>

                <div id="printable-content" class="">

                    <!-- Official Header -->
                    <div class="text-center mb-4">
                        <div class="header-logo">
                            <img src="{{ Helper::getSettings('site_logo')
                                ? asset('uploads/settings/' . Helper::getSettings('site_logo'))
                                : asset('assets/img/no-img.jpg') }}"
                                alt="Logo">
                        </div>
                        <div class="org-name">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</div>
                        <div class="org-address">সাভার, ঢাকা - ১৩৪৩</div>
                        <div class="org-address">www.bpatc.gov.bd</div>
                    </div>

                    <!-- Requisition Details -->
                    <h2 class="section-title">Requisition Details</h2>
                    <div>
                        <div class="info-row">
                            <div class="info-label">Requisition No</div>
                            <div class="info-value"><strong>{{ $requisition->requisition_no }}</strong></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Requested By</div>
                            <div class="info-value">{{ $requisition->user->name }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Requisition Type</div>
                            <div class="info-value">{{ $requisition->requisition_type }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                @if ($requisition->status == 0)
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-success">Approved</span>
                                    @if ($requisition->approved_at)
                                        <br><small>on {{ $requisition->approved_at->format('d M Y') }}</small>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Applied On</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($requisition->created_at)->format('d M Y') }}
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Purpose / Description</div>
                            <div class="info-value">{{ $requisition->description ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Type-Specific Details -->
                    <div class="mt-4">
                        @switch($requisition->requisition_type)
                            @case('Product')
                                <h2 class="section-title">Requested Items</h2>
                                @if ($requisition->items->count() > 0)
                                    <div class="item-list">
                                        @foreach ($requisition->items as $item)
                                            <div class="item-row">
                                                <div class="item-main">{{ $item->itemCategory->name }}</div>
                                                <div class="item-details">{{ $item->quantity }} piece(s)</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>No items requested.</p>
                                @endif
                            @break

                            @case('Rental')
                                <h2 class="section-title">Rental Requests</h2>
                                @if ($requisition->rentRequests->count() > 0)
                                    <div class="item-list">
                                        @foreach ($requisition->rentRequests as $rent)
                                            <div class="item-row">
                                                <div class="item-main">
                                                    <div><strong>{{ $rent->category->name ?? 'N/A' }}</strong></div>
                                                    <div>Quantity: {{ $rent->quantity }}</div>
                                                </div>
                                                <div class="item-details">
                                                    <div>From: {{ \Carbon\Carbon::parse($rent->from_date)->format('d M Y') }}</div>
                                                    <div>To: {{ \Carbon\Carbon::parse($rent->to_date)->format('d M Y') }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>No rental requests.</p>
                                @endif
                            @break

                            @case('Printing Job')
                                <h2 class="section-title">Document Printing Request</h2>
                                @if ($requisition->doc)
                                    <div class="two-col">
                                        <div class="col-half">
                                            <p><strong>File:</strong><br>
                                                <a href="{{ asset('storage/printing-documents/' . $requisition->doc->file_path) }}"
                                                    target="_blank">
                                                    {{ $requisition->doc->original_name }}
                                                </a>
                                            </p>
                                            <p><strong>Pages:</strong> {{ $requisition->doc->pages }}</p>
                                            <p><strong>Paper Size:</strong> {{ $requisition->doc->paper_size }}</p>
                                        </div>
                                        <div class="col-half">
                                            <p><strong>Color:</strong> {{ $requisition->doc->is_color ? 'Yes' : 'No' }}</p>
                                            <p><strong>Double Sided:</strong>
                                                {{ $requisition->doc->is_double_sided ? 'Yes' : 'No' }}
                                            </p>
                                            <p><strong>Total Price:</strong> ৳{{ number_format($requisition->doc->total_price) }}
                                            </p>
                                            @if ($requisition->doc->instructions)
                                                <p><strong>Instructions:</strong><br>{{ $requisition->doc->instructions }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <p>No document details found.</p>
                                @endif
                            @break

                            @case('Return')
                                <h2 class="section-title">Items to Return</h2>
                                @if ($requisition->returnItems->count() > 0)
                                    <div class="item-list">
                                        @foreach ($requisition->returnItems as $return)
                                            @php
                                                $approved = $return->equipmentApproved;
                                                $itemName =
                                                    $approved?->multiplestockItems?->itemStock?->item?->name ??
                                                    'Unknown';
                                                $serial = $approved?->multiplestockItems?->item_number ?? 'N/A';
                                            @endphp
                                            <div class="item-row">
                                                <div class="item-main">
                                                    <div><strong>{{ $itemName }}</strong></div>
                                                    <div>Serial: {{ $serial }} | Quantity: {{ $return->return_quantity }}
                                                    </div>
                                                </div>
                                                <div class="item-details">
                                                    <div><span class="badge badge-info">{{ ucfirst($return->condition) }}</span>
                                                    </div>
                                                    <div><small>{{ $return->remarks ?? '-' }}</small></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>No items to return.</p>
                                @endif
                            @break

                            @case('Replacement')
                                <h2 class="section-title">Items for Replacement</h2>
                                @if ($requisition->replacementItems->count() > 0)
                                    <div class="item-list">
                                        @foreach ($requisition->replacementItems as $replace)
                                            @php
                                                $approved = $replace->originalItem;
                                                $itemName =
                                                    $approved?->multiplestockItems?->itemStock?->item?->name ??
                                                    'Unknown';
                                                $serial = $approved?->multiplestockItems?->item_number ?? 'N/A';
                                            @endphp
                                            <div class="item-row">
                                                <div class="item-main">
                                                    <div><strong>{{ $itemName }}</strong></div>
                                                    <div>Serial: {{ $serial }} | Quantity: {{ $replace->quantity }}</div>
                                                </div>
                                                <div class="item-details">
                                                    <div><span
                                                            class="badge {{ $replace->status == 'issued' ? 'badge-success' : ($replace->status == 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                                                            {{ ucfirst($replace->status) }}
                                                        </span></div>
                                                    <div><small>{{ ucfirst($replace->condition) }} condition</small></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>No replacement items.</p>
                                @endif
                            @break

                            @case('Hiring Requisition')
                                <h2 class="section-title">Hiring Requisition Details</h2>
                                @if ($requisition->hiring)
                                    @php
                                        $h = $requisition->hiring;
                                        $salary =
                                            $h->salary_min || $h->salary_max
                                                ? '৳' .
                                                    number_format($h->salary_min ?? 0) .
                                                    ' - ৳' .
                                                    number_format($h->salary_max ?? 0)
                                                : 'Not specified';
                                    @endphp
                                    <div class="two-col">
                                        <div class="col-half">
                                            <p><strong>Job Title:</strong> {{ $h->job_title }}</p>
                                            <p><strong>Employment Type:</strong>
                                                {{ ucwords(str_replace('-', ' ', $h->employment_type)) }}
                                            </p>
                                        </div>
                                        <div class="col-half">
                                            <p><strong>Salary Range:</strong> {{ $salary }}</p>
                                            <p><strong>Laptop Required:</strong>
                                                <span
                                                    class="badge {{ $h->laptop_required ? 'badge-success' : 'badge-secondary' }}">
                                                    {{ $h->laptop_required ? 'Yes' : 'No' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <p>Hiring details not available.</p>
                                @endif
                            @break

                            @default
                                <p>No specific details available for this requisition type.</p>
                        @endswitch
                    </div>

                </div>
            </div>
        </div>
        <!-- Timeline -->
        <div class="card mb-3 p-3">
            <div class="card-body">
                @include('backend.pages.requisition.timeline')
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function printRequisition() {
            const element = document.getElementById('printable-content');
            const opt = {
                margin: [15, 15, 15, 15],
                padding: [5, 5, 5, 5],
                filename: 'Requisition-{{ $requisition->requisition_no }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };
            html2pdf().from(element).set(opt).save();
        }
    </script>
@endsection
