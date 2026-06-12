<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index()
    {
        // Group contents by Page, then by Section
        $contents = \App\Models\PageContent::all()->groupBy('page')->map(function ($items) {
            return $items->groupBy('section');
        });
        
        // Also fetch settings for legacy fields.
        $settings = \App\Models\SiteSetting::current();

        return view('admin.content.index', compact('contents', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'content' => 'nullable|array',
            'content.*' => 'nullable|string|max:10000',
            'content_images' => 'nullable|array',
            'content_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'about_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Update dynamic page contents
        $contentData = $request->input('content', []);
        foreach ($contentData as $id => $value) {
            \App\Models\PageContent::where('id', $id)->update(['value' => $value]);
        }

        // Handle dynamic image uploads
        if ($request->hasFile('content_images')) {
            foreach ($request->file('content_images') as $id => $file) {
                $path = $file->store('content', 'public');
                \App\Models\PageContent::where('id', $id)->update(['value' => $path]);
            }
        }

        // Handle legacy settings updates
        $settings = \App\Models\SiteSetting::current();
        $legacyData = $request->only(['hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_link', 'about_title', 'about_description']);
        
        if ($request->hasFile('hero_image')) {
            $legacyData['hero_image_path'] = $request->file('hero_image')->store('content', 'public');
        }
        if ($request->hasFile('about_image')) {
            $legacyData['about_image_path'] = $request->file('about_image')->store('content', 'public');
        }

        $settings->update($legacyData);

        // Clear cache
        \Illuminate\Support\Facades\Cache::forget('page_contents');

        return back()->with('success', 'Content updated successfully.');
    }
}
