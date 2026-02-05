<?php

namespace App\Http\Controllers\Backend;

use App\Models\activityLog;
use App\Models\RequisitionReplacement;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Models\RequisitionModel;
use App\Models\EquipmentApproved;
use App\Models\InventoryItems;


use App\Models\RequisitionItem;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class EquipmentsController extends Controller
{
    public function index()
    {
        $users = EquipmentApproved::with('user')
            ->select('user_id')
            ->distinct()
            ->get()
            ->pluck('user');

        return view('backend.pages.equipments.index', compact('users'));
    }

    public function create(Request $request)
    {
        $user = User::all();


        $requisitions = RequisitionModel::whereIn('requisition_type', ['Product', 'Rental', 'Replacement', 'Return', 'Hiring Requisition', 'Printing Job'])
            ->where('status', 1)

            ->orderBy('created_at', 'desc')
            ->get()
            ->mapWithKeys(function ($req) {
                $label = $req->requisition_no;



                return [$req->id => $label];
            });

        $selectedRequisitionNo = $request->get('requisition_no');

        return view('backend.pages.equipments.create', compact(
            'user',
            'requisitions',
            'selectedRequisitionNo'
        ));
    }

    public function getRequisitionDetails($id)
    {
        $requisition = RequisitionModel::with([
            'user',
            'items.itemCategory',
            'rentRequests.category',        // For Rent
            'itemStock.item.itemCategory',   // For Maintenance
            'hiring'
        ])->findOrFail($id);

        // Block if already processed
        if ($requisition->status != 1) {
            return '<div class="alert alert-danger p-4 text-center">
            This requisition has already been processed.
        </div>';
        }

        // ───── Build $requestedCategories ─────
        $requestedCategories = collect();

        // 1. Product Requisition (multiple items)
        if ($requisition->requisition_type === 'Product') {
            foreach ($requisition->items as $item) {
                $catId = $item->item_category_id;

                $current = $requestedCategories->get($catId, [
                    'category' => $item->itemCategory,
                    'required_qty' => 0
                ]);

                $current['required_qty'] += $item->quantity;
                $requestedCategories->put($catId, $current);
            }
        }

        // 2. Rent Requisition
        elseif ($requisition->requisition_type === 'Rental') {
            foreach ($requisition->rentRequests as $rent) {
                $catId = $rent->item_category_id;

                $requestedCategories->put($catId, [
                    'category' => $rent->category,
                    'required_qty' => $rent->quantity ?? 1,
                    'rent_from' => $rent->from_date,
                    'rent_to' => $rent->to_date,
                ]);
            }
        }

        // 3. Maintenance (single item)
        elseif ($requisition->requisition_type === 'Maintenance' && $requisition->itemStock?->item?->itemCategory) {
            $cat = $requisition->itemStock->item->itemCategory;
            $requestedCategories->put($cat->id, [
                'category' => $cat,
                'required_qty' => $requisition->maintence_quantity ?? 1,
            ]);
        }

        // 4. Document Service (no items)
        // ───── 4. Document Service / Printing Job (No physical items) ─────
        elseif ($requisition->requisition_type === 'Printing Job') {
            return '<div class="alert alert-info p-4 text-center">
                    <i class="fas fa-file-alt fa-3x mb-3 text-primary"></i><br>
                    <strong>This is a Document Service Request</strong><br>
                    No physical items to approve.<br><br>

                    <div class="btn-group" role="group">
                        <form action="' . route('requisitions.approve', $requisition->id) . '" 
                              method="POST" style="display:inline;" >
                            ' . csrf_field() . '
                            ' . method_field('PATCH') . '
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Approve
                            </button>
                        </form>

                        <form action="' . route('requisitions.reject', $requisition->id) . '" 
                              method="POST" style="display:inline;" class="ms-2">
                            ' . csrf_field() . '
                            ' . method_field('PATCH') . '
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>';
        }

        // ──────────────────────────────────────────────────────
        // 5. Return — Manual Approval Required
        // ──────────────────────────────────────────────────────
        elseif ($requisition->requisition_type === 'Return') {
            if ($requisition->returnItems->isEmpty()) {
                return '<div class="alert alert-warning p-4 text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>
                        No items listed for return.
                    </div>';
            }

            $returnList = $requisition->returnItems->map(function ($return) {
                $approved = $return->equipmentApproved;
                $item = $approved?->multiplestockItems?->itemStock?->item;
                $serial = $approved?->multiplestockItems?->item_number ?? 'N/A';

                $conditionBadge = match ($return->condition) {
                    'excellent' => '<span class="badge bg-success">Excellent</span>',
                    'good' => '<span class="badge bg-primary">Good</span>',
                    'average' => '<span class="badge bg-warning">Average</span>',
                    'damaged' => '<span class="badge bg-danger">Damaged</span>',
                    default => '<span class="badge bg-secondary">' . ucfirst($return->condition) . '</span>'
                };

                $returnedBy = $return->returnedBy?->name ?? 'Unknown User';
                $returnedAt = \Carbon\Carbon::parse($return->returned_at)->format('d M Y');

                return "
                <div class='card mb-3 border-left-warning'>
                    <div class='card-body py-3'>
                        <h6 class='card-title mb-2'><strong>{$item?->name}</strong></h6>
                        <div class='row small text-muted'>
                            <div class='col-md-6'>
                                Serial: <strong>{$serial}</strong><br>
                                Quantity: <strong>{$return->return_quantity}</strong><br>
                                Condition: {$conditionBadge}
                            </div>
                            <div class='col-md-6'>
                                Returned by: <strong>{$returnedBy}</strong><br>
                                Date: <strong>{$returnedAt}</strong>
                                " . ($return->remarks ? "<br><em>Remarks: " . e($return->remarks) . "</em>" : "") . "
                            </div>
                        </div>
                    </div>
                </div>
            ";
            })->implode('');

            return '<div class="p-4">
                    <h4 class="text-center text-warning mb-4">
                        <i class="fas fa-undo-alt fa-2x me-2"></i>
                        Return Requisition – Pending Approval
                    </h4>
                    <p class="text-center text-muted mb-5">
                        Approve to return these items to inventory and remove from user.
                    </p>

                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            ' . $returnList . '
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="text-center">
                        <div class="btn-group" role="group">
                            <form action="' . route('requisitions.approve', $requisition->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . '
                                ' . method_field('PATCH') . '
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-check me-2"></i> Approve Return
                                </button>
                            </form>

                            <form action="' . route('requisitions.reject', $requisition->id) . '" method="POST" style="display:inline;" class="ms-2">
                                ' . csrf_field() . '
                                ' . method_field('PATCH') . '
                                <button type="submit" class="btn btn-danger btn-lg px-5">
                                    <i class="fas fa-times me-2"></i> Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>';
        }

        // ───── 5. HIRING REQUISITION — Manual Approval (like Printing Job) ─────
        elseif ($requisition->requisition_type === 'Hiring Requisition') {

            // Eager load hiring details if not already
            // (Recommended: add 'hiring' to the initial with() array at the top)
            $hiring = $requisition->hiring;

            if (!$hiring) {
                return '<div class="alert alert-warning p-4 text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>
                        Hiring details not found for this requisition.
                    </div>';
            }

            $employmentType = ucwords(str_replace('-', ' ', $hiring->employment_type));

            $salaryRange = 'Not specified';
            if ($hiring->salary_min || $hiring->salary_max) {
                $min = $hiring->salary_min ? number_format($hiring->salary_min) . 'TK' : '?';
                $max = $hiring->salary_max ? number_format($hiring->salary_max) . 'TK' : '?';
                $salaryRange = "{$min} - {$max}";
            }

            $laptopBadge = $hiring->laptop_required
                ? '<span class="badge bg-success fs-6">Laptop Required</span>'
                : '<span class="badge bg-secondary fs-6">No Laptop Needed</span>';

            return '<div class="alert alert-info p-5 text-center shadow-sm border-0 rounded-3">
                    <i class="fas fa-user-plus fa-4x mb-4 text-primary"></i><br>
                    <h4 class="text-primary mb-3"><strong>Hiring Requisition</strong></h4>
                    
                    <div class="row justify-content-center mt-4">
                        <div class="col-md-8">
                            <div class="bg-light p-4 rounded">
                                <h5 class="mb-3"> ' . e($hiring->job_title) . '</h5>
                                <div class="row text-start small">
                                    <div class="col-md-6 mb-2">
                                        <strong>Employment Type:</strong> ' . $employmentType . '
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Salary Range:</strong> ' . $salaryRange . '
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        ' . $laptopBadge . '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="mt-4 text-muted">
                        Approve to proceed with recruitment process.<br>
                        No physical items will be issued at this stage.
                    </p>

                    <div class="btn-group mt-4" role="group">
                        <form action="' . route('requisitions.approve', $requisition->id) . '" 
                              method="POST" style="display:inline;">
                            ' . csrf_field() . '
                            ' . method_field('PATCH') . '
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-check me-2"></i> Approve Hiring
                            </button>
                        </form>

                        <form action="' . route('requisitions.reject', $requisition->id) . '" 
                              method="POST" style="display:inline;" class="ms-3">
                            ' . csrf_field() . '
                            ' . method_field('PATCH') . '
                            <button type="submit" class="btn btn-danger btn-lg px-5">
                                <i class="fas fa-times me-2"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>';
        }

        // ──────────────────────────────────────────────────────
        // 6. REPLACEMENT — Issue New Items (same flow as Product)
        // ──────────────────────────────────────────────────────
        elseif ($requisition->requisition_type === 'Replacement') {
            if ($requisition->replacementItems->isEmpty()) {
                return '<div class="alert alert-warning p-4 text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>
                        No items listed for replacement.
                    </div>';
            }

            // Build requested categories from the ORIGINAL items being replaced
            foreach ($requisition->replacementItems as $replace) {
                $approved = $replace->originalItem; // EquipmentApproved
                $item = $approved?->multiplestockItems?->itemStock?->item;

                if (!$item || !$item->itemCategory) {
                    continue; // skip if no valid category
                }

                $catId = $item->itemCategory->id;

                $current = $requestedCategories->get($catId, [
                    'category' => $item->itemCategory,
                    'required_qty' => 0,
                    'replacements' => collect(), // to show which items are being replaced
                ]);

                $current['required_qty'] += $replace->quantity;

                // Store details for display in modal
                $current['replacements']->push([
                    'serial' => $approved?->multiplestockItems?->item_number ?? 'N/A',
                    'quantity' => $replace->quantity,
                    'condition' => $replace->condition,
                    'notes' => $replace->notes,
                ]);

                $requestedCategories->put($catId, $current);
            }

            if ($requestedCategories->isEmpty()) {
                return '<div class="alert alert-danger p-4 text-center">
                        <i class="fas fa-exclamation-triangle"></i><br>
                        Could not determine categories for replacement items.<br>
                        Approval is not possible.
                    </div>';
            }

            // Load available physical stock for each requested category (same as Product)
            $availableItems = [];
            foreach ($requestedCategories as $catId => $data) {
                $availableItems[$catId] = InventoryItems::with('itemStock.item')
                    ->whereHas('itemStock.item', fn($q) => $q->where('item_category_id', $catId))
                    ->where('quantity', '>', 0)
                    ->orderBy('item_number')
                    ->get();
            }

            // Check if any stock is available
            $hasStock = collect($availableItems)->flatten(1)->count() > 0;
            if (!$hasStock) {
                return '<div class="alert alert-danger p-4 text-center">
                        <i class="fas fa-box-open fa-3x mb-3 text-muted"></i><br>
                        <strong>No replacement stock available</strong><br>
                        There are no available items in the requested categories.<br>
                        You cannot approve this replacement request at this time.
                    </div>';
            }

            // Use the same multi-approval modal as Product
            return view('backend.pages.equipments.approval_modal_multi', [
                'requisition' => $requisition,
                'requestedCategories' => $requestedCategories,
                'availableItems' => $availableItems,
                'totalQuantity' => $requestedCategories->sum('required_qty'),
                'approvalType' => 'replacement', // optional: for custom messages in blade
            ])->render();
        }

        // Fallback
        if ($requestedCategories->isEmpty()) {
            return '<div class="alert alert-warning p-4 text-center">
            No items or category found in this requisition.
        </div>';
        }

        // ───── Load Available Physical Items ─────
        $availableItems = [];

        foreach ($requestedCategories as $catId => $data) {
            $availableItems[$catId] = InventoryItems::with('itemStock.item')
                ->whereHas('itemStock.item', fn($q) => $q->where('item_category_id', $catId))
                ->where('quantity', '>', 0)
                ->where(function ($query) {
                    // Subquery: Get the latest activity log for each inventory item
                    $latestLogSubquery = DB::table('activity_logs')
                        ->select('current_condition')
                        ->whereColumn('item_ids', 'inventory_items.id')
                        ->orderByDesc('created_at')
                        ->limit(1);

                    // Exclude if latest condition is 'damaged'
                    $query->whereRaw("COALESCE(({$latestLogSubquery->toSql()}), 'good') != 'damaged'", $latestLogSubquery->getBindings());
                })
                ->orderBy('item_number')
                ->get();
        }

        // Optional: Early block if no stock
        $hasStock = collect($availableItems)->flatten(1)->count() > 0;
        if (!$hasStock) {
            return '<div class="alert alert-danger p-4 text-center">
            <i class="fas fa-exclamation-triangle"></i><br>
            No stock available for any requested items.<br>
            Approval is not possible at this time.
        </div>';
        }

        return view('backend.pages.equipments.approval_modal_multi', [
            'requisition' => $requisition,
            'requestedCategories' => $requestedCategories,
            'availableItems' => $availableItems,
            'totalQuantity' => $requestedCategories->sum('required_qty'),
        ])->render();
    }

    // Updated: Returns JSON for multi-category details
    public function fetchRequisitionDetails($id)
    {
        $requisition = RequisitionModel::with([
            'user',
            'items.itemCategory',
            'rentRequests.category',     // For Rent
            'itemStock.item.itemCategory', // For Maintenance
            'hiring',

        ])->find($id);

        if (!$requisition) {
            return response()->json([
                'success' => false,
                'message' => 'Requisition not found!',
            ], 404);
        }

        $items = [];
        $totalQuantity = 0;

        // ───── PRODUCT REQUISITION ─────
        if ($requisition->requisition_type === 'Product') {
            if ($requisition->items->count() > 0) {
                $items = $requisition->items->map(function ($reqItem) {
                    return [
                        'category_id' => $reqItem->itemCategory->id,
                        'category_name' => $reqItem->itemCategory->name,
                        'quantity' => $reqItem->quantity,
                    ];
                })->toArray();

                $totalQuantity = $requisition->items->sum('quantity');
            }

            // ───── RENT REQUISITION ─────
        } elseif ($requisition->requisition_type === 'Rental') {
            if ($requisition->rentRequests->count() > 0) {
                $items = $requisition->rentRequests->map(function ($rent) {
                    return [
                        'category_id' => $rent->category?->id,
                        'category_name' => $rent->category?->name ?? 'Unknown Category',
                        'quantity' => $rent->quantity ?? 1,
                        'from_date' => $rent->from_date,
                        'to_date' => $rent->to_date,
                        'rent_period' => \Carbon\Carbon::parse($rent->from_date)->format('d M') . ' → ' .
                            \Carbon\Carbon::parse($rent->to_date)->format('d M Y'),
                    ];
                })->toArray();

                $totalQuantity = $requisition->rentRequests->sum('quantity');
            }

            // ───── MAINTENANCE ─────
        } elseif ($requisition->requisition_type === 'Maintenance') {
            $items = [
                [
                    'category_id' => $requisition->itemStock?->item?->itemCategory?->id,
                    'category_name' => $requisition->itemStock?->item?->itemCategory?->name ?? 'Unknown Item',
                    'quantity' => $requisition->maintence_quantity ?? 1,
                ]
            ];
            $totalQuantity = $requisition->maintence_quantity ?? 1;

            // ───── DOCUMENT SERVICE ─────
        } elseif ($requisition->requisition_type === 'Printing Job') {
            $items = [
                [
                    'category_name' => 'Document Service Request',
                    'quantity' => 1,
                ]
            ];
            $totalQuantity = 1;
        }
        // ───── RETURN REQUISITION ─────
        elseif ($requisition->requisition_type === 'Return') {
            if ($requisition->returnItems->count() > 0) {
                $items = $requisition->returnItems->map(function ($return) {
                    $approved = $return->equipmentApproved;
                    $stockItem = $approved?->multiplestockItems;
                    $item = $stockItem?->itemStock?->item;

                    return [
                        'category_name' => $item?->name ?? 'Unknown Item',
                        'category_id' => $item?->id,
                        'serial_no' => $stockItem?->item_number ?? 'N/A',
                        'quantity' => $return->return_quantity,
                        'condition' => $return->condition,
                        'condition_label' => ucfirst(str_replace('_', ' ', $return->condition)), // Handles "fair_condition" → "Fair Condition"
                        'returned_at' => $return->returned_at
                            ? \Carbon\Carbon::parse($return->returned_at)->format('d M Y')
                            : 'N/A',
                        'remarks' => $return->remarks ?? null,
                    ];
                })->toArray();

                $totalQuantity = $requisition->returnItems->sum('return_quantity');
            } else {
                // Optional: show empty state
                $items = [];
                $totalQuantity = 0;
            }
        }

        // ───── REPLACEMENT REQUISITION ─────
        elseif ($requisition->requisition_type === 'Replacement') {
            if ($requisition->replacementItems->count() > 0) {
                $items = $requisition->replacementItems->map(function ($replace) {
                    $approved = $replace->originalItem; // from belongsTo relationship
                    $stockItem = $approved?->multiplestockItems;
                    $item = $stockItem?->itemStock?->item;



                    $statusBadge = match ($replace->status) {
                        'pending' => '<small class="text-warning fw-bold">Pending</small>',
                        'issued' => '<small class="text-success fw-bold">Issued</small>',
                        'rejected' => '<small class="text-danger fw-bold">Rejected</small>',
                        default => '<small class="text-muted">Unknown</small>',
                    };

                    $conditionLabel = match ($replace->condition) {
                        'excellent' => 'Excellent',
                        'good' => 'Good',
                        'average' => 'Average',
                        'damaged' => 'Damaged',
                        default => 'Unknown',
                    };

                    return [
                        'category_name' => $item?->name ?? 'Unknown Item',
                        'category_id' => $item?->id,
                        'serial_no' => $stockItem?->item_number ?? 'N/A',
                        'quantity' => $replace->quantity,
                        'condition' => $replace->condition,
                        'condition_label' => $conditionLabel,
                        'status' => $replace->status,
                        'issued_at' => $replace->issued_at
                            ? \Carbon\Carbon::parse($replace->issued_at)->format('d M Y')
                            : null,
                        'notes' => $replace->notes,
                    ];
                })->toArray();

                $totalQuantity = $requisition->replacementItems->sum('quantity');
            } else {
                $items = [];
                $totalQuantity = 0;
            }
        }

        // ───── Hiring REQUISITION ─────
        elseif ($requisition->requisition_type === 'Hiring Requisition') {

            if ($requisition->hiring) {
                $hiring = $requisition->hiring;

                $employmentTypeLabel = ucwords(str_replace('-', ' ', $hiring->employment_type));

                $salaryRange = '';
                if ($hiring->salary_min || $hiring->salary_max) {
                    $min = $hiring->salary_min ? number_format($hiring->salary_min) : '?';
                    $max = $hiring->salary_max ? number_format($hiring->salary_max) : '?';
                    $salaryRange = "₹{$min} - ₹{$max}";
                } else {
                    $salaryRange = 'Not specified';
                }

                $items = [
                    [
                        'category_name' => 'Hiring Requisition',
                        'job_title' => $hiring->job_title,
                        'salary_range' => $salaryRange,
                        'employment_type' => $employmentTypeLabel,
                        'laptop_required' => $hiring->laptop_required ? 'Yes' : 'No',
                        'laptop_badge' => $hiring->laptop_required
                            ? '<span class="badge bg-success">Laptop Required</span>'
                            : '<span class="badge bg-secondary">No Laptop</span>',
                        'quantity' => 1, // Represents one position
                    ]
                ];

                $totalQuantity = 1;
            } else {
                // Fallback if hiring details missing (shouldn't happen)
                $items = [
                    [
                        'category_name' => 'Hiring Requisition',
                        'job_title' => 'Details not available',
                        'quantity' => 1,
                    ]
                ];
                $totalQuantity = 1;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'requisition_id' => $requisition->id,
                'requisition_no' => $requisition->requisition_no,
                'user_id' => $requisition->user_id,
                'user_name' => $requisition->user->name ?? 'N/A',
                'requisition_type' => $requisition->requisition_type,
                'service_type' => $requisition->service_type ?? 'N/A',
                'status' => $requisition->status,
                'items' => $items,
                'total_quantity' => $totalQuantity,
            ]
        ]);
    }

    // New: Load approval modal with available stock per category
    public function approvalModal($requisitionId)
    {
        $requisition = RequisitionModel::with([
            'user',
            'items.itemCategory',
            'itemStock.item.itemCategory'
        ])->findOrFail($requisitionId);

        if ($requisition->status != 0) {
            return '<div class="alert alert-danger text-center p-4">
                    This requisition has already been processed.
                </div>';
        }

        // ──────────────────────────────────────────────────────
        // 1. Build $requestedCategories 
        // ──────────────────────────────────────────────────────
        $requestedCategories = collect();

        if ($requisition->items->isNotEmpty()) {
            foreach ($requisition->items as $reqItem) {
                $catId = $reqItem->item_category_id;
                if (!$requestedCategories->has($catId)) {
                    $requestedCategories->put($catId, [
                        'category' => $reqItem->itemCategory,
                        'required_qty' => 0
                    ]);
                }
                $requestedCategories[$catId]['required_qty'] += $reqItem->quantity;
            }
        }
        // Category-only requisition (no items pivot)
        elseif ($requisition->itemStock?->item?->itemCategory) {
            $cat = $requisition->itemStock->item->itemCategory;
            $requestedCategories->put($cat->id, [
                'category' => $cat,
                'required_qty' => 1
            ]);
        }

        if ($requestedCategories->isEmpty()) {
            return '<div class="alert alert-warning">No items or category found in this requisition.</div>';
        }

        // ──────────────────────────────────────────────────────
        // 2. Build $availableItems for each requested category
        // ──────────────────────────────────────────────────────
        $availableItems = [];
        foreach ($requestedCategories as $catId => $data) {
            $availableItems[$catId] = InventoryItems::with('itemStock.item')
                ->whereHas('itemStock.item', fn($q) => $q->where('item_category_id', $catId))
                ->where('quantity', '>', 0)
                ->orderBy('item_number')
                ->get();
        }

        // ──────────────────────────────────────────────────────
        // 3. Return the view with BOTH variables
        // ──────────────────────────────────────────────────────
        return view('backend.pages.equipments.approval_modal_multi', [
            'requisition' => $requisition,
            'requestedCategories' => $requestedCategories,
            'availableItems' => $availableItems,

        ])->render();
    }

    // Updated store() – Now handles multi-category nested array
    public function store(Request $request)
    {
        $request->validate([
            'requisitions_id' => 'required|exists:requisitions,id',
            'user_id' => 'required|exists:users,id',

            // Normal issue (Purchase/Rental)
            'assigned_items' => 'sometimes|array',
            'assigned_items.*' => 'array',
            'assigned_items.*.*' => 'exists:inventory_items,id',

            // Replacement issue
            'replacement_items' => 'required_if:requisition_type,Replacement|array',
            'replacement_items.*' => 'array',
            'replacement_items.*.*' => 'exists:inventory_items,id',
        ]);

        // Eager load necessary relations
        $requisition = RequisitionModel::with([
            'items.itemCategory',
            'rentRequests.category',
            'replacementItems',
            'user'
        ])->findOrFail($request->requisitions_id);

        if ($requisition->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'This requisition has already been processed.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $requested = collect(); // category_id => qty
            $issuedStock = [];      // inventory_id => qty (only for Purchase/Rental)
            $issuedCount = 0;
            $batchPrefix = 'EQP-' . strtoupper(substr(uniqid(), -6));
            $activityData = [
                'category_ids' => [],
                'item_ids' => [],
                'total_qty' => 0,
                'inventory_id' => [],
                'curent_condition' => [],
            ];



            /* =====================================================
             |  DETERMINE REQUESTED ITEMS & QUANTITIES
             ===================================================== */
            switch ($requisition->requisition_type) {
                case 'Product':
                    foreach ($requisition->items as $item) {
                        $catId = $item->item_category_id;
                        $requested[$catId] = ($requested[$catId] ?? 0) + $item->quantity;
                    }
                    break;

                case 'Rental':
                    foreach ($requisition->rentRequests as $rent) {
                        $catId = $rent->item_category_id;
                        $requested[$catId] = ($requested[$catId] ?? 0) + ($rent->quantity ?? 1);
                    }
                    break;

                case 'Replacement':
                    foreach ($requisition->replacementItems as $rep) {
                        $catId = $rep->item_category_id
                            ?? $rep->category_id
                            ?? $rep->itemCategory?->id
                            ?? optional($rep->oldEquipment)->item_category_id
                            ?? optional($rep->oldApproved)->item_category_id;

                        if (!$catId) {
                            throw new \Exception('Unable to determine category for a replacement item.');
                        }

                        $requested[$catId] = ($requested[$catId] ?? 0) + ($rep->quantity ?? 1);
                    }
                    break;

                default:
                    throw new \Exception("Unsupported requisition type: '{$requisition->requisition_type}'");
            }

            if ($requested->isEmpty()) {
                throw new \Exception('No items found in this requisition.');
            }

            /* =====================================================
             |  NORMAL ISSUE (Product / Rental)
             ===================================================== */
            if (in_array($requisition->requisition_type, ['Product', 'Rental'])) {
                $selectedItems = $request->input('assigned_items', []);

                $totalSelected = collect($selectedItems)->flatten()->count();
                if ($totalSelected !== $requested->sum()) {
                    throw new \Exception("You must select exactly {$requested->sum()} item(s) in total.");
                }

                $allIds = collect($selectedItems)->flatten()->all();
                if (count($allIds) !== count(array_unique($allIds))) {
                    throw new \Exception('You cannot select the same physical item multiple times.');
                }

                foreach ($allIds as $inventoryItemId) {
                    $invItem = InventoryItems::with('itemStock.item')->lockForUpdate()->findOrFail($inventoryItemId);

                    if ($invItem->quantity <= 0) {
                        throw new \Exception("Item {$invItem->item_number} is out of stock.");
                    }

                    $issuedCount++;
                    $serialNo = $batchPrefix . '-' . str_pad($issuedCount, 4, '0', STR_PAD_LEFT);

                    $expectedReturn = null;
                    if ($requisition->requisition_type === 'Rental') {
                        $rent = $requisition->rentRequests->firstWhere('item_category_id', $invItem->itemStock->item->item_category_id);
                        $expectedReturn = $rent?->to_date;
                    }

                    EquipmentApproved::create([
                        'requisitions_id' => $requisition->id,
                        'user_id' => $request->user_id,
                        'inventory_id' => $invItem->itemStock->id,
                        'inventory_items_id' => $invItem->id,
                        'item_category_id' => $invItem->item_category_id,
                        'type' => $requisition->requisition_type,
                        'quantity' => 1,
                        'serial_no' => $serialNo,
                        'issued_at' => now(),
                        'expected_return_at' => $expectedReturn,
                    ]);

                    $invItem->decrement('quantity');
                    $issuedStock[$invItem->itemStock->id] = ($issuedStock[$invItem->itemStock->id] ?? 0) + 1;

                    $activityData['category_ids'][] = $invItem->itemStock->item_category_id;
                    $activityData['item_ids'][] = $invItem->id;
                    $activityData['total_qty'] += 1;
                    $activityData['inventory_id'][] = $invItem->itemStock->id;
                }
            }

            /* =====================================================
               |REPLACEMENT ISSUE
               ====================================================== */

            if ($requisition->requisition_type === 'Replacement') {


                $replacement_table = RequisitionReplacement::where('requisition_id', $request->requisitions_id)->first();

                $replacementItems = collect($request->input('replacement_items', []))
                    ->map(fn($ids) => collect($ids)->filter(fn($id) => !empty($id))->values())
                    ->toArray();

                // Get requested quantities per category
                $requested = $requisition->ReplacementItems
                    ->groupBy('item_category_id')
                    ->map(fn($items, $catId) => $items->sum('quantity'));

                $totalSubmitted = collect($replacementItems)->flatten()->count();
                if ($totalSubmitted !== $requested->sum()) {
                    throw new \Exception("You must select exactly {$requested->sum()} replacement item(s).");
                }

                // Fetch all active issued items for this user, grouped by category
                $activeIssued = EquipmentApproved::where('user_id', $request->user_id)
                    ->whereNull('returned_at')
                    ->whereNull('replaced_at')
                    ->with(['itemStock.itemCategory'])
                    ->oldest('issued_at')
                    ->get()
                    ->groupBy(fn($eq) => $eq->itemStock->itemCategory->id ?? 0);

                $issuedCount = 0;

                DB::transaction(function () use ($replacementItems, $activeIssued, $requested, $requisition, &$issuedCount, $batchPrefix, $replacement_table, &$activityData) {

                    foreach ($replacementItems as $catId => $newItemIds) {

                        $requiredQty = $requested[$catId] ?? 0;
                        $availableOldItems = $activeIssued[$catId] ?? collect();

                        $totalAvailableQty = $availableOldItems->sum(fn($x) => $x->quantity);
                        if ($totalAvailableQty < $requiredQty) {
                            throw new \Exception("Not enough active old items for category {$catId}. Required {$requiredQty}, available {$totalAvailableQty}");
                        }

                        foreach ($newItemIds as $newInvItemId) {

                            // Lock and fetch new inventory item
                            $newInvItem = InventoryItems::with('itemStock.itemCategory')
                                ->lockForUpdate()
                                ->findOrFail($newInvItemId);

                            if ($newInvItem->quantity <= 0) {
                                throw new \Exception("Item {$newInvItem->item_number} is out of stock.");
                            }

                            if ($newInvItem->itemStock->item_category_id != $catId) {
                                throw new \Exception("Selected item does not belong to required category.");
                            }

                            // Pick oldest active old approved item
                            $oldApproved = $availableOldItems->first(fn($x) => $x->quantity > 0);
                            if (!$oldApproved) {
                                throw new \Exception("Not enough old items quantity left for category {$catId}.");
                            }

                            // Decrement old approved quantity
                            $oldApproved->quantity--;
                            $oldApproved->save();

                            // Increment issued counter and create serial number
                            $issuedCount++;
                            $serialNo = $batchPrefix . '-R-' . str_pad($issuedCount, 4, '0', STR_PAD_LEFT);

                            // Issue new replacement
                            EquipmentApproved::create([
                                'requisitions_id' => $requisition->id,
                                'user_id' => $requisition->user_id,
                                'inventory_id' => $newInvItem->itemStock->id,
                                'inventory_items_id' => $newInvItem->id,
                                'item_category_id' => $catId,
                                'type' => 'Replacement',
                                'quantity' => 1,
                                'serial_no' => $serialNo,
                                'issued_at' => now(),
                                'replaces_approved_id' => $oldApproved->id,
                            ]);


                            // Mark old approved as replaced if quantity is zero
                            if ($oldApproved->quantity <= 0) {
                                $oldApproved->update(['replaced_at' => now()]);
                            }



                            // ✅ Update old item's physical inventory
                            // $oldInvItem = InventoryItems::find($oldApproved->inventory_items_id);
                            // if ($oldInvItem) {
                            //     $oldInvItem->increment('quantity', 1);
                            // } else {
                            //     throw new \Exception("Old InventoryItems not found for EquipmentApproved ID {$oldApproved->id}");
                            // }

                            $get_item = InventoryItems::where('id', $replacement_table->inventory_items_id)->first();
                            if ($get_item) {
                                $get_item->quantity = 1;
                                $equipment = EquipmentApproved::where('inventory_items_id', $replacement_table->inventory_items_id)->first();
                                if ($equipment) {
                                    $equipment->replaced_at = now();
                                    $get_item->save();
                                    $equipment->save();
                                } else {
                                    throw new \Exception("Equipment not found or not approved yet.");
                                }
                            } else {
                                throw new \Exception("Old InventoryItems not found for EquipmentApproved ID {$oldApproved->id}");
                            }

                            // Deduct new item from inventory
                            $newInvItem->decrement('quantity', 1);

                            $activityData['category_ids'][] = $newInvItem->item_category_id;
                            $activityData['item_ids'][] = $newInvItem->id;
                            $activityData['total_qty'] += 1;
                            $activityData['inventory_id'][] = $newInvItem->itemStock->id;

                        }
                    }
                });
            }






            /* =====================================================
             |  MAIN STOCK DEDUCTION (only Purchase/Rental)
             ===================================================== */
            if (in_array($requisition->requisition_type, ['Product', 'Rental'])) {
                foreach ($issuedStock as $stockId => $qty) {
                    $stock = Inventory::lockForUpdate()->findOrFail($stockId);
                    if ($stock->quantity < $qty) {
                        throw new \Exception("Insufficient main stock for item ID {$stockId}.");
                    }
                    $stock->decrement('quantity', $qty);
                }
            }

            /* =====================================================
             |  FINALIZE REQUISITION
             ===================================================== */
            $requisition->update([
                'status' => 2,
                'issued_at' => now(),
                'issued_by' => auth()->id(),
            ]);

            DB::commit();

            $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
            ActivityLog::create([
                'user_id' => $requisition->user_id,
                'requisition_id' => $requisition->id,
                'requisition_type' => $requisition->requisition_type,
                'category_ids' => implode(',', $activityData['category_ids']),
                'item_ids' => implode(',', $activityData['item_ids']),
                'current_condition' => $activityData['current_condition'] ?? null
                    ? implode(',', (array) $activityData['current_condition'])
                    : null,
                'current_product_holder' => $latestActivity->current_product_holder,
                'total_qty' => $activityData['total_qty'],
                'total_price' => $latestActivity->total_price,
                'action_by' => auth()->id(), // who approved
                'created_by' => auth()->id(),
                'action_time' => now(),
                'current_status' => 2, // issued
                'description' => 'Requisition issued.',
                'inventory_id' => implode(',', $activityData['inventory_id']),
            ]);

            // === DYNAMIC REDIRECT BASED ON TYPE ===
            $redirectRoute = route('admin.requisition.stock.index');

            if ($requisition->requisition_type === 'Product') {
                $redirectRoute = route('admin.issue.index');
            } elseif ($requisition->requisition_type === 'Rental') {
                $redirectRoute = route('admin.issue.rental');
            } elseif ($requisition->requisition_type === 'Replacement') {
                $redirectRoute = route('admin.issue.replace');
            }

            return response()->json([
                'success' => true,
                'message' => 'Requisition approved and items issued successfully.',
                'redirect' => $redirectRoute
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }



    public function getList(Request $request)
    {
        $query = EquipmentApproved::with(['user', 'itemStock.item', 'multiplestockItems.itemStock.item'])
            ->orderBy('id', 'desc');

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        return DataTables::of($query)
            ->addColumn('user', fn($row) => $row->user->name ?? 'N/A')
            ->addColumn('item', function ($row) {
                $item = $row->multiplestockItems;
                if ($item?->itemStock?->item) {
                    return $item->itemStock->item->name . ' - ' . $item->item_number;
                }
                return 'N/A';
            })
            ->addColumn('serial_no', fn($row) => $row->serial_no)
            ->addColumn('quantity', fn($row) => $row->quantity)
            ->addColumn('type', fn($row) => $row->type)
            ->addColumn('created_at', fn($row) => $row->created_at->format('Y-m-d'))
            ->addColumn('action', fn($row) => '
                <a href="' . route('admin.equipments.stock.show', $row->id) . '" class="btn btn-info btn-sm">View</a>
                <button class="btn btn-danger btn-sm delete-btn" data-id="' . $row->id . '">Delete</button>
            ')
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show($id)
    {
        $equipment = EquipmentApproved::with(['user', 'itemStock.item', 'multiplestockItems.itemStock.item'])
            ->findOrFail($id);
        return view('backend.pages.equipments.show', compact('equipment'));
    }

    public function delete(Request $request)
    {
        $equipment = EquipmentApproved::find($request->id);
        if ($equipment) {
            $equipment->delete();
            return response()->json(['success' => true, 'message' => 'Deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Not found.'], 404);
    }
}
