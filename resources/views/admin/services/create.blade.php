@extends('layouts.admin')

@section('title', 'Add New Service')

@section('content')
<header class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Add New Service</h2>
        <p class="text-gray-500 mt-1 font-medium text-sm">Define a professional service and its key features.</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Back to Services</span>
    </a>
</header>

<div class="max-w-4xl">
    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Service Details</h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Service Title <span class="text-red-400">*</span></label>
                            <input type="text" name="title" required placeholder="e.g. Structural Engineering" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Icon</label>
                            <select name="icon" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                                <option value="">Default</option>
                                <option value="structural-engineering">Structural Engineering</option>
                                <option value="heavy-civil-works">Heavy Civil Works</option>
                                <option value="design-build">Design Build</option>
                                <option value="equipment">Equipment</option>
                                <option value="safety">Safety</option>
                                <option value="planning">Planning</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Description</label>
                        <textarea name="description" rows="4" placeholder="Briefly describe what this service entails..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Key Features (One per line)</label>
                        <textarea id="features-input" rows="5" placeholder="Feature 1&#10;Feature 2&#10;Feature 3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none"></textarea>
                        <div id="features-hidden"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 rounded border-gray-300 text-[#001d3d] focus:ring-[#001d3d]">
                    <span class="text-sm font-semibold text-[#001d3d]">Activate this service (Visible on site)</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('admin.services.index') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-600 font-semibold rounded-lg hover:bg-gray-50 transition-all text-sm">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">Save Service</button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const input = document.getElementById('features-input').value;
        const hiddenContainer = document.getElementById('features-hidden');
        hiddenContainer.innerHTML = '';
        input.split('\n').filter(line => line.trim() !== '').forEach(line => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'features[]';
            hiddenInput.value = line.trim();
            hiddenContainer.appendChild(hiddenInput);
        });
    });
</script>
@endpush
@endsection
