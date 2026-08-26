<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $effectiveMetaTitle = $currentSeoMeta?->meta_title ?: ($siteSettings->meta_title ?? $title ?? 'Prometrics Construction Hub');
        $effectiveMetaDescription = $currentSeoMeta?->meta_description ?: ($siteSettings->meta_description ?? 'Engineering excellence and structural integrity for modern infrastructure development.');
        $effectiveMetaKeywords = $currentSeoMeta?->meta_keywords ?: ($siteSettings->meta_keywords ?? null);
        $effectiveOgImage = $currentSeoMeta?->og_image_path ?: ($siteSettings->og_image_path ?? null);
    @endphp

    <title>{{ $effectiveMetaTitle }}</title>
    <meta name="description" content="{{ $effectiveMetaDescription }}">
    @if($effectiveMetaKeywords)
    <meta name="keywords" content="{{ $effectiveMetaKeywords }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $effectiveMetaTitle }}">
    <meta property="og:description" content="{{ $effectiveMetaDescription }}">
    @if($effectiveOgImage)
        <meta property="og:image" content="{{ media_url($effectiveOgImage) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @if($siteSettings->favicon_path)
        <link rel="icon" type="image/png" href="{{ media_url($siteSettings->favicon_path) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/logo-square.png') }}">
    @endif
    
    <style>
        :root {
            --primary-color: {{ $siteSettings->primary_color ?? '#EAB308' }};
            --secondary-color: {{ $siteSettings->secondary_color ?? '#F97316' }};
            --accent-color: {{ $siteSettings->accent_color ?? '#0F172A' }};
        }
        body { font-family: '{{ $siteSettings->font_family ?? 'Inter' }}', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
    </style>

    @if($siteSettings->analytics_id)
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings->analytics_id }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ $siteSettings->analytics_id }}');
    </script>
    @endif
</head>
<body class="antialiased bg-[#F8F9FA] text-[#1A1A1A]">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center">
                        @if($siteSettings->logo_path)
                            <img src="{{ media_url($siteSettings->logo_path) }}" alt="{{ $siteSettings->site_name }}" class="h-10 w-auto">
                        @else
                            <img src="{{ asset('images/logo.png') }}" alt="Prometrics Hub" class="h-10 w-auto">
                        @endif
                    </a>
                </div>

                <!-- Centered Navigation -->
                <div class="hidden md:flex flex-1 justify-center space-x-8 items-center">
                    <a href="{{ route('home') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('home') ? 'text-pch-navy' : 'text-gray-600' }}">Home</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('about') ? 'text-pch-navy' : 'text-gray-600' }}">About</a>
                    @if($siteSettings->show_services)
                    <a href="{{ route('services') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('services') ? 'text-pch-navy' : 'text-gray-600' }}">Services</a>
                    @endif
                    @if($siteSettings->show_projects)
                    <a href="{{ route('projects') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('projects') ? 'text-pch-navy' : 'text-gray-600' }}">Projects</a>
                    @endif
                    @if($siteSettings->show_rentals)
                    <a href="{{ route('rentals') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('rentals') ? 'text-pch-navy' : 'text-gray-600' }}">Rentals</a>
                    @endif
                    @if($siteSettings->show_estimator)
                    <a href="{{ route('calculators') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('calculators') ? 'text-pch-navy' : 'text-gray-600' }}">Calculators</a>
                    @endif
                    <a href="{{ route('contact') }}" class="text-sm font-medium hover:text-pch-navy transition-colors {{ request()->routeIs('contact') ? 'text-pch-navy' : 'text-gray-600' }}">Consult</a>
                </div>

                <!-- CTA Button -->
                <div class="hidden md:block">
                    <a href="{{ route('quote') }}" class="inline-flex items-center px-5 py-2.5 border border-pch-navy text-sm font-semibold rounded-md text-pch-navy hover:bg-pch-navy hover:text-white transition-all duration-300">
                        Get a Quote
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    @if($siteSettings->show_footer)
    <footer class="bg-pch-navy text-white">
        {{-- Main Footer Grid --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">

                {{-- Column 1: Brand --}}
                <div class="lg:col-span-3">
                    <a href="{{ route('home') }}" class="inline-block">
                        @if($siteSettings->logo_path)
                            <img src="{{ media_url($siteSettings->logo_path) }}" alt="{{ $siteSettings->site_name }}" class="h-10 w-auto brightness-0 invert">
                        @else
                            <img src="{{ asset('images/logo.png') }}" alt="Prometrics Hub" class="h-10 w-auto brightness-0 invert">
                        @endif
                    </a>
                    <p class="mt-5 text-gray-400 text-sm leading-relaxed max-w-xs">
                        {{ $siteSettings->meta_description ?? 'Engineering excellence and structural integrity for modern infrastructure development.' }}
                    </p>
                    @if(!empty($siteSettings->social_links))
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach($siteSettings->social_links as $social)
                            @if(!empty($social['url']))
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['platform'] ?? 'Social link' }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-full border border-white/10 bg-white/5 text-xs font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-colors">
                                {{ $social['platform'] ?? 'Link' }}
                            </a>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Column 2: Quick Links --}}
                <div class="lg:col-span-2">
                    <h4 class="text-xs font-bold uppercase tracking-[0.2em] text-white/40 mb-5">Company</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-colors">About Us</a></li>
                        @if($siteSettings->show_projects)
                        <li><a href="{{ route('projects') }}" class="text-gray-300 hover:text-white transition-colors">Projects</a></li>
                        @endif
                        @if($siteSettings->show_services)
                        <li><a href="{{ route('services') }}" class="text-gray-300 hover:text-white transition-colors">Services</a></li>
                        @endif
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                {{-- Column 3: Our Offices --}}
                <div class="lg:col-span-4">
                    <h4 class="text-xs font-bold uppercase tracking-[0.2em] text-white/40 mb-5">Our Offices</h4>
                    <div class="space-y-5">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-pch-grey mb-1.5">Head Office</p>
                            <a href="https://www.google.com/maps/search/44+46+Commercial+Avenue+Sabo+Yaba+Lagos+Nigeria" target="_blank" rel="noopener noreferrer" class="text-sm text-gray-300 leading-relaxed hover:text-white transition-colors">
                                44/46, Commercial Avenue, Sabo-Yaba Lagos, Nigeria
                            </a>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-pch-grey mb-1.5">Branch Office</p>
                            <a href="https://www.google.com/maps/search/51+Sunmonu+Alonge+Street+Ikotun+Lagos" target="_blank" rel="noopener noreferrer" class="text-sm text-gray-300 leading-relaxed hover:text-white transition-colors">
                                51, Sunmonu Alonge Street, Off Pako B/Stop, Igando Road, Ikotun, Lagos
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Column 4: Get in Touch --}}
                <div class="lg:col-span-3">
                    <h4 class="text-xs font-bold uppercase tracking-[0.2em] text-white/40 mb-5">Get in Touch</h4>
                    <div class="space-y-4">
                        <a href="tel:+2348135819222" class="flex items-center space-x-3 group">
                            <div class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-white/10 transition-colors">
                                <svg class="w-4 h-4 text-pch-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <span class="text-sm font-semibold text-white group-hover:text-pch-grey transition-colors">08135819222</span>
                        </a>
                        <a href="https://wa.me/2348135819222" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-3 group">
                            <div class="w-9 h-9 rounded-lg bg-green-500/10 border border-green-500/20 flex items-center justify-center group-hover:bg-green-500/20 transition-colors">
                                <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            </div>
                            <span class="text-sm text-green-400 font-medium group-hover:text-green-300 transition-colors">WhatsApp</span>
                        </a>
                        <a href="mailto:{{ $siteSettings->contact_email ?? 'operations@prometricsconstructionhub.com' }}" class="flex items-center space-x-3 group">
                            <div class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-white/10 transition-colors">
                                <svg class="w-4 h-4 text-pch-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $siteSettings->contact_email ?? 'operations@prometricsconstructionhub.com' }}</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- Bottom Bar: Copyright --}}
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-xs text-gray-500 text-center md:text-left">{{ $siteSettings->footer_copyright ?? '(c) ' . date('Y') . ' Prometrics Construction Hub. BN 2598561. All rights reserved.' }}</p>
            </div>
        </div>
    </footer>
    @endif
</body>
</html>
