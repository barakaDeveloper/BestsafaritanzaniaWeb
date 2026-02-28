<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoAdminController extends Controller
{
    public function index()
    {
        $seoSettings = SeoSetting::paginate(20);
        return view('admin.seo.index', compact('seoSettings'));
    }

    public function update(Request $request, SeoSetting $seoSetting)
    {
        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|text',
            'og_description' => 'nullable|text',
            'og_image' => 'nullable|url',
            'index' => 'boolean',
            'follow' => 'boolean',
        ]);

        $validated['index'] = $request->has('index');
        $validated['follow'] = $request->has('follow');

        $seoSetting->update($validated);

        return back()->with('success', 'SEO settings updated successfully!');
    }
}
