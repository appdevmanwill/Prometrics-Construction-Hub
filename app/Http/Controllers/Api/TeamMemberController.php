<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\TeamMember::orderBy('order')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string|max:5000',
            'image_path' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|string|max:255',
            'order' => 'integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $member = \App\Models\TeamMember::create($data);
        return response()->json($member, 201);
    }

    public function show(string $id)
    {
        return response()->json(\App\Models\TeamMember::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $member = \App\Models\TeamMember::findOrFail($id);
        $data = $request->validate([
            'name' => 'string|max:255',
            'role' => 'string|max:255',
            'bio' => 'nullable|string|max:5000',
            'image_path' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|string|max:255',
            'order' => 'integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $member->update($data);
        return response()->json($member);
    }

    public function destroy(string $id)
    {
        \App\Models\TeamMember::destroy($id);
        return response()->json(null, 204);
    }
}
