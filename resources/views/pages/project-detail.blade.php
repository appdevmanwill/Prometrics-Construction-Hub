<x-layouts.app :title="$project->title">
    <div class="bg-gray-50 pb-20">
        <!-- Project Hero -->
        <div class="relative h-[60vh] overflow-hidden">
            <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-pch-navy/40 backdrop-blur-[2px]"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-3xl">
                        <span class="inline-block px-4 py-1 bg-pch-navy text-white text-xs font-bold uppercase tracking-widest rounded-full mb-6">{{ $project->category }}</span>
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 font-display leading-tight">{{ $project->title }}</h1>
                        <div class="flex flex-wrap items-center gap-8 text-white/90">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                <span class="font-medium">{{ $project->location }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="font-medium">{{ $project->status }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Project Info -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl p-12 shadow-sm border border-gray-100 mb-12">
                        <h2 class="text-3xl font-bold text-pch-navy mb-8 font-display">Project Overview</h2>
                        <div class="prose prose-lg text-gray-600 max-w-none">
                            <p class="leading-relaxed mb-6">{{ $project->description }}</p>
                            <p class="leading-relaxed">
                                Our involvement in this project exemplifies the PCH standard of excellence. From initial structural assessments to the final commissioning, our team implemented state-of-the-art engineering solutions to ensure durability, efficiency, and architectural fidelity.
                            </p>
                        </div>

                        <!-- Key Features -->
                        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-pch-navy mb-1">Structural Integrity</h4>
                                    <p class="text-sm text-gray-500">Reinforced concrete framework designed for 100-year lifespan.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-pch-navy mb-1">Eco-Efficient</h4>
                                    <p class="text-sm text-gray-500">Integrated solar arrays and smart HVAC control systems.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project Gallery -->
                    <h3 class="text-2xl font-bold text-pch-navy mb-8 font-display">Project Gallery</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($project->images as $image)
                            <div class="aspect-square rounded-3xl overflow-hidden bg-gray-200">
                                <img src="{{ media_url($image->path) }}" alt="{{ $image->caption ?: $project->title }}" class="w-full h-full object-cover">
                            </div>
                        @empty
                            <div class="aspect-square rounded-3xl overflow-hidden bg-gray-200">
                                <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Stats Card -->
                    <div class="bg-pch-navy text-white rounded-3xl p-10 shadow-xl shadow-pch-navy/20">
                        <h4 class="text-lg font-bold mb-8 font-display">Technical Specs</h4>
                        <div class="space-y-6">
                            <div class="border-b border-white/10 pb-4">
                                <p class="text-white/50 text-xs uppercase font-bold tracking-widest mb-1">Completion</p>
                                <p class="text-xl font-bold">{{ optional($project->completion_date)->format('Y') ?? $project->completion_date ?? 'TBC' }}</p>
                            </div>
                            <div class="border-b border-white/10 pb-4">
                                <p class="text-white/50 text-xs uppercase font-bold tracking-widest mb-1">Client</p>
                                <p class="text-xl font-bold">Confidential Enterprise</p>
                            </div>
                            <div>
                                <p class="text-white/50 text-xs uppercase font-bold tracking-widest mb-1">Budget Range</p>
                                <p class="text-xl font-bold">NGN 150M - NGN 500M</p>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Card -->
                    <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100 text-center">
                        <div class="w-16 h-16 bg-pch-navy/10 text-pch-navy rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-pch-navy mb-4 font-display">Have a similar project?</h4>
                        <p class="text-gray-500 text-sm mb-8">Let's discuss how we can bring our structural expertise to your next venture.</p>
                        <a href="{{ route('quote') }}" class="block w-full py-4 bg-pch-navy text-white font-bold rounded-xl hover:bg-pch-navy transition-all">Get a Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
