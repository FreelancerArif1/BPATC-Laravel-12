<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\ItemCategory;
use App\Models\RequisitionModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IssueController extends Controller
{
    public function index()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.index', $data);
    }

    public function rental()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.rental', $data);
    }

    public function printing_job()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.printing-job', $data);
    }

    public function return()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.return', $data);
    }

    public function replace()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.replace', $data);
    }

    public function hiring_requisition()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();
        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];

        return view('backend.pages.issue.hiring-requisition', $data);
    }

    public function getList(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');
        $status = $request->get('status');
        $search_user = User::where('id', $request->user_id)->first();
        $user = Auth::user();

        // Eager load all needed relationships
        $query = RequisitionModel::with([
            'user',
            'items.itemCategory',           // Multiple categories
            'itemStock.itemCategory',        // For Maintenance
        ])
            ->orderBy('id', 'desc');

        // Filter by type
        if (!empty($type)) {
            $query->where('requisition_type', $type);
        }

        // Restrict non-admin to own requisitions

        if ($user->role != 1) {
            $query->where('user_id', $user->id);
        }

        if ($search_user) {
            $query->where('user_id', $search_user->id);
        }


        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('requisition_no', 'LIKE', "%{$search}%")
                    ->orWhere('requisition_type', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', fn($qu) => $qu->where('name', 'LIKE', "%{$search}%"))
                    ->orWhereHas('items.itemCategory', fn($qu) => $qu->where('name', 'LIKE', "%{$search}%"))
                    ->orWhereHas('itemStock.itemCategory', fn($qu) => $qu->where('name', 'LIKE', "%{$search}%"));
            });
        }

        // Date range
        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ]);
        } elseif ($fromDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($fromDate));
        } elseif ($toDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($toDate));
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }



        $requisitions = $query->whereIn('status', [1, 2, 5])
            ->paginate($request->get('length', 20));
        $data = $requisitions->map(function ($requisition) use ($user) {

            // ────── Smart Item & Quantity Display ──────
            $itemDisplay = 'N/A';
            $quantityText = '-';

            if ($requisition->requisition_type === 'Product') {
                // Multi-category requisition
                if ($requisition->items->count() > 0) {
                    $itemsList = $requisition->items->map(function ($item) {
                        return $item->itemCategory->name . ' ×' . $item->quantity;
                    })->implode(', ');

                    $itemDisplay = '<small>' . $itemsList . '</small>';
                    $quantityText = $requisition->items->sum('quantity');
                } else {
                    $itemDisplay = '<em>No items</em>';
                }
            } elseif ($requisition->requisition_type === 'Rental') {
                if ($requisition->rentRequests->count() > 0) {
                    $rentList = $requisition->rentRequests->map(function ($rent) {
                        $catName = $rent->category?->name ?? 'Unknown Category';
                        $qty = $rent->quantity ?? 1;
                        $from = \Carbon\Carbon::parse($rent->from_date)->format('d M');
                        $to = \Carbon\Carbon::parse($rent->to_date)->format('d M Y');

                        return "{$catName} ×{$qty}<br><small class='text-muted'>{$from} → {$to}</small>";
                    })->implode('<br>');

                    $itemDisplay = '<div class="text-start">' . $rentList . '</div>';
                    $quantityText = $requisition->rentRequests->sum('quantity');
                } else {
                    $itemDisplay = '<em>No items</em>';
                    $quantityText = '0';
                }
            } elseif ($requisition->requisition_type === 'Maintenance' && $requisition->itemStock?->itemCategory) {
                $itemDisplay = $requisition->itemStock->itemCategory->name;
                $quantityText = $requisition->maintence_quantity ?? '-';
            } elseif ($requisition->requisition_type === 'Printing Job') {
                $itemDisplay = 'Document Service';
                $quantityText = $requisition->doc->total_price ?? '-';
            } elseif ($requisition->requisition_type === 'Return') {
                if ($requisition->returnItems->count() > 0) {
                    $returnList = $requisition->returnItems->map(function ($return) {
                        $item = $return->equipmentApproved;
                        $itemName = $item->multiplestockItems?->itemStock?->item?->name ?? 'Unknown Item';
                        $serial = $item->multiplestockItems?->item_number ?? 'N/A';
                        $qty = $return->return_quantity;

                        $conditionBadge = match ($return->condition) {
                            'excellent' => '<span class="badge bg-success">Excellent</span>',
                            'good' => '<span class="badge bg-primary">Good</span>',
                            'average' => '<span class="badge bg-warning">Average</span>',
                            'damaged' => '<span class="badge bg-danger">Damaged</span>',
                            default => '<span class="badge bg-secondary">Unknown</span>',
                        };

                        $returnedDate = \Carbon\Carbon::parse($return->returned_at)->format('d M Y');

                        return "
                <span>{$itemName} {$qty} </span><br>
                <small class='text-muted'>
                     {$conditionBadge}<br>
                </small>
            ";
                    })->implode('<hr class="my-2">');

                    $itemDisplay = '<div class="text-start">' . $returnList . '</div>';
                    $quantityText = $requisition->returnItems->sum('return_quantity');
                } else {
                    $itemDisplay = '<em>No items returned</em>';
                    $quantityText = '0';
                }
            } elseif ($requisition->requisition_type === 'Replacement') {
                if ($requisition->replacementItems->count() > 0) {
                    $replacementList = $requisition->replacementItems->map(function ($replace) {
                        $item = $replace->originalItem; // or $replace->equipmentApproved if relation name differs
                        $itemName = $item?->multiplestockItems?->itemStock?->item?->name ?? 'Unknown Item';
                        $serial = $item?->multiplestockItems?->item_number ?? 'N/A';
                        $qty = $replace->quantity;

                        $conditionBadge = match ($replace->condition) {
                            'excellent' => '<span class="badge bg-success">Excellent</span>',
                            'good' => '<span class="badge bg-primary">Good</span>',
                            'average' => '<span class="badge bg-warning">Average</span>',
                            'damaged' => '<span class="badge bg-danger">Damaged</span>',
                            default => '<span class="badge bg-secondary">Unknown</span>',
                        };

                        return "
                            <span>{$itemName}({$qty})  </span><br>
                            <small class='text-muted'>
                                 {$conditionBadge}
                            </small>
                        ";
                    })->implode('<hr class="my-2">');

                    $itemDisplay = '<div class="text-start">' . $replacementList . '</div>';
                    $quantityText = $requisition->replacementItems->sum('quantity');
                } else {
                    $itemDisplay = '<em>No items requested for replacement</em>';
                    $quantityText = '0';
                }
            }


            // ────── Status Badge ──────
            $statusBadge = match ((int) $requisition->status) {
                0 => '<span class="badge bg-warning text-dark">Pending</span>',
                1 => '<span class="badge bg-success">Approved</span>',
                2 => '<span class="badge bg-info">Issued</span>',
                3 => '<span class="badge bg-danger">Cancelled</span>',
                4 => '<span class="badge bg-danger">Rejected</span>',
                5 => '<span class="badge bg-danger">Returned</span>',
                default => '<span class="badge bg-secondary">Unknown</span>',
            };

            // ────── Action Buttons ──────
            if (Helper::hasRight('requisition.approve')) {
                $approveBtn = ($user->role == 1 && $requisition->status == 1)
                    ? '<a href="' . route('admin.equipments.stock.create', ['requisition_no' => $requisition->requisition_no]) . '" 
                   class="btn btn-success btn-sm approve-btn mx-1" data-id="' . $requisition->id . '" title="Approve & Issue">
                   <i class="ph ph-check-fat"></i>
               </a>'
                    : '';
            } else {
                $approveBtn = null;
            }
            if (Helper::hasRight('requisition.view')) {
                $viewBtn = '<a href="' . route('admin.requisition.stock.show', [$requisition->id, 'issue-' . $requisition->requisition_type]) . '" 
                        class="btn btn-info btn-sm show-btn" title="View"><i class="ph ph-eye"></i></a>';
            } else {
                $viewBtn = null;
            }
            if (Helper::hasRight('requisition.edit')) {
                $editBtn = in_array($user->role, [1, 2])
                    ? '<a href="' . route('admin.requisition.stock.edit', [$requisition->id, 'issue-' . $requisition->requisition_type]) . '" 
                   class="btn btn-primary btn-sm edit-btn mx-1" title="Edit"><i class="ph ph-note-pencil"></i></a>'
                    : '';
            } else {
                $editBtn = null;
            }

            if (Helper::hasRight('requisition.delete')) {
                $deleteBtn = $user->role == 1
                    ? '<button class="btn btn-danger btn-sm delete-btn delete-btn mx-1" data-id="' . $requisition->id . '" title="Delete">
                   <i class="ph ph-trash"></i>
               </button>'
                    : '';
            } else {
                $deleteBtn = null;
            }

            $returnRntBtn = '';
            if (
                $user->role == 1 &&
                $requisition->requisition_type === 'Rental' &&
                $requisition->status == 2 &&
                $requisition->rentRequests()->where('status', '!=', 3)->exists()
            ) {
                $returnRntBtn = '<button class="btn btn-warning btn-sm return-rent-btn mx-1" 
                           data-id="' . $requisition->id . '" 
                           title="Return Rented Items"><i class="fas fa-undo"></i>
                     </button>';
            }


            return [
                'id' => $requisition->id,
                'serial_no' => $requisition->requisition_no,
                'user' => $requisition->user->name ?? 'Unknown',
                'item' => $itemDisplay,                    // Now shows multiple categories!
                'quantity' => $quantityText,
                'type' => $requisition->requisition_type .
                    ($requisition->service_type ? ' - ' . ucfirst($requisition->service_type) : ''),
                'created_at' => $requisition->created_at?->format('d-m-Y'),
                'status' => $statusBadge,
                'action' => trim($approveBtn . ' ' . $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn . ' ' . $returnRntBtn),
            ];
        });

        return response()->json([
            'draw' => (int) $request->get('draw'),
            'recordsTotal' => $requisitions->total(),
            'recordsFiltered' => $requisitions->total(),
            'data' => $data,
        ]);
    }
}
