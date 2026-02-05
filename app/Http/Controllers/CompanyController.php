<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;
use Illuminate\Support\Facades\File;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::latest()->get();
        return view('backend.pages.companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:companies,name',
            'description' => 'nullable|string',
            'website_url' => 'nullable|url',
            'email' => 'email',
            'phone' => 'regex:/^(?:\+?88)?01[3-9]\d{8}$/',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $data = $request->all();

        if ($request->hasFile('logo')) {
            // Save logo in public/uploads/companies
            $logo = $request->file('logo');
            $logoName = time() . '_' . $logo->getClientOriginalName(); // unique name
            $logo->move(public_path('uploads/companies'), $logoName);
            $data['logo'] = 'uploads/companies/' . $logoName;
        }


        Company::create($data);

        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully.');
    }


    public function compnaList(Request $request)
    {
        $query = Company::orderBy('id', 'desc');
        if (!empty($request->name)) {
            $search = $request->name;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return DataTables::of($query)
            ->addIndexColumn() // Adds the index column
            ->addColumn('parent_category_name', function ($row) {
                // Check if the row has a parent and return the parent category name or 'N/A'
                return $row->parent ? $row->parent->name : 'N/A';
            })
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
            ->addColumn('action', function ($row) {
                $buttons = '';
                if (Helper::hasRight('company.edit')) {
                    $buttons .= '<button title="Edit ' . $row->name . '" data-url="/admin/vendor-organization/companies/' . $row->id . '/edit" class="btn btn-sm btn-primary edit-btn edit_modal_show" data-id="' . $row->id . '">
                        <i class="ph ph-note-pencil"></i>
                     </button> ';
                }
                if (Helper::hasRight('company.delete')) {
                    $buttons .= '<a title="Delete ' . $row->name . '" data-url="/admin/vendor-organization/companies/' . $row->id . '" class="btn btn-sm btn-danger delete-btn deleteBtn" data-id="' . $row->id . '">
                        <i class="ph ph-trash"></i>
                     </a>';
                }
                return $buttons;
            })
            ->rawColumns(['action', 'logo']) // Render HTML for the action buttons
            ->make(true);
    }


    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        return view('backend.pages.companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        return view('backend.pages.companies.edit', compact('company'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'website_url' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $existingCompany = Company::where(function ($q) use ($request) {
            $q->where('name', $request->name)
                ->orWhere('email', $request->email);
        })
            ->where('id', '!=', $company->id)
            ->first();
        $companyToUpdate = $existingCompany ?: $company;
        $data = $request->only([
            'name',
            'phone',
            'email',
            'website_url',
            'address',
            'description',
        ]);
        if ($request->hasFile('logo')) {
            if ($companyToUpdate->logo && file_exists(public_path($companyToUpdate->logo))) {
                @unlink(public_path($companyToUpdate->logo));
            }

            $logo = $request->file('logo');
            $logoName = time() . '_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/companies'), $logoName);

            $data['logo'] = 'uploads/companies/' . $logoName;
        }
        $companyToUpdate->update($data);
        return response()->json([
            'status' => 1,
            'type' => 'success',
            'id' => $companyToUpdate->id,
            'message' => 'Company updated successfully!',
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Company::find($id);
        if (!$item) {
            return response()->json([
                'status' => 0,
                'type' => 'error',
                'message' => 'Company not found! ',
            ], 404);
        }
        $item->delete();
        return response()->json([
            'status' => 1,
            'type' => 'success',
            'id' => $id,
            'message' => 'Company deleted successfully!',
        ], 200);
    }
}
