<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Job;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::all();
        return view('backend.pages.event.index', compact('jobs'));
    }

    public function getList(Request $request)
    {
        $data = Event::query();

        return DataTables::of($data)
            ->editColumn('tender_title', function ($row) {
                $jobName = Job::where('id', $row->job_id)->value('title');
                return $jobName ?? 'N/A';
            })
            ->editColumn('event_title', function ($row) {
                return $row->title ?? 'N/A';
            })
            ->editColumn('banner', function ($row) {
                $bannerImage = '<img height="40" src="' . asset("uploads/eventBanner/$row->banner") . '" alt="Event Banner">';
                return $bannerImage;
            })
            ->editColumn('start_date', function ($row) {
                return $row->start_date ?? 'N/A';
            })
            ->editColumn('end_date', function ($row) {
                return $row->end_date ?? 'N/A';
            })
            ->editColumn('location', function ($row) {
                return $row->location ?? 'N/A';
            })
            ->editColumn('status', function ($row) {
                switch ($row->status) {
                    case 0:
                        return 'Pending';
                        break;
                    case 1:
                        return 'Active';
                        break;
                    default:
                        return 'N/A';
                }
            })

            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('user.edit')) {
                    $btn .= '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm text-gray-900"><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('user.delete')) {
                    $btn .= '<a class="delete_btn btn btn-sm text-gray-900" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['banner', 'action']) // Include 'banner' and 'action' columns as raw HTML
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string',
                'job_id' => 'required',
                'description' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'location' => 'required|string',
                'status' => 'required|string',
            ]);

            $validatedData['created_by'] = auth()->user()->id;

            if ($request->hasFile('banner')) {

                $image = $request->file('banner');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/eventBanner'), $filename);
                $event['banner'] = $filename;
            }
            $validatedData['banner'] = $filename;
            $event = Event::create($validatedData);

            return response()->json([
                'status' => 'Success',
                'message' => 'Event created successfully',
                'data' => $event,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Validation failed',
                'message' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Failed to create event',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $event = Event::find($id);
        $jobs = Job::all();
        $html = View::make('backend.pages.event.edit', compact('jobs', 'event'))->render();
        return response()->json(['data' => $html]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);

            $validatedData = $request->validate([
                'title' => 'required|string',
                'job_id' => 'required',
                'description' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'location' => 'required|string',
                'status' => 'required|string',
            ]);

            $validatedData['updated_by'] = auth()->user()->id;

            if ($request->hasFile('banner')) {
                if ($event->banner != Null && file_exists(public_path($event->banner))) {
                    unlink(public_path($event->banner));
                }
                $image = $request->file('banner');
                $filename = time() . uniqid() . $image->getClientOriginalName();
                $image->move(public_path('uploads/eventBanner'), $filename);
                $validatedData['banner'] = $filename;
            }

            $event->update($validatedData);

            return response()->json([
                'status' => 'Success',
                'message' => 'Event updated successfully',
                'data' => $event,
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Event not found',
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Validation failed',
                'message' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Failed to update event',
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $event = Event::find($id);
        $event->delete();

        return response()->json([
            'status' => 'Success',
            'message' => 'Event deleted successfully',
        ], 200);
    }
}
