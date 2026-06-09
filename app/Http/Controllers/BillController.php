<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillController extends Controller
{
    private const RATE_PER_UNIT = 500.00;

    public function index(): View
    {
        $bills = Bill::with('customer', 'meter')
            ->latest('date')
            ->paginate(10);

        $summary = [
            'total_pending' => Bill::where('status', 'pending')->sum('amount'),
            'total_paid'    => Bill::where('status', 'paid')->sum('amount'),
            'pending_count' => Bill::where('status', 'pending')->count(),
        ];

        return view('bills.index', compact('bills', 'summary'));
    }

    public function create(): View
    {
        $customers = Customer::with('meters')->orderBy('name')->get();
        return view('bills.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cust_id' => ['required', 'exists:customers,cust_id'],
            'meter_id' => ['required', 'exists:meters,meter_id'],
        ]);

        // Ensure the meter belongs to the selected customer
        $meter = Meter::where('meter_id', $validated['meter_id'])
            ->where('cust_id', $validated['cust_id'])
            ->firstOrFail();
        $currentReading = $meter->reading;

        // Find the last bill for this meter to get the previous reading
        $lastBill = Bill::where('meter_id', $meter->meter_id)
            ->latest('date')
            ->first();

        $previousReading = $lastBill?->current_reading ?? 0;
        $consumption = max(0, $currentReading - $previousReading);
        $amount = $consumption * self::RATE_PER_UNIT;

        Bill::create([
            'cust_id'         => $validated['cust_id'],
            'meter_id'        => $validated['meter_id'],
            'amount'          => $amount,
            'date'            => Carbon::today(),
            'previous_reading' => $previousReading,
            'current_reading'  => $currentReading,
            'rate_per_unit'    => self::RATE_PER_UNIT,
            'status'           => 'pending',
        ]);

        return redirect()->route('bills.index')
            ->with('success', "Bill generated successfully: {$consumption} units × ".self::RATE_PER_UNIT." RWF = ".number_format($amount, 2)." RWF");
    }

    public function show(Bill $bill): View
    {
        $bill->load('customer', 'meter');
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('bills.edit', compact('bill', 'customers'));
    }

    public function update(Request $request, Bill $bill): RedirectResponse
    {
        $validated = $request->validate([
            'amount'  => ['required', 'numeric', 'min:0'],
            'date'    => ['required', 'date'],
            'status'  => ['required', 'in:pending,paid,overdue'],
            'current_reading' => ['required', 'numeric', 'min:0'],
            'previous_reading' => ['required', 'numeric', 'min:0'],
        ]);

        $bill->update($validated);

        return redirect()->route('bills.index')
            ->with('success', 'Bill updated successfully.');
    }

    public function destroy(Bill $bill): RedirectResponse
    {
        $bill->delete();

        return redirect()->route('bills.index')
            ->with('success', 'Bill deleted successfully.');
    }

    public function markPaid(Bill $bill): RedirectResponse
    {
        $bill->update(['status' => 'paid']);

        return redirect()->route('bills.index')
            ->with('success', 'Bill marked as paid.');
    }

    public function report(): View
    {
        $customers = Customer::with(['bills' => fn($q) => $q->latest('date')])
            ->withCount(['bills', 'bills as paid_bills_count' => fn($q) => $q->where('status', 'paid')])
            ->get()
            ->map(function ($customer) {
                $customer->total_billed = $customer->bills->sum('amount');
                $customer->total_paid = $customer->bills->where('status', 'paid')->sum('amount');
                $customer->total_pending = $customer->bills->whereIn('status', ['pending', 'overdue'])->sum('amount');
                $customer->outstanding_balance = $customer->total_billed - $customer->total_paid;
                return $customer;
            });

        $overall = [
            'total_billed' => $customers->sum('total_billed'),
            'total_paid'   => $customers->sum('total_paid'),
            'total_pending' => $customers->sum('total_pending'),
            'outstanding'  => $customers->sum('outstanding_balance'),
        ];

        return view('bills.report', compact('customers', 'overall'));
    }
}
