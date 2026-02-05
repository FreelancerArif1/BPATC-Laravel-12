<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Preference;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Helpers\Helper;

class PreferenceController extends Controller
{
    public function index(){
        $data = Preference::orderBy('created_at', 'desc')->get();
        return view('backend.pages.preferences.index', compact('data'));
    }

    public function getList(Request $request)
    {
        $data = Preference::query();

        return DataTables::of($data)
            ->editColumn('title', function ($row) {
                return $row->title ?? 'N/A';
            })
            ->editColumn('description', function ($row) {
                return $row->description ?? 'N/A';
            })
            ->editColumn('image', function ($row) {
                $preferenceImage = '<img height="40" src="' . asset("uploads/preference-images/$row->image") . '" alt="Preference Image">';
                return $preferenceImage;
            })
            ->editColumn('slug', function ($row) {
                return $row->slug ?? 'N/A';
            })
            ->editColumn('short_description', function ($row) {
                return $row->short_description ?? 'N/A';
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


    public function create(){
        return view('backend.pages.preferences.create');
    }

    public function store(Request $request)
    {
        $filename = null;
        $data = new Preference();
        $data->title= $request->title;
        $data->short_description= $request->short_description;
        $data->description= $request->description;
        $data->slug= "testimonial";
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . uniqid() . $image->getClientOriginalName();
            $image->move(public_path('uploads/preference-images'), $filename);
            $data->image = $filename;
        }
        $data->save();

        $response = [
            'status' => 1,
            'msg' => 'Preference created successfully.',
        ];
        return response()->json($response, 200);

    }

    public function edit(Request $request)
    {
        $data = Preference::find($request->id);
        return view('backend.pages.preferences.edit', compact('data'));
    }

    public function update(Request $request){
        
        $data = Preference::find($request->id);
        $data->title= $request->title;
        $data->short_description= $request->short_description;
        $data->description= $request->description;
        $data->slug= "testimonial";
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . uniqid() . $image->getClientOriginalName();
            $image->move(public_path('uploads/preference-images'), $filename);
            $data->image = $filename;
        }

        $data->save();
        $response = [
            'status' => 1,
            'msg' => 'Preference updated successfully.',
        ];
        return response()->json($response, 200);
    }
    public function destroy(Request $request)
    {
        // $preference = Preference::findOrFail($request->id);
        // if ($preference->image && file_exists(public_path($preference->image))) {
        //     unlink(public_path($preference->image));
        // }
        // $preference->delete();
        // return back()->with('success', 'Preference deleted successfully.');
        try {
            $preference = Preference::findOrFail($request->id);
            if (!$preference) {
                $response = [
                    'status' => 0,
                    'msg' => 'No preference found.',
                ];
                return response()->json($response, 500);
            }
            if ($preference->image && file_exists(public_path($preference->image))) {
                unlink(public_path($preference->image));
            }
            $preference->delete();
            $response = [
                'status' => 1,
                'msg' => 'Preference deleted successfully.',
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
