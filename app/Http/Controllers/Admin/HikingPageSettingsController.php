<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HikingPageSettings;
use Illuminate\Http\Request;

class HikingPageSettingsController extends Controller
{
    public function index()
    {
        $settings = HikingPageSettings::all();
        return view('admin.hiking-settings.index', compact('settings'));
    }

    public function edit($id)
    {
        $setting = HikingPageSettings::findOrFail($id);
        return view('admin.hiking-settings.edit', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = HikingPageSettings::findOrFail($id);
        
        $data = $request->except(['_token', '_method']);
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['why_choose_us', 'best_time_content', 'difficulty_levels'])) {
                $setting->$key = json_decode($request->$key, true);
            } else {
                $setting->$key = $value;
            }
        }
        
        $setting->save();
        
        return redirect()->route('admin.hiking-settings.index')->with('success', 'Settings updated successfully!');
    }
}
