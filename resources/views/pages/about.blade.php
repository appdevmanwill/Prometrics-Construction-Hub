<x-layouts.app title="About Us">
    <!-- Hero Section -->
    <section class="relative pt-20 pb-32 overflow-hidden bg-pch-navy">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <h1 class="text-5xl lg:text-7xl font-extrabold text-white mb-6 font-display">
                    {!! content('about.hero.title', 'Our Story') !!}
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                    {!! content('about.hero.desc', 'Prometrics Construction Hub is more than a building firm. We are architects of progress, engineering the future of Nigerian infrastructure with mathematical precision.') !!}
                </p>
            </div>
        </div>
    </section>

    <!-- History & Identity -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-0.5 bg-pch-navy"></div>
                        <span class="text-xs font-bold uppercase tracking-widest text-pch-navy">Established 2018</span>
                    </div>
                    <h2 class="text-4xl font-bold text-pch-navy mb-8 font-display">{!! content('about.history.title', 'Building with Integrity since April 2018') !!}</h2>
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>{!! content('about.history.desc', 'Prometrics Construction Hub was formally established on April 19th, 2018...') !!}</p>
                    </div>
                    
                    @if($founder)
                    <div class="mt-10 p-6 bg-gray-50 rounded-xl border-l-4 border-pch-grey">
                        <p class="text-sm italic text-pch-navy">
                            "Precision is not just a goal at Prometrics; it is our baseline. Every brick laid and every beam cast is a testament to our commitment to the Nigerian skyline."
                        </p>
                        <p class="mt-4 text-xs font-bold uppercase text-gray-500">- {{ $founder->name }}, {{ $founder->role }}</p>
                    </div>
                    @endif
                </div>
                <div class="mt-16 lg:mt-0 relative">
                    <img src="{{ media_url($siteSettings->about_image_path, 'images/about_hero.png') }}" alt="Prometrics Headquarters" class="rounded-2xl shadow-2xl relative z-10">
                    <div class="absolute -bottom-10 -right-10 bg-pch-navy p-10 rounded-2xl shadow-xl z-20 text-white hidden md:block">
                        <div class="text-4xl font-bold text-pch-grey mb-2">6+</div>
                        <div class="text-sm font-medium text-gray-400">Years of Engineering<br>Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision, Values -->
    <section class="py-24 bg-[#F8F9FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="bg-white p-12 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-pch-navy/10 rounded-lg flex items-center justify-center mb-8">
                        <svg class="w-6 h-6 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-pch-navy mb-4 font-display">{!! content('about.mission.title', 'Our Mission') !!}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        {!! content('about.mission.desc', 'To transform architectural visions into enduring realities through innovative engineering, ethical practices, and an unwavering commitment to structural safety.') !!}
                    </p>
                </div>
                <div class="bg-white p-12 rounded-2xl shadow-sm hover:shadow-md transition-shadow border-t-4 border-pch-grey">
                    <div class="w-12 h-12 bg-pch-navy/10 rounded-lg flex items-center justify-center mb-8">
                        <svg class="w-6 h-6 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-pch-navy mb-4 font-display">{!! content('about.vision.title', 'Our Vision') !!}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        {!! content('about.vision.desc', 'To be the most trusted name in Nigerian infrastructure, setting the global benchmark for technical precision and sustainable development.') !!}
                    </p>
                </div>
                <div class="bg-white p-12 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-pch-navy/10 rounded-lg flex items-center justify-center mb-8">
                        <svg class="w-6 h-6 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-pch-navy mb-4 font-display">Core Values</h3>
                    <ul class="text-gray-500 text-sm space-y-3">
                        <li class="flex items-center"><span class="w-1.5 h-1.5 bg-pch-navy rounded-full mr-2"></span> Integrity in Reporting</li>
                        <li class="flex items-center"><span class="w-1.5 h-1.5 bg-pch-navy rounded-full mr-2"></span> Technical Excellence</li>
                        <li class="flex items-center"><span class="w-1.5 h-1.5 bg-pch-navy rounded-full mr-2"></span> Safety Without Compromise</li>
                        <li class="flex items-center"><span class="w-1.5 h-1.5 bg-pch-navy rounded-full mr-2"></span> Client-Centric Innovation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Safety & Compliance -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <h2 class="text-4xl font-bold text-pch-navy mb-4 font-display">{!! content('about.safety.title', 'Safety & Compliance Standards') !!}</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                {!! content('about.safety.desc', 'Our operations are governed by the highest international safety protocols, ensuring every project site is a secure environment.') !!}
            </p>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="flex flex-col items-center text-center p-8 border border-gray-100 rounded-xl">
                    <div class="text-3xl font-bold text-pch-navy mb-2">ISO 9001</div>
                    <div class="text-xs font-bold text-pch-navy uppercase tracking-wider">Quality Management</div>
                </div>
                <div class="flex flex-col items-center text-center p-8 border border-gray-100 rounded-xl">
                    <div class="text-3xl font-bold text-pch-navy mb-2">ISO 45001</div>
                    <div class="text-xs font-bold text-pch-navy uppercase tracking-wider">Health & Safety</div>
                </div>
                <div class="flex flex-col items-center text-center p-8 border border-gray-100 rounded-xl">
                    <div class="text-3xl font-bold text-pch-navy mb-2">COREN</div>
                    <div class="text-xs font-bold text-pch-navy uppercase tracking-wider">Engineering Reg.</div>
                </div>
                <div class="flex flex-col items-center text-center p-8 border border-gray-100 rounded-xl">
                    <div class="text-3xl font-bold text-pch-navy mb-2">NIQS</div>
                    <div class="text-xs font-bold text-pch-navy uppercase tracking-wider">Quantity Surveying</div>
                </div>
            </div>
            
            <div class="mt-16 p-10 bg-pch-navy rounded-2xl text-center">
                <h3 class="text-xl font-bold text-white mb-4">Comprehensive Insurance Coverage</h3>
                <p class="text-gray-400 text-sm max-w-2xl mx-auto">
                    Every Prometrics project is backed by comprehensive Professional Indemnity and Public Liability insurance, providing our clients with total peace of mind throughout the construction lifecycle.
                </p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-[#F8F9FA]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-pch-navy mb-12 text-center font-display">Frequently Asked Questions</h2>
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-xl shadow-sm">
                    <h3 class="text-lg font-bold text-pch-navy mb-3">How do you ensure project timelines are met?</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        We utilize advanced BIM (Building Information Modeling) and ERP systems to track project progress in real-time. This allows us to identify potential bottlenecks early and adjust resources accordingly.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm">
                    <h3 class="text-lg font-bold text-pch-navy mb-3">Do you handle project permits and approvals?</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Yes, our structural team coordinates directly with Lagos State and Federal regulatory bodies to ensure all necessary building permits and structural stability certificates are obtained before and after construction.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm">
                    <h3 class="text-lg font-bold text-pch-navy mb-3">What kind of warranty do you provide on structures?</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Prometrics provides a standard 10-year structural warranty on all major developments, alongside individual manufacturer warranties on specialized materials and equipment installed.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-pch-navy text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-4xl font-bold mb-6 font-display">Interested in a Collaboration?</h2>
            <p class="text-gray-400 mb-10 text-lg">Let us bring our expertise to your next structural challenge.</p>
            <a href="{{ route('contact') }}" class="inline-flex px-10 py-4 bg-white text-pch-navy font-bold rounded-lg hover:bg-gray-100 transition-all">
                Download Company Profile
            </a>
        </div>
    </section>
</x-layouts.app>
