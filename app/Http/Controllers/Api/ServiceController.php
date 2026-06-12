<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Service::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|in:structural-engineering,heavy-civil-works,design-build,equipment,safety,planning',
            'description' => 'nullable|string|max:5000',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'is_active' => 'boolean',
        ]);

        $data['slug'] = $this->uniqueSlug($data['title']);

        $service = \App\Models\Service::create($data);
        return response()->json($service, 201);
    }

    public function show(string $id)
    {
        return response()->json(\App\Models\Service::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $service = \App\Models\Service::findOrFail($id);
        $data = $request->validate([
            'title' => 'string|max:255',
            'icon' => 'nullable|string|in:structural-engineering,heavy-civil-works,design-build,equipment,safety,planning',
            'description' => 'nullable|string|max:5000',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'is_active' => 'boolean',
        ]);

        if (isset($data['title']) && $data['title'] !== $service->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $service->id);
        }

        $service->update($data);
        return response()->json($service);
    }

    public function destroy(string $id)
    {
        \App\Models\Service::destroy($id);
        return response()->json(null, 204);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (\App\Models\Service::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
