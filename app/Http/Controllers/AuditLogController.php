<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Halaman Audit Log (khusus Admin).
 * Menampilkan siapa melakukan apa, pada modul mana, dan kapan.
 */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $action = strtoupper((string) $request->query('action', ''));
        $module = (string) $request->query('module', '');
        $userId = (string) $request->query('user', '');
        $date   = (string) $request->query('date', '');

        $logs = AuditLog::query()
            ->when(in_array($action, AuditLog::ACTIONS, true),
                fn ($q) => $q->where('action', $action))
            ->when(in_array($module, AuditLog::MODULES, true),
                fn ($q) => $q->where('module', $module))
            ->when(ctype_digit($userId) && $userId !== '',
                fn ($q) => $q->where('user_id', (int) $userId))
            ->when(preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1,
                fn ($q) => $q->whereDate('created_at', $date))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Daftar staff untuk dropdown filter
        $staff = User::whereIn('role', ['admin', 'operator'])
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $totals = [
            'all'    => AuditLog::count(),
            'CREATE' => AuditLog::where('action', 'CREATE')->count(),
            'UPDATE' => AuditLog::where('action', 'UPDATE')->count(),
            'DELETE' => AuditLog::where('action', 'DELETE')->count(),
        ];

        $filtered = $action !== '' || $module !== '' || $userId !== '' || $date !== '';

        return view('audit-logs.index', compact(
            'logs', 'staff', 'totals', 'action', 'module', 'userId', 'date', 'filtered'
        ));
    }
}
