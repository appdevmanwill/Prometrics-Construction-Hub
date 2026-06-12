@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Edit Project</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Update project details for {{ $project->title }}.</p>
    </div>
    <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Back to Projects</span>
    </a>
</header>

@if($errors->any())
    <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm font-semibold">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="max-w-4xl">
    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Project Details</h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Project Title <span class="text-red-400">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Category</label>
                            <select name="category" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                                @foreach(['Residential', 'Commercial', 'Industrial', 'Infrastructure'] as $cat)
                                    <option value="{{ $cat }}" {{ $project->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Location</label>
                            <input type="text" name="location" value="{{ old('location', $project->location) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Completion Date</label>
                            <input type="date" name="completion_date" value="{{ old('completion_date', $project->completion_date) }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Description</label>
                        <textarea name="description" rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none">{{ old('description', $project->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Cover Image</h3>
                @if($project->image_path)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200 inline-flex items-center space-x-4">
                        <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="h-20 rounded-lg object-cover border border-gray-200">
                        <div>
                            <p class="text-xs font-semibold text-gray-600">Current Cover</p>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Upload a new one to replace</p>
                        </div>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">Leave blank to keep current image.</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Project Gallery</h3>
                @if($project->images->isNotEmpty())
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        @foreach($project->images as $image)
                            <label class="block bg-gray-50 border border-gray-200 rounded-lg p-3">
                                <img src="{{ media_url($image->path) }}" alt="Project gallery image" class="h-24 w-full object-cover rounded-md mb-3">
                                <span class="flex items-center space-x-2 text-xs font-semibold text-red-600">
                                    <input type="checkbox" name="delete_gallery_images[]" value="{{ $image->id }}" class="rounded border-gray-300 text-red-600">
                                    <span>Remove</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">Add up to 8 more JPG, PNG, or WEBP images.</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ $project->is_featured ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-[#001d3d] focus:ring-[#001d3d]">
                    <span class="text-sm font-semibold text-[#001d3d]">Feature this project on the Home Page</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-600 font-semibold rounded-lg hover:bg-gray-50 transition-all text-sm">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">Update Project</button>
            </div>
        </div>
    </form>
</div>
@endsection
