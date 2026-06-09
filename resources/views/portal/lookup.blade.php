<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bill Lookup - Kigali Water Billing</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-white to-emerald-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="text-center mb-10 animate-fade-in">
            <a href="/" class="inline-flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl animated-gradient flex items-center justify-center shadow-lg shadow-blue-200">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-900">Kigali<span class="text-blue-500">Water</span></span>
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900">Bill Lookup</h1>
            <p class="text-gray-500 mt-2">Enter your Customer ID or Meter Number to view your bills</p>
        </div>

        <!-- Search -->
        <div class="glass-card rounded-2xl p-6 mb-8 animate-fade-in animate-fade-in-delay-1">
            <form action="{{ route('portal.lookup') }}" method="GET" class="flex gap-3">
                <input type="text" name="q" value="{{ $query }}" placeholder="Enter Customer ID (e.g. 1, 2, 3) or Meter Number" 
                    class="premium-input flex-1" required>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
            </form>
        </div>

        <!-- Results -->
        @if($query)
            <div class="animate-fade-in animate-fade-in-delay-2">
                @if(count($results))
                    <div class="premium-card">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Bills for "{{ $query }}"</h3>
                            <div class="table-wrapper">
                                <table class="premium-table">
                                    <thead>
                                        <tr>
                                            <th>Bill ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($results as $bill)
                                            <tr>
                                                <td class="font-medium">#{{ $bill->bill_id }}</td>
                                                <td>{{ $bill->date->format('d M Y') }}</td>
                                                <td class="font-mono font-semibold">{{ number_format($bill->amount, 2) }} RWF</td>
                                                <td>
                                                    <span class="status-badge {{ $bill->status }}">
                                                        {{ ucfirst($bill->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4 text-sm text-gray-500">
                                <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Create an account</a> to pay bills online.
                            </div>
                        </div>
                    </div>
                @else
                    <div class="glass-card rounded-2xl p-8 text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 mb-1">No Results Found</h3>
                        <p class="text-gray-500">No bills found for "{{ $query }}". Please check your ID and try again.</p>
                    </div>
                @endif
            </div>
        @endif

        <div class="text-center mt-8">
            <a href="/" class="text-sm text-gray-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>
