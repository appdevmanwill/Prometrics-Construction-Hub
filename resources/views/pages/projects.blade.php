<x-layouts.app title="Our Portfolio">
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <h1 class="text-5xl font-bold text-pch-navy mb-4 font-display tracking-tight">Projects Gallery</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
                Explore our portfolio of completed works. A testament to our commitment to structural integrity, precision, and modern construction methodologies across commercial, industrial, and luxury residential sectors.
            </p>
        </div>

        <!-- Filters -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="px-8 py-3 bg-pch-navy text-white font-bold rounded-lg shadow-lg shadow-pch-grey/20">All Projects</button>
                <button class="px-8 py-3 bg-white text-gray-600 font-bold rounded-lg border border-gray-100 hover:shadow-md transition-all">Commercial</button>
                <button class="px-8 py-3 bg-white text-gray-600 font-bold rounded-lg border border-gray-100 hover:shadow-md transition-all">Industrial</button>
                <button class="px-8 py-3 bg-white text-gray-600 font-bold rounded-lg border border-gray-100 hover:shadow-md transition-all">Luxury Residential</button>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 px-3 py-1 bg-pch-navy text-white text-[10px] font-bold uppercase tracking-wider rounded">{{ $project->category }}</div>
                            @if($project->is_featured)
                                <div class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur-sm text-pch-navy text-[10px] font-bold uppercase tracking-wider rounded">Featured</div>
                            @endif
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl font-bold text-pch-navy mb-2 font-display">{{ $project->title }}</h3>
                            <p class="text-gray-500 text-xs flex items-center mb-4">
                                <svg class="w-3 h-3 mr-1 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                {{ $project->location }}
                            </p>
                            <p class="text-gray-500 text-sm leading-relaxed mb-6 line-clamp-2">
                                {{ $project->description }}
                            </p>
                            <a href="{{ route('projects.show', $project->id) }}" class="inline-flex items-center text-pch-navy font-bold text-xs group/link">
                                View Details 
                                <svg class="ml-2 w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-gray-400">
                        <p class="text-lg font-bold">No projects found</p>
                        <p class="text-sm">We are currently updating our portfolio. Please check back later.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-20">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
