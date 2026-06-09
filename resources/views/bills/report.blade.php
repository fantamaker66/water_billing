<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Billing Report</h2>
                <p class="text-sm text-gray-500 mt-1">Financial overview of water billing operations</p>
            </div>
            <a href="{{ route('bills.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Bills
            </a>
        </div>
    </x-slot>

    <div class="py-8 space-y-6">
        <!-- Overall Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 animate-fade-in">
            <div class="premium-card p-6 border-l-4 border-l-blue-500">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Billed</div>
                <div class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($overall['total_billed'], 0) }} <span class="text-sm font-normal text-gray-500">RWF</span></div>
            </div>
            <div class="premium-card p-6 border-l-4 border-l-emerald-500">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Collected</div>
                <div class="text-3xl font-bold text-emerald-600 mt-2">{{ number_format($overall['total_paid'], 0) }} <span class="text-sm font-normal text-gray-500">RWF</span></div>
            </div>
            <div class="premium-card p-6 border-l-4 border-l-amber-500">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Pending</div>
                <div class="text-3xl font-bold text-amber-600 mt-2">{{ number_format($overall['total_pending'], 0) }} <span class="text-sm font-normal text-gray-500">RWF</span></div>
            </div>
            <div class="premium-card p-6 border-l-4 border-l-red-500">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Outstanding</div>
                <div class="text-3xl font-bold text-red-600 mt-2">{{ number_format($overall['outstanding'], 0) }} <span class="text-sm font-normal text-gray-500">RWF</span></div>
            </div>
        </div>

        <!-- Customer Breakdown -->
        <div class="premium-card animate-fade-in animate-fade-in-delay-2">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Customer Billing Summary</h3>
            </div>
            <div class="p-6">
                @if($customers->count())
                    <div class="table-wrapper">
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Total Bills</th>
                                    <th>Paid</th>
                                    <th>Total Billed</th>
                                    <th>Total Paid</th>
                                    <th>Pending</th>
                                    <th>Outstanding</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent">
                                        <td><a href="{{ route('customers.show', $customer) }}" class="text-blue-700 hover:text-blue-900 font-medium">{{ $customer->name }}</a></td>
                                        <td class="text-center">{{ $customer->bills_count }}</td>
                                        <td class="text-center">{{ $customer->paid_bills_count }}</td>
                                        <td class="font-mono">{{ number_format($customer->total_billed, 0) }}</td>
                                        <td class="font-mono text-emerald-600">{{ number_format($customer->total_paid, 0) }}</td>
                                        <td class="font-mono text-amber-600">{{ number_format($customer->total_pending, 0) }}</td>
                                        <td class="font-mono {{ $customer->outstanding_balance > 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ number_format($customer->outstanding_balance, 0) }}</td>
                                        <td>
                                            @if($customer->outstanding_balance <= 0)
                                                <span class="status-badge paid">Settled</span>
                                            @else
                                                <span class="status-badge overdue">Outstanding</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500">No data available for reporting.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
