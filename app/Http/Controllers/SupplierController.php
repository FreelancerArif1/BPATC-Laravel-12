<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('backend.pages.suppliers.index', compact('suppliers'));
    }
    public function supplierList(Request $request)
    {
        $query = Supplier::query()
            ->orderBy('id', 'desc');



        if (!empty($request->input_search)) {
            $search = $request->input_search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return DataTables::of($query)
            ->addIndexColumn()

            // Display logo as image with fallback
            ->editColumn('logo', function ($row) {
                $defaultImage = asset('assets/img/no-img.jpg');

                if ($row->logo && File::exists(public_path($row->logo))) {
                    $imageUrl = asset($row->logo);
                } else {
                    $imageUrl = $defaultImage;
                }
                return '<img 
                    src="' . $imageUrl . '" 
                    class="table_image rounded" 
                    alt="Logo of ' . e($row->name) . '"
                >';
            })
            // Action buttons
            ->addColumn('action', function ($row) {
                $buttons = '';

                if (Helper::hasRight('company.edit')) {
                    $buttons .= '
                    <button 
                        title="Edit ' . e($row->name) . '" 
                        data-url="/admin/vendor-organization/suppliers/' . $row->id . '/edit" 
                        class="btn btn-sm btn-primary edit-btn edit_modal_show">
                        <i class="ph ph-note-pencil"></i>
                    </button> ';
                }

                if (Helper::hasRight('company.delete')) {
                    $buttons .= '
                    <a 
                        title="Delete ' . e($row->name) . '" 
                        data-url="/admin/vendor-organization/suppliers/' . $row->id . '" 
                        class="btn btn-sm btn-danger delete-btn deleteBtn">
                        <i class="ph ph-trash"></i>
                    </a>';
                }

                return $buttons;
            })

            ->rawColumns(['action', 'logo'])
            ->make(true);
    }
    public function create()
    {
        return view('backend.pages.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:suppliers,name',
            'contact_person' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191|unique:suppliers,email',
            'phone' => 'nullable|string|max:191',
            'website_url' => 'nullable|url',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);
        $data = $request->all();
        if ($request->hasFile('logo')) {

            $logo = $request->file('logo');
            $logoName = time() . '_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/suppliers'), $logoName);

            $data['logo'] = 'uploads/suppliers/' . $logoName;
        }

        Supplier::create($data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        return view('backend.pages.suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('backend.pages.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('suppliers', 'name')->ignore($supplier->id),
            ],
            'contact_person' => 'nullable|string|max:191',
            'email' => [
                'nullable',
                'email',
                'max:191',
                Rule::unique('suppliers', 'email')->ignore($supplier->id),
            ],
            'phone' => 'nullable|string|max:191',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Max 2MB
        ]);

        $data = $request->only([
            'name',
            'contact_person',
            'email',
            'phone',
            'address',
            'description',
        ]);

        // Handle logo upload (without Storage facade)
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($supplier->logo && file_exists(public_path($supplier->logo))) {
                @unlink(public_path($supplier->logo));
            }

            $logo = $request->file('logo');
            $logoName = time() . '_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/suppliers'), $logoName);

            $data['logo'] = 'uploads/suppliers/' . $logoName;
        }

        // Update supplier (only changed fields)
        $supplier->fill($data)->save();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Supplier updated successfully.',
        ], 200);
    }

    public function destroy(string $id)
    {
        $item = Supplier::find($id);
        if (!$item) {
            return response()->json([
                'status' => 0,
                'type' => 'error',
                'message' => 'Supplier not found! ',
            ], 404);
        }
        $item->delete();
        return response()->json([
            'status' => 1,
            'type' => 'success',
            'id' => $id,
            'message' => 'Supplier deleted successfully!',
        ], 200);
    }
}
