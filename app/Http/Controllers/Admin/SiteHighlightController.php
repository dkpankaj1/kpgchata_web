<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteHighlight;
use Illuminate\Http\Request;

class SiteHighlightController extends Controller
{
    public function edit()
    {
        $highlights = SiteHighlight::orderBy('order')->get();
        return view('admin.site-highlights.edit', compact('highlights'));
    }

    public function update(Request $request)
    {
        $input = $request->validate([
            'highlights'            => 'required|array',
            'highlights.*.id'       => 'required|exists:site_highlights,id',
            'highlights.*.title'    => 'required|string|max:255',
            'highlights.*.body'     => 'required|string',
        ]);

        foreach ($input['highlights'] as $data) {
            SiteHighlight::where('id', $data['id'])->update([
                'title' => $data['title'],
                'body'  => $data['body'],
            ]);
        }

        return redirect()->back()->with('success', 'Highlights updated successfully.');
    }
}
