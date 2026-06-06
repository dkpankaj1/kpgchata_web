<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administration;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class AdministrationController extends Controller
{
    protected ImageHandler $imageHandler;

    public function __construct()
    {
        $this->imageHandler = new ImageHandler('administrations');
    }

    /**
     * Show the form for editing the Chairman section.
     */
    public function editChairman()
    {
        $data = Administration::where('title', 'chairman')->firstOrFail();
        return view('admin.administration.chairman.edit', compact('data'));
    }

    /**
     * Update the Chairman section.
     */
    public function updateChairman(Request $request)
    {
        $input = $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'bio'         => 'nullable|string',
            'message'     => 'nullable|string',
            'avatar'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        try {
            $administration = Administration::where('title', 'chairman')->firstOrFail();

            if ($request->hasFile('avatar')) {
                if ($administration->avatar) {
                    $this->imageHandler->delete($administration->avatar);
                }
                $input['avatar'] = $this->imageHandler->upload($request->file('avatar'), 200, 200, true);
            } else {
                unset($input['avatar']);
            }

            $administration->update($input);

            return redirect()->back()->with('success', 'Chairman updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Director section.
     */
    public function editDirector()
    {
        $data = Administration::where('title', 'director')->firstOrFail();
        return view('admin.administration.director.edit', compact('data'));
    }

    /**
     * Update the Director section.
     */
    public function updateDirector(Request $request)
    {
        $input = $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'bio'         => 'nullable|string',
            'message'     => 'nullable|string',
            'avatar'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        try {
            $administration = Administration::where('title', 'director')->firstOrFail();

            if ($request->hasFile('avatar')) {
                if ($administration->avatar) {
                    $this->imageHandler->delete($administration->avatar);
                }
                $input['avatar'] = $this->imageHandler->upload($request->file('avatar'), 200, 200, true);
            } else {
                unset($input['avatar']);
            }

            $administration->update($input);

            return redirect()->back()->with('success', 'Director updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the Principal section.
     */
    public function editPrincipal()
    {
        $data = Administration::where('title', 'principal')->firstOrFail();
        return view('admin.administration.principal.edit', compact('data'));
    }

    /**
     * Update the Principal section.
     */
    public function updatePrincipal(Request $request)
    {
        $input = $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'bio'         => 'nullable|string',
            'message'     => 'nullable|string',
            'avatar'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        try {
            $administration = Administration::where('title', 'principal')->firstOrFail();

            if ($request->hasFile('avatar')) {
                if ($administration->avatar) {
                    $this->imageHandler->delete($administration->avatar);
                }
                $input['avatar'] = $this->imageHandler->upload($request->file('avatar'), 200, 200, true);
            } else {
                unset($input['avatar']);
            }

            $administration->update($input);

            return redirect()->back()->with('success', 'Principal updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
}
