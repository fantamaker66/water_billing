<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="section-header">New Meter</h2>
            <p class="text-sm text-gray-500 mt-1">Register a new water meter for a customer</p>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto">
        <div class="premium-card animate-fade-in">
            <div class="p-8">
                <form action="{{ route('meters.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="cust_id" :value="__('Customer')" />
                        <select id="cust_id" name="cust_id" class="premium-input mt-1.5" required>
                            <option value="">Select a customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id || request('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                                    {{ $customer->name }} (ID: #{{ $customer->cust_id }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('cust_id')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="reading" :value="__('Current Meter Reading (units)')" />
                        <input id="reading" class="premium-input mt-1.5" type="number" step="0.01" name="reading" :value="old('reading', 0)" required />
                        <p class="text-xs text-gray-400 mt-1.5">Enter the current reading displayed on the meter</p>
                        <x-input-error :messages="$errors->get('reading')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('meters.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Cancel</a>
                        <button type="submit" class="btn-primary text-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Create Meter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
