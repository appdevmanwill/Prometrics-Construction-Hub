@extends('layouts.admin')

@section('title', 'Inquiries Inbox')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Inquiries Inbox</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Manage messages and leads from potential clients.</p>
    </div>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center space-x-3 text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
        <span class="font-semibold text-sm">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Sender</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Subject</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Date</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($inquiries as $inquiry)
                <tr class="hover:bg-gray-50/50 transition-colors {{ $inquiry->status === 'new' ? 'bg-[#EAB308]/5' : '' }}">
                    <td class="px-6 py-5">
                        <div>
                            <div class="font-semibold text-[#001d3d] flex items-center space-x-2 text-sm">
                                <span>{{ $inquiry->name }}</span>
                                @if($inquiry->status === 'new')
                                    <span class="w-2 h-2 bg-[#EAB308] rounded-full animate-pulse shadow-sm"></span>
                                @endif
                            </div>
                            <div class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mt-0.5">{{ $inquiry->email }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="text-sm text-gray-500 truncate max-w-xs">{{ $inquiry->subject ?? 'General Inquiry' }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <span class="px-2.5 py-1 {{ $inquiry->status === 'new' ? 'bg-[#EAB308]/10 text-[#EAB308] border-[#EAB308]/20' : ($inquiry->status === 'read' ? 'bg-green-50 text-green-600 border-green-200' : 'bg-gray-100 text-gray-500 border-gray-200') }} border rounded-full text-[10px] font-bold uppercase tracking-wider">
                            {{ $inquiry->status }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-sm text-gray-500">
                        {{ $inquiry->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-5 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-[#001d3d] hover:bg-gray-100 transition-all border border-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </a>
                            <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Remove this inquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-red-500 hover:bg-red-50 transition-all border border-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-gray-300 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-400 mb-1">Inbox Empty</h3>
                        <p class="text-gray-400 text-sm">No new inquiries at the moment.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inquiries->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $inquiries->links() }}
    </div>
    @endif
</div>
@endsection
