<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function dashboard(): View
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user->cust_id) {
            return view('portal.dashboard')->with('error', 'No customer account linked.');
        }

        $customer = Customer::with(['meters', 'bills' => fn($q) => $q->latest('date')])
            ->findOrFail($user->cust_id);

        $stats = [
            'total_billed' => $customer->bills->sum('amount'),
            'total_paid' => $customer->bills->where('status', 'paid')->sum('amount'),
            'total_pending' => $customer->bills->whereIn('status', ['pending', 'overdue'])->sum('amount'),
            'pending_count' => $customer->bills->where('status', 'pending')->count(),
            'paid_count' => $customer->bills->where('status', 'paid')->count(),
        ];

        return view('portal.dashboard', compact('customer', 'stats'));
    }

    public function bills(): View
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user->cust_id) {
            return view('portal.dashboard')->with('error', 'No customer account linked.');
        }

        $bills = Bill::with('meter')
            ->where('cust_id', $user->cust_id)
            ->latest('date')
            ->paginate(15);

        return view('portal.bills', compact('bills'));
    }

    public function payBill(Bill $bill): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Ensure the bill belongs to the authenticated customer
        if ($bill->cust_id !== $user->cust_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($bill->status === 'paid') {
            return back()->with('error', 'This bill is already paid.');
        }

        $bill->update(['status' => 'paid']);

        return back()->with('success', 'Payment successful! Bill #' . $bill->bill_id . ' has been paid.');
    }

    public function lookup(Request $request): View
    {
        $query = $request->input('q');
        $results = [];

        if ($query) {
            // Try to find by customer ID or meter ID
            $customer = Customer::where('cust_id', $query)->first();
            $meter = Meter::where('meter_id', $query)->first();

            if ($customer) {
                $results = Bill::with('meter')
                    ->where('cust_id', $customer->cust_id)
                    ->latest('date')
                    ->get();
            } elseif ($meter) {
                $results = Bill::with('meter')
                    ->where('meter_id', $meter->meter_id)
                    ->latest('date')
                    ->get();
            }
        }

        return view('portal.lookup', compact('results', 'query'));
    }

    public function profile(): View
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user->cust_id) {
            return view('portal.dashboard')->with('error', 'No customer account linked.');
        }

        $customer = Customer::with('meters')->findOrFail($user->cust_id);

        return view('portal.profile', compact('customer'));
    }
}
