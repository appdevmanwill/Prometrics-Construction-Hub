@extends('layouts.admin')

@section('title', 'Service Catalog')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Service Catalog</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Define the core professional services offered by PCH.</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="px-5 py-2.5 bg-[#001d3d] text-white rounded-lg font-semibold hover:bg-[#1a3250] transition-all flex items-center space-x-2 shadow-sm text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
        <span>New Service</span>
    </a>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center space-x-3 text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
        <span class="font-semibold text-sm">{{ session('success') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($services as $service)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col group hover:shadow-md transition-all">
        <div class="p-6 flex-1">
            <div class="w-12 h-12 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-[#001d3d] mb-5 group-hover:bg-[#001d3d] group-hover:text-white transition-all">
                {!! service_icon_svg($service->icon) !!}
            </div>
            <h3 class="text-lg font-bold text-[#001d3d] mb-2">{{ $service->title }}</h3>
            <p class="text-gray-500 text-xs mb-4 line-clamp-3 leading-relaxed">{{ $service->description }}</p>
            @if($service->features)
            <div class="space-y-2">
                @foreach($service->features as $feature)
                <div class="flex items-center space-x-2 text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                    <div class="w-1.5 h-1.5 bg-[#EAB308] rounded-full"></div>
                    <span>{{ $feature }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
            <span class="px-2.5 py-1 {{ $service->is_active ? 'bg-green-50 text-green-600 border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200' }} text-[10px] font-bold uppercase tracking-wider rounded-full">
                {{ $service->is_active ? 'Active' : 'Inactive' }}
            </span>
            <div class="flex space-x-2">
                <a href="{{ route('admin.services.edit', $service) }}" class="p-2 bg-white text-gray-400 rounded-lg hover:text-[#001d3d] hover:bg-gray-100 transition-all border border-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </a>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Remove this service?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 bg-white text-gray-400 rounded-lg hover:text-red-500 hover:bg-red-50 transition-all border border-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center bg-white rounded-xl border border-gray-200 border-dashed">
        <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-gray-300 mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-400 mb-1">No services cataloged</h3>
        <p class="text-gray-400 text-sm">Begin by listing your professional construction offerings.</p>
    </div>
    @endforelse
</div>
@endsection
