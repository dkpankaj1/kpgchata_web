<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticeBoardRequest;
use App\Http\Requests\UpdateNoticeBoardRequest;
use App\Models\NoticeBoard;
use App\Utilities\DocumentHandler;
use Illuminate\Http\Request;

class NoticeBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.noticeboard.index', [
            'notices' => NoticeBoard::latest()->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.noticeboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoticeBoardRequest $request)
    {
        try {
            $data = [
                'title'      => $request->title,
                'slug'       => $request->slug,
                'body'       => $request->body,
                'user_id'    => auth()->user()->id,
                'is_publish' => $request->has('publish') ? true : false,
            ];

            if ($request->hasFile('pdf')) {
                $handler = new DocumentHandler('notice');
                $data['document'] = $handler->upload($request->file('pdf'));
            }

            if (NoticeBoard::create($data)) {
                return redirect()->route('admin.notice.index')->with('success', 'Data Create Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(500, $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(NoticeBoard $notice)
    {
        return view('admin.noticeboard.show', ['notice' => $notice]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NoticeBoard $notice)
    {
        return view('admin.noticeboard.edit', ['notice' => $notice]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoticeBoardRequest $request, NoticeBoard $notice)
    {
        try {
            $data = [
                'title'      => $request->title ?? $notice->title,
                'slug'       => $request->slug ?? $notice->slug,
                'body'       => $request->body ?? $notice->body,
                'is_publish' => $request->has('publish') ? true : false,
            ];

            if ($request->hasFile('pdf')) {
                $handler = new DocumentHandler('notice');

                // Delete old document if exists
                if ($notice->document) {
                    $handler->delete($notice->document);
                }

                $data['document'] = $handler->upload($request->file('pdf'));
            }

            if ($notice->update($data)) {
                return redirect()->route('admin.notice.index')->with('success', 'Data Update Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(500, $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NoticeBoard $notice)
    {
        try {
            // Delete associated document file
            if ($notice->document) {
                $handler = new DocumentHandler('notice');
                $handler->delete($notice->document);
            }

            if ($notice->delete()) {
                return redirect()->route('admin.notice.index')->with('success', 'Data Delete Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(500, $e->getMessage());
        }
    }
}
