<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Bills</h2>
                <p class="text-sm text-gray-500 mt-1">Manage water bills and track payments</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('bills.report') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-green-700 bg-green-50 border border-green-200 hover:bg-green-100 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    View Report
                </a>
                <a href="{{ route('bills.create') }}" class="btn-primary text-xs !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Generate Bill
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 space-y-6">
        @if (session('success'))
            <div class="px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3 animate-fade-in">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 animate-fade-in">
            <div class="stat-card bg-white border border-gray-100 blue">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Billed</div>
                <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary['total_pending'] + $summary['total_paid'], 0) }} RWF</div>
                <div class="text-xs text-gray-400 mt-1">{{ $bills->total() }} bills</div>
            </div>
            <div class="stat-card bg-white border border-gray-100 green">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Collected</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($summary['total_paid'], 0) }} RWF</div>
                <div class="text-xs text-gray-400 mt-1">Paid bills</div>
            </div>
            <div class="stat-card bg-white border border-gray-100 amber">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Pending</div>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($summary['total_pending'], 0) }} RWF</div>
                <div class="text-xs text-gray-400 mt-1">{{ $summary['pending_count'] }} unpaid</div>
            </div>
            <div class="stat-card bg-white border border-gray-100 indigo">
                <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Collection Rate</div>
                @php $rate = ($summary['total_pending'] + $summary['total_paid'] > 0) ? round(($summary['total_paid'] / ($summary['total_pending'] + $summary['total_paid'])) * 100) : 0; @endphp
                <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $rate }}%</div>
                <div class="text-xs text-gray-400 mt-1">Payment rate</div>
            </div>
        </div>

        <!-- Bills Table -->
        <div class="premium-card animate-fade-in animate-fade-in-delay-2">
            <div class="p-6">
                @if($bills->count())
                    <div class="table-wrapper">
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>Bill ID</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Consumption</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bills as $bill)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent">
                                        <td class="font-mono font-medium">#{{ $bill->bill_id }}</td>
                                        <td><a href="{{ route('customers.show', $bill->customer) }}" class="text-blue-700 hover:text-blue-900 font-medium">{{ $bill->customer->name }}</a></td>
                                        <td class="text-gray-600">{{ $bill->date->format('d M Y') }}</td>
                                        <td class="font-mono">{{ number_format($bill->current_reading - $bill->previous_reading, 2) }} units</td>
                                        <td class="font-mono font-semibold text-gray-900">{{ number_format($bill->amount, 2) }} RWF</td>
                                        <td><span class="status-badge {{ $bill->status }}">{{ ucfirst($bill->status) }}</span></td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('bills.show', $bill) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition">View</a>
                                                @if($bill->status !== 'paid')
                                                    <form action="{{ route('bills.mark-paid', $bill) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        <button class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">Pay</button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('bills.destroy', $bill) }}" method="POST" class="inline" onsubmit="return confirm('Delete this bill?')">
                                                    @csrf @method('DELETE')
                                                    <button class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 rounded-lg hover:bg-red-100 transition">Del</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">{{ $bills->links() }}</div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <h3 class="text-lg font-semibold text-gray-700 mb-1">No Bills</h3>
                        <p class="text-gray-500 mb-4">Generate your first bill.</p>
                        <a href="{{ route('bills.create') }}" class="btn-primary text-sm">Generate Bill</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
