<?php

namespace App\Http\Controllers\Backend;

use App\Models\ItemCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\ItemCategoryRepository;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;

class ItemCategoryController extends Controller
{
    public function getList(Request $request)
    {
        $query = ItemCategory::with('parent')
            ->orderBy('id', 'desc');





        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        if ($request->parent_id) {
            $query->where('parent_id', $request->parent_id);
        }




        return DataTables::of($query)
            ->addIndexColumn() // Adds the index column
            ->addColumn('parent_category_name', function ($row) {
                // Check if the row has a parent and return the parent category name or 'N/A'
                return $row->parent ? $row->parent->name : 'N/A';
            })

            ->addColumn('action', function ($row) {
                $buttons = '';
                if (Helper::hasRight('Item-categories.edit')) {
                    $buttons .= '<button class="btn btn-sm btn-primary edit-btn" data-id="' . $row->id . '">
                        <i class="ph ph-note-pencil"></i>
                     </button> ';
                }
                if (Helper::hasRight('Item-categories.delete')) {
                    $buttons .= '<button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">
                        <i class="ph ph-trash"></i>
                     </button>';
                }
                return $buttons;
            })

            ->rawColumns(['action']) // Render HTML for the action buttons
            ->make(true);
    }

    public function index()
    {
        $items = ItemCategory::all();
        $parentCategories = ItemCategory::whereNull('parent_id')->get();
        $data = [
            'items' => $items,
            'parentCategories' => $parentCategories
        ];
        return view('backend.pages.itmes-category.index', $data);
    }
    public function store(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'category_type' => 'required|string',
            'parent_id' => 'nullable|exists:item_categories,id', // Make sure parent exists
        ]);

        $itemCategory = new ItemCategory();
        $itemCategory->name = $request->name;

        // Check if category is a child or parent
        if ($request->category_type === 'child') {
            $itemCategory->parent_id = $request->parent_id; // Set parent category for subcategory
        }

        $itemCategory->save();

        return response()->json([
            'success' => true,
            'message' => 'Item category added successfully!',
            'data' => $itemCategory
        ]);
    }


    public function edit(Request $request)
    {
        $item = ItemCategory::find($request->id);
        if ($item) {
            // Get all parent categories (categories without a parent)
            $parentCategories = ItemCategory::whereNull('parent_id')->get();
            return response()->json([
                'item' => $item,
                'parentCategories' => $parentCategories
            ]);
        } else {
            return response()->json(['error' => 'Item not found'], 404); // Item not found
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $item = ItemCategory::find($request->id);
        if ($item) {
            $item->name = $request->name; // Update the name
            $item->parent_id = $request->parent_id; // Update the parent category ID (null if no parent)
            $item->save(); // Save changes

            return response()->json(['success' => true, 'message' => 'Item category updated successfully!']);
        } else {
            return response()->json(['success' => false, 'message' => 'Item not found!'], 404); // Item not found
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:item_categories,id', // Validate the ID
        ]);

        $item = ItemCategory::find($request->id); // Replace with your model
        if ($item) {
            $item->delete(); // Delete the record

            return response()->json(['success' => true, 'message' => 'Item category deleted successfully!']);
        } else {
            return response()->json(['success' => false, 'message' => 'Item not found!'], 404);
        }
    }
}
