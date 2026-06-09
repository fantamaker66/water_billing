<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Customers</h2>
                <p class="text-sm text-gray-500 mt-1">Manage all water utility customers</p>
            </div>
            <a href="{{ route('customers.create') }}" class="btn-primary text-xs !px-4 !py-2">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                New Customer
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        @if (session('success'))
            <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3 animate-fade-in">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="premium-card animate-fade-in">
            <div class="p-6">
                @if($customers->count())
                    <div class="table-wrapper">
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Meters</th>
                                    <th>Bills</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent">
                                        <td class="text-gray-500 font-mono">#{{ $customer->cust_id }}</td>
                                        <td>
                                            <a href="{{ route('customers.show', $customer) }}" class="text-blue-700 hover:text-blue-900 font-medium transition">
                                                {{ $customer->name }}
                                            </a>
                                        </td>
                                        <td class="text-gray-600">{{ $customer->address }}</td>
                                        <td><span class="inline-flex items-center gap-1 text-sm"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span> {{ $customer->meters_count }}</span></td>
                                        <td><span class="inline-flex items-center gap-1 text-sm"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span> {{ $customer->bills_count }}</span></td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('customers.show', $customer) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition">View</a>
                                                <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 rounded-lg hover:bg-amber-100 transition">Edit</a>
                                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this customer and all related data?')">
                                                    @csrf @method('DELETE')
                                                    <button class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 rounded-lg hover:bg-red-100 transition">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">
                        {{ $customers->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 mb-1">No Customers</h3>
                        <p class="text-gray-500 mb-4">Get started by registering your first customer.</p>
                        <a href="{{ route('customers.create') }}" class="btn-primary text-sm">New Customer</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
