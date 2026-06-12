<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Traits\Auditable;

class InventoryController extends Controller
{
    use Auditable;

    public function index()
    {
        $items = Inventory::latest()->get();
        return view('admin.inventory.index', compact('items'));
    }

    public function create()
    {
        return view('admin.inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Material,Equipment',
            'category' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'price_per_day' => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:Available,In Use,Maintenance,Out of Stock',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('inventory', 'public');
            $validated['image_path'] = $path;
        }

        $item = Inventory::create($validated);

        $this->audit("CREATED_INVENTORY", "Inventory item '{$item->name}' was created.");

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory item created successfully.');
    }

    public function edit(Inventory $inventory)
    {
        return view('admin.inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Material,Equipment',
            'category' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'price_per_day' => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:Available,In Use,Maintenance,Out of Stock',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($inventory->image_path) {
                Storage::disk('public')->delete($inventory->image_path);
            }
            $path = $request->file('image')->store('inventory', 'public');
            $validated['image_path'] = $path;
        }

        $inventory->update($validated);

        $this->audit("UPDATED_INVENTORY", "Inventory item '{$inventory->name}' was updated.");

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $name = $inventory->name;
        if ($inventory->image_path) {
            Storage::disk('public')->delete($inventory->image_path);
        }
        $inventory->delete();

        $this->audit("DELETED_INVENTORY", "Inventory item '{$name}' was deleted.");

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory item deleted successfully.');
    }
}
