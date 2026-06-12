@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Edit Testimonial</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Update review details for {{ $testimonial->name }}.</p>
    </div>
    <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Back to List</span>
    </a>
</header>

@if($errors->any())
    <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm font-semibold">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="space-y-6">
        <!-- Reviewer Details -->
        <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
            <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Reviewer Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Role / Company <span class="text-red-400">*</span></label>
                    <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                </div>
            </div>
        </div>

        <!-- Feedback & Rating -->
        <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
            <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Review Details</h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Client Feedback <span class="text-red-400">*</span></label>
                    <textarea name="feedback" rows="5" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none">{{ old('feedback', $testimonial->feedback) }}</textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Rating</label>
                        <select name="rating" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none">
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>{{ $i }}/5 - {{ ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'][$i] }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Display Order</label>
                        <input type="number" name="order" value="{{ old('order', $testimonial->order) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all" min="0">
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center space-x-3 cursor-pointer py-3">
                            <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $testimonial->is_visible) ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-[#001d3d] focus:ring-[#001d3d]">
                            <span class="text-sm font-semibold text-gray-600">Visible on Website</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photo Upload -->
        <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
            <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Reviewer Photo / Logo</h3>
            @if($testimonial->image_path)
                <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200 inline-flex items-center space-x-4">
                    <img src="{{ media_url($testimonial->image_path) }}" alt="{{ $testimonial->name }}" class="w-16 h-16 rounded-full object-cover border border-gray-200">
                    <div>
                        <p class="text-xs font-semibold text-gray-600">Current Photo</p>
                        <p class="text-[10px] text-gray-400 uppercase tracking-wider">Upload a new one to replace</p>
                    </div>
                </div>
            @endif
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Upload New Image</label>
                <input type="file" name="image" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">Accepted formats: JPG, PNG, WEBP. Max 2MB.</p>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end pt-4">
            <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">
                Update Testimonial
            </button>
        </div>
    </div>
</form>
@endsection
