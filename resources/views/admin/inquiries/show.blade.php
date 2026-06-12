@extends('layouts.admin')

@section('title', 'View Inquiry')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">View Inquiry</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">From {{ $inquiry->name }} on {{ $inquiry->created_at->format('M d, Y') }}</p>
    </div>
    <a href="{{ route('admin.inquiries.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Back to Inbox</span>
    </a>
</header>

<div class="max-w-4xl space-y-6">
    <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-b border-gray-100 pb-8">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Sender Name</label>
                <div class="text-sm font-bold text-[#001d3d]">{{ $inquiry->name }}</div>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Email Address</label>
                <div class="text-sm font-bold text-[#EAB308]">{{ $inquiry->email }}</div>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Phone Number</label>
                <div class="text-sm font-bold text-[#001d3d]">{{ $inquiry->phone ?? 'Not provided' }}</div>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Subject</label>
                <div class="text-sm font-bold text-[#001d3d]">{{ $inquiry->subject ?? 'General Inquiry' }}</div>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Message Body</label>
            <div class="p-6 bg-gray-50 rounded-lg border border-gray-200 text-gray-700 text-sm leading-relaxed whitespace-pre-wrap">
                {{ $inquiry->message }}
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center pt-2">
        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-500 font-semibold text-sm hover:text-red-600 transition-colors flex items-center space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                <span>Delete</span>
            </button>
        </form>
        <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ $inquiry->subject }}" class="px-8 py-3 bg-[#001d3d] text-white font-bold rounded-lg hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">
            Reply via Email
        </a>
    </div>
</div>
@endsection
