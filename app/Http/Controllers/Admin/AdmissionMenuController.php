<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionMenu;
use App\Utilities\AppHelper;
use App\Utilities\DocumentHandler;
use Illuminate\Http\Request;

class AdmissionMenuController extends Controller
{
    /**
     * Show the form for editing the Admission Process section.
     */
    public function editAdmissionProcessSection()
    {
        AppHelper::checkPermission('admission_process_edit');
        $data = AdmissionMenu::where('menu', 'admission-process')->firstOrFail();
        return view('admin.admission.process.edit', compact('data'));
    }

    /**
     * Update the Admission Process section.
     */
    public function updateAdmissionProcessSection(Request $request)
    {
        AppHelper::checkPermission('admission_process_edit');

        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'required',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('admission');

        try {
            $menu = AdmissionMenu::where('menu', 'admission-process')->firstOrFail();

            if ($request->hasFile('document')) {
                // Delete old document
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Admission Process updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Student Instruction section.
     */
    public function editStudentInstructionSection()
    {
        AppHelper::checkPermission('student_instruction_edit');
        $data = AdmissionMenu::where('menu', 'student-instruction')->firstOrFail();
        return view('admin.admission.instruction.edit', compact('data'));
    }

    /**
     * Update the Student Instruction section.
     */
    public function updateStudentInstructionSection(Request $request)
    {
        AppHelper::checkPermission('student_instruction_edit');

        $input = $request->validate([
            'title'    => 'required|max:255',
            'body'     => 'required',
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpeg,png,jpg', 'max:5120'],
        ]);

        $docHandler = new DocumentHandler('admission');

        try {
            $menu = AdmissionMenu::where('menu', 'student-instruction')->firstOrFail();

            if ($request->hasFile('document')) {
                if ($menu->document) {
                    $docHandler->delete($menu->document);
                }
                $input['document'] = $docHandler->upload($request->file('document'));
            } else {
                unset($input['document']);
            }

            $menu->update($input);

            return redirect()->back()->with('success', 'Student Instruction updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
}
