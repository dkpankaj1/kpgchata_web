<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.events.index', ['events' => Event::latest()->paginate(10)]);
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
        $imageHandler = new ImageHandler('events');

        $data = [
            'title'         => $request->title,
            'slug'          => $request->slug,
            'summary'       => $request->summary,
            'event_place'   => $request->event_place,
            'event_date'    => $request->event_date,
            'body'          => $request->body,
            'is_publish'    => isset($request->publish),
        ];

        // handle banner upload
        if ($request->hasFile('banner')) {
            $imagePath = $imageHandler->upload($request->file('banner'), 1200, 800, true);
            if ($imagePath) {
                $data['image'] = $imagePath;
            }
        }

        try {
            if ($event = Event::create($data)) {
                return redirect()->route('admin.event.index')->with('success', 'Data Create Success.');
            }

            // cleanup uploaded image if creation fails
            if (isset($data['image'])) {
                $imageHandler->delete($data['image']);
            }
            return redirect()->route('admin.event.index')->with('error', "Something went wrong!!");
        } catch (\Exception $e) {
            if (isset($data['image'])) {
                $imageHandler->delete($data['image']);
            }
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
        $imageHandler = new ImageHandler('events');

        $data = [
            'title'         => $request->title ?? $event->title,
            'slug'          => $request->slug ?? $event->slug,
            'summary'       => $request->summary ?? $event->summary,
            'event_place'   => $request->event_place ?? $event->event_place,
            'event_date'    => $request->event_date ?? $event->event_date,
            'body'          => $request->body ?? $event->body,
            'is_publish'    => isset($request->publish),
        ];

        // handle banner upload if new file provided
        if ($request->hasFile('banner')) {
            $imagePath = $imageHandler->upload($request->file('banner'), 1200, 800, true);
            if ($imagePath) {
                // delete old banner
                $imageHandler->delete($event->image);
                $data['image'] = $imagePath;
            }
        }

        try {
            if ($event->update($data))
                return redirect()->route('admin.event.index')->with('success', 'Data Update Success.');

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
        try {
            $imageHandler = new ImageHandler('events');
            if ($event->delete()) {
                $imageHandler->delete($event->image);
                return redirect()->route('admin.event.index')->with('success', 'Data Delete Success.');
            }
            return redirect()->route('admin.event.index')->with('error', "Something went wrong!!");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
