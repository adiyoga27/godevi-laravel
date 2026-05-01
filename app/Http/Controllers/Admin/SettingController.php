<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $groups = SiteSetting::all()->groupBy('group');
        return view('admin.settings.index', compact('groups'));
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            if ($key !== '_token' && $key !== '_method') {
                SiteSetting::where('key', $key)->update(['value' => $value]);
            }
        }
        return back()->with('success', 'Settings updated.');
    }
}
