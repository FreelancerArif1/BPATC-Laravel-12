<?php

namespace App\Http\Controllers\Backend;

use App\Models\Inventory;
use App\Models\User;
use App\Models\ItemStock;
use Illuminate\Http\Request;
use App\Models\MaintenanceItem;
use App\Models\RequisitionModel;
use App\Models\InventoryItems;
use Illuminate\Support\Facades\DB;
use App\Models\MaintenanceApproved;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class MaintenanceController extends Controller
{


    // public function getList(Request $request)
//     {

    //         $equipmentApproved = MaintenanceApproved::with([
//             'user',
//             'itemStock.item',
//             'multiplestockItems.itemStock.item' // 🟢 Load nested item name for multiple stock
//         ])
//         ->select('id', 'serial_no', 'user_id', 'item_stock_id', 'multiple_item_stocks_id', 'type', 'quantity')
//         ->orderBy('id', 'desc')
//         ->get();

    //     return DataTables::of($equipmentApproved)
//         ->addColumn('user', function ($equipment) {
//             return $equipment->user->name;
//         })

    //         ->addColumn('item', function ($equipment) {
//             if ($equipment->multiple_item_stocks_id && $equipment->multiplestockItems && $equipment->multiplestockItems->itemStock) {
//                 return $equipment->multiplestockItems->itemStock->item->name . ' - ' . $equipment->multiplestockItems->item_number;
//             }

    //             return optional(optional($equipment->itemStock)->item)->name ?? 'N/A';
//         })
//         ->addColumn('serial_no', function ($equipment) {
//             return $equipment->serial_no; // Assuming 'serial_no' field exists in ItemStock
//         })
//         ->addColumn('quantity', function ($equipment) {
//             return $equipment->quantity; // Assuming 'quantity' exists in EquipmentApproved
//         })
//         ->addColumn('type', function ($equipment) {
//             return $equipment->type; // Assuming 'type' exists in EquipmentApproved
//         })
//         ->addColumn('created_at', function ($equipment) {
//             return \Carbon\Carbon::parse($equipment->created_at)->format('Y-m-d'); // Format created_at date
//         })
//         ->addColumn('action', function ($equipment) {
//             return '
//              <a href="' . route('admin.maintenances.stock.show', $equipment->id) . '" class="btn btn-info btn-sm view-btn">View</a>
//             <button class="btn btn-danger btn-sm delete-btn" data-id="' . $equipment->id . '">Delete</button>
//             ';
//         })
//         ->rawColumns(['action']) // Use rawColumns to handle HTML buttons or actions
//         ->make(true); // This returns the data in the proper DataTable format
// }


    public function getList(Request $request)
    {
        $query = MaintenanceApproved::with([
            'user',
            'itemStock.item',
            'multiplestockItems.itemStock.item'
        ])->orderBy('id', 'desc');

        // Apply filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', \Carbon\Carbon::parse($request->from_date)->startOfDay());
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', \Carbon\Carbon::parse($request->to_date)->endOfDay());
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        return DataTables::of($query)
            ->addColumn('user', function ($equipment) {
                return $equipment->user->name ?? 'N/A';
            })
            ->addColumn('item', function ($equipment) {
                if ($equipment->multiple_item_stocks_id && $equipment->multiplestockItems && $equipment->multiplestockItems->itemStock) {
                    return $equipment->multiplestockItems->itemStock->item->name . ' - ' . $equipment->multiplestockItems->item_number;
                }

                return optional(optional($equipment->itemStock)->item)->name ?? 'N/A';
            })
            ->addColumn('serial_no', fn($equipment) => $equipment->serial_no)
            ->addColumn('quantity', fn($equipment) => $equipment->quantity)
            ->addColumn('type', fn($equipment) => $equipment->type)
            ->addColumn('created_at', fn($equipment) => \Carbon\Carbon::parse($equipment->created_at)->format('Y-m-d'))
            ->addColumn('action', function ($equipment) {
                return '
                <a href="' . route('admin.maintenances.stock.show', $equipment->id) . '" class="btn btn-info btn-sm view-btn">View</a>
                <button class="btn btn-danger btn-sm delete-btn" data-id="' . $equipment->id . '">Delete</button>
            ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }



    public function index()
    {
        $users = MaintenanceApproved::with('user')
            ->select('user_id')
            ->distinct()
            ->get()
            ->pluck('user');
        return view('backend.pages.maintenance.index', compact('users'));
    }

    public function create()
    {
        $user = User::all();
        $requisitions = RequisitionModel::where('requisition_type', 'Maintenance')
            ->whereNull('is_damaged')->pluck('requisition_no', 'id');

        $requisitionNo = 'MAIN-' . strtoupper(uniqid());
        return view('backend.pages.maintenance.create', compact('user', 'requisitions', 'requisitionNo'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'requisitions_id' => 'nullable',
            'user_id' => 'required',
            'inventory_id' => 'nullable',
            'inventory_items_id' => 'nullable',
            'serial_no' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $requisitionNo = 'MAIN-' . strtoupper(uniqid());

            $multipleItemStocks = (array) $validatedData['inventory_items_id'];


            foreach ($multipleItemStocks as $stockId) {
                $multipleStock = InventoryItems::find($stockId);

                if (!$multipleStock || $multipleStock->quantity <= 0) {
                    throw new \Exception("Serial item with ID {$stockId} is already assigned or out of stock.");
                }

                MaintenanceApproved::create([
                    'requisitions_id' => $validatedData['requisitions_id'],
                    'user_id' => $validatedData['user_id'],
                    'inventory_id' => $validatedData['inventory_id'],
                    'inventory_items_id' => $stockId,
                    'type' => "Replace",
                    'quantity' => 1,
                    'serial_no' => $requisitionNo,
                ]);

                $multipleStock->quantity = 0;
                $multipleStock->save();
            }
            $totalApprovedQuantity = count($multipleItemStocks);
            $itemStock = Inventory::find($validatedData['inventory_id']);
            if ($itemStock) {
                $itemStock->quantity -= $totalApprovedQuantity;
                if ($itemStock->quantity < 0) {
                    throw new \Exception('Quantity in ItemStock cannot be less than zero.');
                }
                $itemStock->save();
            }
            if (!empty($validatedData['requisitions_id'])) {
                RequisitionModel::where('id', $validatedData['requisitions_id'])->update(['is_damaged' => 1]);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Approval stored successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function show($id)
    {
        $equipments = MaintenanceApproved::with(['user', 'itemStock.item', 'multiplestockItems'])->findOrFail($id);

        return view('backend.pages.maintenance.show', compact('equipments'));
    }

    public function delete(Request $request)
    {
        $equipment = MaintenanceApproved::find($request->id);

        if ($equipment) {
            $equipment->delete(); // Delete the equipment record

            return response()->json([
                'success' => true,
                'message' => 'The equipment record has been deleted successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Equipment record not found.'
            ]);
        }
    }

    public function getRequisitionDetails($id)
    {
        $requisition = RequisitionModel::with('itemStock.item')->find($id);

        if (!$requisition) {
            return response()->json(['success' => false, 'message' => 'Requisition not found'], 404);
        }

        $multipleItemStocks = InventoryItems::where('inventory_id', $requisition->inventory_id)->where('quantity', '>', 0)
            ->with('itemStock.item')
            ->get();

        $multipleItemStocks->each(function ($stock) {
            if (!$stock->itemStock || !$stock->itemStock->item) {
                $stock->itemStock = null;
                $stock->itemStockName = 'N/A';
            } else {
                $stock->itemStockName = $stock->itemStock->item->name;
            }
        });

        $data = [
            'user_id' => $requisition->user_id,
            'user_name' => $requisition->user->name ?? 'N/A',
            'item' => [
                'id' => $requisition->itemStock->id ?? 'N/A',
                'name' => $requisition->itemStock->item->name ?? 'N/A',
            ],
            'quantity' => $requisition->maintence_quantity,
            'serial_numbers' => $multipleItemStocks->pluck('item_number'),
            'inventory_items' => $multipleItemStocks
        ];

        return view('backend.pages.maintenance.multiple_item_details', compact('data'));
    }

    public function MaintenanceshowDamage($id)
    {
        $requisition = RequisitionModel::with('itemStock.item')->find($id);

        if (!$requisition) {
            return response()->json(['success' => false, 'message' => 'Requisition not found'], 404);
        }

        $multipleItemStocks = InventoryItems::where('inventory_id', $requisition->inventory_id)->where('quantity', '>', 0)
            ->with('itemStock.item')
            ->get();

        $multipleItemStocks->each(function ($stock) {
            if (!$stock->itemStock || !$stock->itemStock->item) {
                $stock->itemStock = null;
                $stock->itemStockName = 'N/A';
            } else {
                $stock->itemStockName = $stock->itemStock->item->name;
            }
        });

        $data = [
            'user_id' => $requisition->user_id,
            'user_name' => $requisition->user->name ?? 'N/A',
            'item' => [
                'id' => $requisition->itemStock->id ?? 'N/A',
                'name' => $requisition->itemStock->item->name ?? 'N/A',
            ],
            'quantity' => $requisition->maintence_quantity,
            'serial_numbers' => $multipleItemStocks->pluck('item_number'),
            'inventory_items' => $multipleItemStocks,
        ];

        return view('backend.pages.maintenance.damage_item_details', compact('data'));
    }


    // public function fetchRequisitionDetails($id)
    //   {
    //     $requisition = RequisitionModel::with('itemStock.item', 'user')
    //         ->find($id);

    //     if ($requisition) {
    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'user_id' => $requisition->user_id,
    //                 'user_name' => $requisition->user->name ?? 'N/A',
    //                'item' => [
    //     'id' => $requisition->itemStock->id ?? 'N/A',
    //     'name' => $requisition->itemStock->item->name ?? 'N/A',
    //                 ],
    //                 'requisition_type' => $requisition->requisition_type ?? 'N/A',
    //                 'quantity' => $requisition->maintence_quantity ?? 0,
    //             ]
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Requisition not found!',
    //     ]);
    // }

    // public function fetchRequisitionDetails($id)
    // {
    //     $requisition = RequisitionModel::with('itemStock.itemStockMultiple.item', 'user')->find($id);

    //     if ($requisition) {
    //         $firstMultiple = $requisition->itemStock->itemStockMultiple->first(); // Get the first multiple item

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'user_id' => $requisition->user_id,
    //                 'user_name' => $requisition->user->name ?? 'N/A',
    //                 'item' => [
    //                     'id' => $requisition->itemStock->id ?? 'N/A',
    //                     'name' => $firstMultiple->item->name ?? 'N/A',
    //                     'item_number' => $firstMultiple->item_number ?? 'N/A',
    //                 ],
    //                 'requisition_type' => $requisition->requisition_type ?? 'N/A',
    //                 'quantity' => $requisition->maintence_quantity ?? 0,
    //             ]
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Requisition not found!',
    //     ]);

    //  }

    public function fetchRequisitionDetails($id)
    {
        $requisition = RequisitionModel::with('itemStock.itemStockMultiple.item', 'user')->find($id);

        if ($requisition) {
            $itemStock = $requisition->itemStock;

            $firstMultiple = null;
            $name = 'N/A';
            $itemNumber = 'N/A';

            if ($itemStock && $itemStock->itemStockMultiple && $itemStock->itemStockMultiple->isNotEmpty()) {
                $firstMultiple = $itemStock->itemStockMultiple->first();

                if ($firstMultiple && $firstMultiple->item) {
                    $name = $firstMultiple->item->name;
                    $itemNumber = $firstMultiple->item_number;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user_id' => $requisition->user_id,
                    'user_name' => $requisition->user->name ?? 'N/A',
                    'item' => [
                        'id' => $itemStock->id ?? 'N/A',
                        'name' => $name,
                        'item_number' => $itemNumber,
                    ],
                    'requisition_type' => $requisition->requisition_type ?? 'N/A',
                    'quantity' => $requisition->maintence_quantity ?? 0,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Requisition not found!',
        ]);
    }


    public function markAsDamaged(Request $request, $id)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventory,id',
            'inventory_items_id' => 'required|exists:inventory_items,id',
        ]);

        try {
            DB::beginTransaction();

            $approved = MaintenanceApproved::findOrFail($id);

            // Avoid duplicate updates
            if ($approved->is_damage == 1) {
                throw new \Exception("This item has already been marked as damaged.");
            }

            // Mark as damaged
            $approved->is_damage = 1;
            $approved->save();

            // Increase quantity in ItemStock
            $itemStock = Inventory::find($request->inventory_id);
            $itemStock->quantity += 1;
            $itemStock->save();

            // Increase quantity in MultipleItemStock
            $multiple = InventoryItems::find($request->inventory_items_id);
            $multiple->quantity += 1;
            $multiple->save();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Item marked as damaged and stock updated.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


}
