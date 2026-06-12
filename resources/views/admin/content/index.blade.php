@extends('layouts.admin')

@section('title', 'Content Manager')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Content Manager</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Customize the core messaging and visual identity of your platform.</p>
    </div>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center space-x-3 text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
        <span class="font-semibold text-sm">{{ session('success') }}</span>
    </div>
@endif

<form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20">
    @csrf

    <!-- Hero Section -->
    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
        <div class="flex items-center space-x-4 mb-8 pb-6 border-b border-gray-100">
            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
            <div>
                <h4 class="text-lg font-bold text-[#001d3d] font-display">Hero Section</h4>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Main Landing Page Billboard</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Headline Title</label>
                    <input type="text" name="hero_title" value="{{ $settings->hero_title }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Subtitle / Supporting Text</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium resize-none text-sm">{{ $settings->hero_subtitle }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">CTA Button Text</label>
                        <input type="text" name="hero_cta_text" value="{{ $settings->hero_cta_text }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">CTA Button Link</label>
                        <input type="text" name="hero_cta_link" value="{{ $settings->hero_cta_link }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium text-sm">
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Hero Billboard Image</label>
                    <div class="relative group h-48 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 flex flex-col items-center justify-center overflow-hidden transition-all hover:border-[#001d3d]">
                        @if($settings->hero_image_path)
                            <img src="{{ media_url($settings->hero_image_path) }}" alt="Hero preview" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-30 transition-opacity">
                        @endif
                        <div class="relative z-10 flex flex-col items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400 mb-2 group-hover:text-[#001d3d] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 group-hover:text-[#001d3d] transition-colors">Replace Image</span>
                        </div>
                        <input type="file" name="hero_image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2 font-medium">Recommended: 1920x1080px | PNG or JPG</p>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us Section -->
    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
        <div class="flex items-center space-x-4 mb-8 pb-6 border-b border-gray-100">
            <div class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <h4 class="text-lg font-bold text-[#001d3d] font-display">About Us Section</h4>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Company Mission & History</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Section Heading</label>
                    <input type="text" name="about_title" value="{{ $settings->about_title }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Detailed Narrative</label>
                    <textarea name="about_description" rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all font-medium resize-none text-sm">{{ $settings->about_description }}</textarea>
                </div>
            </div>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Section Featured Image</label>
                    <div class="relative group h-48 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 flex flex-col items-center justify-center overflow-hidden transition-all hover:border-[#001d3d]">
                        @if($settings->about_image_path)
                            <img src="{{ media_url($settings->about_image_path) }}" alt="About preview" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-30 transition-opacity">
                        @endif
                        <div class="relative z-10 flex flex-col items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400 mb-2 group-hover:text-[#001d3d] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 group-hover:text-[#001d3d] transition-colors">Replace Image</span>
                        </div>
                        <input type="file" name="about_image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dynamic Page Contents -->
    <div class="space-y-12 mt-12 border-t border-gray-200 pt-12">
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-[#001d3d] font-display">Dynamic Page Contents</h3>
            <p class="text-sm text-gray-500">Manage all text blocks across the public-facing pages dynamically.</p>
        </div>

        @foreach($contents as $page => $sections)
            <div class="mb-10">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20M9 11h4m-4 4h4" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#001d3d] font-display uppercase tracking-wider">{{ $page }} Page</h3>
                </div>

                <div class="space-y-6">
                @foreach($sections as $section => $fields)
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h4 class="text-base font-bold text-[#001d3d] mb-6 uppercase tracking-wider">{{ $section }} Section</h4>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($fields as $field)
                                <div class="{{ $field->type === 'textarea' ? 'lg:col-span-2' : '' }}">
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2">{{ $field->label ?? $field->key }}</label>
                                    @if($field->type === 'textarea')
                                        <textarea name="content[{{ $field->id }}]" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] outline-none transition-all text-sm resize-y">{{ $field->value }}</textarea>
                                    @elseif($field->type === 'image')
                                        <div class="flex items-center space-x-4">
                                            @if($field->value)
                                                <img src="{{ media_url($field->value) }}" alt="Preview" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
                                            @else
                                                <div class="h-16 w-16 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-xs text-gray-400">No Img</div>
                                            @endif
                                            <input type="file" name="content_images[{{ $field->id }}]" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                        </div>
                                    @else
                                        <input type="text" name="content[{{ $field->id }}]" value="{{ $field->value }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] focus:border-[#001d3d] outline-none transition-all text-sm">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">
            Commit Content Changes
        </button>
    </div>
</form>
@endsection
