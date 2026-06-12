@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-[#001d3d] uppercase font-display">Edit User</h2>
            <p class="text-gray-500 mt-1 font-medium text-sm">Update account details for {{ $user->name }}.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-white text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center space-x-2 shadow-sm text-sm border border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Back to Users</span>
        </a>
    </header>

    <div class="max-w-2xl">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-6">
                <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                    <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-6">Account Details</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name <span class="text-red-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            @error('name') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address <span class="text-red-400">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            @error('email') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Role <span class="text-red-400">*</span></label>
                            <select name="role" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] outline-none">
                                <option value="Operator" {{ $user->role === 'Operator' ? 'selected' : '' }}>Operator (Standard)</option>
                                <option value="Operations Manager" {{ $user->role === 'Operations Manager' ? 'selected' : '' }}>Operations Manager (Advanced)</option>
                                <option value="Super Admin" {{ $user->role === 'Super Admin' ? 'selected' : '' }}>Super Admin (Full Access)</option>
                            </select>
                            @error('role') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                    <h3 class="text-base font-bold text-[#001d3d] uppercase tracking-wider font-display mb-2">Change Password</h3>
                    <p class="text-gray-400 text-xs mb-6">Leave blank to keep current password.</p>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">New Password</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                            @error('password') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-[#001d3d] text-sm focus:border-[#001d3d] focus:ring-1 focus:ring-[#001d3d] outline-none transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-8 py-3 bg-[#001d3d] text-white rounded-lg font-bold hover:bg-[#1a3250] transition-all shadow-sm text-sm uppercase tracking-wider">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
@endsection
