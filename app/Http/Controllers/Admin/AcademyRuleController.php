<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KeyValue;
use App\Utilities\AppHelper;

class AcademyRuleController extends Controller
{

    public function edit()
    {
        AppHelper::checkPermission('academy_rule_edit');
        $data = KeyValue::where(['_key' => 'academy_rule'])->first();
        $data['key'] =  $data;
        $data['media'] = FALSE;
        $data['title'] = "Academy Rules";
        $data['slug'] = "Update Academy Rules";
        $data['route'] = 'admin.academy-rule.edit';

        return view('admin.key.edit', $data);
    }
    public function update(Request $request)
    {

        AppHelper::checkPermission('academy_rule_edit');
 
        $input = $request->validate([
            '_value' => 'required',
            'media' => 'nullable'
        ]);

        try {
            $data = KeyValue::where(['_key' => 'academy_rule'])->first();
            if ($data->update($input))
                return redirect()->back()->with('success', "Data Update Success");

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
