<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Register') }} | {{ config('app.name', 'CRM Nexus') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Scripts & CSS Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter',sans-serif] text-zinc-100 bg-zinc-950 min-h-screen flex items-center justify-center relative overflow-hidden selection:bg-indigo-500/20 selection:text-indigo-200">

    <div class="w-full max-w-md p-8 sm:p-12 bg-zinc-900/40 border border-zinc-800 rounded-2xl relative z-10 shadow-xl backdrop-blur-md">
        <!-- Header Branding -->
        <div class="flex flex-col items-center mb-8">
            <a href="/" class="flex items-center gap-2.5 group mb-4">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center shadow-md group-hover:bg-indigo-500 transition-colors">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-lg font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">
                    CRM<span class="text-indigo-400">Nexus</span>
                </span>
            </a>
            <h2 class="text-2xl font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif] mb-1.5">
                Create an account
            </h2>
            <p class="text-zinc-400 text-sm text-center">
                Get started by creating your user profile.
            </p>
        </div>

        <!-- Laravel Registration Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Name
                </label>
                <input 
                    id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus 
                    placeholder="Your Full Name"
                    class="block w-full px-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200 @error('name') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500 @enderror"
                />
                @error('name')
                    <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address Field -->
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Email Address
                </label>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    placeholder="name@company.com"
                    class="block w-full px-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200 @error('email') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500 @enderror"
                />
                @error('email')
                    <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Password
                </label>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    required 
                    placeholder="••••••••"
                    class="block w-full px-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200 @error('password') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500 @enderror"
                />
                @error('password')
                    <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password Field -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Confirm Password
                </label>
                <input 
                    id="password_confirmation" 
                    type="password" 
                    name="password_confirmation" 
                    required 
                    placeholder="••••••••"
                    class="block w-full px-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200"
                />
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('login') }}" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors">
                    Already registered?
                </a>

                <button 
                    type="submit" 
                    class="py-2 px-6 rounded-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 transition-colors duration-150 shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600"
                >
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

</body>
</html>
