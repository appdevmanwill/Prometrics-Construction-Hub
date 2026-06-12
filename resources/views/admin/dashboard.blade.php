@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Projects Overview</h2>
            <p class="text-gray-500 mt-1 font-medium text-sm">Jan 1 - Sep 30, 2026</p>
        </div>
        <div class="flex items-center space-x-4">
            <select class="bg-white border border-gray-200 text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-lg outline-none text-gray-600 shadow-sm focus:ring-1 focus:ring-[#001d3d]">
                <option>Jan 1 - Sep 30, 2026</option>
                <option>Active Projects Only</option>
                <option>Show All Milestones</option>
            </select>
            <a href="{{ route('home') }}" target="_blank" class="px-5 py-2.5 bg-[#001d3d] text-white rounded-lg font-semibold hover:bg-[#1a3250] transition-all flex items-center space-x-2 shadow-sm text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                <span>View Website</span>
            </a>
        </div>
    </header>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Active Projects -->
        <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Active Projects</p>
            <h3 class="text-4xl font-extrabold text-[#001d3d] font-display">{{ \App\Models\Project::count() }}</h3>
            <p class="text-xs text-green-600 font-bold mt-2 flex items-center space-x-1">
                <span>+5.2%</span>
                <span class="text-gray-400 font-medium font-sans">v.s. last month</span>
            </p>
        </div>

        <!-- Card 2: Active Services -->
        <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Active Services</p>
            <h3 class="text-4xl font-extrabold text-[#001d3d] font-display">{{ \App\Models\Service::where('is_active', true)->count() }}</h3>
            <p class="text-xs text-blue-600 font-bold mt-2 flex items-center space-x-1">
                <span>100%</span>
                <span class="text-gray-400 font-medium font-sans">service utilization</span>
            </p>
        </div>

        <!-- Card 3: New Inquiries -->
        <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Unread Inquiries</p>
            <h3 class="text-4xl font-extrabold text-[#001d3d] font-display">{{ \App\Models\Inquiry::where('status', 'new')->count() }}</h3>
            <p class="text-xs text-[#EAB308] font-bold mt-2 flex items-center space-x-1">
                <span>Pending</span>
                <span class="text-gray-400 font-medium font-sans">immediate response</span>
            </p>
        </div>

        <!-- Card 4: Inventory Items -->
        <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Inventory Items</p>
            <h3 class="text-4xl font-extrabold text-[#001d3d] font-display">{{ \App\Models\Inventory::count() }}</h3>
            <p class="text-xs text-indigo-600 font-bold mt-2 flex items-center space-x-1">
                <span>Stable</span>
                <span class="text-gray-400 font-medium font-sans">fully equipped status</span>
            </p>
        </div>
    </div>

    <!-- Charts and Progress Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Site Traffic Graph Card (2-columns) -->
        <div class="lg:col-span-2 bg-white rounded-xl p-8 border border-gray-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display">
                    Weekly Inquiry Trend
                </h4>
                <div class="flex items-center space-x-4 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                    <span class="flex items-center space-x-1.5"><span class="w-2.5 h-2.5 bg-[#001d3d] rounded-full inline-block"></span><span>Submissions</span></span>
                </div>
            </div>
            <!-- Elegant Simulated Line Graph -->
            <div class="h-64 flex items-end justify-between relative px-2 border-b border-gray-100">
                <!-- Grid Lines -->
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-0.5">
                    <div class="w-full border-t border-gray-100/70"></div>
                    <div class="w-full border-t border-gray-100/70"></div>
                    <div class="w-full border-t border-gray-100/70"></div>
                    <div class="w-full border-t border-gray-100/70"></div>
                </div>
                <!-- Interactive simulated bars/peaks mirroring the mockup line -->
                @foreach($inquiryTrend as $item)
                    @php $height = max(8, round(($item['count'] / $maxInquiryCount) * 100)); @endphp
                    <div class="flex-1 flex justify-center items-end space-x-1.5 h-full z-10 relative group">
                        <div class="w-6 bg-[#001d3d] rounded-t-sm transition-all duration-700 hover:opacity-80" style="height: {{ $height }}%">
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-[#001d3d] text-white text-[9px] font-bold px-2 py-1 rounded shadow opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-20">
                                {{ $item['count'] }} Inquiries
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between mt-4 text-[10px] font-bold uppercase tracking-wider text-gray-400 px-4">
                @foreach($inquiryTrend as $item)
                    <span>{{ $item['label'] }}</span>
                @endforeach
            </div>
        </div>

        <!-- Inquiry Classification -->
        <div class="bg-white rounded-xl p-8 border border-gray-200 shadow-sm flex flex-col justify-between">
            <h4 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">
                Inquiry Classification
            </h4>
            <div class="space-y-6">
                @php $maxType = max(1, $inquiryTypes->max() ?: 0); @endphp
                @foreach(['Quotes' => ['bg-green-500', 'text-green-600'], 'Rentals' => ['bg-blue-500', 'text-blue-600'], 'General' => ['bg-[#EAB308]', 'text-[#B7791F]']] as $label => $classes)
                    @php
                        $total = (int) ($inquiryTypes[$label] ?? 0);
                        $width = max(5, round(($total / $maxType) * 100));
                    @endphp
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-xs font-semibold">
                            <span class="text-gray-700">{{ $label }}</span>
                            <span class="{{ $classes[1] }} font-bold">{{ $total }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $classes[0] }} rounded-full" style="width: {{ $width }}%"></div>
                        </div>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Website submissions</p>
                    </div>
                @endforeach
            </div>
            <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-gray-400 mt-6">
                <span>Lead Intake</span>
                <span class="text-gray-600 flex items-center space-x-1.5"><span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span><span>Live</span></span>
            </div>
        </div>
    </div>

    <!-- Switchboard and Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Switchboard Controller styled like Equipment Config -->
        @if(auth()->user()->isSuperAdmin())
        <div class="lg:col-span-2 bg-white rounded-xl p-8 border border-gray-200 shadow-sm">
            <h4 class="text-base font-bold mb-6 text-[#001d3d] uppercase tracking-wider font-display flex items-center justify-between">
                <span>Equipment Status & Config</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest font-sans">Module Controller</span>
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach([
                    'show_hero' => 'Hero Section Controller',
                    'show_estimator' => 'Material Estimator Controller',
                    'show_projects' => 'Projects Showcase Controller',
                    'show_services' => 'Service Catalog Controller',
                    'show_rentals' => 'Equipment Rentals Controller',
                    'show_team' => 'Personnel Profiles Controller',
                    'show_contact_form' => 'Contact Form Controller',
                    'maintenance_mode' => 'System Maintenance Mode'
                ] as $field => $label)
                    <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-150 rounded-xl hover:border-[#001d3d]/30 transition-all group">
                        <div class="pl-1">
                            <p class="font-bold text-[#001d3d] text-sm">{{ $label }}</p>
                            <p class="text-[9px] text-gray-400 uppercase tracking-wider font-semibold mt-0.5">Hardware & State Link</p>
                        </div>
                        <button onclick="toggleSetting('{{ $field }}')" id="btn-{{ $field }}" 
                                class="w-14 h-8 rounded-full relative transition-all outline-none shrink-0 {{ $settings->$field ? 'bg-[#001d3d]' : 'bg-gray-200' }}">
                            <div id="thumb-{{ $field }}" class="w-6 h-6 bg-white rounded-full absolute top-1 transition-all {{ $settings->$field ? 'right-1' : 'left-1' }} shadow-sm"></div>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Administrative activity column -->
        <div class="{{ auth()->user()->isSuperAdmin() ? '' : 'lg:col-span-3' }} bg-white border border-gray-200 rounded-xl p-8 shadow-sm flex flex-col justify-between h-full">
            <div>
                <h4 class="text-base font-bold mb-6 text-[#001d3d] uppercase tracking-wider font-display">Administrative Activity</h4>
                <div class="space-y-6">
                    @forelse(\App\Models\AuditLog::latest()->take(5)->get() as $log)
                        <div class="flex space-x-3 items-start">
                            <div class="w-1.5 h-1.5 bg-[#EAB308] rounded-full mt-1.5 shrink-0"></div>
                            <div>
                                <p class="text-xs font-bold text-gray-700 leading-snug">{{ $log->action }}</p>
                                <p class="text-[9px] text-gray-400 uppercase tracking-wider font-semibold mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="flex space-x-3 items-center py-4">
                            <div class="w-1.5 bg-gray-200 rounded-full h-6 shrink-0"></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400">No recent administrative logs</p>
                                <p class="text-[9px] text-gray-400 uppercase tracking-wider font-bold">System Idle</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.audit-logs.index') }}" class="block text-center mt-6 pt-4 border-t border-gray-100 text-[10px] font-bold uppercase tracking-wider text-gray-400 hover:text-[#001d3d] transition-colors">View System Logs</a>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleSetting(field) {
        const btn = document.getElementById(`btn-${field}`);
        const thumb = document.getElementById(`thumb-${field}`);
        
        axios.post('{{ route('admin.settings.toggle') }}', { field: field })
            .then(res => {
                if (res.data.state) {
                    btn.classList.remove('bg-gray-200');
                    btn.classList.add('bg-[#001d3d]');
                    thumb.classList.remove('left-1');
                    thumb.classList.add('right-1');
                } else {
                    btn.classList.remove('bg-[#001d3d]');
                    btn.classList.add('bg-gray-200');
                    thumb.classList.remove('right-1');
                    thumb.classList.add('left-1');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Failed to update setting.');
            });
    }
</script>
@endpush
