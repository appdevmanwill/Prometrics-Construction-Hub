@extends('layouts.admin')

@section('title', 'Team Members')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Team Members</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Manage personnel profiles displayed on the company website.</p>
    </div>
    <a href="{{ route('admin.team.create') }}" class="px-5 py-2.5 bg-[#001d3d] text-white rounded-lg font-semibold hover:bg-[#1a3250] transition-all flex items-center space-x-2 shadow-sm text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
        <span>Add Member</span>
    </a>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center space-x-3 text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
        <span class="font-semibold text-sm">{{ session('success') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($team as $member)
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-all group">
        <!-- Photo Header -->
        <div class="h-48 bg-gradient-to-br from-[#001d3d] to-[#003566] flex items-center justify-center relative overflow-hidden">
            @if($member->image_path)
                <img src="{{ media_url($member->image_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-20 h-20 rounded-full bg-white/10 border border-white/20 flex items-center justify-center">
                    <span class="text-3xl font-bold text-white/60">{{ substr($member->name, 0, 1) }}</span>
                </div>
            @endif
            <!-- Status Badge -->
            <div class="absolute top-4 right-4">
                <span class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider {{ $member->is_visible ? 'bg-green-500/90 text-white' : 'bg-gray-500/90 text-white' }}">
                    {{ $member->is_visible ? 'Visible' : 'Hidden' }}
                </span>
            </div>
        </div>
        <!-- Details -->
        <div class="p-6">
            <h3 class="text-lg font-bold text-[#001d3d]">{{ $member->name }}</h3>
            <p class="text-xs font-semibold text-[#EAB308] uppercase tracking-wider mt-1">{{ $member->role }}</p>
            @if($member->bio)
                <p class="text-gray-500 text-xs mt-3 line-clamp-2 leading-relaxed">{{ $member->bio }}</p>
            @endif
            <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Order: #{{ $member->order }}</span>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.team.edit', $member) }}" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-[#001d3d] hover:bg-gray-100 transition-all border border-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </a>
                    <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove this team member?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-red-500 hover:bg-red-50 transition-all border border-gray-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center bg-white rounded-xl border border-gray-200 border-dashed">
        <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-gray-300 mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-400 mb-1">No team members yet</h3>
        <p class="text-gray-400 text-sm">Add key personnel to showcase your leadership team.</p>
    </div>
    @endforelse
</div>
@endsection
