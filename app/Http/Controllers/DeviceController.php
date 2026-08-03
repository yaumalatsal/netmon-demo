<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Device;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::withCount('credentials')->latest()->get();

        return Inertia::render('Inventory/Devices/Index', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'assigned_to' => 'nullable|string|max:255',
            'ip_address' => 'nullable|string|max:45',
            'mac_address' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'specs' => 'nullable|string|max:255',
            'os' => 'nullable|string|max:255',
            'windows_product_key' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Device::create($validated);

        return redirect()->back()->with('success', 'Perangkat berhasil ditambahkan.');
    }

    public function show(Device $device)
    {
        $device->load('credentials');

        return Inertia::render('Inventory/Devices/Show', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'assigned_to' => 'nullable|string|max:255',
            'ip_address' => 'nullable|string|max:45',
            'mac_address' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'specs' => 'nullable|string|max:255',
            'os' => 'nullable|string|max:255',
            'windows_product_key' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Only update product key if non-empty string provided or explicitly modifying
        if ($request->has('windows_product_key') && $request->input('windows_product_key') === null) {
            unset($validated['windows_product_key']);
        }

        $device->update($validated);

        return redirect()->back()->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function revealProductKey(Request $request, Device $device)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'REVEAL_PRODUCT_KEY',
            'target_id' => $device->id,
            'target_type' => Device::class,
            'detail' => 'Revealed Windows product key for device: '.$device->name,
        ]);

        return response()->json([
            'product_key' => $device->windows_product_key,
        ]);
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()->route('devices.index')->with('success', 'Perangkat berhasil dihapus.');
    }
}
