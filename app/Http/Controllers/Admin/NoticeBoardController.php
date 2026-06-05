<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestoreNoticeBoardRequest;
use App\Http\Requests\StoreNoticeBoardRequest;
use App\Http\Requests\UpdateNoticeBoardRequest;
use App\Models\NoticeBoard;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;


class NoticeBoardController extends Controller
{
    protected $uploadDir = 'uploads' . DIRECTORY_SEPARATOR . 'notice';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('notice_board_access'), Response::HTTP_FORBIDDEN, '403 forbidden');

        try {
            return view('admin.noticeboard.index', ['notices' => NoticeBoard::withTrashed()->latest()->paginate(10)]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('notice_board_create'), Response::HTTP_FORBIDDEN, '403 forbidden');

        try {
            return view('admin.noticeboard.create');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreNoticeBoardRequest $request)
    {
        try {
            // prepare data
            $data = [
                'title'     => $request->title,
                'slug'      => $request->slug,
                'body'      => $request->body,
                'user_id'   => auth()->user()->id
            ];

            if (isset($request->publish))
                $data['publish'] = time();

            if ($notice = NoticeBoard::create($data)) {
                if ($request->has('pdf')) {
                    $notice->addMediaFromRequest('pdf')->toMediaCollection('notice');
                }
                return  redirect()->route('admin.notice.index')->with('success', 'Data Create Success.');
            }

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function show(NoticeBoard $notice)
    {
        abort_if(Gate::denies('notice_board_access'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.noticeboard.show', ['notice' => $notice]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function edit(NoticeBoard $notice)
    {
        abort_if(Gate::denies('notice_board_edit'), Response::HTTP_FORBIDDEN, '403 forbidden');
        try {
            return view('admin.noticeboard.edit', ['notice' => $notice]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateNoticeBoardRequest $request, NoticeBoard $notice)
    {
        try {
            // prepare data
            $data = [
                'title'     => $request->title ?? $notice->title,
                'slug'      => $request->slug ?? $notice->slug,
                'body'      => $request->body ?? $notice->body,
                'publish'   => !isset($request->publish) ? NULL : ($notice->publish ?? time())
            ];

            if ($request->has('pdf')) {
                
                if (!is_null($notice->getFirstMedia('notice')))
                    $notice->clearMediaCollection('notice');

                $notice->addMediaFromRequest('pdf')->toMediaCollection('notice');
            }

            if ($notice->update($data))
                return  redirect()->route('admin.notice.index')->with('success', 'Data Update Success.');

            return  redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function destroy(NoticeBoard $notice)
    {
        abort_if(Gate::denies('notice_board_delete'), Response::HTTP_FORBIDDEN, '403 forbidden');

        try {

            if ($notice->delete())
                return  redirect()->route('admin.notice.index')->with('success', 'Data Delete Success.');

            return  redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  \App\Models\NoticeBoard  $noticeBoard
     * @return \Illuminate\Http\Response
     */
    public function restore(RestoreNoticeBoardRequest $request)
    {
        try {
            $notice = NoticeBoard::withTrashed()->find($request->delete_id);
            if ($notice->restore())
                return back()->with('success', 'Data Restore Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    public function destroy_media(NoticeBoard $notice)
    {
        abort_if(Gate::denies('notice_board_edit'), Response::HTTP_FORBIDDEN, '403 forbidden');

        try {
            if (!is_null($notice->getFirstMedia('notice'))) {
                $notice->clearMediaCollection('notice');
                return  redirect()->back()->with('success', 'Data Delete Success.');
            }

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }
}
