<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;


class ItemController extends Controller
{

    public function getList(Request $request)
    {
        $query = Item::with('itemcategory:id,name', 'subcategory:id,name')->orderBy('id', 'desc');
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                    ->orWhere('unit', 'like', '%' . $request->name . '%');
                $categoryIds = ItemCategory::where('name', 'like', '%' . $request->name . '%')
                    ->pluck('id')
                    ->toArray();
                if (!empty($categoryIds)) {
                    $q->orWhereIn('item_category_id', $categoryIds)
                        ->orWhereIn('subcategory_id', $categoryIds);
                }
            });
        }

        if ($request->item_category_id) {
            $query->where('item_category_id', $request->item_category_id);
        }
        if ($request->subcategory_id) {
            $query->where('subcategory_id', $request->subcategory_id);
        }
        if ($request->unit) {
            $query->where('unit', 'like', '%' . $request->unit . '%');
        }


        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('image', function ($row) {
                $defaultImage = asset('assets/img/no-img.jpg');

                if ($row->image && File::exists(public_path($row->image))) {
                    $imageUrl = asset($row->image);
                } else {
                    $imageUrl = $defaultImage;
                }
                return '<img 
                    src="' . $imageUrl . '" 
                    class="table_image rounded" 
                    alt="Logo of ' . e($row->name) . '"
                >';
            })

            ->addColumn('category_name', function ($item) {
                return $item->itemcategory ? $item->itemcategory->name : 'N/A';
            })
            ->addColumn('subcategory_name', function ($item) {
                return $item->subcategory ? $item->subcategory->name : 'N/A';
            })
            ->addColumn('created_at', function ($item) {
                return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
            })
            ->addColumn('action', function ($item) {
                $btn = '';
                if (Helper::hasRight('Item.edit')) {
                    $btn = $btn . '<a title="Edit ' . $item->name . '" data-url="/admin/items/edit/' . $item->id . '" class="edit_modal_show btn btn-sm btn-primary edit-btn"><i class="ph ph-note-pencil"></i></a>';
                }
                if (Helper::hasRight('Item.delete')) {
                    $btn = $btn . '<a  title="Delete ' . $item->name . '" class="ms-2 deleteBtn btn btn-sm btn-danger delete-btn" data-url="/admin/items/delete/' . $item->id . '"><i class="ph ph-trash"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action', 'image'])
            ->make(true);
    }



    public function index()
    {
        $items = Item::orderBy('id', 'desc')->get();
        $itemsCategory = ItemCategory::where('parent_id', null)->get();
        $sub_categories = ItemCategory::where('parent_id', '!=', null)->get();
        $data = [
            'items' => $items,
            'itemsCategory' => $itemsCategory,
            'sub_categories' => $sub_categories,
        ];
        return view('backend.pages.itmes.index', $data);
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $this->fileUpload($request, 'image', 'uploads/product/');
        } else {
            $image = null;
        }


        try {
            Item::create([
                'name' => $request->name,
                'image' => $image,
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
        $item = Item::findOrFail($id);
        $itemsCategory = ItemCategory::where('parent_id', null)->get();
        $sub_categories = ItemCategory::where('parent_id', '!=', null)->get();
        $data = [
            'item' => $item,
            'itemsCategory' => $itemsCategory,
            'sub_categories' => $sub_categories,
        ];
        return view('backend.pages.itmes.edit', $data);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'unit' => 'nullable|string',
            'description' => 'nullable|string',
            'subcategory_id' => 'nullable|exists:item_categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);
        $item = Item::find($id);
        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found!',
            ], 404);
        }


        if ($request->hasFile('image')) {
            if ($item->image && File::exists(public_path($item->image))) {
                File::delete(public_path($item->image));
            }
            $item->image = $this->fileUpload($request, 'image', 'uploads/product/');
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
        $item = Item::find($request->id);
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
        $items = Item::where('item_category_id', $categoryId)->get(['id', 'name']);
        return response()->json(['items' => $items]);
    }

    protected function fileUpload($request, $file_name, $folder)
    {
        if (!$request->hasFile($file_name)) {
            return null;
        }
        $file = $request->file($file_name);
        $extension = strtolower($file->getClientOriginalExtension());
        // UNIQUE filename (super safe)
        $filename = uniqid() . '_' . time() . '.' . $extension;
        // Make folder if not exists
        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }
        $full_path = public_path($folder . $filename);
        // Check if image
        $image_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        // Check if video
        $video_extensions = ['mp4', 'mov', 'avi', 'webm', 'mkv'];
        if (in_array($extension, $image_extensions)) {
            Image::read($file)
                // ->resize(800, 800)
                ->save($full_path);
        } elseif (in_array($extension, $video_extensions)) {
            $file->move(public_path($folder), $filename);
        } else {
            return null;
        }
        return $folder . $filename;
    }
}
