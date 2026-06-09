<x-portal-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">My Bills</h2>
            <p class="text-sm text-gray-500 mt-1">View and pay your water bills</p>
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

    <div class="premium-card animate-fade-in">
        <div class="p-6">
            @if($bills->count())
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Bill ID</th>
                                <th>Date</th>
                                <th>Meter</th>
                                <th>Previous Reading</th>
                                <th>Current Reading</th>
                                <th>Consumption</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bills as $bill)
                                <tr>
                                    <td class="font-medium text-gray-900">#{{ $bill->bill_id }}</td>
                                    <td>{{ $bill->date->format('d M Y') }}</td>
                                    <td>#{{ $bill->meter_id }}</td>
                                    <td class="font-mono">{{ number_format($bill->previous_reading, 2) }}</td>
                                    <td class="font-mono">{{ number_format($bill->current_reading, 2) }}</td>
                                    <td class="font-mono">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
                                    <td>{{ number_format($bill->rate_per_unit, 0) }} RWF/u</td>
                                    <td class="font-mono font-semibold text-gray-900">{{ number_format($bill->amount, 2) }} RWF</td>
                                    <td>
                                        <span class="status-badge {{ $bill->status }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($bill->status !== 'paid')
                                            <form action="{{ route('portal.bills.pay', $bill) }}" method="POST" onsubmit="return confirm('Confirm payment of {{ number_format($bill->amount, 2) }} RWF for Bill #{{ $bill->bill_id }}?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-success text-xs !px-4 !py-1.5">
                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    Pay Now
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-sm text-emerald-600 font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Paid
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $bills->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 mb-1">No Bills Found</h3>
                    <p class="text-gray-500">There are no bills associated with your account yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-portal-layout>
