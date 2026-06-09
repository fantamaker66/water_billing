<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Meter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MeterController extends Controller
{
    public function index(): View
    {
        $meters = Meter::with('customer')->latest()->paginate(10);
        return view('meters.index', compact('meters'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('meters.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cust_id' => ['required', 'exists:customers,cust_id'],
            'reading' => ['required', 'numeric', 'min:0'],
        ]);

        Meter::create($validated);

        return redirect()->route('meters.index')
            ->with('success', 'Meter created successfully.');
    }

    public function show(Meter $meter): View
    {
        $meter->load(['customer', 'bills' => fn($q) => $q->latest('date')]);
        return view('meters.show', compact('meter'));
    }

    public function edit(Meter $meter): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('meters.edit', compact('meter', 'customers'));
    }

    public function update(Request $request, Meter $meter): RedirectResponse
    {
        $validated = $request->validate([
            'cust_id' => ['required', 'exists:customers,cust_id'],
            'reading' => ['required', 'numeric', 'min:0'],
        ]);

        $meter->update($validated);

        return redirect()->route('meters.index')
            ->with('success', 'Meter updated successfully.');
    }

    public function destroy(Meter $meter): RedirectResponse
    {
        $meter->delete();

        return redirect()->route('meters.index')
            ->with('success', 'Meter deleted successfully.');
    }
}
