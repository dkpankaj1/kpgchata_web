<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestoreEventRequest;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('event_access'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.events.index', ['events' => Event::withTrashed()->latest()->paginate(10)]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('event_create'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.events.create');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreEventRequest $request)
    {
        try {
            // prepare DAta

            $data = [
                'title'         => $request->title,
                "slug"          => $request->slug,
                'summary'       => $request->summary,
                'event_place'   => $request->event_place,
                'event_date'    => $request->event_date,
                'body'          =>  $request->body,
                'user_id'       => Auth::user()->id,
            ];

            if (isset($request->publish))
                $data['publish'] = time();


            if ($event = Event::create($data)) {
                if ($request->has('banner')) {
                    $event->addMediaFromRequest('banner')->toMediaCollection('banner');
                }
                return  redirect()->route('admin.event.index')->with('success', 'Data Create Success.');
            }

            return redirect()->route('admin.event.index')->with('error', "Something went wrong!!");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event)
    {
        abort_if(Gate::denies('event_access'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.events.show', ['event' => $event]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        abort_if(Gate::denies('event_edit'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.events.edit', ['event' => $event]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Event $event)
    {
        try {
            // prepare Data
            $data = [
                'title'         => $request->title ?? $event->title,
                "slug"          => $request->slug ?? $event->slug,
                'summary'       => $request->summary ?? $event->summary,
                'event_place'   => $request->event_place ?? $event->title,
                'event_date'    => $request->event_date ?? $event->event_date,
                'body'          =>  $request->body ?? $event->body,
                'publish'       => !isset($request->publish) ? NULL : ($event->publish ?? time()),
                'user_id'       => Auth::user()->id,
            ];

            if ($request->has('banner')) {
                if (!is_null($event->getFirstMedia('banner')))
                    $event->clearMediaCollection('banner');
                $event->addMediaFromRequest('banner')->toMediaCollection('banner');
            }

            if ($event->update($data))
                return  redirect()->route('admin.event.index')->with('success', 'Data Create Success.');

            return redirect()->route('admin.event.index')->with('error', "Something went wrong!!");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
        abort_if(Gate::denies('event_delete'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            if ($event->delete())
                return  redirect()->route('admin.event.index')->with('success', 'Data Delete Success.');
            return redirect()->route('admin.event.index')->with('error', "Something went wrong!!");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function restore(RestoreEventRequest $request)
    {
        try {
            $event = Event::withTrashed()->find($request->delete_id);
            if ($event->restore())
                return back()->with('success', 'Data Restore Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    public function destroy_media(Event $event)
    {
        abort_if(Gate::denies('event_edit'), Response::HTTP_FORBIDDEN, '403 forbidden');

        try {
            if (!is_null($event->getFirstMedia('banner'))) {
                $event->clearMediaCollection('banner');
                return  redirect()->back()->with('success', 'Data Delete Success.');
            }

            return  redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }
}
