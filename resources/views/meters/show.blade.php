<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Meter #{{ $meter->meter_id }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Customer: <a href="{{ route('customers.show', $meter->customer) }}" class="text-blue-600 hover:underline">{{ $meter->customer->name }}</a>
                </p>
            </div>
            <a href="{{ route('meters.edit', $meter) }}" class="btn-warning text-xs !px-4 !py-2">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
        </div>
    </x-slot>

    <div class="py-8 space-y-6">
        <!-- Meter Info -->
        <div class="grid md:grid-cols-3 gap-4 animate-fade-in">
            <div class="premium-card p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Current Reading</div>
                        <div class="text-2xl font-bold text-gray-900 font-mono">{{ number_format($meter->reading, 2) }} <span class="text-sm font-normal text-gray-500">units</span></div>
                    </div>
                </div>
            </div>
            <div class="premium-card p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Bills Generated</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $meter->bills->count() }}</div>
                    </div>
                </div>
            </div>
            <div class="premium-card p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Customer</div>
                        <div class="text-lg font-bold text-gray-900">{{ $meter->customer->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bill History -->
        <div class="premium-card animate-fade-in animate-fade-in-delay-2">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Bill History</h3>
            </div>
            <div class="p-6">
                @if($meter->bills->count())
                    <div class="table-wrapper">
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>Bill ID</th>
                                    <th>Date</th>
                                    <th>Prev Reading</th>
                                    <th>Curr Reading</th>
                                    <th>Consumption</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meter->bills as $bill)
                                    <tr>
                                        <td class="font-mono">#{{ $bill->bill_id }}</td>
                                        <td>{{ $bill->date->format('d M Y') }}</td>
                                        <td class="font-mono">{{ number_format($bill->previous_reading, 2) }}</td>
                                        <td class="font-mono">{{ number_format($bill->current_reading, 2) }}</td>
                                        <td class="font-mono font-semibold">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }}</td>
                                        <td class="font-mono font-semibold">{{ number_format($bill->amount, 2) }} RWF</td>
                                        <td><span class="status-badge {{ $bill->status }}">{{ ucfirst($bill->status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">No bills generated for this meter yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
