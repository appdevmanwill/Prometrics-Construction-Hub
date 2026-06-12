@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
<div class="max-w-6xl mx-auto">
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Site Settings</h2>
            <p class="text-gray-500 mt-1 font-medium text-sm">Configure your platform's identity, appearance, and visibility controls.</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="px-4 py-2 bg-white rounded-lg border border-gray-200 flex items-center space-x-3 shadow-sm">
                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-xs font-semibold text-gray-500">System Online</span>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center space-x-3 text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1 space-y-2">
            <button onclick="switchTab('general')" id="tab-btn-general" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn active text-sm">
                <span class="block text-[#001d3d]">General & Branding</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Identity & Contact</span>
            </button>
            <button onclick="switchTab('login')" id="tab-btn-login" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn text-sm">
                <span class="block text-gray-500">Login Portal</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Welcome & Cover Image</span>
            </button>
            <button onclick="switchTab('appearance')" id="tab-btn-appearance" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn text-sm">
                <span class="block text-gray-500">Appearance</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Theme & Colors</span>
            </button>
            <button onclick="switchTab('sections')" id="tab-btn-sections" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn text-sm">
                <span class="block text-gray-500">Section Control</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Modules & Toggles</span>
            </button>
            <button onclick="switchTab('seo')" id="tab-btn-seo" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn text-sm">
                <span class="block text-gray-500">SEO & Analytics</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Search Presence</span>
            </button>
            <button onclick="switchTab('operational')" id="tab-btn-operational" class="w-full text-left px-5 py-4 rounded-xl font-semibold transition-all border border-transparent tab-btn text-sm">
                <span class="block text-gray-500">Operational</span>
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">System & Utility</span>
            </button>
        </div>

        <!-- Content Area -->
        <div class="lg:col-span-3">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <!-- General Tab -->
                <div id="tab-general" class="tab-content space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Company Identity</h3>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Site Name</label>
                                <input type="text" name="site_name" value="{{ $settings->site_name }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Logo</label>
                                    <input type="file" name="logo" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                                    @if($settings->logo_path)
                                        <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200 flex items-center space-x-3">
                                            <img src="{{ media_url($settings->logo_path) }}" alt="Logo" class="max-h-10">
                                            <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Current Logo</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Favicon</label>
                                    <input type="file" name="favicon" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Contact Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Public Email</label>
                                <input type="email" name="contact_email" value="{{ $settings->contact_email }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Phone Number</label>
                                <input type="text" name="contact_phone" value="{{ $settings->contact_phone }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Physical Address</label>
                                <textarea name="contact_address" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none">{{ $settings->contact_address }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Login Portal Tab -->
                <div id="tab-login" class="tab-content hidden space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Login Page Content</h3>
                        <p class="text-gray-500 text-sm mb-6 leading-relaxed">Customise the welcome text and branding displayed on the administrator login screen.</p>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Welcome Title</label>
                                <input type="text" name="login_welcome_title" value="{{ $settings->login_welcome_title }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all" placeholder="e.g. Welcome Back">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Welcome Message</label>
                                <textarea name="login_welcome_message" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all resize-none" placeholder="A short message displayed below the welcome title...">{{ $settings->login_welcome_message }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Login Cover Image</h3>
                        <p class="text-gray-500 text-sm mb-6 leading-relaxed">Upload a high-quality photo displayed on the left panel of the login screen.</p>
                        @if($settings->login_image_path)
                            <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200 inline-flex items-center space-x-4">
                                <img src="{{ media_url($settings->login_image_path) }}" alt="Login Cover" class="h-20 rounded-lg object-cover border border-gray-200">
                                <div>
                                    <p class="text-xs font-semibold text-gray-600">Current Cover Image</p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wider">Upload a new one to replace</p>
                                </div>
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Upload Image</label>
                            <input type="file" name="login_image" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                            <p class="text-xs text-gray-400 mt-2">Recommended: 1920×1080 or larger. JPG, PNG, or WEBP.</p>
                        </div>
                    </div>
                </div>

                <!-- Appearance Tab -->
                <div id="tab-appearance" class="tab-content hidden space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Theme Configuration</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Primary Color</label>
                                <div class="flex items-center space-x-3">
                                    <input type="color" name="primary_color" value="{{ $settings->primary_color }}" class="w-12 h-12 bg-transparent border-none rounded-lg cursor-pointer">
                                    <input type="text" value="{{ $settings->primary_color }}" class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-xs font-mono focus:border-[#001d3d] outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Secondary Color</label>
                                <div class="flex items-center space-x-3">
                                    <input type="color" name="secondary_color" value="{{ $settings->secondary_color }}" class="w-12 h-12 bg-transparent border-none rounded-lg cursor-pointer">
                                    <input type="text" value="{{ $settings->secondary_color }}" class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-xs font-mono focus:border-[#001d3d] outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Accent Color</label>
                                <div class="flex items-center space-x-3">
                                    <input type="color" name="accent_color" value="{{ $settings->accent_color }}" class="w-12 h-12 bg-transparent border-none rounded-lg cursor-pointer">
                                    <input type="text" value="{{ $settings->accent_color }}" class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-xs font-mono focus:border-[#001d3d] outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Typography</h3>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Base Font Family</label>
                            <select name="font_family" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                                <option value="Inter" {{ $settings->font_family == 'Inter' ? 'selected' : '' }}>Inter (Modern & Clean)</option>
                                <option value="Outfit" {{ $settings->font_family == 'Outfit' ? 'selected' : '' }}>Outfit (Elegant & Professional)</option>
                                <option value="Roboto" {{ $settings->font_family == 'Roboto' ? 'selected' : '' }}>Roboto (Industrial Standard)</option>
                                <option value="Space Grotesk" {{ $settings->font_family == 'Space Grotesk' ? 'selected' : '' }}>Space Grotesk (Contemporary)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sections Tab -->
                <div id="tab-sections" class="tab-content hidden space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-2">Visibility Controls</h3>
                        <p class="text-gray-500 text-sm mb-8 leading-relaxed">Toggle major sections on or off across the public website.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach([
                                'show_hero' => 'Hero Section',
                                'show_estimator' => 'Material Estimator',
                                'show_projects' => 'Projects Portfolio',
                                'show_services' => 'Service Catalog',
                                'show_rentals' => 'Equipment Rentals',
                                'show_team' => 'Team Members',
                                'show_testimonials' => 'Client Testimonials',
                                'show_contact_form' => 'Inquiry Forms',
                                'show_footer' => 'Global Footer',
                                'registration_open' => 'Admin Registration'
                            ] as $field => $label)
                                <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-xl hover:border-[#001d3d]/20 transition-all">
                                    <div>
                                        <p class="font-semibold text-[#001d3d] text-sm">{{ $label }}</p>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Visibility State</p>
                                    </div>
                                    <button type="button" onclick="toggleSetting('{{ $field }}')" id="btn-{{ $field }}" 
                                            class="w-14 h-8 rounded-full relative transition-all outline-none shrink-0 {{ $settings->$field ? 'bg-[#001d3d]' : 'bg-gray-200' }}">
                                        <div id="thumb-{{ $field }}" class="w-6 h-6 bg-white rounded-full absolute top-1 transition-all {{ $settings->$field ? 'right-1' : 'left-1' }} shadow-sm"></div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEO Tab -->
                <div id="tab-seo" class="tab-content hidden space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Search Engine Optimization</h3>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Global Meta Title</label>
                                <input type="text" name="meta_title" value="{{ $settings->meta_title }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all" placeholder="E.g. Prometrics | Leading Construction in Nigeria">
                                <p class="mt-2 text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Recommended: 50-60 characters</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Global Meta Description</label>
                                <textarea name="meta_description" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all resize-none" placeholder="Briefly describe your company for search results...">{{ $settings->meta_description }}</textarea>
                                <p class="mt-2 text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Recommended: 150-160 characters</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ $settings->meta_keywords }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all" placeholder="construction, infrastructure, lagos, civil engineering">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-2">Page-Level SEO Overrides</h3>
                        <p class="text-gray-500 text-sm mb-6 leading-relaxed">Set custom titles and descriptions for each public page. Empty fields fall back to the global metadata above.</p>
                        <div class="space-y-5">
                            @foreach(($seoMetas ?? collect()) as $meta)
                                <div class="border border-gray-200 rounded-xl p-5 bg-gray-50/60">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <p class="font-bold text-[#001d3d] text-sm">{{ $meta->label }}</p>
                                            <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">{{ $meta->path }}</p>
                                        </div>
                                        @if($meta->og_image_path)
                                            <img src="{{ media_url($meta->og_image_path) }}" alt="{{ $meta->label }} Open Graph image" class="h-12 w-16 object-cover rounded-md border border-gray-200">
                                        @endif
                                    </div>
                                    <div class="grid grid-cols-1 gap-4">
                                        <input type="text" name="seo_pages[{{ $meta->id }}][meta_title]" value="{{ old("seo_pages.{$meta->id}.meta_title", $meta->meta_title) }}" placeholder="Meta title" class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                                        <textarea name="seo_pages[{{ $meta->id }}][meta_description]" rows="3" placeholder="Meta description" class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all resize-none">{{ old("seo_pages.{$meta->id}.meta_description", $meta->meta_description) }}</textarea>
                                        <input type="text" name="seo_pages[{{ $meta->id }}][meta_keywords]" value="{{ old("seo_pages.{$meta->id}.meta_keywords", $meta->meta_keywords) }}" placeholder="keywords, separated, by, commas" class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                                        <input type="file" name="seo_og_images[{{ $meta->id }}]" accept="image/*" class="w-full bg-white border border-gray-200 rounded-lg px-4 py-2.5 text-gray-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#001d3d] file:text-white hover:file:bg-[#1a3250] cursor-pointer">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Analytics & Tracking</h3>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Google Analytics ID (G-XXXXXXX)</label>
                            <input type="text" name="analytics_id" value="{{ $settings->analytics_id }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                        </div>
                    </div>
                </div>

                <!-- Operational Tab -->
                <div id="tab-operational" class="tab-content hidden space-y-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Global Parameters</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Default Currency Symbol</label>
                                <input type="text" name="currency_symbol" value="{{ $settings->currency_symbol }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Timezone</label>
                                <select name="timezone" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                                    <option value="Africa/Lagos" {{ $settings->timezone == 'Africa/Lagos' ? 'selected' : '' }}>Africa/Lagos (WAT)</option>
                                    <option value="UTC" {{ $settings->timezone == 'UTC' ? 'selected' : '' }}>UTC</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                        <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Maintenance Mode</h3>
                        <div class="flex items-center justify-between p-5 bg-red-50/50 rounded-xl border border-red-200/50 transition-all">
                            <div>
                                <p class="font-semibold text-red-600 text-sm">Maintenance Mode</p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Lock Public Access</p>
                            </div>
                            <button type="button" onclick="toggleSetting('maintenance_mode')" id="btn-maintenance_mode" 
                                    class="w-14 h-8 rounded-full relative transition-all {{ $settings->maintenance_mode ? 'bg-red-500' : 'bg-gray-200' }}">
                                <div id="thumb-maintenance_mode" class="w-6 h-6 bg-white rounded-full absolute top-1 transition-all {{ $settings->maintenance_mode ? 'right-1' : 'left-1' }} shadow-sm"></div>
                            </button>
                        </div>
                        <div class="mt-6">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Maintenance Message</label>
                            <textarea name="maintenance_message" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none transition-all resize-none">{{ $settings->maintenance_message }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .tab-btn.active {
        background-color: white;
        border-color: #E5E7EB;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }
    .tab-btn.active span:first-child {
        color: #001d3d;
    }
    .tab-btn:not(.active):hover {
        background-color: #F9FAFB;
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const initialTab = '{{ $tab ?? "general" }}';
        switchTab(initialTab);
    });

    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(`tab-${tabId}`).classList.remove('hidden');
        
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
            const label = btn.querySelector('span:first-child');
            if (label) label.className = 'block text-gray-500';
        });
        
        const activeBtn = document.getElementById(`tab-btn-${tabId}`);
        activeBtn.classList.add('active');
        const activeLabel = activeBtn.querySelector('span:first-child');
        if (activeLabel) activeLabel.className = 'block text-[#001d3d]';
    }

    function toggleSetting(field) {
        const btn = document.getElementById(`btn-${field}`);
        const thumb = document.getElementById(`thumb-${field}`);
        const isMaintenance = field === 'maintenance_mode';
        
        axios.post('{{ route('admin.settings.toggle') }}', { field: field })
            .then(res => {
                if (res.data.state) {
                    btn.classList.remove('bg-gray-200');
                    btn.classList.add(isMaintenance ? 'bg-red-500' : 'bg-[#001d3d]');
                    thumb.classList.remove('left-1');
                    thumb.classList.add('right-1');
                } else {
                    btn.classList.remove('bg-[#001d3d]', 'bg-red-500');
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
