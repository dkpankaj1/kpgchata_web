<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyMenu;
use App\Utilities\AppHelper;
use App\Utilities\DocumentHandler;
use Illuminate\Http\Request;

class AcademyMenuController extends Controller
{
    /**
     * Show the form for editing the Academy Calendar section.
     */
    public function editAcademyCalendarSection()
    {
        $data = AcademyMenu::where('menu', 'academy-calendar')->firstOrFail();
        return view('admin.academy.calendar.edit', compact('data'));
    }

    /**
     * Update the Academy Calendar section.
     */
    public function updateAcademyCalendarSection(Request $request)
    {
        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'nullable',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('academy');

        try {
            $menu = AcademyMenu::where('menu', 'academy-calendar')->firstOrFail();

            if ($request->hasFile('document')) {
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Academy Calendar updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Faculty section.
     */
    public function editFacultySection()
    {
        $data = AcademyMenu::where('menu', 'faculty')->firstOrFail();
        return view('admin.academy.faculty.edit', compact('data'));
    }

    /**
     * Update the Faculty section.
     */
    public function updateFacultySection(Request $request)
    {
        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'nullable',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('academy');

        try {
            $menu = AcademyMenu::where('menu', 'faculty')->firstOrFail();

            if ($request->hasFile('document')) {
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Faculty section updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Academy Rule section.
     */
    public function editAcademyRuleSection()
    {
        $data = AcademyMenu::where('menu', 'academy-rule')->firstOrFail();
        return view('admin.academy.rule.edit', compact('data'));
    }

    /**
     * Update the Academy Rule section.
     */
    public function updateAcademyRuleSection(Request $request)
    {

        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'nullable',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('academy');

        try {
            $menu = AcademyMenu::where('menu', 'academy-rule')->firstOrFail();

            if ($request->hasFile('document')) {
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Academy Rule updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Facility section.
     */
    public function editFacilitySection()
    {
        $data = AcademyMenu::where('menu', 'facility')->firstOrFail();
        return view('admin.academy.facility.edit', compact('data'));
    }

    /**
     * Update the Facility section.
     */
    public function updateFacilitySection(Request $request)
    {
        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'nullable',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('academy');

        try {
            $menu = AcademyMenu::where('menu', 'facility')->firstOrFail();

            if ($request->hasFile('document')) {
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Facility section updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
}
