<x-layouts.app title="Request a Quote">
    <div class="bg-white">
        <!-- Hero Section -->
        <div class="relative bg-pch-navy py-24 overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 L100 0 L100 100 Z" fill="white"></path>
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <h1 class="text-white text-sm font-bold uppercase tracking-[0.3em] mb-6">{!! content('quote.hero.title', 'Engineered Cost Optimization') !!}</h1>
                <p class="text-4xl md:text-6xl font-extrabold text-white font-display leading-tight mb-8">
                    {!! content('quote.hero.desc', 'Request a <br><span class="text-pch-grey">Project Quote</span>') !!}
                </p>
                <div class="w-24 h-1.5 bg-pch-grey mx-auto rounded-full"></div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20 pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Quote Request Form -->
                <div class="lg:col-span-8">
                    <div class="bg-white rounded-3xl shadow-2xl shadow-pch-navy/5 border border-gray-100 p-8 md:p-16">
                        @if(session('success'))
                            <div class="mb-10 p-6 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl flex items-center space-x-4">
                                <div class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold">Quote Request Submitted</p>
                                    <p class="text-sm opacity-80">{{ session('success') }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="mb-12">
                            <h2 class="text-3xl font-bold text-pch-navy font-display mb-4">Project Parameters</h2>
                            <p class="text-gray-500">Provide the technical and logisitcal specifications of your project to receive a detailed cost proposal.</p>
                        </div>

                        <form action="{{ route('quote.submit') }}" method="POST" class="space-y-8">
                            @csrf
                            <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            
                            <!-- Contact Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Full Name *</label>
                                    <input type="text" name="name" required placeholder="John Doe" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Phone Number *</label>
                                    <input type="tel" name="phone" required placeholder="+234 813 581 9222" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Email Address *</label>
                                    <input type="email" name="email" required placeholder="john@example.com" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Company Name (Optional)</label>
                                    <input type="text" name="company" placeholder="Acme Construction Ltd" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                            </div>

                            <hr class="border-gray-100 my-8">

                            <!-- Project Metadata -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Project Type *</label>
                                    <select name="project_type" required class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select Project Type</option>
                                        <option value="Residential Construction">Residential Construction</option>
                                        <option value="Commercial Construction">Commercial Construction</option>
                                        <option value="Industrial & Infrastructure">Industrial & Infrastructure</option>
                                        <option value="Renovation & Remodeling">Renovation & Remodeling</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Estimated Budget Range *</label>
                                    <select name="budget_range" required class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select Budget Range</option>
                                        <option value="Under NGN 5 Million">Under NGN 5 Million</option>
                                        <option value="NGN 5 Million - NGN 20 Million">NGN 5 Million - NGN 20 Million</option>
                                        <option value="NGN 20 Million - NGN 50 Million">NGN 20 Million - NGN 50 Million</option>
                                        <option value="NGN 50 Million - NGN 100 Million">NGN 50 Million - NGN 100 Million</option>
                                        <option value="Above NGN 100 Million">Above NGN 100 Million</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Desired Timeline *</label>
                                    <select name="timeline" required class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select Timeline</option>
                                        <option value="Immediate (Within 30 Days)">Immediate (Within 30 Days)</option>
                                        <option value="1 to 3 Months">1 to 3 Months</option>
                                        <option value="3 to 6 Months">3 to 6 Months</option>
                                        <option value="Planning & Feasibility Stage">Planning & Feasibility Stage</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Project Site Location / Address *</label>
                                    <input type="text" name="location" required placeholder="Sabo-Yaba, Lagos" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                            </div>

                            <hr class="border-gray-100 my-8">

                            <!-- Required Services (Checkboxes) -->
                            <div class="space-y-4">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Select Construction Services Required *</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                    @foreach([
                                        'Blueprint & Engineering', 'Bricklaying', 'Roofing', 
                                        'Demolishing', 'Remodeling', 'Painting', 
                                        'Tiling', 'Flooring', 'Carpentry', 
                                        'Welding', 'Plumbing', 'Site Preparation'
                                    ] as $service)
                                        <label class="flex items-center space-x-3 p-4 bg-gray-50 rounded-2xl border border-transparent hover:border-gray-200 cursor-pointer select-none transition-all">
                                            <input type="checkbox" name="services[]" value="{{ $service }}" class="w-5 h-5 text-pch-navy focus:ring-pch-navy border-gray-300 rounded transition-all">
                                            <span class="text-xs font-semibold text-gray-700 leading-tight">{{ $service }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Detailed Description -->
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Project Scope & Details *</label>
                                <textarea name="message" rows="6" required placeholder="Describe your structural requirements, specific dimensions, site condition, material preferences, and other relevant information..." class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all resize-none"></textarea>
                            </div>

                            <button type="submit" class="w-full py-5 bg-pch-navy text-white font-bold rounded-2xl hover:bg-pch-navy transition-all shadow-xl shadow-pch-navy/10 transform active:scale-[0.98]">
                                Request Professional Estimation
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Sidebar Content -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- The PCH Estimation Standard -->
                    <div class="bg-pch-navy rounded-2xl p-8 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="text-lg font-bold font-display mb-6">PCH Proposal Standard</h3>
                            <div class="space-y-6">
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-pch-grey font-bold text-sm">1</div>
                                    <div>
                                        <h4 class="font-bold text-sm text-white mb-1">Zero Cost Overruns</h4>
                                        <p class="text-xs text-gray-300 leading-relaxed">Our estimations leverage math-optimized material takeoffs to prevent budget inflation.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-pch-grey font-bold text-sm">2</div>
                                    <div>
                                        <h4 class="font-bold text-sm text-white mb-1">COREN Certified Review</h4>
                                        <p class="text-xs text-gray-300 leading-relaxed">Every structural parameters proposal is vetted by certified Nigerian civil engineers.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-pch-grey font-bold text-sm">3</div>
                                    <div>
                                        <h4 class="font-bold text-sm text-white mb-1">Rapid Estimation Delivery</h4>
                                        <p class="text-xs text-gray-300 leading-relaxed">Receive a complete engineered project proposal within 72 business hours.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-3xl"></div>
                    </div>

                    <!-- Simple Calculator Redirect -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
                        <h4 class="text-sm font-bold text-pch-navy font-display mb-2">Need Simple Calculations?</h4>
                        <p class="text-xs text-gray-500 leading-relaxed mb-6">If you just need a quick estimation of sand, granite, and cement required for your foundation slabs, check out our built-in calculators.</p>
                        <a href="{{ route('calculators') }}" class="inline-flex items-center text-xs font-bold text-pch-navy hover:underline">
                            Open Material Calculators →
                        </a>
                    </div>

                    <!-- Call / WhatsApp Card -->
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100 space-y-6">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-2">Urgent Inquiry?</p>
                            <a href="tel:+2348135819222" class="block text-xl font-bold font-display tracking-tight text-pch-navy hover:underline">08135819222</a>
                        </div>
                        <div class="flex gap-3">
                            <a href="tel:+2348135819222" class="flex-1 flex items-center justify-center space-x-2 py-3 bg-white border border-gray-200 rounded-xl text-xs font-bold text-pch-navy hover:bg-gray-100 transition-colors">
                                <span>Call</span>
                            </a>
                            <a href="https://wa.me/2348135819222" target="_blank" rel="noopener noreferrer" class="flex-1 flex items-center justify-center space-x-2 py-3 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors">
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
