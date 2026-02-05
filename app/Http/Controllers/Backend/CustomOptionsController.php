<?php

namespace App\Http\Controllers\Backend;

use App\Models\CustomOption;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Helpers\Helper;
use Illuminate\Support\Facades\DB;

class CustomOptionsController extends Controller
{
    public function index()
    {
        $data = CustomOption::orderBy('created_at', 'desc')->get();

        // retrieve all CustomOption records
        $custom_options_data = CustomOption::all();

  
        $with_ancestor = collect();
        $without_ancestor = collect();

        // check for records with matching ancestor_id
        if ($custom_options_data->isNotEmpty()) {
            $existed_ancestor_id = $custom_options_data->first()->ancestor_id;

            foreach ($custom_options_data as $custom_data) {
                if ($custom_data->ancestor_id == $existed_ancestor_id) {
                    $with_ancestor->push($custom_data);
                } else {
                    $without_ancestor->push($custom_data);
                }
            }
        }

        // get distinct values
        $with_ancestor = CustomOption::all();
        // $with_ancestor = $with_ancestor->unique('value');
        $without_ancestor = $without_ancestor->unique('value');

        return view('backend.pages.custom-options.index', [
            'data' => $data,
            'custom_options_data' => $custom_options_data,
            'with_ancestor' => $with_ancestor,
            'without_ancestor' => $without_ancestor,
        ]);

    }

    public function getList(Request $request)
    {
        // $data = CustomOption::query();
        $data = CustomOption::select(['id', 'value', 'name', 'alternate_name', 'year'])->get();

        return DataTables::of($data)
            ->editColumn('value', function ($row) {
                return $row->value ?? 'N/A';
            })
            ->editColumn('name', function ($row) {
                return $row->name ?? 'N/A';
            })
            ->editColumn('alternate_name', function ($row) {
                return $row->alternate_name ?? 'N/A';
            })
            ->editColumn('year', function ($row) {
                return $row->year ?? 'N/A';
            })
            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('user.edit')) {
                    $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('user.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-sm text-gray-900" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['prev_step','current_step','next_step','action'])->make(true);
    }


    function generateRandomString($length = 10) 
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function edit(Request $request)
    {
        // $data = CustomOption::where('id', $id)
        // ->where('ancestor_id', '!=', NULL)
        // ->firstOrFail();

        $data = CustomOption::where('id', $request->id)->firstOrFail();
        return view('backend.pages.custom-options.edit', compact('data'));
    }
    public function create()
    {
      
        return view('backend.pages.custom-options.create');
    }


    public function fetchValue(Request $request) 
    {
        $ancestorId = $request->get('ancestor_id');
        $customOption = CustomOption::find($ancestorId);
    
        if ($customOption) {
            return response()->json(['value' => $customOption->value]);
        } else {
            return response()->json(['value' => ''], 404);
        }
    }
    
    public function store(Request $request) 
    {
   
        $validator = Validator::make($request->all(), [
            'name' => ['nullable', 'string'],
            'alternate_name' => ['nullable', 'string'],
            'ancestor_id' => ['nullable', 'string'],  
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
    
        try {
            // Start a transaction
            DB::beginTransaction();
    
            // Create the main custom option
            $data = new CustomOption();
            $data->value = $request->value;
            $data->name = $request->name ?? null;
            $data->alternate_name = $request->alternate_name ?? $request->name;
            $data->year = $request->year;
            $data->ancestor_id = $request->ancestor_id ?? null;
            $data->save();
    
            // Create child options
            if ($request->has('child_options')) {
                foreach ($request->child_options as $childOptionName) {
                    if(!empty($childOptionName)){
                        $child = new CustomOption();
                        $child->value = $data->name; // Assuming 'value' should be the parent's name
                        $child->name = $childOptionName;
                        $child->alternate_name = $childOptionName;
                        $child->ancestor_id = $data->id;
                        $child->save();
                    }
                }
            }
    
            // Commit the transaction
            DB::commit();
    
            return response()->json([
                'status' => 1,
                'msg' => 'Custom Options created successfully.',
            ], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction if there's an error
            DB::rollBack();
    
            return response()->json([
                'type' => 'error',
                'msg' => 'An error occurred while creating custom options.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic' => ['nullable', 'string'],
            'alternate_name' => ['nullable', 'string'],
            'value' => ['nullable', 'string'],
            'name' => ['nullable', 'string'], 
            'year' => ['nullable', 'integer'], 
            'ancestor_id' => ['nullable', 'integer'], 
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = CustomOption::findOrFail($request->id);

        $data->value = $request->value ?? $data->value;
        $data->name = $request->name ?? null;
        $data->alternate_name = $request->alternate_name ?? $request->name;
        $data->year = $request->year;
        $data->ancestor_id = $request->ancestor_id ?? null;
        $data->save();
        
        $response = [
            'status' => 1,
            'msg' => 'Custom Options updated successfully.',
        ];
        return response()->json($response, 200);
    }

    public function destroy(Request $request)
    {
    
        try {
            $custom_option = CustomOption::findOrFail($request->id);
            if (!$custom_option) {
                $response = [
                    'status' => 0,
                    'msg' => 'No custom option found.',
                ];
                return response()->json($response, 500);
            }
            if ($custom_option->image && file_exists(public_path($custom_option->image))) {
                unlink(public_path($custom_option->image));
            }
            $custom_option->delete();
            $response = [
                'status' => 1,
                'msg' => 'Custom Option deleted successfully.',
            ];
            return response()->json($response, 200);
        } catch (\Exception $e) {
            $response = [
                'status' => 0,
                'msg' => $e->getMessage(),
            ];
            return response()->json($response, 500);
        }
    }
}
