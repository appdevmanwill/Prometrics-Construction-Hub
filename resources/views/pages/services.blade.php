<x-layouts.app title="Expert Services">
    <!-- Services Hero -->
    <section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
        <img src="{{ media_url(content('services.hero.img'), 'assets/images/services/heavy-civil-works.png') }}" alt="Construction Site" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-pch-navy/60 backdrop-blur-[2px]"></div>
        <div class="relative z-10 text-center px-4">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 font-display tracking-tight uppercase leading-tight max-w-4xl mx-auto">
                {!! content('services.hero.title', 'Our Engineering Capabilities') !!}
            </h1>
            <p class="text-white/80 text-lg max-w-2xl mx-auto mb-10">
                {!! content('services.hero.desc', 'We deliver precision-engineered construction solutions for enterprise and residential projects. Reliability, safety, and architectural integrity are built into every project we undertake.') !!}
            </p>
            <a href="{{ route('quote') }}" class="inline-flex px-10 py-4 bg-white text-pch-navy font-bold rounded-lg hover:bg-gray-100 transition-all group">
                Request a Quote
                <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-16">
                <h2 class="text-3xl font-bold text-pch-navy font-display mb-2">Our Services</h2>
                <p class="text-gray-500">Expertise across all phases of structural development.</p>
            </div>            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse ($services as $service)
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 hover:border-pch-grey/30 hover:shadow-2xl hover:shadow-pch-navy/5 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center text-pch-navy mb-8 group-hover:bg-pch-navy group-hover:text-white transition-all">
                            {!! service_icon_svg($service->icon) !!}
                        </div>
                        <h3 class="text-xl font-bold text-pch-navy mb-4 font-display">{{ $service->title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-6">
                            {{ $service->description }}
                        </p>
                        
                        @if($service->features)
                        <div class="space-y-2 pt-6 border-t border-gray-50">
                            @foreach($service->features as $feature)
                            <div class="flex items-center space-x-2 text-xs font-bold text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-pch-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span>{{ $feature }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-gray-400">
                        Our services catalog is currently being updated. Please check back soon.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Planning Section -->
    <section class="py-24 bg-pch-navy text-white overflow-hidden relative">
        <div class="absolute inset-0 opacity-10">
            <img src="{{ media_url(content('services.blueprint.img'), 'images/blueprint.png') }}" alt="Blueprint Pattern" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-bold font-display mb-8">Our <span class="text-pch-grey">Planning</span> Methodology</h2>
                    <p class="text-gray-400 mb-12 max-w-lg">
                        We don't just build; we orchestrate. Our planning phase is where structural integrity meets operational efficiency.
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @php
                            $plans = [
                                'Modern Equipment', 'Modern Planning', 'Scheduled Task',
                                'Energetic Work', 'Super Solution', 'Skilled Worker'
                            ];
                        @endphp
                        @foreach ($plans as $plan)
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-pch-grey rounded-sm rotate-45"></div>
                                <span class="text-sm font-semibold tracking-wide text-gray-200 uppercase">{{ $plan }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="relative">
                    <div class="bg-pch-navy p-1 rounded-2xl rotate-3 transform hover:rotate-0 transition-transform duration-500">
                        <img src="{{ media_url(content('services.planning.img'), 'assets/images/services/design-build.png') }}" alt="Planning" class="rounded-2xl shadow-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Equipment Rentals -->
    <section class="py-24 bg-gray-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-pch-navy font-display mb-2">Equipment Rentals</h2>
                    <p class="text-gray-500">Professional-grade tools available for daily dispatch.</p>
                </div>
                <a href="{{ route('rentals') }}" class="inline-flex items-center text-sm font-bold text-pch-navy hover:underline">
                    View Rentals & Machinery →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $rentals = [
                        ['name' => 'Heavy-Duty Shovel', 'type' => 'Industrial Grade', 'img' => 'shovel.png'],
                        ['name' => 'Sledge Hammer', 'type' => 'Reinforced Steel', 'img' => 'sledge.png'],
                        ['name' => 'Industrial Digger', 'type' => 'Ground Excavation', 'img' => 'digger.png'],
                        ['name' => 'Wheel Barrow', 'type' => 'High Capacity', 'img' => 'wheelbarrow.png'],
                        ['name' => 'Extension Ladder', 'type' => 'Aluminum, 24ft', 'img' => 'ladder.png'],
                        ['name' => 'Head Pan', 'type' => 'Galvanized Steel', 'img' => 'headpan.png'],
                    ];
                @endphp

                @foreach ($rentals as $rental)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group border border-gray-100">
                        <div class="p-8 bg-gray-50 relative flex items-center justify-center min-h-[240px]">
                            <span class="absolute top-4 right-4 bg-pch-navy text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">Available</span>
                            <div class="w-32 h-32 bg-gray-200/50 rounded-full blur-2xl absolute"></div>
                            <img src="{{ asset('images/' . $rental['img']) }}" alt="{{ $rental['name'] }}" class="w-full h-40 object-contain relative z-10 group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-8">
                            <h4 class="font-bold text-pch-navy text-lg mb-1">{{ $rental['name'] }}</h4>
                            <p class="text-xs text-pch-navy font-bold uppercase tracking-widest">{{ $rental['type'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
