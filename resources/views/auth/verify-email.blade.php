<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Email Verification') }} | {{ config('app.name', 'CRM Nexus') }}</title>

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
                Verify Email
            </h2>
            <p class="text-zinc-400 text-sm text-center">
                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 text-sm font-medium text-emerald-400 text-center">
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif

        <div class="flex items-center justify-between pt-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button 
                    type="submit" 
                    class="py-2 px-6 rounded-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 transition-colors duration-150 shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600"
                >
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="text-sm text-zinc-400 hover:text-zinc-200 underline focus:outline-none"
                >
                    Log Out
                </button>
            </form>
        </div>
    </div>

</body>
</html>
