<?php

namespace App\Http\Controllers;

use App\Support\DemoReportCatalog;
use App\Support\DemoSession;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemoPortfolioController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (DemoSession::isAuthenticated($request)) {
            return redirect()->route('reports.index', $this->localeParams());
        }

        return view('demo.login');
    }

    public function login(Request $request): RedirectResponse
    {
        DemoSession::startSession($request);

        return redirect()
            ->route('reports.index', $this->localeParams())
            ->with('success', __('demo.messages.login_success'));
    }

    public function logout(Request $request): RedirectResponse
    {
        DemoSession::logout($request);

        return redirect()
            ->route('home', $this->localeParams())
            ->with('success', __('demo.messages.logout_success'));
    }

    public function index(Request $request): View
    {
        $reports = collect(DemoReportCatalog::allForRequest($request));

        return view('demo.reports.index', compact('reports'));
    }

    public function create(): View
    {
        return view('demo.reports.create', [
            'categories' => DemoReportCatalog::CATEGORIES,
            'maxTitleBytes' => DemoSession::limit('max_title_bytes', 80),
            'maxLocationBytes' => DemoSession::limit('max_location_bytes', 80),
            'maxDescriptionBytes' => DemoSession::limit('max_description_bytes', 240),
            'maxCustomReports' => DemoSession::limit('max_custom_reports', 2),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $maxTitleBytes = DemoSession::limit('max_title_bytes', 80);
        $maxLocationBytes = DemoSession::limit('max_location_bytes', 80);
        $maxDescriptionBytes = DemoSession::limit('max_description_bytes', 240);

        $maxBytesRule = static function (int $maxBytes): Closure {
            return static function (string $attribute, mixed $value, Closure $fail) use ($maxBytes): void {
                if (is_string($value) && strlen($value) > $maxBytes) {
                    $fail(__('demo.validation.max_bytes', ['max' => $maxBytes]));
                }
            };
        };

        $allowedCategories = implode(',', DemoReportCatalog::CATEGORIES);

        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'max:32'],
            'phone' => ['required', 'string', 'max:32'],
            'caseTitle' => ['required', 'string', $maxBytesRule($maxTitleBytes)],
            'category' => ['required', 'string', 'in:' . $allowedCategories],
            'eventDate' => ['required', 'date', 'before_or_equal:today'],
            'location' => ['required', 'string', $maxBytesRule($maxLocationBytes)],
            'chronology' => ['required', 'string', $maxBytesRule($maxDescriptionBytes)],
            'evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($validator->fails()) {
            $safeOld = DemoSession::sanitizeOldInputForRequest(
                $request,
                $request->only([
                    'nik',
                    'phone',
                    'caseTitle',
                    'category',
                    'eventDate',
                    'location',
                    'chronology',
                ]),
                $validator->errors()->getMessages()
            );

            return redirect()
                ->route('reports.create', $this->localeParams())
                ->withErrors($validator)
                ->withInput($safeOld);
        }

        $validated = $validator->validated();
        $evidenceExt = '';

        // Zero disk write: file tidak pernah di-store() atau di-move(); nama file asli tidak disimpan ke cookie.
        if ($request->hasFile('evidence')) {
            $file = $request->file('evidence');
            $detected = strtolower((string) ($file->extension() ?: $file->getClientOriginalExtension()));
            if (in_array($detected, DemoReportCatalog::ALLOWED_EVIDENCE_EXTS, true)) {
                $evidenceExt = $detected;
            }
        }

        $saved = DemoSession::addCustomReport($request, [
            'nik' => $validated['nik'],
            'phone' => $validated['phone'],
            'caseTitle' => $validated['caseTitle'],
            'category' => $validated['category'],
            'eventDate' => $validated['eventDate'],
            'location' => $validated['location'],
            'chronology' => $validated['chronology'],
            'evidence_ext' => $evidenceExt,
        ]);

        $params = array_merge(['id' => $saved['id']], $this->localeParams());

        return redirect()
            ->route('reports.show', $params)
            ->with('success', __('demo.messages.created', ['ticket' => $saved['ticket_code']]));
    }

    public function show(Request $request, int $id): View
    {
        $report = DemoReportCatalog::findForRequest($request, $id);
        abort_if($report === null, 404);

        return view('demo.reports.show', compact('report'));
    }

    public function downloadEvidence(Request $request, int $id): StreamedResponse
    {
        $report = DemoReportCatalog::findForRequest($request, $id);
        abort_if($report === null || empty($report['evidence_ext']), 404);

        $ticket = (string) $report['ticket_code'];
        $filename = 'bukti-simulasi-' . preg_replace('/[^A-Z0-9\-]/', '', $ticket) . '.txt';
        $content = __('demo.evidence_download.body', [
            'ticket' => $ticket,
            'ext' => strtoupper((string) $report['evidence_ext']),
        ]);

        return response()->streamDownload(static function () use ($content): void {
            echo $content;
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function localeParams(): array
    {
        return app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    }
}