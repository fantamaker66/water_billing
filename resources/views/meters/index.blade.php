<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="section-header">Meters</h2>
                <p class="text-sm text-gray-500 mt-1">Manage all water meters</p>
            </div>
            <a href="{{ route('meters.create') }}" class="btn-primary text-xs !px-4 !py-2">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Meter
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
                @if($meters->count())
                    <div class="table-wrapper">
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>Meter ID</th>
                                    <th>Customer</th>
                                    <th>Current Reading</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meters as $meter)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent">
                                        <td class="font-mono font-medium">#{{ $meter->meter_id }}</td>
                                        <td>
                                            <a href="{{ route('customers.show', $meter->customer) }}" class="text-blue-700 hover:text-blue-900 font-medium transition">
                                                {{ $meter->customer->name }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="inline-flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                                <span class="font-mono font-semibold text-gray-900">{{ number_format($meter->reading, 2) }}</span>
                                                <span class="text-xs text-gray-400">units</span>
                                            </span>
                                        </td>
                                        <td class="text-gray-500">{{ $meter->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('meters.edit', $meter) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 rounded-lg hover:bg-amber-100 transition">Edit</a>
                                                <form action="{{ route('meters.destroy', $meter) }}" method="POST" class="inline" onsubmit="return confirm('Delete this meter?')">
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
                    <div class="mt-6">{{ $meters->links() }}</div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 mb-1">No Meters Registered</h3>
                        <p class="text-gray-500 mb-4">Register your first meter for a customer.</p>
                        <a href="{{ route('meters.create') }}" class="btn-primary text-sm">Add Meter</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
