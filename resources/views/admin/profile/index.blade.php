@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">My Profile</h2>
            <p class="text-gray-500 mt-1 font-medium text-sm">Manage your administrative identity and security.</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="px-3 py-1.5 bg-green-50 rounded-full border border-green-200 flex items-center space-x-2">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-green-700">Active Session</span>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl font-semibold text-sm flex items-center space-x-3 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl font-semibold text-sm shadow-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Personal Information -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl p-8 border border-gray-200 shadow-sm space-y-8">
                @csrf
                <div class="flex items-center space-x-4 mb-2 border-b border-gray-100 pb-6">
                    <div class="w-10 h-10 bg-[#001d3d] rounded-lg flex items-center justify-center text-white shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-[#001d3d]">Personal Information</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Account Identity</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row items-start space-y-6 md:space-y-0 md:space-x-8">
                    <div class="relative group w-32 h-32 flex-shrink-0">
                        <div class="w-full h-full rounded-xl bg-gray-50 border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden transition-all group-hover:border-[#001d3d]">
                            @if($user->avatar)
                                <img src="{{ media_url($user->avatar) }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                            @else
                                <div class="text-3xl font-bold text-gray-400">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            @endif
                            <div class="absolute inset-0 bg-[#001d3d]/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span class="text-[9px] font-bold uppercase tracking-widest text-white">Upload</span>
                            </div>
                        </div>
                        <input type="file" name="avatar" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                    <div class="flex-1 w-full space-y-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Display Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] outline-none focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] outline-none focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] transition-all text-sm">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold uppercase tracking-wider hover:bg-[#1a3250] transition-all shadow-sm text-sm">
                        Update Identity
                    </button>
                </div>
            </form>
        </div>

        <!-- Security -->
        <div class="space-y-8">
            <form action="{{ route('admin.profile.password') }}" method="POST" class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm space-y-6">
                @csrf
                <div class="flex items-center space-x-4 mb-2 border-b border-gray-100 pb-4">
                    <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center text-red-500 border border-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-[#001d3d]">Security</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Update Credentials</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-[#001d3d] outline-none focus:border-red-500 transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">New Password</label>
                        <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-[#001d3d] outline-none focus:border-red-500 transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-[#001d3d] outline-none focus:border-red-500 transition-all text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-white text-red-600 border border-red-200 rounded-lg font-bold uppercase tracking-wider hover:bg-red-50 transition-all text-xs">
                        Change Password
                    </button>
                </div>
            </form>

            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                <h4 class="text-sm font-bold text-[#001d3d] mb-4 uppercase tracking-wider">Account Metadata</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Role</span>
                        <span class="px-2.5 py-1 bg-[#001d3d]/5 text-[#001d3d] text-[10px] font-bold uppercase rounded-full border border-[#001d3d]/10">{{ $user->role }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Joined</span>
                        <span class="text-xs font-semibold text-gray-600">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status</span>
                        <span class="text-[10px] font-bold text-green-600 uppercase tracking-wider">Verified</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
