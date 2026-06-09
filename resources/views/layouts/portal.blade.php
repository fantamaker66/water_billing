<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Customer Portal - Kigali Water Billing</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-blue-50">
            <!-- Portal Navigation -->
            <nav class="nav-premium sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex items-center gap-8">
                            <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg animated-gradient flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                                <span class="text-lg font-bold text-gray-900">Kigali<span class="text-blue-500">Water</span></span>
                            </a>

                            <div class="hidden sm:flex items-center gap-6 ml-4">
                                <a href="{{ route('portal.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('portal.dashboard') ? 'text-blue-600' : '' }}">
                                    Dashboard
                                </a>
                                <a href="{{ route('portal.bills') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('portal.bills') ? 'text-blue-600' : '' }}">
                                    My Bills
                                </a>
                                <a href="{{ route('portal.profile') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('portal.profile') ? 'text-blue-600' : '' }}">
                                    Profile
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="hidden sm:block text-sm text-gray-500">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-red-500 transition-all duration-200">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Header -->
            @isset($header)
                <header class="bg-white/80 backdrop-blur-md border-b border-gray-200/60">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
