<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\SecurityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin verification dashboard with KPI counts and report filters.
     *
     * [v1 Intentional A01]: Vertical Privilege Escalation — no check for Auth::user()->role === 'admin'.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        $query = Report::with('user')->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'ILIKE', "%{$search}%")
                    ->orWhere('title', 'ILIKE', "%{$search}%")
                    ->orWhere('incident_location', 'ILIKE', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $reports = $query->get();

        return view('admin.dashboard', compact('reports', 'stats'));
    }

    /**
     * Update a report's verification status and record a history note.
     *
     * [v1 Intentional A01]: Vertical Privilege Escalation — no check for Auth::user()->role === 'admin'.
     */
    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'statusSelect' => ['required', 'in:pending,diproses,selesai,ditolak'],
            'followUpNotes' => ['required', 'string'],
        ]);

        $report = Report::findOrFail($id);

        $report->update([
            'status' => $validated['statusSelect'],
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'admin_id' => Auth::id(),
            'status' => $validated['statusSelect'],
            'admin_note' => $validated['followUpNotes'],
        ]);

        return back()->with('success', "Status laporan {$report->ticket_code} berhasil diperbarui menjadi {$validated['statusSelect']}.");
    }

    /**
     * Display the security audit logs page.
     *
     * [v1 Intentional A01]: No admin role check in v1.
     */
    public function securityLogs(): View
    {
        $logs = SecurityLog::with('user')
            ->latest('created_at')
            ->get();

        return view('admin.security-logs', compact('logs'));
    }
}