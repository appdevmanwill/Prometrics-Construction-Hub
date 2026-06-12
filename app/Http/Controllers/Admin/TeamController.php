<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Traits\Auditable;

class TeamController extends Controller
{
    use Auditable;

    public function index()
    {
        $team = TeamMember::orderBy('order')->get();
        return view('admin.team.index', compact('team'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'order' => 'integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
            $validated['image_path'] = $path;
        }

        $member = TeamMember::create($validated);

        $this->audit("CREATED_TEAM_MEMBER", "Team member '{$member->name}' was added to PCH.");

        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
    }

    public function edit(TeamMember $team)
    {
        // Route parameter is named {team} so binding variable is $team
        $member = $team;
        return view('admin.team.edit', compact('member'));
    }

    public function update(Request $request, TeamMember $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'order' => 'integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('image')) {
            if ($team->image_path) {
                Storage::disk('public')->delete($team->image_path);
            }
            $path = $request->file('image')->store('team', 'public');
            $validated['image_path'] = $path;
        }

        $team->update($validated);

        $this->audit("UPDATED_TEAM_MEMBER", "Team member '{$team->name}' profile was updated.");

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team)
    {
        $name = $team->name;
        if ($team->image_path) {
            Storage::disk('public')->delete($team->image_path);
        }
        $team->delete();

        $this->audit("DELETED_TEAM_MEMBER", "Team member '{$name}' was removed.");

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted successfully.');
    }
}
