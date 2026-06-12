<x-layouts.app :title="$siteSettings->site_name ?? 'Home'">
    
    @if($siteSettings->show_hero)
    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-16 pb-24 lg:pt-24 lg:pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <div class="lg:col-span-6">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-0.5 bg-pch-grey"></div>
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-500">BUILDING DREAMS, BRICK BY BRICK</span>
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-pch-navy leading-[1.1] mb-8 font-display">
                        {{ $siteSettings->hero_title ?? 'Strong Foundations for Tomorrow' }}
                    </h1>
                    <div class="flex items-center space-x-4 mb-8">
                        <span class="px-3 py-1 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-full border border-pch-navy/10">Established 2018</span>
                        <span class="px-3 py-1 bg-pch-grey/5 text-pch-grey text-xs font-bold rounded-full border border-pch-grey/10">Roots Extending 15+ Years</span>
                        <span class="px-3 py-1 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-full border border-pch-navy/10">BN 2598561</span>
                    </div>
                    <p class="text-lg text-gray-600 leading-relaxed max-w-xl mb-10">
                        {{ $siteSettings->hero_subtitle ?? 'Prometrics Construction Hub defines the skyline, turning complex architectural blueprints into enduring structural realities with unparalleled precision and integrity.' }}
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="{{ $siteSettings->hero_cta_link ?? '#services' }}" class="inline-flex justify-center items-center px-8 py-4 bg-pch-navy text-white font-bold rounded-lg hover:bg-pch-navy-dark transition-all shadow-lg shadow-pch-grey/20">
                            {{ $siteSettings->hero_cta_text ?? 'Explore Our Services' }}
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex justify-center items-center px-8 py-4 border-2 border-pch-navy text-pch-navy font-bold rounded-lg hover:bg-pch-navy hover:text-white transition-all">
                            Book Consultation
                        </a>
                    </div>
                </div>
                <div class="mt-16 lg:mt-0 lg:col-span-6">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-pch-navy/10 rounded-full blur-2xl"></div>
                        <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-pch-navy/5 rounded-full blur-3xl"></div>
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-[1.02] transition-transform duration-500">
                            <img src="{{ media_url($siteSettings->hero_image_path, 'images/hero.png') }}" alt="Modern Architectural Building" class="w-full h-auto object-cover aspect-[4/5]">
                            <div class="absolute inset-0 bg-gradient-to-t from-pch-navy/40 to-transparent"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Core Mandate Section (Always Visible for SEO/Brand) -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <h2 class="text-4xl font-bold text-pch-navy mb-4 font-display">{!! content('home.mandate.title', 'Our Core Mandate') !!}</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                {!! content('home.mandate.desc', 'We operate on a foundation of absolute integrity, ensuring every structural element we deploy meets the highest threshold of safety and longevity.') !!}
            </p>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-10 rounded-xl border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="w-14 h-14 bg-indigo-50 rounded-lg flex items-center justify-center mb-8 group-hover:bg-pch-navy/10 transition-colors">
                        <svg class="w-6 h-6 text-pch-navy group-hover:text-pch-navy transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-pch-navy mb-4 font-display">{!! content('home.mandate.card1.title', 'Unwavering Reliability') !!}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        {!! content('home.mandate.card1.desc', 'We deliver on exact timelines and rigid budgets. Our project management framework ensures that promises made are structures delivered.') !!}
                    </p>
                </div>
                <!-- Card 2 (Featured) -->
                <div class="bg-pch-navy p-10 rounded-xl shadow-2xl transform md:-translate-y-4">
                    <div class="w-14 h-14 bg-white/10 rounded-lg flex items-center justify-center mb-8">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4 font-display">{!! content('home.mandate.card2.title', 'Structural Integrity') !!}</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        {!! content('home.mandate.card2.desc', 'Beyond physical materials, we build relationships anchored in transparency. Honest reporting, ethical sourcing, and straightforward communication are non-negotiable.') !!}
                    </p>
                </div>
                <!-- Card 3 -->
                <div class="bg-white p-10 rounded-xl border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="w-14 h-14 bg-pch-grey/10 rounded-lg flex items-center justify-center mb-8 group-hover:bg-pch-navy/10 transition-colors">
                        <svg class="w-6 h-6 text-pch-navy group-hover:text-pch-navy transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4a2 2 0 114 0v1a2 2 0 11-4 0V4zM4 14a2 2 0 114 0v1a2 2 0 11-4 0v-1zM17 14a2 2 0 114 0v1a2 2 0 11-4 0v-1z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 11V7a5 5 0 0110 0v4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-pch-navy mb-4 font-display">{!! content('home.mandate.card3.title', 'Technical Precision') !!}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        {!! content('home.mandate.card3.desc', 'Leveraging the latest in BIM modeling and smart materials, we eliminate margins of error before ground is even broken.') !!}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Strategic Approach Section -->
    <section class="py-24 bg-pch-navy text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-0.5 bg-pch-grey"></div>
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-400">THE PCH METHODOLOGY</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold mb-8 font-display">{!! content('home.approach.title', 'A Legacy of Precision Built Over Decades') !!}</h2>
                    <p class="text-gray-400 mb-10 leading-relaxed text-lg">
                        {!! content('home.approach.desc', 'While our formal identity as Prometrics Construction Hub was established in 2018, our collective engineering heritage spans decades of complex structural deployment across the Nigerian landscape.') !!}
                    </p>
                    
                    <div class="space-y-8">
                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-pch-grey text-sm">01</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">{!! content('home.approach.step1.title', 'Pre-Construction Intelligence') !!}</h4>
                                <p class="text-gray-500 text-sm">{!! content('home.approach.step1.desc', 'Every project begins with rigorous soil analysis, BIM modeling, and environmental impact assessments to ensure zero-failure execution.') !!}</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-pch-grey text-sm">02</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">{!! content('home.approach.step2.title', 'Material Integrity Management') !!}</h4>
                                <p class="text-gray-500 text-sm">{!! content('home.approach.step2.desc', 'We maintain a strict supply chain audit, sourcing only industrial-grade reinforcements and high-performance concrete mixes.') !!}</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-pch-grey text-sm">03</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">{!! content('home.approach.step3.title', 'Structural Quality Assurance') !!}</h4>
                                <p class="text-gray-500 text-sm">{!! content('home.approach.step3.desc', 'Continuous monitoring and multi-stage inspections define our on-site culture, ensuring every brick and beam meets elite standards.') !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-16 lg:mt-0 relative">
                    <div class="absolute inset-0 bg-pch-navy transform scale-110 blur-3xl opacity-50"></div>
                    <div class="relative grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <img src="{{ media_url(content('home.approach.img1'), 'images/approach1.png') }}" alt="Engineering Detail" class="rounded-xl shadow-2xl grayscale hover:grayscale-0 transition-all duration-500">
                            <img src="{{ media_url(content('home.approach.img2'), 'images/approach2.png') }}" alt="Site Blueprint" class="rounded-xl shadow-2xl transform translate-x-4">
                        </div>
                        <div class="space-y-6 pt-12">
                            <img src="{{ media_url(content('home.approach.img3'), 'images/approach3.png') }}" alt="Construction Supervision" class="rounded-xl shadow-2xl">
                            <img src="{{ media_url(content('home.approach.img4'), 'images/approach4.png') }}" alt="Structural Steel" class="rounded-xl shadow-2xl transform -translate-x-4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($siteSettings->show_projects && $featuredProjects->count() > 0)
    <!-- Featured Projects Section -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-0.5 bg-pch-navy"></div>
                        <span class="text-xs font-bold uppercase tracking-widest text-pch-navy">{!! content('home.projects.subtitle', 'Our Portfolio') !!}</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-pch-navy font-display">{!! content('home.projects.title', 'Featured Projects') !!}</h2>
                </div>
                <a href="{{ route('projects') }}" class="mt-6 md:mt-0 inline-flex items-center text-pch-navy font-bold hover:translate-x-2 transition-transform">
                    <span>View All Completed Works</span>
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featuredProjects as $project)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 px-3 py-1 bg-pch-navy text-white text-[10px] font-bold uppercase tracking-wider rounded">{{ $project->category }}</div>
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl font-bold text-pch-navy mb-2 font-display">{{ $project->title }}</h3>
                            <p class="text-gray-500 text-xs flex items-center mb-4">
                                <svg class="w-3 h-3 mr-1 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                {{ $project->location }}
                            </p>
                            <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center text-pch-navy font-bold text-xs group/link">
                                View Details 
                                <svg class="ml-2 w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($siteSettings->show_services)
    <!-- Planning / Dream Home Section -->
    <section class="py-24 bg-white overflow-hidden border-t border-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="relative">
                        <img src="{{ media_url(content('home.services.img'), 'assets/images/services/structural-engineering.png') }}" alt="Construction Excellence" class="rounded-2xl shadow-2xl relative z-10">
                        <div class="absolute -top-6 -left-6 w-32 h-32 bg-pch-navy/10 rounded-full blur-2xl"></div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-pch-navy/5 rounded-full blur-3xl"></div>
                        
                        <!-- Floating Badge -->
                        <div class="absolute bottom-10 -left-10 bg-white p-6 rounded-xl shadow-xl z-20 hidden md:block border border-gray-100">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-pch-navy rounded-full flex items-center justify-center text-white">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-pch-navy">100% Guaranteed</p>
                                    <p class="text-xs text-gray-500">Quality Structural Delivery</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-0.5 bg-pch-navy"></div>
                        <span class="text-xs font-bold uppercase tracking-widest text-pch-navy">{!! content('home.services.subtitle', 'What We Offer') !!}</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-pch-navy mb-8 font-display">{!! content('home.services.title', 'Professional Services') !!}</h2>
                    <p class="text-gray-600 mb-10 leading-relaxed">
                        {!! content('home.services.desc', 'At Prometrics Construction Hub, we combine decades of engineering expertise with a modern approach to planning and execution.') !!}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8 mb-12">
                        @forelse($services as $service)
                            <div class="flex items-start space-x-4 group">
                                <div class="w-10 h-10 bg-gray-50 rounded-lg flex items-center justify-center text-pch-navy group-hover:bg-pch-navy group-hover:text-white transition-all shrink-0">
                                    {!! service_icon_svg($service->icon) !!}
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-pch-navy uppercase tracking-wide mb-1">{{ $service->title }}</h4>
                                    <p class="text-xs text-gray-400 line-clamp-1">{{ $service->description }}</p>
                                </div>
                            </div>
                        @empty
                            <!-- Static Elite Services for Premium Feel when DB is empty -->
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-pch-navy/5 rounded-lg flex items-center justify-center text-pch-navy shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-pch-navy uppercase tracking-wide mb-1">Structural Engineering</h4>
                                    <p class="text-xs text-gray-400">High-rise & industrial framework deployment.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-pch-navy/5 rounded-lg flex items-center justify-center text-pch-navy shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2m0 0V7a2 2 0 012-2h2a2 2 0 012 2m-6 13V7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-pch-navy uppercase tracking-wide mb-1">Industrial Rentals</h4>
                                    <p class="text-xs text-gray-400">Elite heavy-duty machinery & technical equipment.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-pch-navy/5 rounded-lg flex items-center justify-center text-pch-navy shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-pch-navy uppercase tracking-wide mb-1">Project Management</h4>
                                    <p class="text-xs text-gray-400">Turnkey solutions for complex infrastructure.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-pch-navy/5 rounded-lg flex items-center justify-center text-pch-navy shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-pch-navy uppercase tracking-wide mb-1">MEP Systems</h4>
                                    <p class="text-xs text-gray-400">Integrated mechanical, electrical & plumbing.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('services') }}" class="inline-flex items-center space-x-2 text-pch-navy font-bold hover:translate-x-2 transition-transform">
                        <span>View All Services</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if($siteSettings->show_team)
    <!-- Team Section -->
    <section class="py-24 bg-[#F8F9FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
            <h2 class="text-4xl font-bold text-pch-navy mb-2 font-display">{!! content('home.team.title', 'The Architects of Execution') !!}</h2>
            <p class="text-gray-600">{!! content('home.team.desc', 'Led by industry veterans, engineered by innovators.') !!}</p>
            <div class="w-20 h-1 bg-gray-200 mt-8"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                @forelse($teamMembers as $member)
                    <div class="flex flex-col lg:flex-row bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="lg:w-1/2">
                            <img src="{{ media_url($member->image_path, 'images/placeholder.png') }}" alt="{{ $member->name }}" class="w-full h-full object-cover aspect-square">
                        </div>
                        <div class="lg:w-1/2 p-8 lg:p-10 flex flex-col justify-center">
                            <span class="text-xs font-bold text-pch-navy uppercase tracking-widest mb-2">{{ $member->role }}</span>
                            <h3 class="text-2xl font-bold text-pch-navy mb-4 font-display">{{ $member->name }}</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">
                                {{ $member->bio }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400">Our leadership team information is being updated.</p>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    @if($siteSettings->show_contact_form)
    <!-- Call to Action -->
    <section class="py-20 bg-pch-navy text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-4xl font-bold mb-6 font-display">{!! content('home.cta.title', 'Ready to build your vision?') !!}</h2>
            <p class="text-gray-400 mb-10 text-lg">{!! content('home.cta.desc', 'Our team of experts is ready to assist you with precision engineering and world-class construction services.') !!}</p>
            <a href="{{ route('contact') }}" class="inline-flex px-10 py-4 bg-white text-pch-navy font-bold rounded-lg hover:bg-gray-100 transition-all">
                Initiate Project Consultation
            </a>
        </div>
    </section>
    @endif
</x-layouts.app>
