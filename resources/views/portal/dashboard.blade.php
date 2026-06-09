<x-portal-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">My Dashboard</h2>
            <p class="text-sm text-gray-500 mt-1">Welcome back, {{ auth()->user()->name }}</p>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 px-5 py-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Customer Info Card -->
    <div class="premium-card p-6 mb-6 animate-fade-in">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $customer->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $customer->address }}</p>
                <p class="text-xs text-gray-400 mt-1">Customer ID: #{{ $customer->cust_id }} | {{ $customer->meters->count() }} meter(s) registered</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-blue-200">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="stat-card bg-white border border-gray-100 blue animate-fade-in animate-fade-in-delay-1">
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Bills</div>
            <div class="text-3xl font-bold text-gray-900 mt-2">{{ $customer->bills->count() }}</div>
            <div class="text-xs text-gray-400 mt-1">All time bills</div>
        </div>
        <div class="stat-card bg-white border border-gray-100 green animate-fade-in animate-fade-in-delay-2">
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Paid</div>
            <div class="text-3xl font-bold text-emerald-600 mt-2">{{ number_format($stats['total_paid'], 0) }} RWF</div>
            <div class="text-xs text-gray-400 mt-1">{{ $stats['paid_count'] }} bill(s) paid</div>
        </div>
        <div class="stat-card bg-white border border-gray-100 amber animate-fade-in animate-fade-in-delay-3">
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Pending</div>
            <div class="text-3xl font-bold text-amber-600 mt-2">{{ number_format($stats['total_pending'], 0) }} RWF</div>
            <div class="text-xs text-gray-400 mt-1">{{ $stats['pending_count'] }} bill(s) unpaid</div>
        </div>
        <div class="stat-card bg-white border border-gray-100 indigo animate-fade-in animate-fade-in-delay-4">
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Meters</div>
            <div class="text-3xl font-bold text-indigo-600 mt-2">{{ $customer->meters->count() }}</div>
            <div class="text-xs text-gray-400 mt-1">Registered meters</div>
        </div>
    </div>

    <!-- Recent Bills -->
    <div class="premium-card animate-fade-in animate-fade-in-delay-2">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">My Bills</h3>
                <a href="{{ route('portal.bills') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition">View All &rarr;</a>
            </div>
        </div>
        <div class="p-6">
            @if($customer->bills->count())
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Bill ID</th>
                                <th>Date</th>
                                <th>Consumption</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customer->bills->take(5) as $bill)
                                <tr>
                                    <td class="font-medium text-gray-900">#{{ $bill->bill_id }}</td>
                                    <td>{{ $bill->date->format('d M Y') }}</td>
                                    <td class="font-mono">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
                                    <td class="font-mono font-semibold">{{ number_format($bill->amount, 2) }} RWF</td>
                                    <td>
                                        <span class="status-badge {{ $bill->status }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($bill->status !== 'paid')
                                            <form action="{{ route('portal.bills.pay', $bill) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-success text-xs !px-4 !py-1.5">
                                                    Pay Now
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-sm text-gray-400">Paid</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500">No bills yet.</p>
                    <p class="text-sm text-gray-400">Bills will appear here once generated by the administrator.</p>
                </div>
            @endif
        </div>
    </div>
</x-portal-layout>
