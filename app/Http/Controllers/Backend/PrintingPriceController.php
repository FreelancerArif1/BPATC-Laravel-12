<?php

namespace App\Http\Controllers\Backend;

use App\Models\PrintingPrice;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\DataTables;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class PrintingPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.pages.printing.index');
    }
    public function list(Request $request)
    {
        $data = PrintingPrice::query();

        return Datatables::of($data)

            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('printing.edit')) {
                    $btn = $btn . '<a title="Edit this item." data-url="/admin/printing/' . $row->id . '/edit" class="edit_modal_show btn btn-sm btn-primary edit-btn"><i class="ph ph-note-pencil"></i></a>';
                }

                // if (Helper::hasRight('printing.delete')) {
                //     $btn = $btn . '<a title="Delete this item." class="ml-2 deleteBtn btn btn-sm btn-danger ms-1" data-url="/admin/printing/' . $row->id . '"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                // }
                return $btn;
            })
            ->rawColumns(['action'])->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $this->Validation($request);
        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        $data = $request->all();
        $printing = PrintingPrice::create($data);
        return response()->json([
            'type' => 'success',
            'return' => $printing,
            'status' => 1,
            'message' => 'printing added Successfully !',
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // return view('backend.printing.edit');
        echo 'ddd';
        exit;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $printing = PrintingPrice::find($id);
        return view('backend.pages.printing.edit', ['printing' => $printing]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Find the printing
        $printing = PrintingPrice::findOrFail($id);

        // Prepare data
        $data = $request->except(['page_size_a5_price']);
        $data['page_size_a5_price'] = 1;
        $printing->update($data);
        return response()->json([
            'type' => 'success',
            'return' => $printing,
            'status' => 1,
            'message' => 'printing updated successfully!',
        ], 200);
    }


    public function destroy(string $id)
    {
        $printing = PrintingPrice::findOrFail($id);
        if ($printing) {
            $printing->delete();
            return response()->json([
                'type' => 'success',
                'status' => 1,
                'message' => 'printing deleted successfully!',
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'printing not found',
            ], 200);
        }
    }
    protected function Validation($request)
    {
        return Validator::make($request->except(['_token', '_method']), [
            // 'page_size_a5_price'     => 'required|numeric|min:0',
            'page_size_a4_price'     => 'required|numeric|min:0',
            'page_size_a3_price'     => 'required|numeric|min:0',
            'page_size_letter_price' => 'required|numeric|min:0',

            'black_and_white_price'  => 'required|numeric|min:0',
            'colored_price'          => 'required|numeric|min:0',

            'single_side_price'      => 'required|numeric|min:0',
            'double_side_price'      => 'required|numeric|min:0',

            'anchestor_id'           => 'nullable|string|max:32',
        ]);
        return $validator;
    }
}
