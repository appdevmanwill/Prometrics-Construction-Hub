<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Inventory::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'category' => 'nullable|string|max:100',
            'quantity' => 'numeric|min:0',
            'unit' => 'string|max:50',
            'price_per_day' => 'nullable|numeric',
            'purchase_price' => 'nullable|numeric',
            'status' => 'string|max:100',
            'description' => 'nullable|string|max:5000',
            'image_path' => 'nullable|string|max:255',
        ]);

        $item = \App\Models\Inventory::create($data);
        return response()->json($item, 201);
    }

    public function show(string $id)
    {
        return response()->json(\App\Models\Inventory::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $item = \App\Models\Inventory::findOrFail($id);
        $data = $request->validate([
            'name' => 'string|max:255',
            'type' => 'string|max:100',
            'category' => 'nullable|string|max:100',
            'quantity' => 'numeric|min:0',
            'unit' => 'string|max:50',
            'price_per_day' => 'nullable|numeric',
            'purchase_price' => 'nullable|numeric',
            'status' => 'string|max:100',
            'description' => 'nullable|string|max:5000',
            'image_path' => 'nullable|string|max:255',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(string $id)
    {
        \App\Models\Inventory::destroy($id);
        return response()->json(null, 204);
    }
}
