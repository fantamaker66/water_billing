<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="section-header">Generate Bill</h2>
            <p class="text-sm text-gray-500 mt-1">Create a new water bill based on meter readings</p>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto">
        <div class="premium-card animate-fade-in">
            <div class="p-8">
                <!-- Info Banner -->
                <div class="mb-6 p-4 rounded-xl bg-gradient-to-r from-blue-50 to-emerald-50 border border-blue-200 text-sm text-blue-700 flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <strong>Bill Calculation:</strong> Rate is <strong>500 RWF</strong> per unit of water consumed. 
                        The system automatically calculates consumption based on the current meter reading and the previous bill.
                    </div>
                </div>

                <form action="{{ route('bills.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="cust_id" :value="__('Customer')" />
                        <select id="cust_id" name="cust_id" class="premium-input mt-1.5" required>
                            <option value="">Select a customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->meters->count() }} meter(s))
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('cust_id')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="meter_id" :value="__('Meter')" />
                        <select id="meter_id" name="meter_id" class="premium-input mt-1.5" required>
                            <option value="">First select a customer</option>
                        </select>
                        <x-input-error :messages="$errors->get('meter_id')" class="mt-2" />
                    </div>

                    <!-- Preview -->
                    <div class="mb-6 p-5 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Bill Preview
                        </h4>
                        <div id="bill-preview" class="text-sm text-gray-500">
                            Select a customer and meter to see the bill calculation.
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('bills.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Cancel</a>
                        <button type="submit" class="btn-primary text-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                            </svg>
                            Generate Bill
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const customers = @json($customers);

        document.getElementById('cust_id')?.addEventListener('change', function() {
            const meterSelect = document.getElementById('meter_id');
            const preview = document.getElementById('bill-preview');
            const customer = customers.find(c => c.cust_id == this.value);

            meterSelect.innerHTML = '<option value="">Select a meter</option>';
            preview.innerHTML = 'Select a customer and meter to see the bill calculation.';

            if (customer && customer.meters && customer.meters.length > 0) {
                customer.meters.forEach(meter => {
                    const option = document.createElement('option');
                    option.value = meter.meter_id;
                    option.textContent = 'Meter #' + meter.meter_id + ' - Reading: ' + parseFloat(meter.reading).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' units';
                    option.dataset.reading = meter.reading;
                    meterSelect.appendChild(option);
                });
            }
        });

        document.getElementById('meter_id')?.addEventListener('change', function() {
            const preview = document.getElementById('bill-preview');
            const selectedOption = this.options[this.selectedIndex];

            if (selectedOption && selectedOption.dataset.reading !== undefined) {
                const currentReading = parseFloat(selectedOption.dataset.reading);
                preview.innerHTML = '<div class="space-y-1 text-gray-700">' +
                    '<p>Current Reading: <strong class="font-mono">' + currentReading.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</strong> units</p>' +
                    '<p>Rate: <strong>500 RWF</strong> per unit</p>' +
                    '<p class="text-gray-400 text-xs italic mt-2">Final amount calculated upon generation using the last billed reading.</p>' +
                    '</div>';
            } else {
                preview.innerHTML = 'Select a meter to see details.';
            }
        });
    </script>
    @endpush
</x-app-layout>
