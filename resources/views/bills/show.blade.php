<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Bill #{{ $bill->bill_id }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $bill->date->format('F d, Y') }}</p>
            </div>
            <div class="flex gap-2">
                @if($bill->status !== 'paid')
                    <form action="{{ route('bills.mark-paid', $bill) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn-success text-xs !px-4 !py-2">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Mark as Paid
                        </button>
                    </form>
                @endif
                <a href="{{ route('bills.edit', $bill) }}" class="btn-warning text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <div class="premium-card animate-fade-in">
            <!-- Invoice Header -->
            <div class="p-8 border-b border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-lg animated-gradient flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            </div>
                            <span class="text-xl font-bold text-gray-900">Kigali<span class="text-blue-500">Water</span></span>
                        </div>
                        <p class="text-sm text-gray-500">Water Billing Invoice</p>
                    </div>
                    <div class="text-right">
                        <span class="status-badge {{ $bill->status }} text-sm !px-4 !py-2">
                            {{ strtoupper($bill->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer & Meter -->
            <div class="p-8 border-b border-gray-100">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-2">Bill To</h4>
                        <p class="font-semibold text-gray-900">{{ $bill->customer->name }}</p>
                        <p class="text-sm text-gray-600">{{ $bill->customer->address }}</p>
                        <p class="text-xs text-gray-400 mt-1">Customer ID: #{{ $bill->cust_id }}</p>
                    </div>
                    <div class="text-right">
                        <h4 class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-2">Meter Info</h4>
                        <p class="font-semibold text-gray-900">Meter #{{ $bill->meter_id }}</p>
                        <p class="text-sm text-gray-600">Bill Date: {{ $bill->date->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Charges -->
            <div class="p-8">
                <h4 class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-4">Consumption & Charges</h4>
                <div class="table-wrapper">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">Previous Reading</td>
                                <td class="px-4 py-3 text-right font-mono text-sm">{{ number_format($bill->previous_reading, 2) }} units</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">Current Reading</td>
                                <td class="px-4 py-3 text-right font-mono text-sm">{{ number_format($bill->current_reading, 2) }} units</td>
                            </tr>
                            <tr class="font-medium">
                                <td class="px-4 py-3 text-sm text-gray-800">Water Consumed</td>
                                <td class="px-4 py-3 text-right font-mono text-sm">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">Rate per Unit</td>
                                <td class="px-4 py-3 text-right font-mono text-sm">{{ number_format($bill->rate_per_unit, 0) }} RWF</td>
                            </tr>
                            <tr class="bg-gradient-to-r from-blue-50/50 to-transparent">
                                <td class="px-4 py-4 text-base font-bold text-gray-900">Total Amount</td>
                                <td class="px-4 py-4 text-right font-mono text-xl font-bold text-blue-600">{{ number_format($bill->amount, 2) }} RWF</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-100 flex justify-between items-center">
                    <a href="{{ route('bills.index') }}" class="text-sm text-gray-500 hover:text-blue-600 transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Bills
                    </a>
                    @if($bill->status !== 'paid')
                        <form action="{{ route('bills.mark-paid', $bill) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-success text-sm">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Pay Now
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
