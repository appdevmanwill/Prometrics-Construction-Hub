<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance | {{ $siteSettings->site_name ?? 'Prometrics Construction Hub' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0F172A] text-white flex items-center justify-center min-h-screen p-4 overflow-hidden">
    <!-- Background Accents -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-yellow-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-2xl w-full relative z-10 text-center">
        <!-- Brand -->
        <div class="mb-12 flex justify-center">
            @if($siteSettings->logo_path)
                <img src="{{ media_url($siteSettings->logo_path) }}" alt="{{ $siteSettings->site_name }}" class="h-16 w-auto brightness-0 invert">
            @else
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <span class="text-slate-900 font-bold text-2xl">P</span>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">PROMETRICS</span>
                </div>
            @endif
        </div>

        <!-- Illustration / Icon -->
        <div class="mb-8 relative inline-block">
            <div class="w-24 h-24 bg-yellow-500/10 rounded-2xl flex items-center justify-center border border-yellow-500/20 mx-auto">
                <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <!-- Animation Pulse -->
            <div class="absolute inset-0 w-24 h-24 bg-yellow-500/20 rounded-2xl animate-ping mx-auto"></div>
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold mb-6 tracking-tight font-display bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
            System Upgrades in Progress
        </h1>
        
        <p class="text-gray-400 text-lg mb-10 max-w-lg mx-auto leading-relaxed">
            {{ $message ?? 'We are currently performing scheduled maintenance to improve our operations. We will be back online shortly.' }}
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white/5 border border-white/10 rounded-xl p-4 backdrop-blur-sm">
                <div class="text-yellow-500 font-bold mb-1">Status</div>
                <div class="text-sm text-gray-300">Operational Overhaul</div>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-xl p-4 backdrop-blur-sm">
                <div class="text-yellow-500 font-bold mb-1">ETA</div>
                <div class="text-sm text-gray-300">Coming Soon</div>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-xl p-4 backdrop-blur-sm">
                <div class="text-yellow-500 font-bold mb-1">Support</div>
                <div class="text-sm text-gray-300 underline underline-offset-4 cursor-pointer">Contact Us</div>
            </div>
        </div>

        <div class="pt-8 border-t border-white/5 text-gray-500 text-sm">
            (c) {{ date('Y') }} {{ $siteSettings->site_name ?? 'Prometrics Construction Hub' }}. Engineering Excellence.
        </div>
    </div>
</body>
</html>
