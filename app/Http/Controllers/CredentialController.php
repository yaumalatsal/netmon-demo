<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Credential;
use Illuminate\Http\Request;

class CredentialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'secret' => 'required|string',
            'credentialable_type' => 'required|string',
            'credentialable_id' => 'required|integer',
        ]);

        Credential::create($validated);

        return back()->with('success', 'Kredensial berhasil ditambahkan.');
    }

    public function reveal(Request $request, Credential $credential)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'REVEAL_CREDENTIAL',
            'target_id' => $credential->id,
            'target_type' => Credential::class,
            'detail' => 'Revealed credential: '.$credential->label,
        ]);

        return response()->json([
            'secret' => $credential->secret,
        ]);
    }

    public function destroy(Credential $credential)
    {
        $credential->delete();

        return back()->with('success', 'Kredensial berhasil dihapus.');
    }
}
