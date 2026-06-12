@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Audit Logs</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Track all administrative activities and system changes.</p>
    </div>
</header>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Timestamp</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Administrator</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Action</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Details</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-xs text-gray-500">
                        {{ $log->created_at->format('Y-m-d H:i:s') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-600 text-xs font-bold shrink-0">
                                {{ substr($log->user->name ?? '?', 0, 1) }}
                            </div>
                            <span class="text-[#001d3d] font-semibold text-sm">{{ $log->user->name ?? 'System' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full text-[10px] font-bold uppercase tracking-wider border border-gray-200">
                            {{ str_replace('_', ' ', $log->action) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 max-w-xs truncate">
                        {{ $log->details }}
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-400">
                        {{ $log->ip_address }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-gray-300 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-400 mb-1">No activity logs found</h3>
                        <p class="text-gray-400 text-sm">System actions performed will appear here.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
