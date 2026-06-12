@extends('layouts.admin')

@section('title', 'Edit Asset')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Edit Asset</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Update details for <strong>{{ $inventory->name }}</strong>.</p>
    </div>
    <div class="flex items-center space-x-3">
        <form action="{{ route('admin.inventory.destroy', $inventory) }}" method="POST" onsubmit="return confirm('Remove this asset permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-5 py-2.5 bg-red-50 text-red-500 rounded-lg font-semibold hover:bg-red-100 transition-all flex items-center space-x-2 text-sm border border-red-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                <span>Delete</span>
            </button>
        </form>
        <a href="{{ route('admin.inventory.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Back</span>
        </a>
    </div>
</header>

<div class="max-w-4xl">
    <form action="{{ route('admin.inventory.update', $inventory) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Asset Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Asset Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $inventory->name) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        @error('name') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Asset Type</label>
                        <select name="type" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                            <option value="Material" {{ old('type', $inventory->type) == 'Material' ? 'selected' : '' }}>Material</option>
                            <option value="Equipment" {{ old('type', $inventory->type) == 'Equipment' ? 'selected' : '' }}>Equipment</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Category</label>
                        <input type="text" name="category" value="{{ old('category', $inventory->category) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Stock & Pricing</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Quantity</label>
                        <input type="number" step="any" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Unit</label>
                        <input type="text" name="unit" value="{{ old('unit', $inventory->unit) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Purchase Price (NGN)</label>
                        <input type="number" step="any" name="purchase_price" value="{{ old('purchase_price', $inventory->purchase_price) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Rental Rate / Day (NGN)</label>
                        <input type="number" step="any" name="price_per_day" value="{{ old('price_per_day', $inventory->price_per_day) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status</label>
                        <select name="status" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                            @foreach(['Available', 'In Use', 'Maintenance', 'Out of Stock'] as $s)
                                <option value="{{ $s }}" {{ old('status', $inventory->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Update Image</label>
                        @if($inventory->image_path)
                            <div class="mb-3 inline-flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <img src="{{ media_url($inventory->image_path) }}" alt="{{ $inventory->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Current</span>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all resize-none">{{ old('description', $inventory->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">Update Asset</button>
            </div>
        </div>
    </form>
</div>
@endsection
