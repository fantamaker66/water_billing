<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="section-header">Edit Bill #{{ $bill->bill_id }}</h2>
            <p class="text-sm text-gray-500 mt-1">Update bill details</p>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto">
        <div class="premium-card animate-fade-in">
            <div class="p-8">
                <form action="{{ route('bills.update', $bill) }}" method="POST">
                    @csrf @method('PATCH')

                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <x-input-label for="amount" :value="__('Amount (RWF)')" />
                            <input id="amount" class="premium-input mt-1.5" type="number" step="0.01" name="amount" :value="old('amount', $bill->amount)" required />
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="date" :value="__('Bill Date')" />
                            <input id="date" class="premium-input mt-1.5" type="date" name="date" :value="old('date', $bill->date->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <x-input-label for="previous_reading" :value="__('Previous Reading')" />
                            <input id="previous_reading" class="premium-input mt-1.5" type="number" step="0.01" name="previous_reading" :value="old('previous_reading', $bill->previous_reading)" required />
                            <x-input-error :messages="$errors->get('previous_reading')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="current_reading" :value="__('Current Reading')" />
                            <input id="current_reading" class="premium-input mt-1.5" type="number" step="0.01" name="current_reading" :value="old('current_reading', $bill->current_reading)" required />
                            <x-input-error :messages="$errors->get('current_reading')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="premium-input mt-1.5" required>
                            <option value="pending" {{ old('status', $bill->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ old('status', $bill->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="overdue" {{ old('status', $bill->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('bills.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Cancel</a>
                        <button type="submit" class="btn-primary text-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Update Bill
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
