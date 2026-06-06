<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFactRequest;
use App\Http\Requests\UpdateFactRequest;
use App\Models\Fact;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class FactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.fact.index', ['facts' => Fact::all()]);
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
            return view('admin.fact.create');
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
    public function store(StoreFactRequest $request)
    {
        $input = $request->post();
        try {
            if (Fact::create($input))
                return  redirect()->route('admin.facts.index')->with('success', 'Data create success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Fact  $fact
     * @return \Illuminate\Http\Response
     */
    public function show(Fact $fact)
    {
        AppHelper::checkPermission('fact_access');
        try {
            return view('admin.fact.show', ['fact' => $fact]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Fact  $fact
     * @return \Illuminate\Http\Response
     */
    public function edit(Fact $fact)
    {
        try {
            return view('admin.fact.edit', ['fact' => $fact]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Fact  $fact
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFactRequest $request, Fact $fact)
    {
        $input = $request->post();
        try {
            if ($fact->update($input))
                return  redirect()->route('admin.facts.index')->with('success', 'Data update success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Fact  $fact
     * @return \Illuminate\Http\Response
     */
    public function destroy(Fact $fact)
    {
        try {
            if ($fact->delete())
                return  redirect()->route('admin.facts.index')->with('success', 'Data delete success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
