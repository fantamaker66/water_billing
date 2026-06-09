@php
    use App\Models\Bill;
    use App\Models\Customer;
    use App\Models\Meter;

    $stats = [
        'customers' => Customer::count(),
        'meters'    => Meter::count(),
        'bills'     => Bill::count(),
        'total_billed' => Bill::sum('amount'),
        'total_paid'   => Bill::where('status', 'paid')->sum('amount'),
        'total_pending' => Bill::whereIn('status', ['pending', 'overdue'])->sum('amount'),
        'pending_count' => Bill::where('status', 'pending')->count(),
        'paid_count'    => Bill::where('status', 'paid')->count(),
        'recent_bills'  => Bill::with('customer')->latest('date')->take(5)->get(),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Admin Dashboard</h2>
                <p class="text-sm text-gray-500 mt-1">Water Billing Management Overview</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('bills.report') }}" class="btn-primary text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    View Report
                </a>
                <a href="{{ route('bills.create') }}" class="btn-success text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Bill
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="space-y-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                <div class="stat-card bg-white border border-gray-100 indigo animate-fade-in">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Customers</div>
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['customers'] }}</div>
                </div>

                <div class="stat-card bg-white border border-gray-100 blue animate-fade-in animate-fade-in-delay-1">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Meters</div>
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['meters'] }}</div>
                </div>

                <div class="stat-card bg-white border border-gray-100 purple animate-fade-in animate-fade-in-delay-2">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Bills</div>
                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['bills'] }}</div>
                </div>

                <div class="stat-card bg-white border border-gray-100 green animate-fade-in animate-fade-in-delay-3">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Collected</div>
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-emerald-600">{{ number_format($stats['total_paid'], 0) }} RWF</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $stats['paid_count'] }} paid bills</div>
                </div>

                <div class="stat-card bg-white border border-gray-100 amber animate-fade-in animate-fade-in-delay-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Pending</div>
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-amber-600">{{ number_format($stats['total_pending'], 0) }} RWF</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $stats['pending_count'] }} unpaid bills</div>
                </div>

                <div class="stat-card bg-white border border-gray-100 red animate-fade-in animate-fade-in-delay-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Outstanding</div>
                        <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-red-600">{{ number_format($stats['total_pending'], 0) }} RWF</div>
                    <div class="text-xs text-gray-400 mt-1">Requires attention</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-fade-in animate-fade-in-delay-2">
                <a href="{{ route('customers.create') }}" class="glass-card rounded-xl p-5 flex items-center gap-4 group transition-all duration-200">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">New Customer</div>
                        <div class="text-sm text-gray-500">Register a new water customer</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('meters.create') }}" class="glass-card rounded-xl p-5 flex items-center gap-4 group transition-all duration-200">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">Add Meter</div>
                        <div class="text-sm text-gray-500">Register a new meter for a customer</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('bills.create') }}" class="glass-card rounded-xl p-5 flex items-center gap-4 group transition-all duration-200">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">Generate Bill</div>
                        <div class="text-sm text-gray-500">Create a new water bill</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <!-- Recent Bills -->
            <div class="premium-card animate-fade-in animate-fade-in-delay-3">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Bills</h3>
                        <a href="{{ route('bills.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition">View All &rarr;</a>
                    </div>
                </div>
                <div class="p-6">
                    @if($stats['recent_bills']->count())
                        <div class="table-wrapper">
                            <table class="premium-table">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Consumption</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['recent_bills'] as $bill)
                                        <tr>
                                            <td class="font-medium text-gray-900">{{ $bill->customer->name }}</td>
                                            <td>{{ $bill->date->format('d M Y') }}</td>
                                            <td class="font-mono">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
                                            <td class="font-mono font-semibold text-gray-900">{{ number_format($bill->amount, 2) }} RWF</td>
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
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-gray-500">No bills yet.</p>
                            <a href="{{ route('bills.create') }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Generate your first bill</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
