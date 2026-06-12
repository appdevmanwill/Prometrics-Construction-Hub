<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SEOController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::current();
        $seoMetas = $this->syncPageDefinitions();

        return view('admin.settings.index', [
            'settings' => $settings,
            'seoMetas' => $seoMetas,
            'tab' => 'seo',
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'global.meta_title' => 'nullable|string|max:255',
            'global.meta_description' => 'nullable|string|max:500',
            'global.meta_keywords' => 'nullable|string|max:255',
            'global.analytics_id' => 'nullable|string|max:50',
            'pages' => 'nullable|array',
            'pages.*.meta_title' => 'nullable|string|max:255',
            'pages.*.meta_description' => 'nullable|string|max:500',
            'pages.*.meta_keywords' => 'nullable|string|max:255',
            'og_images' => 'nullable|array',
            'og_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        SiteSetting::current()->update($validated['global'] ?? []);

        foreach (($validated['pages'] ?? []) as $id => $data) {
            $meta = SeoMeta::find($id);
            if (!$meta) {
                continue;
            }

            if ($request->hasFile("og_images.$id")) {
                if ($meta->og_image_path) {
                    Storage::disk('public')->delete($meta->og_image_path);
                }

                $data['og_image_path'] = $request->file("og_images.$id")->store('seo', 'public');
            }

            $meta->update($data);
        }

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully.');
    }

    private function syncPageDefinitions()
    {
        foreach (SeoMeta::pageDefinitions() as $pageKey => $definition) {
            $meta = SeoMeta::firstOrCreate(['page_key' => $pageKey], $definition);
            $meta->fill($definition)->save();
        }

        return SeoMeta::query()->orderBy('id')->get();
    }
}
