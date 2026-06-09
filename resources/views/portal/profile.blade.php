<x-portal-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">My Profile</h2>
            <p class="text-sm text-gray-500 mt-1">Your account information</p>
        </div>
    </x-slot>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Customer Info -->
        <div class="premium-card animate-fade-in">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Personal Details
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Full Name</label>
                    <p class="text-gray-900 font-medium mt-1">{{ $customer->name }}</p>
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Service Address</label>
                    <p class="text-gray-900 mt-1">{{ $customer->address }}</p>
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Customer ID</label>
                    <p class="text-gray-900 font-mono mt-1">#{{ $customer->cust_id }}</p>
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Account Email</label>
                    <p class="text-gray-900 mt-1">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <!-- Meters -->
        <div class="premium-card animate-fade-in animate-fade-in-delay-2">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    My Meters
                </h3>
            </div>
            <div class="p-6">
                @if($customer->meters->count())
                    <div class="space-y-3">
                        @foreach($customer->meters as $meter)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
                                <div>
                                    <span class="text-sm font-medium text-gray-900">Meter #{{ $meter->meter_id }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-mono font-semibold text-gray-900">{{ number_format($meter->reading, 2) }} units</span>
                                    <div class="text-xs text-gray-400">Current Reading</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No meters registered yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-portal-layout>
