<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    /**
     * Display all reports submitted by the authenticated citizen.
     */
    public function index(): View
    {
        $reports = Report::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the human rights violation report submission form.
     */
    public function create(): View
    {
        return view('reports.create');
    }

    /**
     * Store a newly submitted report.
     *
     * [v1 Intentional A04]: Saves reporter_nik and reporter_phone in plaintext.
     * [v1 Intentional A06]: No rate limiting on submissions (allows spam flooding).
     * [v1 Intentional A08]: Unrestricted file upload into public/uploads/evidence using original client filename.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:32'],
            'phone' => ['required', 'string', 'max:32'],
            'caseTitle' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'eventDate' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'chronology' => ['required', 'string'],
            'evidence' => ['nullable', 'file'],
        ]);

        $evidencePath = null;

        if ($request->hasFile('evidence')) {
            $file = $request->file('evidence');
            $uploadDirectory = public_path('uploads/evidence');

            if (! File::isDirectory($uploadDirectory)) {
                File::makeDirectory($uploadDirectory, 0755, true);
            }

            $originalName = $file->getClientOriginalName();
            $file->move($uploadDirectory, $originalName);
            $evidencePath = 'uploads/evidence/' . $originalName;
        }

        $ticketCode = 'LHM-2026-' . str_pad((string) (Report::count() + 1), 3, '0', STR_PAD_LEFT);

        $report = Report::create([
            'user_id' => Auth::id(),
            'ticket_code' => $ticketCode,
            'reporter_nik' => $validated['nik'],
            'reporter_phone' => $validated['phone'],
            'title' => $validated['caseTitle'],
            'category' => $validated['category'],
            'incident_date' => $validated['eventDate'],
            'incident_location' => $validated['location'],
            'description' => $validated['chronology'],
            'evidence_path' => $evidencePath,
            'status' => 'pending',
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'admin_id' => null,
            'status' => 'pending',
            'admin_note' => 'Laporan diterima sistem.',
        ]);

        return redirect()
            ->route('reports.show', $report->id)
            ->with('success', "Laporan berhasil dikirim dengan nomor tiket {$report->ticket_code}.");
    }

    /**
     * Display the detail view of a report.
     *
     * [v1 Intentional A01]: IDOR — missing ownership or admin role authorization check.
     * [v1 Intentional A10]: No numeric validation on $id, allowing raw PostgreSQL syntax error exposure.
     */
    public function show($id): View
    {
        $report = Report::with(['user', 'histories.admin'])->findOrFail($id);

        return view('reports.show', compact('report'));
    }

    /**
     * Download the uploaded evidence file for a report.
     *
     * [v1 Intentional A01]: IDOR — missing ownership or admin role authorization check.
     */
    public function downloadEvidence($id): BinaryFileResponse
    {
        $report = Report::findOrFail($id);

        if (! $report->evidence_path) {
            abort(404, 'Bukti lampiran tidak tersedia.');
        }

        $fullPath = public_path($report->evidence_path);

        if (! File::exists($fullPath)) {
            abort(404, 'File bukti tidak ditemukan di server.');
        }

        return response()->download($fullPath);
    }
}