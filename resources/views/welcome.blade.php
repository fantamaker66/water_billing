<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kigali Water Billing System</title>        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 nav-premium">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg animated-gradient flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Kigali<span class="text-blue-500">Water</span></span>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Operator Login</a>
                    <a href="{{ route('register') }}" class="btn-primary text-xs !px-4 !py-2">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section min-h-screen flex items-center relative overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-emerald-50"></div>

        <!-- Floating Particles -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="particle" style="width: 300px; height: 300px; top: 10%; left: -5%;"></div>
            <div class="particle" style="width: 200px; height: 200px; top: 60%; right: -3%;"></div>
            <div class="particle" style="width: 150px; height: 150px; bottom: 20%; left: 30%;"></div>
            <div class="particle" style="width: 250px; height: 250px; top: 20%; right: 20%;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Column -->
                <div class="space-y-8 animate-fade-in">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100/80 border border-blue-200/50 text-blue-700 text-sm font-medium">
                        <span class="w-2 h-2 rounded-full bg-blue-500 pulse-ring"></span>
                        Serving Kigali, Rwanda
                    </div>

                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-tight">
                        <span class="text-gray-900">Smart Water</span>
                        <br>
                        <span class="bg-gradient-to-r from-blue-500 via-emerald-500 to-emerald-500 bg-clip-text text-transparent">Billing Solution</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-gray-600 leading-relaxed max-w-lg">
                        Kigali's most advanced water billing platform. 
                        Automated meter readings, instant bill generation, 
                        and seamless payment tracking — all in one place.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="btn-primary text-base !px-8 !py-3.5 glow">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            Register as Customer
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-3.5 rounded-xl font-semibold text-base text-gray-700 bg-white border-2 border-gray-200 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                            Operator Login
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>

                    <div class="flex items-center gap-8 pt-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center text-white text-xs font-bold border-2 border-white">JP</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center text-white text-xs font-bold border-2 border-white">AM</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-xs font-bold border-2 border-white">PN</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center text-white text-xs font-bold border-2 border-white">+2k</div>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900">2,400+ Customers</div>
                            <div class="text-xs text-gray-500">Trusted across Kigali</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Visual -->
                <div class="hidden lg:block animate-fade-in animate-fade-in-delay-2">
                    <div class="relative">
                        <!-- Main Glass Card -->
                        <div class="glass-card rounded-3xl p-8 max-w-md mx-auto">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-gray-900">Quick Bill Lookup</h3>
                                <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">Customer Portal</span>
                            </div>

                            <form action="{{ route('portal.lookup') }}" method="GET" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="text-sm font-medium text-gray-700 mb-1.5 block">Customer ID or Meter Number</label>
                                    <input type="text" name="q" placeholder="e.g. CUST-001 or MTR-001" 
                                        class="premium-input" required>
                                </div>
                                <button type="submit" class="btn-primary w-full justify-center text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Look Up My Bill
                                </button>
                            </form>

                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">New customer?</span>
                                    <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-700 transition">Register here &rarr;</a>
                                </div>
                            </div>
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl -rotate-12 flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-gradient-to-br from-blue-100 to-emerald-100 rounded-3xl -z-10"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 animate-fade-in">
                <span class="text-sm font-semibold text-blue-600 uppercase tracking-widest">Features</span>
                <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mt-4">
                    Everything You Need for
                    <span class="bg-gradient-to-r from-blue-500 to-emerald-500 bg-clip-text text-transparent">Water Billing</span>
                </h2>
                <p class="text-lg text-gray-600 mt-4">
                    A complete suite of tools for water utility management in Kigali.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="feature-card animate-fade-in animate-fade-in-delay-1">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center mb-6 shadow-lg shadow-blue-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Customer Management</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Full CRUD operations for managing all your water utility customers in one place.</p>
                </div>

                <div class="feature-card animate-fade-in animate-fade-in-delay-2">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Smart Meter Tracking</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Automated meter reading tracking with real-time consumption monitoring.</p>
                </div>

                <div class="feature-card animate-fade-in animate-fade-in-delay-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center mb-6 shadow-lg shadow-blue-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Auto Bill Generation</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Calculate bills automatically based on meter readings at 500 RWF/unit.</p>
                </div>

                <div class="feature-card animate-fade-in animate-fade-in-delay-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Payment Tracking</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Real-time payment tracking with detailed reports on outstanding balances.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 animated-gradient text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-12 text-center">
                <div class="animate-fade-in">
                    <div class="text-5xl font-extrabold mb-2">2,400+</div>
                    <div class="text-blue-100 text-lg">Active Customers</div>
                </div>
                <div class="animate-fade-in animate-fade-in-delay-2">
                    <div class="text-5xl font-extrabold mb-2">98.5%</div>
                    <div class="text-blue-100 text-lg">Payment Collection Rate</div>
                </div>
                <div class="animate-fade-in animate-fade-in-delay-4">
                    <div class="text-5xl font-extrabold mb-2">&lt; 24h</div>
                    <div class="text-blue-100 text-lg">Bill Generation Time</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-semibold text-blue-600 uppercase tracking-widest">Process</span>
                <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mt-4">
                    How It <span class="bg-gradient-to-r from-blue-500 to-emerald-500 bg-clip-text text-transparent">Works</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-200 text-white text-2xl font-bold">1</div>
                    <h4 class="font-bold text-gray-900 mb-2">Register</h4>
                    <p class="text-sm text-gray-600">Create your account as a customer or operator</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-200 text-white text-2xl font-bold">2</div>
                    <h4 class="font-bold text-gray-900 mb-2">Meter Reading</h4>
                    <p class="text-sm text-gray-600">Smart meters record your water consumption</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-200 text-white text-2xl font-bold">3</div>
                    <h4 class="font-bold text-gray-900 mb-2">Bill Generated</h4>
                    <p class="text-sm text-gray-600">System calculates your bill automatically</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-200 text-white text-2xl font-bold">4</div>
                    <h4 class="font-bold text-gray-900 mb-2">Pay Online</h4>
                    <p class="text-sm text-gray-600">Pay your bills securely from anywhere</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-card rounded-3xl p-12 sm:p-16">
                <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4">
                    Ready to Get Started?
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    Join thousands of Kigali residents managing their water bills with ease.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('register') }}" class="btn-primary text-base !px-10 !py-4 glow">
                        Create Free Account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center px-10 py-4 rounded-xl font-semibold text-base text-gray-700 bg-gray-100 hover:bg-gray-200 transition-all duration-200">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg animated-gradient flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-white">Kigali<span class="text-blue-400">Water</span></span>
                    </div>
                    <p class="text-sm">Smart water billing management system serving the greater Kigali area.</p>
                </div>
                <div>
                    <h5 class="text-white font-semibold mb-4">Quick Links</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Operator Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Customer Registration</a></li>
                        <li><a href="#" class="hover:text-white transition">Bill Payment</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-semibold mb-4">Contact</h5>
                    <ul class="space-y-2 text-sm">
                        <li>KN 14 Ave, Kacyiru</li>
                        <li>Kigali, Rwanda</li>
                        <li>info@kigaliwater.rw</li>
                        <li>+250 788 000 000</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-8 text-sm text-center">
                &copy; {{ date('Y') }} Kigali Water Billing System. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
