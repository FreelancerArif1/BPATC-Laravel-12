<?php

namespace App\Http\Controllers\Backend;

use App\Models\EquipmentApproved;
use App\Models\InventoryItems;
use App\Models\RequisitionDoc;
use App\Models\RequisitionHirings;
use App\Models\RequisitionItem;
use App\Models\RequisitionRent;
use App\Models\RequisitionReplacement;
use App\Models\RequisitionReturn;
use App\Models\WorkflowSetup;
use Carbon\Carbon;
use App\Models\Item;
use App\Models\activityLog;
use App\Models\User;
use App\Models\Inventory;
use App\Models\ItemCategory;
use App\Models\PrintingPrice;
use App\Helpers\Helper;
use DB;
use Illuminate\Http\Request;
use App\Models\MaintenanceItem;
use App\Models\RequisitionModel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RequisitionController extends Controller
{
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



        $requisitions = $query->paginate($request->get('length', 20));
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

            // ────── Cancel Button ──────
            $cancelBtn = '';
            if (
                in_array($requisition->status, [0]) &&
                Carbon::parse($requisition->created_at)->diffInDays(now()) <= 30
            ) {
                $cancelBtn = '<i class="fas fa-times text-danger cancel-requisition" 
                        
                             title="Cancel" data-id="' . $requisition->id . '"></i>';
            }

            // ────── Status Badge ──────
            $statusBadge = match ((int) $requisition->status) {
                0 => '<span class="status_badge badge bg-warning text-dark">Pending</span>',
                1 => '<span class="status_badge badge bg-success">Approved</span>',
                2 => '<span class="status_badge badge bg-info">Issued</span>',
                3 => '<span class="status_badge badge bg-danger">Cancelled</span>',
                4 => '<span class="status_badge badge bg-danger">Rejected</span>',
                5 => '<span class="status_badge badge bg-info">Returned</span>',
                default => '<span class="status_badge badge bg-secondary">Unknown</span>',
            };

            // ────── Action Buttons ──────
            if (Helper::hasRight('requisition.approve')) {
                $canApprove = false;

                if ($requisition->is_approved == 0 && $requisition->status == 0) {
                    if ($requisition->total_steps > 0) {
                        $canApprove = in_array($user->role, $requisition->current_step_roles);
                    } else {
                        $canApprove = ($user->role == 1);
                    }
                }

                if ($canApprove) {
                    $formId = 'approve-form-' . $requisition->id; // Unique ID for each form

                    $approveBtn = '
                    <form id="' . $formId . '" action="' . route('admin.requisition.stock.approve', $requisition) . '" method="POST" style="display: inline;">
                        ' . csrf_field() . '
                        <button type="submit" class="btn btn-success btn-sm mx-1 approve-swal" 
                                data-step="' . htmlspecialchars($requisition->current_step_name) . '"
                                title="' . htmlspecialchars($requisition->current_step_name) . '">
                             ' . htmlspecialchars($requisition->current_step_name) . '
                        </button>
                    </form>';
                } else {
                    $approveBtn = '';
                }
            } else {
                $approveBtn = '';
            }
            if (Helper::hasRight('requisition.view')) {
                $viewBtn = '<a href="' . route('admin.requisition.stock.show', [$requisition->id, 'requisition']) . '" 
                        class="btn btn-info btn-sm show-btn" title="View"><i class="ph ph-eye"></i></a>';
            } else {
                $viewBtn = null;
            }
            if (Helper::hasRight('requisition.edit')) {
                $editBtn = in_array($user->role, [1, 2])
                    ? '<a href="' . route('admin.requisition.stock.edit', [$requisition->id, 'requisition']) . '" 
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
                'status' => $statusBadge . ' ' . $cancelBtn,
                'action' => trim($approveBtn . ' ' . $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn),
            ];
        });

        return response()->json([
            'draw' => (int) $request->get('draw'),
            'recordsTotal' => $requisitions->total(),
            'recordsFiltered' => $requisitions->total(),
            'data' => $data,
        ]);
    }

    public function index()
    {
        $user = User::all();
        $itemsCategory = ItemCategory::all();

        $data = [
            'user' => $user,
            'itemsCategory' => $itemsCategory,
        ];
        return view('backend.pages.requisition.index', $data);
    }
    public function maintenanceindex()
    {

        return view('backend.pages.requisition.maintenanceindex');
    }
    public function create()
    {
        $authUser = auth()->user();
        $user = $authUser->role == 1
            ? User::all()
            : User::where('id', $authUser->id)->get();

        $requisitionNo = 'REQ-' . strtoupper(uniqid());
        $printingprice = PrintingPrice::where('id', 1)->first();
        return view('backend.pages.requisition.create', compact('requisitionNo', 'user', 'printingprice'));
    }

    public function getItemStockOptions(Request $request)
    {
        $itemStocks = Inventory::with(['item', 'itemCategory.parent'])
            ->where('quantity', '>', 0)
            ->get();

        return response()->json($itemStocks);
    }

    public function getDynamicItems(Request $request)
    {
        $requisitionType = $request->requisition_type;
        $userId = $request->user_id;


        if ($requisitionType == 'Maintenance') {
            $items = RequisitionModel::where('requisition_type', 'Maintenance')
                ->get();

            return response()->json(['items' => $items]);
        }

        if ($requisitionType == 'Requisition' && $userId) {

            $userItems = RequisitionModel::with('itemStock.itemCategory.parent')
                ->where('user_id', $userId)
                ->where('requisition_type', 'Requisition')
                ->get();

            $items = $userItems->map(function ($item) {
                $category = optional($item->itemStock)->itemCategory;
                return [
                    'inventory_id' => $item->inventory_id,
                    'quantity' => $item->quantity,
                    'category_name' => optional($category)->name,
                    'parent_category_name' => optional(optional($category)->parent)->name,
                ];
            });

            return response()->json(['items' => $items]);
        }

        return response()->json(['items' => []]);
    }













    public function store(Request $request)
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
            'requisition_no' => 'required|string|unique:requisitions,requisition_no',
            'requisition_type' => 'required|in:Product,Rental,Printing Job,Replacement,Return,Hiring Requisition',
            'description' => 'nullable|string|min:5',
        ];

        $messages = [];

        // === DYNAMIC VALIDATION ===
        switch ($request->requisition_type) {

            case 'Product':
                $rules['items'] = 'required|array|min:1';
                $rules['items.*.category_id'] = 'required|exists:item_categories,id';
                $rules['items.*.quantity'] = 'required|integer|min:1';
                break;

            case 'Rental':
                $rules['rent_requests'] = 'required|array|min:1';
                $rules['rent_requests.*.category_id'] = 'required|exists:item_categories,id';
                $rules['rent_requests.*.quantity'] = 'required|integer|min:1';
                $rules['rent_requests.*.from_date'] = 'required|date';
                $rules['rent_requests.*.to_date'] = 'required|date|after_or_equal:rent_requests.*.from_date';
                break;

            case 'Printing Job':
                $rules['document_upload'] = 'required|file|max:10240|mimes:pdf,doc,docx';
                $rules['printing_pages'] = 'required|integer|min:1';
                $rules['paper_size'] = 'required|in:A4,A3,Letter';
                $rules['is_color'] = 'required|in:0,1';
                $rules['total_price'] = 'required';
                $rules['is_double_sided'] = 'required|in:0,1';
                break;

            case 'Replacement':
                $rules['replace_items'] = 'required|array|min:1';
                $rules['replace_items.*.equipment_approved_id'] = 'required|exists:equipments_approveds,id';
                $rules['replace_items.*.quantity'] = 'required|integer|min:1';
                $rules['replace_items.*.condition'] = 'required|in:excellent,good,average,damaged';
                break;

            case 'Return':
                $rules['return_items'] = 'required|array|min:1';
                $rules['return_items.*.equipment_approved_id'] = 'required|exists:equipments_approveds,id';
                $rules['return_items.*.quantity'] = 'required|integer|min:1';
                $rules['return_items.*.condition'] = 'required|in:excellent,good,average,damaged,unknown';
                break;

            case 'Hiring Requisition':
                $rules['hiring.job_title'] = 'required|string|max:255';
                $rules['hiring.salary_min'] = 'nullable|numeric|min:0';
                $rules['hiring.salary_max'] = 'nullable|numeric|min:0|gte:hiring.salary_min';
                $rules['hiring.employment_type'] = 'required|in:full-time,contract,intern,freelance';
                $rules['hiring.laptop_required'] = 'sometimes|in:1';
                break;
        }

        $validated = $request->validate($rules, $messages);

        try {
            DB::beginTransaction();
            $item_ids = [];
            $total_price = 0;
            $category_ids = [];
            $current_condition = [];

            // Create main requisition
            $requisition = RequisitionModel::create([
                'user_id' => $validated['user_id'],
                'requisition_no' => $validated['requisition_no'],
                'requisition_type' => $validated['requisition_type'],
                'description' => $validated['description'] ?? null,
                'status' => 0,
                'is_approved' => 0,
            ]);

            // === ADD THIS BLOCK: INITIALIZE WORKFLOW ===
            $workflowSteps = WorkflowSetup::where('requisition_type', $requisition->requisition_type)
                ->orderBy('order')
                ->get();

            if ($workflowSteps->isNotEmpty()) {
                $firstStep = $workflowSteps->first();
                $roleString = $firstStep->access_by_role;
                $activity_data['workflow_setup_id'] = $firstStep->id ?? null;

                $requisition->update([
                    'current_step' => 1,
                    'total_steps' => $workflowSteps->count(),
                    'current_step_name' => $firstStep->step_name,
                    'current_step_roles' => $roleString,
                ]);
            } else {
                $requisition->update([
                    'current_step' => 0,
                    'total_steps' => 0,
                    'current_step_name' => 'Approve',
                    'current_step_roles' => null,
                ]);
            }

            // === HANDLE EACH TYPE ===

            if ($request->requisition_type === 'Product') {
                $category_ids = [];
                $total_qty = 0;
                foreach ($request->items as $item) {
                    RequisitionItem::create([
                        'requisition_id' => $requisition->id,
                        'item_category_id' => $item['category_id'],
                        'quantity' => $item['quantity'],
                    ]);
                    $category_ids[] = $item['category_id'];
                    $total_qty += $item['quantity'];
                }
            }

            if ($request->requisition_type === 'Rental') {
                $category_ids = [];
                $total_qty = 0;
                foreach ($request->rent_requests as $rent) {
                    RequisitionRent::create([
                        'requisition_id' => $requisition->id,
                        'item_category_id' => $rent['category_id'],
                        'quantity' => $rent['quantity'],
                        'from_date' => $rent['from_date'],
                        'to_date' => $rent['to_date'],
                        'status' => 0,
                    ]);
                    $category_ids[] = $rent['category_id'];
                    $total_qty += $rent['quantity'];
                }
            }

            // === PRINTING JOB – Save to requisition_docs ===
            if ($request->requisition_type === 'Printing Job') {
                $file = $request->file('document_upload');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('printing-documents', $fileName, 'public');

                RequisitionDoc::create([
                    'requisition_id' => $requisition->id,
                    'file_path' => $filePath,
                    'original_name' => $file->getClientOriginalName(),
                    'pages' => $request->printing_pages,
                    'paper_size' => $request->paper_size,
                    'is_color' => $request->is_color,
                    'is_double_sided' => $request->is_double_sided,
                    'instructions' => $request->instructions,
                    'total_price' => $request->total_price,
                ]);
                $total_price = $request->total_price;
                $total_qty = $request->printing_pages;
            }

            // === Return – Save to requisition_returns ===

            if ($request->requisition_type === 'Return') {
                $category_ids = [];
                $total_qty = 0;
                foreach ($validated['return_items'] as $item) {
                    $category_ids = [];
                    $total_qty = 0;
                    $approved = EquipmentApproved::findOrFail($item['equipment_approved_id']);

                    // Security checks
                    if ($approved->user_id != $validated['user_id']) {
                        throw new \Exception("Item does not belong to this user.");
                    }



                    $remaining = $approved->quantity - $approved->total_returned;
                    if ($item['quantity'] > $remaining) {
                        $name = $approved->multiplestockItems?->itemStock?->item?->name ?? 'Item';
                        throw new \Exception("Cannot return more than remaining quantity for: {$name}");
                    }

                    // Create return record
                    RequisitionReturn::create([
                        'requisition_id' => $requisition->id,
                        'equipment_approved_id' => $approved->id,
                        'return_quantity' => $item['quantity'],
                        'condition' => $item['condition'] ?? 'unknown',
                        'remarks' => $request->input("return_items_remarks.{$item['equipment_approved_id']}"),
                        'returned_by' => auth()->id(),
                        'returned_at' => now(),
                    ]);

                    $category_ids[] = $approved->item_category_id ?? null;
                    $total_qty += $item['quantity'];
                    $current_product_holder = $approved->user_id;
                    $item_ids[] = $approved->inventory_items_id;
                    $current_condition[] = $item['condition'];
                }
            }

            // === REPLACEMENT ===
            if ($request->requisition_type === 'Replacement') {
                $category_ids = [];
                $total_qty = 0;
                foreach ($validated['replace_items'] as $item) {
                    $approved = EquipmentApproved::findOrFail($item['equipment_approved_id']);

                    // Security: must belong to the User
                    if ($approved->user_id != $validated['user_id']) {
                        throw new \Exception("You can only request replacement for your own assigned items.");
                    }

                    // Calculate remaining quantity
                    $remaining = $approved->quantity - ($approved->total_returned ?? 0);
                    if ($item['quantity'] > $remaining) {
                        $name = $approved->multiplestockItems?->itemStock?->item?->name ?? 'Unknown Item';
                        throw new \Exception("Cannot replace more than remaining quantity for: {$name}");
                    }

                    // Get category ID from the approved equipment (adjust relationship as needed)
                    $item_category_id = $approved->item_category_id
                        ?? $approved->multiplestockItems?->itemStock?->item_category_id
                        ?? $approved->multiplestockItems?->itemStock?->item?->category_id
                        ?? null;

                    if (!$item_category_id) {
                        throw new \Exception("Could not determine category for the selected item.");
                    }



                    // Create replacement request record
                    RequisitionReplacement::create([
                        'requisition_id' => $requisition->id,
                        'equipment_approved_id' => $approved->id,
                        'item_category_id' => $item_category_id,
                        'quantity' => $item['quantity'],
                        'condition' => $item['condition'],
                        'status' => 'pending',
                        'inventory_items_id' => $approved->inventory_items_id,
                    ]);

                    $category_ids[] = $item_category_id;
                    $total_qty += $item['quantity'];
                    $current_product_holder = $approved->user_id;
                    $item_ids[] = $approved->inventory_items_id;
                    $current_condition[] = $item['condition'];
                }
            }

            // === HIRING REQUISITION ===
            if ($request->requisition_type === 'Hiring Requisition') {

                $hiringData = $request->input('hiring');
                RequisitionHirings::create([
                    'requisition_id' => $requisition->id,
                    'job_title' => $hiringData['job_title'],
                    'salary_min' => $hiringData['salary_min'] ?? null,
                    'salary_max' => $hiringData['salary_max'] ?? null,
                    'employment_type' => $hiringData['employment_type'] ?? 'full-time',
                    'laptop_required' => isset($hiringData['laptop_required']) && $hiringData['laptop_required'] == '1',
                ]);
            }

            DB::commit();

            $activity_data['user_id'] = $validated['user_id'];
            $activity_data['requisition_id'] = $requisition->id;
            $activity_data['requisition_type'] = $requisition->requisition_type;
            $activity_data['category_ids'] = implode(',', $category_ids) ?? null;
            $activity_data['item_ids'] = implode(',', $item_ids) ?? null;
            $activity_data['total_qty'] = $total_qty ?? 0;
            $activity_data['total_price'] = $total_price ?? 0;
            $activity_data['action_by'] = Auth::user()->id;
            $activity_data['created_by'] = Auth::user()->id;
            $activity_data['action_time'] = now();
            $activity_data['current_status'] = 0;
            $activity_data['description'] = 'New Requisition Created';
            $activity_data['status'] = $requisition->status;
            $activity_data['current_condition'] = implode(',', $current_condition) ?? null;
            $activity_data['current_product_holder'] = $current_product_holder ?? null;

            ActivityLog::create($activity_data);


            return response()->json([
                'success' => true,
                'message' => 'Requisition created successfully!',
                'redirect' => route('admin.requisition.stock.index')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed: ' . $e->getMessage()
            ], 422);
        }
    }

















    public function getRequisitionItems($userId)
    {
        // Get all currently assigned (issued but not fully returned) items for the user
        $assignedItems = EquipmentApproved::with([
            'multiplestockItems.itemStock.item.itemCategory',
            'requisition'
        ])
            ->where('user_id', $userId)

            // Only from Product or Replacement requisitions
            ->whereHas('requisition', function ($query) {
                $query->whereIn('requisition_type', ['Product', 'Replacement']);
            })

            // Active: not fully returned AND not replaced
            ->whereNull('returned_at')
            ->whereNull('replaced_at')  // ← This filters EquipmentApproved rows, not requisition

            // Optional: also allow partially returned items
            ->orWhere(function ($query) {
                $query->whereNotNull('returned_at')
                    ->whereNull('replaced_at')
                    ->whereRaw('quantity > COALESCE(returned_quantity, 0)');
            })

            ->get()
            ->map(function ($approved) {
                $remaining = $approved->quantity - ($approved->returned_quantity ?? 0);

                return [
                    'id' => $approved->id, // This is equipments_approveds.id — key for return
                    'image_url' => $approved->multiplestockItems?->itemStock?->item?->image
                        ? asset($approved->multiplestockItems?->itemStock?->item?->image)
                        : null,
                    'name' => $approved->multiplestockItems?->itemStock?->item?->name
                        ?? 'Unknown Item',
                    'category' => $approved->multiplestockItems?->itemStock?->item?->itemCategory?->name
                        ?? 'N/A',
                    'serial_no' => $approved->multiplestockItems?->item_number ?? 'N/A',
                    'quantity_issued' => $approved->quantity,
                    'quantity_returned' => $approved->returned_quantity ?? 0,
                    'quantity_remaining' => $remaining,
                    'issued_at' => $approved->issued_at?->format('Y-m-d'),
                    'expected_return_at' => $approved->expected_return_at?->format('Y-m-d'),
                    'inventory_items_id' => $approved->inventory_items_id
                ];
            });

        if ($assignedItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No items currently assigned to this user.'
            ]);
        }

        return response()->json([
            'success' => true,
            'items' => $assignedItems
        ]);
    }

    public function show($id, $type = null)
    {

        $requisition = RequisitionModel::with([
            'user',
            'items.itemCategory',
            'rentRequests.category',
            'doc',
            'returnItems.equipmentApproved.multiplestockItems.itemStock.item',
            'replacementItems',
            'approvedItems.multiplestockItems.itemStock.item.itemCategory',
            'hiring',
            'activityLogs.user',
            'activityLogs.actionBy',
            'activityLogs.workflowSetup',
        ])->findOrFail($id);

        return view('backend.pages.requisition.show', compact('requisition', 'type'));
    }
    public function edit($id, $type = null)
    {
        $loggedInUser = auth()->user();

        // Show all users only if role = 1 (admin), else show only the logged-in user
        if ($loggedInUser->role == 1) {
            $user = User::all();
        } else {
            $user = User::where('id', $loggedInUser->id)->get();
        }

        $items = Item::with('itemcategory.parent')->get();
        $itemStocks = Inventory::with('item', 'itemCategory.parent')->get();
        $requisition = RequisitionModel::with(['user', 'itemStock.item', 'maintenanceItems'])->findOrFail($id);

        return view('backend.pages.requisition.edit', compact('requisition', 'user', 'items', 'itemStocks', 'type'));
    }

    public function delete(Request $request)
    {
        $requisition = RequisitionModel::findOrFail($request->id);
        $requisition->delete();

        return response()->json(['success' => 'Requisition deleted successfully']);
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'requisition_id' => 'required',
            'status' => 'required',
        ]);

        $requisition = RequisitionModel::find($validated['requisition_id']);

        $requisition->status = $validated['status'];
        $requisition->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);
    }
    public function updateCancelStatus(Request $request)
    {
        $validated = $request->validate([
            'requisition_id' => 'required',
            'status' => 'required',
        ]);

        $requisition = RequisitionModel::find($validated['requisition_id']);

        $requisition->status = $validated['status'];
        $requisition->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        $requisition = RequisitionModel::findOrFail($id);

        // Base rules (always required)
        $rules = [
            'user_id' => 'required|exists:users,id',
            'requisition_no' => 'required|string|unique:requisitions,requisition_no,' . $id,
            'requisition_type' => 'required|in:Product,Rental,Printing Job,Replacement,Return,Hiring Requisition',
            'description' => 'nullable|string|min:5',
        ];

        // === DYNAMIC VALIDATION (same as store) ===
        switch ($request->requisition_type) {
            case 'Product':
                $rules['items'] = 'required|array|min:1';
                $rules['items.*.category_id'] = 'required|exists:item_categories,id';
                $rules['items.*.quantity'] = 'required|integer|min:1';
                break;

            case 'Rental':
                $rules['rent_requests'] = 'required|array|min:1';
                $rules['rent_requests.*.category_id'] = 'required|exists:item_categories,id';
                $rules['rent_requests.*.quantity'] = 'required|integer|min:1';
                $rules['rent_requests.*.from_date'] = 'required|date';
                $rules['rent_requests.*.to_date'] = 'required|date|after_or_equal:rent_requests.*.from_date';
                break;

            case 'Printing Job':
                $rules['document_upload'] = 'nullable|file|max:10240|mimes:pdf,doc,docx'; // nullable because optional replacement
                $rules['printing_pages'] = 'required|integer|min:1';
                $rules['paper_size'] = 'required|in:A4,A3,Letter';
                $rules['is_color'] = 'required|in:0,1';
                $rules['total_price'] = 'required|numeric';
                $rules['is_double_sided'] = 'required|in:0,1';
                break;

            case 'Replacement':
                $rules['replace_items'] = 'required|array|min:1';
                $rules['replace_items.*.equipment_approved_id'] = 'required|exists:equipments_approveds,id';
                $rules['replace_items.*.quantity'] = 'required|integer|min:1';
                $rules['replace_items.*.condition'] = 'required|in:excellent,good,average,damaged';
                break;

            case 'Return':
                $rules['return_items'] = 'required|array|min:1';
                $rules['return_items.*.equipment_approved_id'] = 'required|exists:equipments_approveds,id';
                $rules['return_items.*.quantity'] = 'required|integer|min:1';
                $rules['return_items.*.condition'] = 'required|in:excellent,good,average,damaged,unknown';
                break;

            case 'Hiring Requisition':
                $rules['hiring.job_title'] = 'required|string|max:255';
                $rules['hiring.salary_min'] = 'nullable|numeric|min:0';
                $rules['hiring.salary_max'] = 'nullable|numeric|min:0|gte:hiring.salary_min';
                $rules['hiring.employment_type'] = 'required|in:full-time,contract,intern,freelance';
                $rules['hiring.laptop_required'] = 'sometimes|in:1';
                break;
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();
            $item_ids = [];
            $total_price = 0;
            $category_ids = [];
            $current_condition = [];

            // Update main requisition
            $requisition->update([
                'user_id' => $validated['user_id'],
                'requisition_no' => $validated['requisition_no'],
                'requisition_type' => $validated['requisition_type'],
                'description' => $validated['description'] ?? null,
            ]);

            // === RE-INITIALIZE WORKFLOW (optional but recommended on type change) ===
            $workflowSteps = WorkflowSetup::where('requisition_type', $requisition->requisition_type)
                ->orderBy('order')
                ->get();

            if ($workflowSteps->isNotEmpty()) {
                $firstStep = $workflowSteps->first();
                $requisition->update([
                    'current_step' => 1,
                    'total_steps' => $workflowSteps->count(),
                    'current_step_name' => $firstStep->step_name,
                    'current_step_roles' => $firstStep->access_by_role,
                ]);
            } else {
                $requisition->update([
                    'current_step' => 0,
                    'total_steps' => 0,
                    'current_step_name' => 'Direct Review',
                    'current_step_roles' => null,
                ]);
            }

            // === DELETE OLD RELATED DATA ===
            match ($requisition->requisition_type) {
                'Product' => $requisition->items()->delete(),
                'Rental' => $requisition->rentRequests()->delete(),
                'Printing Job' => $requisition->doc()->delete(),
                'Replacement' => $requisition->replacementItems()->delete(),
                'Return' => $requisition->returnItems()->delete(),
                'Hiring Requisition' => $requisition->hiring()->delete(),
                default => null,
            };

            // === RECREATE NEW DATA ===
            switch ($requisition->requisition_type) {

                case 'Product':
                    $category_ids = [];
                    $total_qty = 0;
                    foreach ($validated['items'] as $item) {
                        RequisitionItem::create([
                            'requisition_id' => $requisition->id,
                            'item_category_id' => $item['category_id'],
                            'quantity' => $item['quantity'],
                        ]);

                        $category_ids[] = $item['category_id'];
                        $total_qty += $item['quantity'];
                    }
                    break;

                case 'Rental':
                    $category_ids = [];
                    $total_qty = 0;
                    foreach ($validated['rent_requests'] as $rent) {
                        RequisitionRent::create([
                            'requisition_id' => $requisition->id,
                            'item_category_id' => $rent['category_id'],
                            'quantity' => $rent['quantity'],
                            'from_date' => $rent['from_date'],
                            'to_date' => $rent['to_date'],
                            'status' => 0,
                        ]);
                        $category_ids[] = $rent['category_id'];
                        $total_qty += $rent['quantity'];
                    }
                    break;

                case 'Printing Job':
                    $filePath = $requisition->doc?->file_path;

                    if ($request->hasFile('document_upload')) {
                        // Delete old file
                        if ($filePath) {
                            Storage::disk('public')->delete($filePath);
                        }

                        $file = $request->file('document_upload');
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('printing-documents', $fileName, 'public');
                    }

                    RequisitionDoc::updateOrCreate(
                        ['requisition_id' => $requisition->id],
                        [
                            'file_path' => $filePath,
                            'original_name' => $file?->getClientOriginalName() ?? $requisition->doc?->original_name,
                            'pages' => $validated['printing_pages'],
                            'paper_size' => $validated['paper_size'],
                            'is_color' => $validated['is_color'],
                            'is_double_sided' => $validated['is_double_sided'],
                            'instructions' => $request->instructions ?? $requisition->doc?->instructions,
                            'total_price' => $validated['total_price'],
                        ]
                    );
                    $total_price = $request->total_price;
                    $total_qty = $request->printing_pages;
                    break;

                case 'Replacement':
                    $category_ids = [];
                    $total_qty = 0;
                    foreach ($validated['replace_items'] as $item) {
                        $approved = EquipmentApproved::findOrFail($item['equipment_approved_id']);

                        if ($approved->user_id != $validated['user_id']) {
                            throw new \Exception("You can only replace your own assigned items.");
                        }

                        $remaining = $approved->quantity - ($approved->total_returned ?? 0);
                        if ($item['quantity'] > $remaining) {
                            $name = $approved->multiplestockItems?->itemStock?->item?->name ?? 'Unknown Item';
                            throw new \Exception("Cannot replace more than remaining quantity for: {$name}");
                        }

                        $item_category_id = $approved->item_category_id
                            ?? $approved->multiplestockItems?->itemStock?->item_category_id
                            ?? $approved->multiplestockItems?->itemStock?->item?->category_id
                            ?? throw new \Exception("Could not determine category for item.");

                        RequisitionReplacement::create([
                            'requisition_id' => $requisition->id,
                            'equipment_approved_id' => $approved->id,
                            'item_category_id' => $item_category_id,
                            'quantity' => $item['quantity'],
                            'condition' => $item['condition'],
                            'status' => 'pending',
                            'inventory_items_id' => $approved->inventory_items_id,
                        ]);
                        $category_ids[] = $item_category_id;
                        $total_qty += $item['quantity'];
                        $current_product_holder = $approved->user_id;
                        $item_ids[] = $approved->inventory_items_id;
                        $current_condition[] = $item['condition'];
                    }
                    break;

                case 'Return':
                    foreach ($validated['return_items'] as $item) {
                        $category_ids = [];
                        $total_qty = 0;
                        $approved = EquipmentApproved::findOrFail($item['equipment_approved_id']);

                        if ($approved->user_id != $validated['user_id']) {
                            throw new \Exception("Item does not belong to this user.");
                        }

                        $remaining = $approved->quantity - $approved->total_returned;
                        if ($item['quantity'] > $remaining) {
                            $name = $approved->multiplestockItems?->itemStock?->item?->name ?? 'Item';
                            throw new \Exception("Cannot return more than remaining quantity for: {$name}");
                        }

                        RequisitionReturn::create([
                            'requisition_id' => $requisition->id,
                            'equipment_approved_id' => $approved->id,
                            'return_quantity' => $item['quantity'],
                            'condition' => $item['condition'] ?? 'unknown',
                            'remarks' => $request->input("return_items_remarks.{$item['equipment_approved_id']}"),
                            'returned_by' => auth()->id(),
                            'returned_at' => now(),
                        ]);
                        $category_ids[] = $approved->item_category_id ?? null;
                        $total_qty += $item['quantity'];
                        $current_product_holder = $approved->user_id;
                        $item_ids[] = $approved->inventory_items_id;
                        $current_condition[] = $item['condition'];
                    }
                    break;

                case 'Hiring Requisition':
                    $hiringData = $request->input('hiring');
                    $requisition->hiring()->updateOrCreate(
                        ['requisition_id' => $requisition->id],
                        [
                            'job_title' => $hiringData['job_title'],
                            'salary_min' => $hiringData['salary_min'] ?? null,
                            'salary_max' => $hiringData['salary_max'] ?? null,
                            'employment_type' => $hiringData['employment_type'] ?? 'full-time',
                            'laptop_required' => isset($hiringData['laptop_required']) && $hiringData['laptop_required'] == '1',
                        ]
                    );
                    break;
            }

            DB::commit();

            $activity_data['user_id'] = $validated['user_id'];
            $activity_data['requisition_id'] = $requisition->id;
            $activity_data['requisition_type'] = $requisition->requisition_type;
            $activity_data['category_ids'] = implode(',', $category_ids) ?? null;
            $activity_data['item_ids'] = implode(',', $item_ids) ?? null;
            $activity_data['total_qty'] = $total_qty ?? 0;
            $activity_data['total_price'] = $total_price ?? 0;
            $activity_data['action_by'] = Auth::user()->id;
            $activity_data['created_by'] = Auth::user()->id;
            $activity_data['action_time'] = now();
            $activity_data['current_status'] = 0;
            $activity_data['description'] = 'New Requisition Created';
            $activity_data['status'] = $requisition->status;
            $activity_data['current_condition'] = implode(',', $current_condition) ?? null;
            $activity_data['current_product_holder'] = $current_product_holder ?? null;

            ActivityLog::create($activity_data);

            return response()->json([
                'success' => true,
                'message' => 'Requisition updated successfully!',
                'redirect' => route('admin.requisition.stock.index')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed: ' . $e->getMessage(),

            ], 422);
        }
    }

    public function returnAllRentItems(Request $request)
    {
        $request->validate([
            'requisition_id' => 'required|exists:requisitions,id'
        ]);

        $requisition = RequisitionModel::with('rentRequests')->findOrFail($request->requisition_id);

        if ($requisition->requisition_type !== 'Rental' || $requisition->status !== 2) {
            return response()->json([
                'success' => false,
                'message' => 'This requisition is not a valid issued Rent requisition.'
            ], 400);
        }

        $returnedCount = 0;

        DB::transaction(function () use ($requisition, &$returnedCount) {
            foreach ($requisition->rentRequests as $rent) {
                // Skip if already returned
                if ($rent->returned_at) {
                    continue;
                }

                // Get all issued items for this rent request (from equipment_approved)
                $approvedItems = EquipmentApproved::where('requisitions_id', $requisition->id)
                    ->where('type', 'Rental')
                    ->where('inventory_items_id', '!=', null)
                    ->get();

                foreach ($approvedItems as $approved) {
                    // 1. Return to inventory_items (physical item)
                    if ($approved->inventory_items_id) {
                        InventoryItems::where('id', $approved->inventory_items_id)
                            ->increment('quantity', 1);
                    }

                    // 2. Return to main inventory table (inventory)
                    if ($approved->inventory_id) {
                        Inventory::where('id', $approved->inventory_id)
                            ->increment('quantity', 1);
                    }
                }

                // 3. Mark rent request as returned
                $rent->update([
                    'status' => 5, // returned
                    'returned_at' => now(),
                    'returned_by' => auth()->id(),
                ]);

                $returnedCount += $approvedItems->count();
            }
            if ($returnedCount > 0) {
                $requisition->update([
                    'status' => 5, // Rental fully returned
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => "{$returnedCount} rented item(s) successfully returned to stock!"
        ]);
    }

    //Print Requisition
    public function approve(RequisitionModel $requisition)
    {
        // Start transaction for safety (important for physical returns)
        DB::beginTransaction();

        try {
            // ──────────────────────────────────────────────────────
            // 1. Printing Job — Simple approval (no stock change)
            // ──────────────────────────────────────────────────────
            if ($requisition->requisition_type === 'Printing Job') {
                $requisition->update([
                    'status' => 2,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                DB::commit();
                $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
                ActivityLog::create([
                    'user_id' => $requisition->user_id,
                    'requisition_id' => $requisition->id,
                    'requisition_type' => $requisition->requisition_type,
                    'category_ids' => $latestActivity->category_ids,
                    'item_ids' => $latestActivity->item_ids,
                    'current_condition' => $latestActivity->current_condition,
                    'current_product_holder' => $latestActivity->current_product_holder,
                    'total_qty' => $latestActivity->total_qty,
                    'total_price' => $latestActivity->total_price,
                    'action_by' => auth()->id(), // who approved
                    'created_by' => auth()->id(),
                    'action_time' => now(),
                    'current_status' => 2, // issued
                    'description' => 'Requisition issued.',
                ]);
                return redirect()->route('admin.issue.printing-job')
                    ->with('success', 'Printing job requisition approved successfully.');
            }
            // ──────────────────────────────────────────────────────
            // 2. Hiring Requisition
            // ──────────────────────────────────────────────────────

            if ($requisition->requisition_type === 'Hiring Requisition') {
                $requisition->update([
                    'status' => 2,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                DB::commit();
                $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
                ActivityLog::create([
                    'user_id' => $requisition->user_id,
                    'requisition_id' => $requisition->id,
                    'requisition_type' => $requisition->requisition_type,
                    'category_ids' => $latestActivity->category_ids,
                    'item_ids' => $latestActivity->item_ids,
                    'current_condition' => $latestActivity->current_condition,
                    'current_product_holder' => $latestActivity->current_product_holder,
                    'total_qty' => $latestActivity->total_qty,
                    'total_price' => $latestActivity->total_price,
                    'action_by' => auth()->id(), // who approved
                    'created_by' => auth()->id(),
                    'action_time' => now(),
                    'current_status' => 2, // issued
                    'description' => 'Requisition issued.',
                ]);
                return redirect()->route('admin.issue.hiring-requisition')
                    ->with('success', 'Hiring requisition approved successfully.');
            }

            // ──────────────────────────────────────────────────────
            // 3. Return — Return stock + remove from user
            // ──────────────────────────────────────────────────────
            if ($requisition->requisition_type === 'Return') {
                if ($requisition->returnItems->isEmpty()) {
                    throw new \Exception('No return items found.');
                }

                foreach ($requisition->returnItems as $return) {
                    $approvedItem = $return->equipmentApproved;

                    if (!$approvedItem || !$approvedItem->multiplestockItems) {
                        throw new \Exception("Linked inventory item not found for return.");
                    }

                    $returnQty = $return->return_quantity;
                    $inventoryItem = $approvedItem->multiplestockItems; // InventoryItems record

                    // 1. Update child table: inventory_items.quantity += returnQty
                    $inventoryItem->increment('quantity', $returnQty);

                    // 2. Update parent table: inventory.quantity += returnQty
                    // Access parent via the inventory_id foreign key
                    $parentInventory = Inventory::find($inventoryItem->inventory_id);
                    if ($parentInventory) {
                        $parentInventory->increment('quantity', $returnQty);
                    }

                    // 3. Update equipments_approveds
                    $newReturned = ($approvedItem->returned_quantity ?? 0) + $returnQty;

                    $approvedItem->update([
                        'returned_quantity' => $newReturned,
                        'returned_at' => $newReturned >= $approvedItem->quantity ? now() : $approvedItem->returned_at,
                    ]);

                    // If fully returned, remove from user
                    if ($newReturned >= $approvedItem->quantity) {
                        $approvedItem->update(['user_id' => null]);
                    }

                    // Optional: mark return record as approved
                    $return->update(['approved_at' => now()]);
                }

                $requisition->update([
                    'status' => 2,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                DB::commit();

                $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
                ActivityLog::create([
                    'user_id' => $requisition->user_id,
                    'requisition_id' => $requisition->id,
                    'requisition_type' => $requisition->requisition_type,
                    'category_ids' => $latestActivity->category_ids,
                    'item_ids' => $latestActivity->item_ids,
                    'current_condition' => $latestActivity->current_condition,
                    'current_product_holder' => $latestActivity->current_product_holder,
                    'total_qty' => $latestActivity->total_qty,
                    'total_price' => $latestActivity->total_price,
                    'action_by' => auth()->id(), // who approved
                    'created_by' => auth()->id(),
                    'action_time' => now(),
                    'current_status' => 2, // issued
                    'description' => 'Requisition issued.',
                ]);

                return redirect()->route('admin.issue.return')
                    ->with('success', 'Return requisition approved. Items returned to stock.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Approval failed: ' . $e->getMessage());
        }
    }

    public function reject(RequisitionModel $requisition)
    {
        $requisition->update(['status' => 3, 'approved_by' => auth()->id()]);
        return back()->with('error', 'Requisition rejected.');
    }

    public function approveRequisition(RequisitionModel $requisition)
    {
        // Prevent double-approval
        if ($requisition->is_approved == 1) {
            return redirect()->back()->with('error', 'This requisition is already fully approved.');
        }

        // Optional: Keep your global permission check
        if (!Helper::hasRight('requisition.approve')) {
            abort(403, 'Unauthorized action.');
        }

        $user = Auth::user();
        $userRole = $user->role; // assuming role is an integer like 1, 11

        // Determine if user can approve current step
        $canApprove = false;

        if ($requisition->total_steps > 0) {
            // Workflow exists → check current step roles
            $canApprove = in_array($userRole, $requisition->current_step_roles);
        } else {
            // No workflow → only admin (role 1) can approve
            $canApprove = ($userRole == 1);
        }

        if (!$canApprove) {
            abort(403, 'You do not have permission to approve this step: ' . $requisition->current_step_name);
        }

        $curStep = WorkflowSetup::where('requisition_type', $requisition->requisition_type)
            ->where('order', $requisition->current_step)
            ->first();

        // Find the next step
        $nextStep = WorkflowSetup::where('requisition_type', $requisition->requisition_type)
            ->where('order', $requisition->current_step + 1)
            ->first();

        if ($nextStep) {
            // Move to next step
            $requisition->update([
                'current_step' => $requisition->current_step + 1,
                'current_step_name' => $nextStep->step_name,
                'current_step_roles' => $nextStep->access_by_role, // comma-separated string
            ]);

            $message = 'Requisition moved to next step: ' . $nextStep->step_name;

            $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
            ActivityLog::create([
                'user_id' => $requisition->user_id,
                'requisition_id' => $requisition->id,
                'requisition_type' => $requisition->requisition_type,
                'category_ids' => $latestActivity->category_ids,
                'item_ids' => $latestActivity->item_ids,
                'current_condition' => $latestActivity->current_condition,
                'current_product_holder' => $latestActivity->current_product_holder,
                'total_qty' => $latestActivity->total_qty,
                'total_price' => $latestActivity->total_price,
                'action_by' => auth()->id(), // who approved
                'created_by' => auth()->id(),
                'action_time' => now(),
                'current_status' => 0, // approved
                'description' => 'Requisition accepted at ' . $curStep->step_name . ' and moved to ' . $nextStep->step_name,
                // If you have workflow_setup_id in activity log
                'workflow_setup_id' => $nextStep->id, // keep same or update if needed
            ]);
        } else {
            // Final step completed → fully approve
            $requisition->update([
                'is_approved' => 1,
                'status' => 1,
                'current_step_name' => 'Approved',
                'current_step_roles' => null,
            ]);

            $message = 'Requisition fully approved successfully!';
            $latestActivity = activityLog::where('requisition_id', $requisition->id)->latest('action_time')->first();
            ActivityLog::create([
                'user_id' => $requisition->user_id,
                'requisition_id' => $requisition->id,
                'requisition_type' => $requisition->requisition_type,
                'category_ids' => $latestActivity->category_ids,
                'item_ids' => $latestActivity->item_ids,
                'current_condition' => $latestActivity->current_condition,
                'current_product_holder' => $latestActivity->current_product_holder,
                'total_qty' => $latestActivity->total_qty,
                'total_price' => $latestActivity->total_price,
                'action_by' => auth()->id(), // who approved
                'created_by' => auth()->id(),
                'action_time' => now(),
                'current_status' => 1, // approved
                'description' => 'Requisition approved',
            ]);
        }

        return redirect()
            ->route('admin.requisition.stock.index')
            ->with('success', $message);
    }
}
