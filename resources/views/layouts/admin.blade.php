<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | PCH Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
        .sidebar-link.active { 
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border-right: 4px solid #EAB308; 
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #F8F9FA;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #001d3d;
        }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-800 min-h-screen flex selection:bg-[#001d3d]/10 selection:text-[#001d3d]">

    @php 
        $settings = \App\Models\SiteSetting::current();
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
    @endphp
    <!-- Sidebar -->
    <aside class="w-72 bg-[#001d3d] border-r border-[#001429] flex flex-col h-screen sticky top-0 z-50 shadow-xl">
        <div class="p-6 border-b border-white/10 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                @if($settings->logo_path)
                    <img src="{{ media_url($settings->logo_path) }}" alt="{{ $settings->site_name }}" class="h-8 w-auto brightness-0 invert">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="Prometrics Hub" class="h-8 w-auto brightness-0 invert">
                @endif
            </a>
            <span class="text-[9px] font-bold text-white/40 uppercase tracking-widest px-2 py-0.5 bg-white/5 rounded border border-white/10">v1.0</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto custom-scrollbar">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                <span class="text-sm">Overview</span>
            </a>
            <a href="{{ route('admin.content.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.content.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                <span class="text-sm">Content Manager</span>
            </a>
            <a href="{{ route('admin.projects.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                <span class="text-sm">Project Showcase</span>
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                <span class="text-sm">Service Catalog</span>
            </a>
            <a href="{{ route('admin.inventory.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                <span class="text-sm">Inventory Manager</span>
            </a>
            <a href="{{ route('admin.team.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                <span class="text-sm">Team Members</span>
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                <span class="text-sm">Testimonials</span>
            </a>
            @if($isSuperAdmin)
            <a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <span class="text-sm">Users & Roles</span>
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span class="text-sm">Audit Logs</span>
            </a>
            @endif
            <a href="{{ route('admin.inquiries.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                <span class="text-sm">Inquiries Inbox</span>
            </a>
            @if($isSuperAdmin)
            <a href="{{ route('admin.seo.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                <span class="text-sm">SEO Assistant</span>
            </a>
            @endif
            <a href="{{ route('admin.profile.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span class="text-sm">Profile Hub</span>
            </a>
            @if($isSuperAdmin)
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link flex items-center space-x-3 px-3.5 py-3 rounded-lg font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                <span class="text-sm">Site Settings</span>
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-white/10 bg-white/5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-3.5 py-3 text-red-200 hover:bg-red-500/10 rounded-lg transition-all font-semibold text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Content -->
    <main class="flex-1 overflow-y-auto p-10 custom-scrollbar">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
