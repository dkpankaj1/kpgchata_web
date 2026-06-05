<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBestStudentRequest;
use App\Http\Requests\UpdateBestStudentRequest;
use App\Models\AcademySession;
use App\Models\BestStudent;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class BestStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('best_student_access');
        try {
            return view('admin.beststudent.index', ['students' => BestStudent::with('studentSession')->latest()->paginate(10)]);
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
        AppHelper::checkPermission('best_student_create');
        try {
            return view('admin.beststudent.create', ['years' => AcademySession::all()]);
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
    public function store(StoreBestStudentRequest $request)
    {
        $input = $request->post();
        $input['publish'] = !isset($request->publish) ? NULL : time();

        if ($beststudent = BestStudent::create($input)) {
            $beststudent->addMediaFromRequest('avatar')->toMediaCollection('best-student');
            return redirect()->route('admin.best-student.index')->with('success', 'Data Create Success!!');
        }
        return back()->with('error', 'Something went wrong!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BestStudent  $bestStudent
     * @return \Illuminate\Http\Response
     */
    public function show(BestStudent $bestStudent)
    {
        AppHelper::checkPermission('best_student_access');
        try {
            return view('admin.beststudent.show', ['student' => $bestStudent]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BestStudent  $bestStudent
     * @return \Illuminate\Http\Response
     */
    public function edit(BestStudent $bestStudent)
    {
        AppHelper::checkPermission('best_student_edit');
        try {
            return view('admin.beststudent.edit', ['student' => $bestStudent, 'years' => AcademySession::all()]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BestStudent  $bestStudent
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBestStudentRequest $request, BestStudent $bestStudent)
    {
        try {
            $input = $request->post();
            $input['publish'] = !isset($request->publish) ? NULL : ($bestStudent->publish ?? time());

            if ($request->has('avatar')) {

                if (!is_null($bestStudent->getFirstMedia()))
                    $bestStudent->clearMediaCollection();
                $bestStudent->addMediaFromRequest('avatar')->toMediaCollection();
            }

            if ($bestStudent->update($input))
                return redirect()->route('admin.best-student.index')->with('success', 'Data Update Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BestStudent  $bestStudent
     * @return \Illuminate\Http\Response
     */
    public function destroy(BestStudent $bestStudent)
    {
        AppHelper::checkPermission('best_student_delete');
        try {
            if ($bestStudent->delete())
                return redirect()->route('admin.best-student.index')->with('success', 'Data Delete Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BestStudent  $bestStudent
     * @return \Illuminate\Http\Response
     */
    public function restore(BestStudent $bestStudent)
    {
        AppHelper::checkPermission('best_student_restore');
    }
}
