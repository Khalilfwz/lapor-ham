<?php

namespace App\Support;

use Illuminate\Http\Request;

class DemoSession
{
    public const KEY_AUTH = 'demo_auth';
    public const KEY_EXPIRES_AT = 'demo_expires_at';
    public const KEY_REPORTS = 'demo_reports';

    /**
     * Anggaran konservatif ukuran header Set-Cookie (sisakan ruang aman di bawah 4096 byte).
     */
    private const MAX_ESTIMATED_COOKIE_BYTES = 3650;

    /**
     * Batas konservatif JSON _old_input agar validation error tidak menjebol cookie.
     */
    private const MAX_OLD_INPUT_JSON_BYTES = 320;

    public static function limit(string $key, int $default): int
    {
        $limits = config('portfolio.demo_limits');
        if (! is_array($limits)) {
            return $default;
        }

        $value = $limits[$key] ?? $default;

        return is_int($value) && $value > 0 ? $value : $default;
    }

    public static function isAuthenticated(Request $request): bool
    {
        if (! $request->hasSession()) {
            return false;
        }

        $isAuthed = $request->session()->get(self::KEY_AUTH) === true;
        $expiresAt = (int) $request->session()->get(self::KEY_EXPIRES_AT, 0);

        return $isAuthed && $expiresAt > now()->timestamp;
    }

    public static function isExpired(Request $request): bool
    {
        if (! $request->hasSession()) {
            return false;
        }

        $isAuthed = $request->session()->get(self::KEY_AUTH) === true;
        $expiresAt = (int) $request->session()->get(self::KEY_EXPIRES_AT, 0);

        return $isAuthed && $expiresAt <= now()->timestamp;
    }

    public static function startSession(Request $request): void
    {
        $ttlMinutes = self::limit('ttl_minutes', 30);

        $request->session()->regenerate();
        $request->session()->put([
            self::KEY_AUTH => true,
            self::KEY_EXPIRES_AT => now()->addMinutes($ttlMinutes)->timestamp,
        ]);
    }

    public static function clearAuth(Request $request): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $request->session()->forget([self::KEY_AUTH, self::KEY_EXPIRES_AT]);
    }

    public static function logout(Request $request): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function getCustomReports(Request $request): array
    {
        if (! $request->hasSession()) {
            return [];
        }

        $raw = $request->session()->get(self::KEY_REPORTS, []);
        if (! is_array($raw)) {
            return [];
        }

        $maxReports = self::limit('max_custom_reports', 2);
        $valid = [];

        foreach ($raw as $item) {
            if (is_array($item) && isset($item['i'], $item['k'], $item['t'])) {
                $valid[] = $item;
            }
        }

        return array_slice($valid, -$maxReports);
    }

    /**
     * Simpan laporan custom (FIFO maks 2 + fail-safe ukuran cookie < 4096 byte).
     *
     * @param  array<string, mixed>  $reportPayload
     * @return array{id: int, ticket_code: string, evicted: bool}
     */
    public static function addCustomReport(Request $request, array $reportPayload): array
    {
        $maxReports = self::limit('max_custom_reports', 2);
        $reports = self::getCustomReports($request);

        $nextId = 101;
        foreach ($reports as $existing) {
            $existingId = (int) ($existing['i'] ?? 0);
            if ($existingId >= $nextId) {
                $nextId = $existingId + 1;
            }
        }
        if ($nextId > 999999) {
            $nextId = 101;
        }

        $ticketCode = DemoReportCatalog::generateTicketCode();
        $evidenceExt = is_string($reportPayload['evidence_ext'] ?? null)
            && in_array($reportPayload['evidence_ext'], DemoReportCatalog::ALLOWED_EVIDENCE_EXTS, true)
                ? $reportPayload['evidence_ext']
                : '';

        $entry = [
            'i' => $nextId,
            'k' => $ticketCode,
            'n' => DemoReportCatalog::maskNik((string) ($reportPayload['nik'] ?? '')),
            'p' => DemoReportCatalog::maskPhone((string) ($reportPayload['phone'] ?? '')),
            't' => self::truncateBytes((string) ($reportPayload['caseTitle'] ?? ''), self::limit('max_title_bytes', 80)),
            'c' => DemoReportCatalog::categoryIndex((string) ($reportPayload['category'] ?? '')),
            'd' => (string) ($reportPayload['eventDate'] ?? now()->toDateString()),
            'l' => self::truncateBytes((string) ($reportPayload['location'] ?? ''), self::limit('max_location_bytes', 80)),
            'x' => self::truncateBytes((string) ($reportPayload['chronology'] ?? ''), self::limit('max_description_bytes', 240)),
            'e' => $evidenceExt,
            'u' => now()->timestamp,
        ];

        $evicted = false;
        $reports[] = $entry;

        if (count($reports) > $maxReports) {
            $reports = array_slice($reports, -$maxReports);
            $evicted = true;
        }

        // Fail-safe: pangkas laporan paling lama bila payload JSON (termasuk emoji \uXXXX) mendekati batas 4 KB cookie.
        $expiresAt = (int) $request->session()->get(self::KEY_EXPIRES_AT, now()->addMinutes(30)->timestamp);
        while (count($reports) > 1 && self::estimateSetCookieBytes($request, $reports, $expiresAt) > self::MAX_ESTIMATED_COOKIE_BYTES) {
            array_shift($reports);
            $evicted = true;
        }

        // Jika 1 laporan ekstrem tetap melampaui anggaran, pangkas kronologi secara aman (UTF-8 aware).
        if (count($reports) === 1 && self::estimateSetCookieBytes($request, $reports, $expiresAt) > self::MAX_ESTIMATED_COOKIE_BYTES) {
            while (
                strlen($reports[0]['x']) > 0
                && self::estimateSetCookieBytes($request, $reports, $expiresAt) > self::MAX_ESTIMATED_COOKIE_BYTES
            ) {
                $newLen = max(0, strlen($reports[0]['x']) - 24);
                $reports[0]['x'] = self::truncateBytes($reports[0]['x'], $newLen);
            }
        }

        $request->session()->put(self::KEY_REPORTS, array_values($reports));

        return [
            'id' => $nextId,
            'ticket_code' => $ticketCode,
            'evicted' => $evicted,
        ];
    }

    /**
     * Pangkas input lama berdasarkan anggaran cookie aktual (termasuk demo_reports & errors).
     *
     * @param  array<string, mixed>  $input
     * @param  array<string, mixed>  $errorMessages
     * @return array<string, string>
     */
    public static function sanitizeOldInputForRequest(Request $request, array $input, array $errorMessages = []): array
    {
        $limits = [
            'nik' => 32,
            'phone' => 32,
            'caseTitle' => self::limit('max_title_bytes', 80),
            'category' => 60,
            'eventDate' => 16,
            'location' => self::limit('max_location_bytes', 80),
            'chronology' => self::limit('max_description_bytes', 240),
        ];

        $safe = [];
        foreach ($limits as $field => $maxBytes) {
            $value = $input[$field] ?? null;
            if (is_string($value)) {
                $safe[$field] = self::truncateBytes($value, $maxBytes);
            }
        }

        $reports = self::getCustomReports($request);
        $expiresAt = (int) $request->session()->get(self::KEY_EXPIRES_AT, now()->addMinutes(30)->timestamp);
        $dropOrder = ['chronology', 'location', 'caseTitle', 'category', 'phone', 'nik', 'eventDate'];

        foreach ($dropOrder as $dropField) {
            $encodedOld = json_encode($safe);
            $oldFits = $encodedOld !== false && strlen($encodedOld) <= self::MAX_OLD_INPUT_JSON_BYTES;
            $cookieFits = self::estimateSetCookieBytes($request, $reports, $expiresAt, $safe, $errorMessages) <= 3800;

            if ($oldFits && $cookieFits) {
                break;
            }

            unset($safe[$dropField]);
        }

        return $safe;
    }

    public static function sanitizeOldInput(array $input): array
    {
        $limits = [
            'nik' => 32,
            'phone' => 32,
            'caseTitle' => self::limit('max_title_bytes', 80),
            'category' => 60,
            'eventDate' => 16,
            'location' => self::limit('max_location_bytes', 80),
            'chronology' => self::limit('max_description_bytes', 240),
        ];

        $safe = [];
        foreach ($limits as $field => $maxBytes) {
            $value = $input[$field] ?? null;
            if (is_string($value)) {
                $safe[$field] = self::truncateBytes($value, $maxBytes);
            }
        }

        foreach (['chronology', 'location', 'caseTitle', 'category', 'phone', 'nik', 'eventDate'] as $dropField) {
            $encoded = json_encode($safe);
            if ($encoded !== false && strlen($encoded) <= self::MAX_OLD_INPUT_JSON_BYTES) {
                break;
            }
            unset($safe[$dropField]);
        }

        return $safe;
    }

    public static function truncateBytes(string $value, int $maxBytes): string
    {
        if ($maxBytes <= 0) {
            return '';
        }

        if (strlen($value) <= $maxBytes) {
            return $value;
        }

        return mb_strcut($value, 0, $maxBytes, 'UTF-8');
    }

    /**
     * Estimasi konservatif panjang header Set-Cookie setelah CookieSessionHandler + AES-256-CBC + double Base64.
     *
     * @param  array<int, array<string, mixed>>  $reports
     * @param  array<string, string>|null  $oldInput
     * @param  array<string, mixed>|null  $errorMessages
     */
    private static function estimateSetCookieBytes(
        Request $request,
        array $reports,
        int $expiresAt,
        ?array $oldInput = null,
        ?array $errorMessages = null,
    ): int {
        $snapshot = [
            '_token' => (string) $request->session()->token(),
            '_previous' => ['url' => url('/laporan/buat?lang=en'), 'route' => 'reports.create'],
            '_flash' => ['old' => [], 'new' => ['success']],
            'success' => str_repeat('a', 96),
            self::KEY_AUTH => true,
            self::KEY_EXPIRES_AT => $expiresAt,
            self::KEY_REPORTS => array_values($reports),
        ];

        if ($oldInput !== null) {
            $snapshot['_old_input'] = $oldInput;
            $snapshot['_flash']['new'][] = '_old_input';
        }

        if ($errorMessages !== null && $errorMessages !== []) {
            $snapshot['errors'] = [
                'default' => [
                    'format' => ':message',
                    'messages' => $errorMessages,
                ],
            ];
            $snapshot['_flash']['new'][] = 'errors';
        }

        $innerJson = json_encode($snapshot);
        if ($innerJson === false) {
            return PHP_INT_MAX;
        }

        $cookiePayload = json_encode([
            'data' => $innerJson,
            'expires' => $expiresAt,
        ]);
        if ($cookiePayload === false) {
            return PHP_INT_MAX;
        }

        return (int) ceil((strlen($cookiePayload) + 64) * 1.90) + 320;
    }
}