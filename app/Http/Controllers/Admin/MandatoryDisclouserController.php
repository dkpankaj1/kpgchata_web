<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MandatoryDisclosures;
use App\Utilities\DocumentHandler;
use Illuminate\Http\Request;

class MandatoryDisclouserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('admin.mandatory-disclosures.index', [
                'disclosures' => MandatoryDisclosures::latest()->paginate(10),
            ]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('admin.mandatory-disclosures.create');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|max:255|unique:mandatory_disclosures,name',
            'title'         => 'required|max:255',
            'description'   => 'required',
            'document'      => 'nullable|mimes:pdf|max:10000',
            'publish'       => 'nullable',
        ]);

        try {
            $data = [
                'name'          => $request->name,
                'title'         => $request->title,
                'description'   => $request->description,
                'is_publish'    => $request->has('publish'),
            ];

            if ($request->hasFile('document')) {
                $handler = new DocumentHandler('mandatory-disclosures');
                $data['document'] = $handler->upload($request->file('document'));
            }

            if (MandatoryDisclosures::create($data)) {
                return redirect()->route('admin.mandatory-disclosures.index')->with('success', 'Data Create Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MandatoryDisclosures $mandatory_disclosure)
    {
        try {
            return view('admin.mandatory-disclosures.show', ['disclosure' => $mandatory_disclosure]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MandatoryDisclosures $mandatory_disclosure)
    {
        try {
            return view('admin.mandatory-disclosures.edit', ['disclosure' => $mandatory_disclosure]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MandatoryDisclosures $mandatory_disclosure)
    {
        $request->validate([
            'name'          => 'required|max:255|unique:mandatory_disclosures,name,' . $mandatory_disclosure->id,
            'title'         => 'required|max:255',
            'description'   => 'required',
            'document'      => 'nullable|mimes:pdf|max:10000',
            'publish'       => 'nullable',
        ]);

        try {
            $data = [
                'name'          => $request->name ?? $mandatory_disclosure->name,
                'title'         => $request->title ?? $mandatory_disclosure->title,
                'description'   => $request->description ?? $mandatory_disclosure->description,
                'is_publish'    => $request->has('publish'),
            ];

            if ($request->hasFile('document')) {
                $handler = new DocumentHandler('mandatory-disclosures');

                // Delete old document if exists
                if ($mandatory_disclosure->document) {
                    $handler->delete($mandatory_disclosure->document);
                }

                $data['document'] = $handler->upload($request->file('document'));
            }

            if ($mandatory_disclosure->update($data)) {
                return redirect()->route('admin.mandatory-disclosures.index')->with('success', 'Data Update Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MandatoryDisclosures $mandatory_disclosure)
    {
        try {
            // Delete associated document file
            if ($mandatory_disclosure->document) {
                $handler = new DocumentHandler('mandatory-disclosures');
                $handler->delete($mandatory_disclosure->document);
            }

            if ($mandatory_disclosure->delete()) {
                return redirect()->route('admin.mandatory-disclosures.index')->with('success', 'Data Delete Success.');
            }

            return redirect()->back()->with('error', 'Something went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
