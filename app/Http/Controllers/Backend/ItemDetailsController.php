<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\activityLog;
use App\Models\Item;
use App\Models\InventoryItems;
use App\Models\ItemCategory;
use App\Models\Inventory;
use App\Models\Supplier;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;


class ItemDetailsController extends Controller
{

    public function getList(Request $request)
    {
        $query = InventoryItems::with([
            'itemCategory:id,name',
            'item:id,name,model,item_category_id,subcategory_id',
            'itemStock:id,quantity,price,supplier_id,user_id',
            'itemStock.supplier:id,name',
            'itemStock.user:id,name',
        ])->orderBy('id', 'desc');
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('item_number', 'like', '%' . $request->name . '%');
                $q->orWhere('id', 'like', '%' . $request->name . '%');
                $categoryIds = ItemCategory::where('name', 'like', '%' . $request->name . '%')
                    ->pluck('id');
                if ($categoryIds->isNotEmpty()) {
                    $q->orWhereIn('item_category_id', $categoryIds);
                }
                $supplier_ids = Supplier::where('name', 'like', '%' . $request->name . '%')
                    ->pluck('id');
                if ($supplier_ids->isNotEmpty()) {
                    $inventory_ids = Inventory::whereIn('supplier_id', $supplier_ids)
                        ->pluck('id');
                    $q->orWhereIn('inventory_id', $inventory_ids);
                }
                $itemIds = Item::where('name', 'like', '%' . $request->name . '%')
                    ->pluck('id');
                if ($itemIds->isNotEmpty()) {
                    $q->orWhereIn('item_id', $itemIds);
                }

            });
        }
        if ($request->item_category_id) {
            $query->where('item_category_id', $request->item_category_id);
        }
        if ($request->item_id) {
            $query->where('item_id', $request->item_id);
        }
        if ($request->supplier) {
            $inventory = Inventory::where('supplier_id', $request->supplier)->select('id')->first();
            if ($inventory) {
                $query->where('inventory_id', $inventory->id);
            }
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('category_name', function ($item) {
                return $item->itemcategory ? $item->itemcategory->name : 'N/A';
            })
            ->addColumn('item_name', function ($item) {
                $item_name = $item->item
                    ? $item->item->name . ' (' . $item->item->model . ')'
                    : 'N/A';
                return $item_name;
            })
            ->addColumn('price', function ($item) {
                return $item->itemStock->price ?? 'N/A';
            })
            ->addColumn('supplier_name', function ($item) {
                return $item->itemStock->supplier->name ?? 'N/A';
            })
            ->addColumn('action', function ($item) {
                $btn = '';
                if (Helper::hasRight('Item.edit')) {
                    $btn = $btn . '<button  title="View ' . $item->name . '" data-url="' . route('admin.items.datails.show', $item->id) . '" class="btn btn-warning btn-sm me-2 showBtn show-btn create_modal_show"><i class="ph ph-eye"></i></button>';
                }
                if (Helper::hasRight('Item.edit')) {
                    $btn = $btn . '<a title="Edit ' . $item->name . '" data-url="/admin/items-datails/edit/' . $item->id . '" class="edit_modal_show btn btn-sm btn-primary edit-btn"><i class="ph ph-note-pencil"></i></a>';
                }
                return $btn;
            })

            ->rawColumns(['action'])
            ->make(true);
    }



    public function index()
    {

        $itemsCategory = ItemCategory::where('parent_id', null)->get();
        $items = InventoryItems::select('item_id')->groupBy('item_id')->with('item')->get();
        $suppliers = Supplier::all();

        $data = [
            'items' => $items,
            'itemsCategory' => $itemsCategory,
            'suppliers' => $suppliers,
        ];
        return view('backend.pages.item-datails.index', $data);
    }




    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'item_category_id' => 'required|exists:item_categories,id',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'subcategory_id' => 'nullable|exists:item_categories,id',
            'model' => 'nullable|string',
        ]);
        try {
            InventoryItems::create([
                'name' => $request->name,
                'item_category_id' => $request->item_category_id,
                'unit' => $request->unit,
                'description' => $request->description,
                'subcategory_id' => $request->subcategory_id,
                'model' => $request->model
            ]);

            return response()->json(['success' => true, 'message' => 'Item added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to add item. Please try again.']);
        }
    }




    public function edit($id)
    {
        $item = InventoryItems::findOrFail($id);
        $itemsCategory = ItemCategory::where('parent_id', null)->get();
        $sub_categories = ItemCategory::where('parent_id', '!=', null)->get();
        $data = [
            'item' => $item,
            'itemsCategory' => $itemsCategory,
            'sub_categories' => $sub_categories,
        ];
        return view('backend.pages.item-datails.edit', $data);
    }
    public function show($id)
    {
        // $id is the InventoryItems ID (inventory_item id)
        $inventory_item = InventoryItems::findOrFail($id);

        // Now safely access related models using the single inventory_item
        $item = $inventory_item->item;
        $inventory = $inventory_item->inventory;
        $itemsCategory = $inventory_item->category;


        if (!$item) {
            $item = Item::findOrFail($inventory_item->item_id);
        }
        if (!$inventory) {
            $inventory = Inventory::findOrFail($inventory_item->inventory_id);
        }
        if (!$itemsCategory) {
            $itemsCategory = ItemCategory::findOrFail($inventory_item->item_category_id);
        }

        $supplier = Supplier::find($inventory->supplier_id);

        $subcategory = ItemCategory::findOrFail($item?->subcategory_id);
        $logs = activityLog::whereRaw("FIND_IN_SET(?, item_ids)", [$id])
            ->orderBy('action_time', 'asc')
            ->get();


        // Optimize: Preload actionBy user and avoid N+1
        $logs->load('actionBy');
        // Preload all suppliers mentioned in logs
        $supplierIds = $logs->pluck('supplier_id')->filter()->unique()->values();
        $suppliers = Supplier::whereIn('id', $supplierIds)->pluck('name', 'id');



        $data = [
            'id' => $id,
            'item' => $item,
            'inventory_item' => $inventory_item,
            'inventory' => $inventory,
            'itemsCategory' => $itemsCategory,
            'supplier' => $supplier,
            'logs' => $logs,
            'suppliers' => $suppliers,
            'subcategory' => $subcategory

        ];

        return view('backend.pages.item-datails.history', $data);
    }



    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'unit' => 'nullable|string',
            'description' => 'nullable|string',
            'subcategory_id' => 'nullable|exists:item_categories,id',
        ]);
        $item = InventoryItems::find($id);
        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found!',
            ], 404);
        }
        $item->name = $request->name;
        $item->item_category_id = $request->item_category_id;
        $item->unit = $request->unit;
        $item->model = $request->model;
        $item->description = $request->description;
        $item->subcategory_id = $request->subcategory_id;
        $item->save();
        return response()->json([
            'status' => 1,
            'type' => 'success',
            'message' => 'Item updated successfully!',
        ]);
    }



    public function delete(Request $request)
    {
        $item = InventoryItems::find($request->id);
        if (!$item) {
            return response()->json([
                'status' => 0,
                'type' => 'error',
                'message' => 'Item not found!',
            ], 404);
        }
        $item->delete();
        return response()->json([
            'status' => 1,
            'type' => 'success',
            'id' => $request->id,
            'message' => 'Item deleted successfully!',
        ]);
    }



    public function getSubcategories(Request $request)
    {
        $subcategories = ItemCategory::where('parent_id', $request->category_id)->get();
        return response()->json([
            'subcategories' => $subcategories
        ]);
    }


    public function getItemsByCategory($categoryId)
    {
        $items = InventoryItems::where('item_category_id', $categoryId)->get(['id', 'name']);
        return response()->json(['items' => $items]);
    }
}
