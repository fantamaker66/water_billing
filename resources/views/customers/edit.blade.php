<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="section-header">Edit Customer</h2>
            <p class="text-sm text-gray-500 mt-1">Update customer information</p>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto">
        <div class="premium-card animate-fade-in">
            <div class="p-8">
                <form action="{{ route('customers.update', $customer) }}" method="POST">
                    @csrf @method('PATCH')

                    <div class="mb-6">
                        <x-input-label for="name" :value="__('Customer Name')" />
                        <input id="name" class="premium-input mt-1.5" type="text" name="name" :value="old('name', $customer->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="address" :value="__('Address')" />
                        <textarea id="address" name="address" rows="3" class="premium-input mt-1.5" required>{{ old('address', $customer->address) }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('customers.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Cancel</a>
                        <button type="submit" class="btn-primary text-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Update Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
