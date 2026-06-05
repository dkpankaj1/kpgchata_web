<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePageIntro;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class HomePageIntroController extends Controller
{

    public function index()
    {
        AppHelper::checkPermission('homapage_intro_access');
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show(HomePageIntro $homePageIntro)
    {
        //
    }


    public function edit()
    {
        AppHelper::checkPermission('homapage_intro_edit');

        try {
            return view('admin.homepage.intro.edit', ['intro' => HomePageIntro::where(['page_name' => 'home'])->first()]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }


    public function update(Request $request)
    {
        AppHelper::checkPermission('homapage_intro_edit');

        $input = $request->validate([
            'heading'       => "required",
            'subheading'    => "nullable",
            'body'          => "required"
        ]);

        try {
            $homepageIntro = HomePageIntro::where(['page_name' => 'home'])->first();
            if ($homepageIntro->update($input))
                return redirect()->back()->with('success', "Data Update Success");

            return redirect()->back()->with('error', "Something went wrong");

        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
    public function destroy(HomePageIntro $homePageIntro)
    {
        //
    }
}