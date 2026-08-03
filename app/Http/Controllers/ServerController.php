<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServerController extends Controller
{
    public function index()
    {
        $servers = Server::withCount('credentials')->latest()->get();

        return Inertia::render('Inventory/Servers/Index', compact('servers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'ip_address' => 'nullable|string|max:45',
            'specs' => 'nullable|string|max:255',
            'os' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        Server::create($validated);

        return redirect()->back()->with('success', 'Server berhasil ditambahkan.');
    }

    public function show(Server $server)
    {
        $server->load('credentials');

        return Inertia::render('Inventory/Servers/Show', compact('server'));
    }

    public function update(Request $request, Server $server)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'ip_address' => 'nullable|string|max:45',
            'specs' => 'nullable|string|max:255',
            'os' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $server->update($validated);

        return redirect()->back()->with('success', 'Server berhasil diperbarui.');
    }

    public function destroy(Server $server)
    {
        $server->delete();

        return redirect()->route('servers.index')->with('success', 'Server berhasil dihapus.');
    }
}
