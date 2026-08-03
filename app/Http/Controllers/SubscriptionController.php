<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::withCount('credentials')->orderBy('renewal_date', 'asc')->get();

        return Inertia::render('Inventory/Subscriptions/Index', compact('subscriptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vendor' => 'nullable|string|max:255',
            'cost_per_month' => 'nullable|numeric|min:0',
            'billing_cycle' => 'nullable|string|max:255',
            'renewal_date' => 'nullable|date',
            'owner_note' => 'nullable|string|max:255',
        ]);

        Subscription::create($validated);

        return redirect()->back()->with('success', 'Langganan berhasil ditambahkan.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load('credentials');

        return Inertia::render('Inventory/Subscriptions/Show', compact('subscription'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vendor' => 'nullable|string|max:255',
            'cost_per_month' => 'nullable|numeric|min:0',
            'billing_cycle' => 'nullable|string|max:255',
            'renewal_date' => 'nullable|date',
            'owner_note' => 'nullable|string|max:255',
        ]);

        $subscription->update($validated);

        return redirect()->back()->with('success', 'Langganan berhasil diperbarui.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('success', 'Langganan berhasil dihapus.');
    }
}
