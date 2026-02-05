<?php

namespace App\Http\Controllers\Backend;

use App\Models\activityLog;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Item;
use App\Models\User;
use App\Models\Inventory;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ItemStockDetail;
use App\Models\InventoryItems;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;

class ItemStockController extends Controller
{

    public function getList(Request $request)
    {
        $query = Inventory::with(['user', 'itemCategory', 'item'])->orderBy('id', 'desc');

        if ($request->filled('input_search')) {
            $search = $request->input_search;
            $query->where(function ($q) use ($search) {
                $q->where('serial_no', 'like', "%{$search}%");
                $productIds = Item::where('name', 'like', "%{$search}%")
                    ->pluck('id');
                if ($productIds->isNotEmpty()) {
                    $q->orWhereIn('item_id', $productIds);
                }
                $categoryIds = ItemCategory::where('name', 'like', "%{$search}%")
                    ->pluck('id');
                if ($categoryIds->isNotEmpty()) {
                    $q->orWhereIn('item_category_id', $categoryIds);
                }
                $user_ids = User::where('name', 'like', "%{$search}%")
                    ->pluck('id');
                if ($user_ids->isNotEmpty()) {
                    $q->orWhereIn('user_id', $user_ids);
                }
            });
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->categoryId) {
            $query->where('item_category_id', $request->categoryId);
        }
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->where('created_at', '>=', $request->from_date . ' 00:00:00');
        } elseif ($request->filled('to_date')) {
            $query->where('created_at', '<=', $request->to_date . ' 23:59:59');
        }
        $itemStocks = $query->get();



        if ($request->item_category_id || $request->item_id) {
            $grouped = $itemStocks->groupBy('item_id');

            $groupedData = $grouped->map(function ($group) {
                $first = $group->first();

                // Action buttons based on rights
                $action = '';

                if (Helper::hasRight('Asset.view')) {
                    $action .= '<button title="Show ' . $first?->item?->name . '" class="btn btn-warning btn-sm showBtn show-btn" data-id="' . $first->id . '">
                        <i class="ph ph-eye"></i>
                    </button> ';
                }

                if (Helper::hasRight('Asset.edit')) {
                    $action .= '<button title="Edit ' . $first?->item?->name . '" class="btn btn-primary btn-sm editBtn edit-btn" data-id="' . $first->id . '">
                        <i class="ph ph-note-pencil"></i>
                    </button> ';
                }

                if (Helper::hasRight('Asset.delete')) {
                    $action .= '<button title="Delete ' . $first?->item?->name . '" class="btn btn-danger btn-sm deleteBtn delete-btn" data-id="' . $first->id . '">
                        <i class="ph ph-trash"></i>
                    </button>';
                }

                return [
                    'serial_no' => $first->serial_no ?? '---',
                    'user_name' => $first->user->name ?? '---',
                    'item_category_name' => $first->itemCategory->name ?? '---',
                    'item_name' => $first->item->name ?? '---',
                    'quantity' => $group->sum('quantity'),
                    'price' => $first->price ?? '---',
                    'asset' => $first->asset ?? '---', // ✅ Added Asset
                    'created_at' => $first->created_at?->format('d-m-Y') ?? '---',
                    'action' => $action,
                ];
            })->values();


            return DataTables::of($groupedData)
                ->addIndexColumn()
                ->make(true);
        }

        // Default behavior: show all rows without grouping
        return DataTables::of($itemStocks)
            ->addIndexColumn()
            ->addColumn('user_name', function ($row) {
                return $row->user->name ?? 'N/A';
            })
            ->addColumn('item_category_name', function ($row) {
                return $row->itemCategory->name ?? 'N/A';
            })
            ->addColumn('item_name', function ($row) {
                return $row->item->name ?? 'N/A';
            })
            ->addColumn('quantity', function ($row) {
                return $row->quantity ?? 'N/A';
            })
            ->addColumn('price', function ($row) {
                return $row->price ?? 'N/A';
            })
            ->addColumn('created_at', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
            })
            ->addColumn('action', function ($row) {
                $buttons = '';
                if (Helper::hasRight('Asset.view')) {
                    $buttons .= '<button title="Show ' . $row?->item?->name . '" class="btn btn-warning btn-sm showBtn show-btn" data-id="' . $row->id . '">
                        <i class="ph ph-eye"></i>
                     </button> ';
                }
                if (Helper::hasRight('Asset.edit')) {
                    $buttons .= '<button title="Edit ' . $row?->item?->name . '" class="btn btn-primary btn-sm editBtn edit-btn" data-id="' . $row->id . '">
                        <i class="ph ph-note-pencil"></i>
                     </button> ';
                }
                if (Helper::hasRight('Asset.delete')) {
                    $buttons .= '<button title="Delete ' . $row?->item?->name . '" class="btn btn-danger btn-sm deleteBtn delete-btn" data-id="' . $row->id . '">
                        <i class="ph ph-trash"></i>
                     </button>';
                }

                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
    }





    public function index()
    {
        $user = User::all();
        $items = Item::all();
        $itemsCategory = ItemCategory::where('parent_id', null)->get();
        $suppliers = Supplier::all();
        $itemsStock = Inventory::with(['item.itemCategory'])->get();
        $data = [
            'user' => $user,
            'items' => $items,
            'itemsCategory' => $itemsCategory,
            'itemsStock' => $itemsStock,
            'suppliers' => $suppliers
        ];
        return view('backend.pages.itmes-stock.index', $data);
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'user_id' => 'required',
            'description' => 'nullable|string',
            'item_category_id' => 'nullable', // Ensure valid category
            'item_id' => 'nullable', // Ensure valid item
            'quantity' => 'nullable', // Ensure quantity is a number
            'price' => 'nullable', // Ensure price is a number
            'supplier_id' => 'required',
        ]);
        $serial_no = 'ISC-' . strtoupper(uniqid());

        try {
            // Create new ItemStock entry
            $itemStock = new Inventory();
            $itemStock->user_id = $request->user_id;
            $itemStock->serial_no = $serial_no;
            $itemStock->description = $request->description;
            $itemStock->item_category_id = $request->item_category_id;
            $itemStock->item_id = $request->item_id;
            $itemStock->quantity = $request->quantity;
            $itemStock->price = $request->price;
            $itemStock->supplier_id = $request->supplier_id;

            // Save the new item stock entry
            $itemStock->save();



            // Check if quantity is provided and is greater than 0
            if ($request->has('quantity') && $request->quantity > 0) {
                // Loop through the quantity and create multiple ItemStock entries in the MultipleItemStock table
                $item_ids = [];
                for ($i = 1; $i <= $request->quantity; $i++) {
                    // Create the multipleItemStock entry
                    $multipleItemStock = new InventoryItems();
                    $multipleItemStock->inventory_id = $itemStock->id; // Associate with the original item stock ID
                    $multipleItemStock->item_number = 'ITEM-' . str_pad($i, 3, '0', STR_PAD_LEFT); // Example: ITEM-001, ITEM-002, etc.
                    $multipleItemStock->item_category_id = $request->item_category_id;
                    $multipleItemStock->item_id = $request->item_id;
                    $multipleItemStock->quantity = 1; // Set the quantity for each entry to 1
                    $multipleItemStock->save();

                    $item_ids[] = $multipleItemStock->id;
                }

            }

            $total_price = $request->quantity * $request->price;


            //add activity log
            $activity_data['user_id'] = $request->user_id;
            $activity_data['category_ids'] = $request->item_category_id;
            $activity_data['item_ids'] = implode(',', $item_ids) ?? null;
            $activity_data['total_qty'] = $request->quantity ?? 0;
            $activity_data['total_price'] = $total_price ?? 0;
            $activity_data['action_by'] = Auth::user()->id;
            $activity_data['created_by'] = Auth::user()->id;
            $activity_data['action_time'] = now();
            $activity_data['current_status'] = 6; //add_product
            $activity_data['description'] = 'New product purchased from supplier';
            $activity_data['supplier_id'] = $request->supplier_id;
            $activity_data['inventory_id'] = $itemStock->id;


            activityLog::create($activity_data);

            return response()->json([
                'success' => true,
                'message' => 'Item stock added successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    public function edit($id)
    {
        $itemStock = Inventory::with(['user', 'itemCategory', 'item'])->findOrFail($id);
        $suppliers = Supplier::all();

        return response()->json([
            'success' => true,
            'data' => $itemStock,
            'suppliers' => $suppliers
        ]);
    }



    public function update(Request $request)
    {
        // Validate the request
        $request->validate([
            'inventory_id' => 'required|exists:inventory,id',  // Ensure the item_stock_id exists
            'item_category_id' => 'nullable',
            'item_id' => 'nullable',
            'quantity' => 'nullable|min:1',
            'price' => 'nullable|min:0',
            'supplier_id' => 'required',
        ]);


        // Find the corresponding record in the ItemStock table
        $itemStockDetail = Inventory::find($request->inventory_id);

        if ($itemStockDetail) {
            // Get the previous quantity before the update
            $previousQuantity = $itemStockDetail->quantity;
            $previousItemCategoryId = $itemStockDetail->item_category_id;
            $previousItemId = $itemStockDetail->item_id;

            // Update the ItemStock details
            $itemStockDetail->update([
                'user_id' => $request->user_id,
                'description' => $request->description,
                'item_category_id' => $request->item_category_id,
                'item_id' => $request->item_id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                // 'serial_no' => $request->serial_no,
                'supplier_id' => $request->supplier_id
            ]);

            // Check if the item_category_id or item_id has changed
            $isItemCategoryChanged = $previousItemCategoryId !== $request->item_category_id;
            $isItemIdChanged = $previousItemId !== $request->item_id;

            // If the item_category_id or item_id has changed, we need to ensure new records are created
            if ($isItemCategoryChanged || $isItemIdChanged) {
                // Check if MultipleItemStock entries already exist for the new combination
                $existingMultipleItemStocks = InventoryItems::where('inventory_id', $itemStockDetail->id)
                    ->where('item_category_id', $request->item_category_id)
                    ->where('item_id', $request->item_id)
                    ->count();

                // If no existing records found, we need to create new entries for the updated item_category_id and item_id
                if ($existingMultipleItemStocks == 0) {
                    $quantityToCreate = $request->quantity;  // Create records based on the updated quantity

                    for ($i = 0; $i < $quantityToCreate; $i++) {
                        $multipleItemStock = new InventoryItems();
                        $multipleItemStock->inventory_id = $itemStockDetail->id;
                        $multipleItemStock->item_number = 'ITEM-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT); // ITEM-001, ITEM-002, etc.
                        $multipleItemStock->item_category_id = $request->item_category_id;  // New item_category_id
                        $multipleItemStock->item_id = $request->item_id;  // New item_id
                        $multipleItemStock->quantity = 1;  // Set the quantity to 1 for each new entry
                        $multipleItemStock->save();
                    }
                }
            }

            // Handle the quantity change in MultipleItemStock
            $quantityDifference = $request->quantity - $previousQuantity;

            // If the quantity has decreased, delete the necessary entries
            if ($quantityDifference < 0) {
                InventoryItems::where('inventory_id', $itemStockDetail->id)
                    ->where('item_category_id', $previousItemCategoryId)
                    ->where('item_id', $previousItemId)
                    ->take(abs($quantityDifference))
                    ->delete();
            }
            // If the quantity has increased, create new entries
            elseif ($quantityDifference > 0) {
                $existingMultipleItemStocks = InventoryItems::where('inventory_id', $itemStockDetail->id)
                    ->where('item_category_id', $request->item_category_id)
                    ->where('item_id', $request->item_id)
                    ->get();

                // Create the necessary new entries for the updated quantity
                for ($i = 0; $i < $quantityDifference; $i++) {
                    $multipleItemStock = new InventoryItems();
                    $multipleItemStock->inventory_id = $itemStockDetail->id;
                    $multipleItemStock->item_number = 'ITEM-' . str_pad($existingMultipleItemStocks->count() + $i + 1, 3, '0', STR_PAD_LEFT);
                    $multipleItemStock->item_category_id = $request->item_category_id;  // New item_category_id
                    $multipleItemStock->item_id = $request->item_id;  // New item_id
                    $multipleItemStock->quantity = 1;  // Set the quantity to 1 for each new entry
                    $multipleItemStock->save();
                }
            }

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Item stock details updated successfully.',
            ]);
        }

        // Return error response if the record was not found
        return response()->json([
            'success' => false,
            'message' => 'Item stock detail not found.',
        ], 404);
    }

    // show


    public function show($id)
    {
        // Fetch the MultipleItemStock data for the given ItemStock ID
        $ItemStock = Inventory::with(['user', 'item'])
            ->findOrFail($id);

        // Return the data as a JSON response
        return view('backend.pages.itmes-stock.show', compact('ItemStock'));
    }

    public function showMutiple($id)
    {
        // Fetch the MultipleItemStock data for the given ItemStock ID
        $multipleItemStocks = InventoryItems::with(['itemCategory', 'item'])
            ->where('inventory_id', $id)
            ->get();

        // Return the data as a JSON response
        return response()->json([
            'data' => $multipleItemStocks
        ]);
    }

    public function delete(Request $request)
    {
        // Validate the incoming request


        try {
            // Find and delete the item stock detail record
            $itemStock = Inventory::findOrFail($request->inventory_id);
            $itemStock->delete();

            // Return a success response
            return response()->json(['message' => 'Item deleted successfully.']);
        } catch (\Exception $e) {
            // If an error occurs, return an error response
            return response()->json(['error' => 'Unable to delete item.'], 500);
        }
    }



    public function updateStatus(Request $request)
    {
        $itemStock = ItemStockDetail::find($request->id);

        if ($itemStock) {
            // Update the status to 1 (OFF) or 0 (ON)
            $itemStock->status = $request->status;
            $itemStock->save();

            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Item stock not found']);
    }
}
