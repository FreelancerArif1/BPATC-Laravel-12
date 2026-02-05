<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\Helper;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('company')->latest()->get();
        $companies = Company::pluck('name', 'id');
        return view('backend.pages.departments.index', compact('departments', 'companies'));
    }

    public function departmentList(Request $request)
    {
        $query = Department::query()
            ->with('company') // optional: if department belongsTo company
            ->latest('id');

        // 🔍 Search filter
        if (!empty($request->input_search)) {
            $query->where('name', 'like', '%' . $request->input_search . '%');
        }

        return DataTables::of($query)
            ->addIndexColumn()

            // Company column (safe)
            ->addColumn('company_id', function ($row) {
                return optional($row->company)->name ?? '-';
            })

            // Action buttons
            ->addColumn('action', function ($row) {
                $buttons = '';

                if (Helper::hasRight('company.edit')) {
                    $buttons .= '
                    <button 
                        title="Edit ' . e($row->name) . '" 
                        data-url="/admin/vendor-organization/departments/' . $row->id . '/edit" 
                        class="btn btn-sm btn-primary edit-btn edit_modal_show">
                        <i class="ph ph-note-pencil"></i>
                    </button> ';
                }

                if (Helper::hasRight('company.delete')) {
                    $buttons .= '
                    <a 
                        title="Delete ' . e($row->name) . '" 
                        data-url="/admin/vendor-organization/departments/' . $row->id . '" 
                        class="btn btn-sm btn-danger delete-btn deleteBtn">
                        <i class="ph ph-trash"></i>
                    </a>';
                }

                return $buttons;
            })

            ->rawColumns(['action'])
            ->make(true);
    }


    public function create()
    {
        $companies = Company::pluck('name', 'id');
        return view('backend.pages.departments.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:departments,name',
            'company_id' => 'required|exists:companies,id',
            'description' => 'nullable|string'
        ]);

        $data = $request->all();

        Department::create($data);

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $companies = Company::pluck('name', 'id');
        return view('backend.pages.departments.show', compact('department', 'companies'));
    }

    public function edit(Department $department)
    {
        $companies = Company::get();
        // return $department;
        // exit;

        return view('backend.pages.departments.edit', compact('department', 'companies'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::find($id);

        $request->validate([
            'name' => 'required|string|max:191|unique:departments,name,' . $department->id,

            'description' => 'nullable|string'
        ]);

        $data = $request->all();

        $department->update($data);

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Department updated successfully.',
        ], 200);
    }



    public function destroy(string $id)
    {
        $item = Department::find($id);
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
            'message' => 'Department deleted successfully!',
        ], 200);
    }
    public function getByCompany(Request $request)
    {
        $departments = Department::where('company_id', $request->company_id)->get(['id', 'name']);
        return response()->json($departments);
    }
}
