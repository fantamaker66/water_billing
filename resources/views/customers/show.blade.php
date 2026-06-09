<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">{{ $customer->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Customer ID: #{{ $customer->cust_id }} | {{ $customer->address }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="btn-warning text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('meters.create', ['cust_id' => $customer->cust_id]) }}" class="btn-primary text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Meter
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 space-y-6">
        <!-- Meters -->
        <div class="premium-card animate-fade-in">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    Meters
                </h3>
            </div>
            <div class="p-6">
                @if($customer->meters->count())
                    <div class="space-y-3">
                        @foreach($customer->meters as $meter)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-emerald-500 flex items-center justify-center text-white text-sm font-bold">M</div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Meter #{{ $meter->meter_id }}</span>
                                        <div class="text-xs text-gray-400">Registered: {{ $meter->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-mono font-bold text-gray-900">{{ number_format($meter->reading, 2) }}</span>
                                    <div class="text-xs text-gray-400">Current Reading (units)</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">No meters assigned.</p>
                        <a href="{{ route('meters.create', ['cust_id' => $customer->cust_id]) }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Add a meter</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Bills -->
        <div class="premium-card animate-fade-in animate-fade-in-delay-2">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Bills
                </h3>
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->bills as $bill)
                                    <tr>
                                        <td class="font-mono">#{{ $bill->bill_id }}</td>
                                        <td>{{ $bill->date->format('d M Y') }}</td>
                                        <td class="font-mono">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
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
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">No bills generated yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
