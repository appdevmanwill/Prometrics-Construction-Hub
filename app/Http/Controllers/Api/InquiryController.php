<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Inquiry::latest()->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'service_requested' => 'nullable|string',
        ]);

        $inquiry = \App\Models\Inquiry::create($data);
        return response()->json($inquiry, 201);
    }

    public function show(string $id)
    {
        return response()->json(\App\Models\Inquiry::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $inquiry = \App\Models\Inquiry::findOrFail($id);
        $data = $request->validate([
            'status' => 'string|in:new,read,archived',
        ]);

        $inquiry->update($data);
        return response()->json($inquiry);
    }

    public function destroy(string $id)
    {
        \App\Models\Inquiry::destroy($id);
        return response()->json(null, 204);
    }
}
