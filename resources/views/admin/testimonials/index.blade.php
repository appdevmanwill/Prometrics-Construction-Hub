@extends('layouts.admin')

@section('title', 'Client Testimonials')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Client Testimonials</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Manage reviews and feedback from valued clients and partners.</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="px-5 py-2.5 bg-[#001d3d] text-white rounded-lg font-semibold hover:bg-[#1a3250] transition-all flex items-center space-x-2 shadow-sm text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
        <span>Add Testimonial</span>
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
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Reviewer</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Rating</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Feedback</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Order</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($testimonials as $testimonial)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($testimonial->image_path)
                                        <img src="{{ media_url($testimonial->image_path) }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-sm font-bold text-gray-400">{{ substr($testimonial->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-[#001d3d] text-sm">{{ $testimonial->name }}</p>
                                    <p class="text-gray-400 text-xs">{{ $testimonial->role }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $i <= $testimonial->rating ? 'text-[#EAB308]' : 'text-gray-200' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <p class="text-gray-600 text-xs line-clamp-2 max-w-xs leading-relaxed">{{ $testimonial->feedback }}</p>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-xs font-semibold text-gray-500">#{{ $testimonial->order }}</span>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $testimonial->is_visible ? 'bg-green-50 text-green-600 border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200' }}">
                                {{ $testimonial->is_visible ? 'Visible' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-[#001d3d] hover:bg-gray-100 transition-all border border-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Remove this client testimonial?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-gray-50 text-gray-400 rounded-lg hover:text-red-500 hover:bg-red-50 transition-all border border-gray-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-gray-300 mx-auto mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-400 mb-1">No testimonials yet</h3>
                            <p class="text-gray-400 text-sm">Add client reviews to showcase on your website.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
