@extends('layouts.admin')

@section('title', 'Inventory & Assets')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Inventory & Assets</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Track equipment, materials, and logistical resources.</p>
    </div>
    <a href="{{ route('admin.inventory.create') }}" class="px-5 py-2.5 bg-[#001d3d] text-white rounded-lg font-semibold hover:bg-[#1a3250] transition-all flex items-center space-x-2 shadow-sm text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
        <span>New Asset</span>
    </a>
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
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Asset</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Type</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Stock</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-5">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden shrink-0 flex items-center justify-center">
                                @if($item->image_path)
                                    <img src="{{ media_url($item->image_path) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-[#001d3d] text-sm">{{ $item->name }}</p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">{{ $item->category ?? 'General' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <span class="text-xs font-semibold text-gray-500">{{ $item->type }}</span>
                    </td>
                    <td class="px-6 py-5">
                        <span class="font-semibold text-[#001d3d] text-sm">{{ number_format($item->quantity) }} <span class="text-gray-400 text-[10px] uppercase ml-0.5">{{ $item->unit }}</span></span>
                    </td>
                    <td class="px-6 py-5">
                        <span class="px-2.5 py-1 {{ $item->status === 'Available' ? 'bg-green-50 text-green-600 border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200' }} rounded-full text-[10px] font-bold uppercase tracking-wider">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('admin.inventory.edit', $item) }}" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-[#001d3d] hover:bg-gray-100 transition-all border border-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </a>
                            <form action="{{ route('admin.inventory.destroy', $item) }}" method="POST" onsubmit="return confirm('Remove this asset?')">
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
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-400 mb-1">Empty Inventory</h3>
                        <p class="text-gray-400 text-sm">No assets currently registered.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
