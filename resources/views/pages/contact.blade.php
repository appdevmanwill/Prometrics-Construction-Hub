<x-layouts.app title="Contact Us">
    <div class="bg-white">
        <!-- Hero Section with Slogan -->
        <div class="relative bg-pch-navy py-24 overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 L100 0 L100 100 Z" fill="white"></path>
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <h1 class="text-white text-sm font-bold uppercase tracking-[0.3em] mb-6">{!! content('contact.hero.title', 'Request Consultation') !!}</h1>
                <p class="text-4xl md:text-6xl font-extrabold text-white font-display leading-tight mb-8">
                    {!! content('contact.hero.desc', 'Engage our engineering and project management team to discuss the technical requirements, timelines, and structural specifications of your upcoming development.') !!}
                </p>
                <div class="w-24 h-1.5 bg-pch-grey mx-auto rounded-full"></div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20 pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Main Inquiry Form -->
                <div class="lg:col-span-8">
                    <div class="bg-white rounded-3xl shadow-2xl shadow-pch-navy/5 border border-gray-100 p-8 md:p-16">
                        @if(session('success'))
                            <div class="mb-10 p-6 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl flex items-center space-x-4">
                                <div class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold">Submission Successful</p>
                                    <p class="text-sm opacity-80">{{ session('success') }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="mb-12">
                            <h2 class="text-3xl font-bold text-pch-navy font-display mb-4">Consultation & General Inquiry</h2>
                            <p class="text-gray-500">Have questions about our operations or looking to partner with us? Let's connect.</p>
                        </div>

                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-8">
                            @csrf
                            <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Full Name</label>
                                    <input type="text" name="name" required placeholder="John Doe" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Phone Number</label>
                                    <input type="tel" name="phone" required placeholder="+234 813 581 9222" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Email Address</label>
                                    <input type="email" name="email" required placeholder="john@example.com" class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Inquiry Reason</label>
                                    <select name="subject" required class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select Inquiry Reason</option>
                                        <option value="General Consultation">General Consultation</option>
                                        <option value="Business Partnership">Business Partnership</option>
                                        <option value="Careers / Hiring">Careers / Hiring</option>
                                        <option value="Media & PR">Media & PR</option>
                                        <option value="Other Inquiries">Other Inquiries</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Message Detail</label>
                                <textarea name="message" rows="5" required placeholder="How can we assist you? Describe your inquiry in detail..." class="w-full px-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-pch-grey focus:ring-4 focus:ring-pch-grey/10 outline-none transition-all resize-none"></textarea>
                            </div>

                            <button type="submit" class="w-full py-5 bg-pch-navy text-white font-bold rounded-2xl hover:bg-pch-navy transition-all shadow-xl shadow-pch-navy/10 transform active:scale-[0.98]">
                                Submit Inquiry
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Sidebar Content -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Call / WhatsApp Card -->
                    <div class="bg-pch-navy rounded-2xl p-8 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-white/40 mb-4">Call / WhatsApp</p>
                            <a href="tel:+2348135819222" class="block text-2xl font-bold font-display tracking-tight hover:text-pch-grey transition-colors mb-5">08135819222</a>
                            <div class="flex space-x-3">
                                <a href="tel:+2348135819222" class="flex-1 flex items-center justify-center space-x-2 py-3 bg-white/10 rounded-xl text-sm font-semibold hover:bg-white/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    <span>Call</span>
                                </a>
                                <a href="https://wa.me/2348135819222" target="_blank" rel="noopener noreferrer" class="flex-1 flex items-center justify-center space-x-2 py-3 bg-green-500/20 border border-green-500/30 rounded-xl text-sm font-semibold text-green-400 hover:bg-green-500/30 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                                    <span>WhatsApp</span>
                                </a>
                            </div>
                            <div class="mt-5 pt-5 border-t border-white/10">
                                <a href="mailto:operations@prometricsconstructionhub.com" class="flex items-center space-x-3 text-sm text-gray-300 hover:text-white transition-colors">
                                    <svg class="w-4 h-4 text-pch-grey shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <span>operations@prometricsconstructionhub.com</span>
                                </a>
                            </div>
                        </div>
                        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-3xl"></div>
                    </div>

                    <!-- Visit Us Card -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="px-8 pt-8 pb-6">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-5">Visit Us</p>
                            <div class="space-y-5">
                                <a href="https://www.google.com/maps/search/44+46+Commercial+Avenue+Sabo+Yaba+Lagos+Nigeria" target="_blank" rel="noopener noreferrer" class="block group">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-pch-navy mb-1">Head Office</p>
                                    <p class="text-sm text-gray-500 leading-relaxed group-hover:text-pch-navy transition-colors">44/46, Commercial Avenue, Sabo-Yaba Lagos, Nigeria</p>
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <a href="https://www.google.com/maps/search/51+Sunmonu+Alonge+Street+Ikotun+Lagos" target="_blank" rel="noopener noreferrer" class="block group">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-pch-navy mb-1">Branch Office</p>
                                    <p class="text-sm text-gray-500 leading-relaxed group-hover:text-pch-navy transition-colors">51, Sunmonu Alonge Street, Off Pako B/Stop, Igando Road, Ikotun, Lagos</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Business Hours Card -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="px-8 pt-8 pb-6">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-5">Business Hours</p>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Monday – Friday</span>
                                    <span class="font-semibold text-pch-navy">9:00 AM – 5:00 PM</span>
                                </div>
                                <div class="border-t border-gray-100"></div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Saturday</span>
                                    <span class="font-semibold text-pch-navy">10:00 AM – 2:00 PM</span>
                                </div>
                                <div class="border-t border-gray-100"></div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Sunday</span>
                                    <span class="font-medium text-gray-400">Closed</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Material Rental Quick List -->
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-5">Available for Rent</p>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach(['Shovel', 'Sledge Hammer', 'Digger', 'Wheel Barrow', 'Ladder', 'Head Pan'] as $tool)
                                <div class="flex items-center space-x-2.5 p-2.5 bg-white rounded-lg border border-gray-100">
                                    <div class="w-1.5 h-1.5 bg-pch-navy rounded-full shrink-0"></div>
                                    <span class="text-xs font-semibold text-gray-600">{{ $tool }}</span>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-6 text-xs text-gray-400">Need heavy machinery? <a href="{{ route('rentals') }}" class="text-pch-navy font-semibold hover:underline">View Rentals →</a></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
