<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Log in') }} | {{ config('app.name', 'CRM Nexus') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Scripts & CSS Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter',sans-serif] text-zinc-100 bg-zinc-950 min-h-screen flex relative overflow-hidden selection:bg-indigo-500/20 selection:text-indigo-200">

    <!-- Main Container -->
    <div class="flex w-full min-h-screen relative z-10">

        <!-- LEFT PANEL: Auth Form (42% Width on Desktop) -->
        <div class="w-full lg:w-[42%] flex flex-col justify-between p-8 sm:p-12 lg:p-16 bg-zinc-900/20 border-r border-zinc-800 relative">
            
            <!-- Header Branding -->
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center shadow-md group-hover:bg-indigo-500 transition-colors">
                        <!-- Clean Vector Icon SVG -->
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">
                        CRM<span class="text-indigo-400">Nexus</span>
                    </span>
                </a>

                <div class="text-xs text-zinc-400 bg-zinc-900 px-3 py-1 rounded-md border border-zinc-800 font-mono flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>System Secure</span>
                </div>
            </div>

            <!-- Central Login Box Container -->
            <div class="my-auto py-8 max-w-sm w-full mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif] mb-1.5">
                        Sign in to account
                    </h2>
                    <p class="text-zinc-400 text-sm">
                        Please enter your email and password to access the platform.
                    </p>
                </div>

                <!-- Session Status / Notifications -->
                @if (session('status'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-500/5 border border-emerald-500/10 text-emerald-400 text-sm flex gap-3 items-start">
                        <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                <!-- Laravel Authentication Form -->
                <form method="POST" action="{{ route('login') }}" x-data="{ showPass: false }" class="space-y-4">
                    @csrf

                    <!-- Email Address Field -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                            Email Address
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-indigo-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                autocomplete="username"
                                placeholder="name@company.com"
                                class="block w-full pl-10 pr-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200 @error('email') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            />
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-400 flex items-center gap-1.5">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-400 font-['Plus_Jakarta_Sans',sans-serif]">
                                Password
                            </label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-indigo-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input 
                                id="password" 
                                :type="showPass ? 'text' : 'password'" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="block w-full pl-10 pr-10 py-2.5 rounded-lg border border-zinc-800 bg-zinc-900/50 text-white placeholder-zinc-500 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition-all duration-200 @error('password') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            />
                            <!-- Toggle Show/Hide Password -->
                            <button 
                                type="button" 
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-500 hover:text-zinc-300 transition-colors focus:outline-none"
                            >
                                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" x-show="!showPass">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" x-show="showPass" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-400 flex items-center gap-1.5">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between py-0.5">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input 
                                id="remember_me" 
                                type="checkbox" 
                                name="remember"
                                class="w-4 h-4 rounded border-zinc-850 bg-zinc-900 text-indigo-600 focus:ring-indigo-600/50 focus:ring-offset-0 focus:ring-2 cursor-pointer transition-colors"
                            >
                            <span class="ml-2 text-sm text-zinc-400 group-hover:text-zinc-200 transition-colors">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a 
                                href="{{ route('password.request') }}" 
                                class="text-sm font-medium text-indigo-400 hover:text-indigo-300 transition-colors"
                            >
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- Sign In Button -->
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            class="w-full py-2.5 px-4 rounded-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 transition-colors duration-150 shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-zinc-950 flex items-center justify-center gap-2"
                        >
                            <span>{{ __('Log in') }}</span>
                            <!-- Clean Button Icon SVG -->
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Meta -->
            <div class="text-center lg:text-left text-xs text-zinc-500 font-mono">
                &copy; {{ date('Y') }} CRM Nexus. All rights reserved.
            </div>
        </div>

        <!-- RIGHT PANEL: Immersive CRM Dashboard Mockup (58% Width, Hidden on Mobile) -->
        <div class="hidden lg:flex lg:w-[58%] relative flex-col justify-center items-center p-12 overflow-hidden bg-zinc-950 border-l border-zinc-900">
            
            <!-- Standard UI Grid Background (Realistic) -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#18181b_1px,transparent_1px),linear-gradient(to_bottom,#18181b_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_60%,transparent_100%)] pointer-events-none"></div>

            <!-- Dashboard Mockup Panel (Human-designed UI) -->
            <div class="relative w-full max-w-xl bg-zinc-900 border border-zinc-800 rounded-xl p-5 shadow-2xl z-20">
                
                <!-- Mockup Panel Header -->
                <div class="flex items-center justify-between pb-3.5 mb-5 border-b border-zinc-800">
                    <div class="flex items-center gap-2">
                        <div class="flex gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-zinc-800 border border-zinc-700"></span>
                            <span class="w-3 h-3 rounded-full bg-zinc-800 border border-zinc-700"></span>
                            <span class="w-3 h-3 rounded-full bg-zinc-800 border border-zinc-700"></span>
                        </div>
                        <span class="text-xs text-zinc-400 font-medium ml-2 font-['Plus_Jakarta_Sans',sans-serif]">Pipeline Workspace</span>
                    </div>
                    <div class="flex items-center gap-1.5 bg-indigo-500/10 border border-indigo-500/20 px-2.5 py-0.5 rounded text-[10px] text-indigo-400 font-medium">
                        Live Sync
                    </div>
                </div>

                <!-- Bento Metrics Grid -->
                <div class="grid grid-cols-3 gap-3.5 mb-5">
                    
                    <!-- Stat Card 1 -->
                    <div class="p-3.5 rounded-lg bg-zinc-950 border border-zinc-800">
                        <div class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider mb-1 font-['Plus_Jakarta_Sans',sans-serif]">Monthly Target</div>
                        <div class="text-xl font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">$48,200</div>
                        <div class="text-[10px] text-emerald-500 mt-1 font-medium flex items-center gap-0.5">
                            <span>▲</span> <span>12.4% vs last month</span>
                        </div>
                    </div>

                    <!-- Stat Card 2 -->
                    <div class="p-3.5 rounded-lg bg-zinc-950 border border-zinc-800">
                        <div class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider mb-1 font-['Plus_Jakarta_Sans',sans-serif]">Deals Closed</div>
                        <div class="text-xl font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">38</div>
                        <div class="text-[10px] text-zinc-400 mt-1 font-medium">84.2% win rate</div>
                    </div>

                    <!-- Stat Card 3 -->
                    <div class="p-3.5 rounded-lg bg-zinc-950 border border-zinc-800">
                        <div class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider mb-1 font-['Plus_Jakarta_Sans',sans-serif]">Avg Cycle</div>
                        <div class="text-xl font-bold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">14.8 days</div>
                        <div class="text-[10px] text-emerald-500 mt-1 font-medium flex items-center gap-0.5">
                            <span>▼</span> <span>-2.1 days speedup</span>
                        </div>
                    </div>

                </div>

                <!-- Realistic Sales Lead Table -->
                <div class="rounded-lg bg-zinc-950 border border-zinc-800 overflow-hidden mb-5">
                    <div class="p-3 border-b border-zinc-850 bg-zinc-900/50 flex justify-between items-center">
                        <span class="text-xs font-semibold text-zinc-300 font-['Plus_Jakarta_Sans',sans-serif]">Active Sales Pipeline</span>
                        <a href="#" class="text-[10px] font-medium text-indigo-400 hover:underline">View Pipeline</a>
                    </div>
                    <table class="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-zinc-850 text-zinc-500 font-medium">
                                <th class="p-3">Customer</th>
                                <th class="p-3">Stage</th>
                                <th class="p-3 text-right">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-850 text-zinc-300">
                            <tr>
                                <td class="p-3 flex items-center gap-2 font-medium text-white">
                                    <div class="w-5 h-5 rounded-full bg-indigo-500/20 text-indigo-300 text-[10px] flex items-center justify-center font-bold">SJ</div>
                                    Sarah Jenkins
                                </td>
                                <td class="p-3">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-500/10 text-amber-400">Proposal</span>
                                </td>
                                <td class="p-3 text-right font-medium">$12,500</td>
                            </tr>
                            <tr>
                                <td class="p-3 flex items-center gap-2 font-medium text-white">
                                    <div class="w-5 h-5 rounded-full bg-cyan-500/20 text-cyan-300 text-[10px] flex items-center justify-center font-bold">MC</div>
                                    Marcus Chen
                                </td>
                                <td class="p-3">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-500/10 text-indigo-450 text-indigo-400">Negotiation</span>
                                </td>
                                <td class="p-3 text-right font-medium">$8,200</td>
                            </tr>
                            <tr>
                                <td class="p-3 flex items-center gap-2 font-medium text-white">
                                    <div class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] flex items-center justify-center font-bold">ER</div>
                                    Elena Rostova
                                </td>
                                <td class="p-3">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-500/10 text-emerald-450 text-emerald-400">Closed Won</span>
                                </td>
                                <td class="p-3 text-right font-semibold text-emerald-400">$24,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Realistic User Callout -->
                <div class="p-3.5 rounded-lg bg-zinc-950 border border-zinc-800 flex gap-3.5 items-center">
                    <div class="w-7 h-7 rounded-lg bg-zinc-900 flex items-center justify-center shrink-0 border border-zinc-800 text-zinc-400">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-[11px] text-zinc-400 leading-normal">
                        Use the CRM Nexus administrative panel to sync live leads, send customized email campaigns, and configure webhook telemetry with third-party service nodes.
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
