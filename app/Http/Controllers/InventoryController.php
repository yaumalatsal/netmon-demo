<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Credential;
use App\Models\Device;
use App\Models\Server;
use App\Models\Subscription;
use App\Models\Tool;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'servers' => Server::count(),
            'devices' => Device::count(),
            'tools' => Tool::count(),
            'subscriptions' => Subscription::count(),
            'credentials' => Credential::count(),
        ];

        $renewals = Subscription::whereBetween('renewal_date', [now(), now()->addDays(30)])
            ->orderBy('renewal_date', 'asc')
            ->get();

        $recentLogs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Inventory/Dashboard', compact('stats', 'renewals', 'recentLogs'));
    }
}
