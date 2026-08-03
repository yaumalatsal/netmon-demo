<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Tool;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::withCount('credentials')->latest()->get();

        return Inertia::render('Inventory/Tools/Index', compact('tools'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'vendor' => 'nullable|string|max:255',
            'license_key' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Tool::create($validated);

        return redirect()->back()->with('success', 'Software/Tool berhasil ditambahkan.');
    }

    public function show(Tool $tool)
    {
        $tool->load('credentials');

        return Inertia::render('Inventory/Tools/Show', compact('tool'));
    }

    public function update(Request $request, Tool $tool)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'vendor' => 'nullable|string|max:255',
            'license_key' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $tool->update($validated);

        return redirect()->back()->with('success', 'Software/Tool berhasil diperbarui.');
    }

    public function revealLicenseKey(Request $request, Tool $tool)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'REVEAL_LICENSE_KEY',
            'target_id' => $tool->id,
            'target_type' => Tool::class,
            'detail' => 'Revealed license key for tool: '.$tool->name,
        ]);

        return response()->json([
            'license_key' => $tool->license_key,
        ]);
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();

        return redirect()->route('tools.index')->with('success', 'Software/Tool berhasil dihapus.');
    }
}
