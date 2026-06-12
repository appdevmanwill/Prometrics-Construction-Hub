<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Prometrics Construction Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 h-screen overflow-hidden">
    @php
        $settings = \App\Models\SiteSetting::current();
        $heroImage = media_url($settings->login_image_path, 'images/default-login.jpg');
    @endphp
    
    <div class="flex h-full">
        <!-- Visual Column (Hidden on mobile) -->
        <div class="hidden lg:block lg:w-1/2 xl:w-7/12 bg-cover bg-center relative" 
             style="background-image: url('{{ $heroImage }}');">
            <!-- Professional Overlay -->
            <div class="absolute inset-0 bg-[#001d3d]/80 mix-blend-multiply"></div>
            
            <div class="relative z-10 flex flex-col justify-between p-16 w-full h-full text-white">
                <!-- Branding Logo on the visual side -->
                <div class="mb-12">
                    <a href="{{ route('home') }}" class="inline-block">
                        @if($settings->logo_path)
                            <img src="{{ media_url($settings->logo_path) }}" alt="{{ $settings->site_name }}" class="h-12 w-auto brightness-0 invert">
                        @else
                            <img src="{{ asset('images/logo.png') }}" alt="Prometrics Hub" class="h-12 w-auto brightness-0 invert">
                        @endif
                    </a>
                </div>

                <div class="max-w-xl">
                    <h1 class="text-4xl xl:text-5xl font-bold tracking-tight mb-4 leading-tight font-display">
                        {{ $settings->login_welcome_title ?? 'The Architects of Execution' }}
                    </h1>
                    <p class="text-lg text-gray-200 leading-relaxed font-light">
                        {{ $settings->login_welcome_message ?? 'Building the future with precision, safety, and uncompromising quality. Welcome to the administrative portal.' }}
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Credentials Form Column -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex flex-col justify-center p-8 sm:p-16 xl:p-24 bg-white relative shadow-2xl z-20">
            <div class="max-w-sm w-full mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-[#001d3d] font-display mb-1">
                        Admin Login
                    </h2>
                    <p class="text-sm text-gray-500 font-medium">Enter your credentials to access the dashboard.</p>
                </div>
                
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg font-medium">
                        @foreach($errors->all() as $error)
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <!-- Email Address -->
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full bg-gray-50 border border-gray-200 focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] px-4 py-3 rounded-lg text-[#001d3d] outline-none transition-all placeholder:text-gray-400 font-medium text-sm" 
                               placeholder="admin@prometricsconstructionhub.com" />
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">Password</label>
                        <div class="relative group">
                            <input type="password" id="password" name="password" required
                                   class="w-full bg-gray-50 border border-gray-200 focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] px-4 pr-12 py-3 rounded-lg text-[#001d3d] outline-none transition-all placeholder:text-gray-400 font-medium text-sm" 
                                   placeholder="Password" />
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#001d3d] transition-colors focus:outline-none">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644m19.928 0a1.012 1.012 0 0 1 0 .644m-20.332-1.288a9 9 0 0 1 18.664 0c-.012.365-.104.723-.274 1.055a9 9 0 1 1-18.116 0c-.17-.332-.262-.69-.274-1.055Z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Utilities -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#001d3d] focus:ring-[#001d3d] focus:ring-offset-0">
                            <span class="text-xs font-medium text-gray-500">Remember me</span>
                        </label>
                        <a href="#" class="text-xs font-medium text-[#001d3d] hover:underline transition-all">Forgot password?</a>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full bg-[#001d3d] hover:bg-[#1a3250] text-white font-bold py-3 rounded-lg shadow-sm transition-all active:scale-[0.99] flex items-center justify-center space-x-2">
                            <span>Sign In</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </form>

                <div class="mt-12 pt-6 border-t border-gray-100 text-center">
                    <p class="text-[11px] text-gray-400 font-medium">
                        (c) {{ date('Y') }} Prometrics Construction Hub. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
