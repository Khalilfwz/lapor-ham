<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DemoReportCatalog
{
    /**
     * Daftar 6 kategori kanonis (indeks 0..5 dipakai di cookie agar ringkas).
     *
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'Kebebasan Berekspresi & Pers',
        'Pelayanan Publik & Diskriminasi',
        'Hak Lingkungan & Agraria',
        'Kekerasan Aparat & Penegakan Hukum',
        'Hak Pekerja & Kesejahteraan',
        'Aspirasi Reformasi Demokrasi',
    ];

    /**
     * Ekstensi lampiran simulasi yang diizinkan (disimpan 3-4 byte saja, tanpa nama file asli).
     *
     * @var array<int, string>
     */
    public const ALLOWED_EVIDENCE_EXTS = ['jpg', 'jpeg', 'png', 'pdf'];

    /**
     * 3 laporan seed statis (ID 1..3) — tidak pernah disimpan di cookie.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function seeds(): array
    {
        $year = now()->year;

        return [
            self::buildSeed(
                id: 1,
                ticketCode: "SIM-{$year}-0101",
                status: 'diproses',
                category: self::CATEGORIES[0],
                maskedNik: '3171••••••••0101',
                maskedPhone: '0812••••0101',
                incidentDate: Carbon::create($year, 1, 10, 9, 0, 0),
                createdAt: Carbon::create($year, 1, 11, 10, 15, 0),
                updatedAt: Carbon::create($year, 1, 13, 14, 30, 0),
                evidenceExt: 'pdf',
                seedKey: 'seed_1',
                histories: [
                    [
                        'status' => 'pending',
                        'note_key' => 'system_received',
                        'verifier' => null,
                        'created_at' => Carbon::create($year, 1, 11, 10, 15, 0),
                    ],
                    [
                        'status' => 'diproses',
                        'note_key' => 'seed_1_review',
                        'verifier' => 'Verifikator Demo',
                        'created_at' => Carbon::create($year, 1, 13, 14, 30, 0),
                    ],
                ],
            ),
            self::buildSeed(
                id: 2,
                ticketCode: "SIM-{$year}-0102",
                status: 'selesai',
                category: self::CATEGORIES[1],
                maskedNik: '3273••••••••0202',
                maskedPhone: '0857••••0202',
                incidentDate: Carbon::create($year, 1, 3, 13, 0, 0),
                createdAt: Carbon::create($year, 1, 4, 8, 45, 0),
                updatedAt: Carbon::create($year, 1, 9, 16, 20, 0),
                evidenceExt: '',
                seedKey: 'seed_2',
                histories: [
                    [
                        'status' => 'pending',
                        'note_key' => 'system_received',
                        'verifier' => null,
                        'created_at' => Carbon::create($year, 1, 4, 8, 45, 0),
                    ],
                    [
                        'status' => 'diproses',
                        'note_key' => 'seed_2_review',
                        'verifier' => 'Verifikator Demo',
                        'created_at' => Carbon::create($year, 1, 6, 11, 10, 0),
                    ],
                    [
                        'status' => 'selesai',
                        'note_key' => 'seed_2_resolved',
                        'verifier' => 'Verifikator Demo',
                        'created_at' => Carbon::create($year, 1, 9, 16, 20, 0),
                    ],
                ],
            ),
            self::buildSeed(
                id: 3,
                ticketCode: "SIM-{$year}-0103",
                status: 'pending',
                category: self::CATEGORIES[2],
                maskedNik: '3578••••••••0303',
                maskedPhone: '0813••••0303',
                incidentDate: Carbon::create($year, 1, 15, 7, 30, 0),
                createdAt: Carbon::create($year, 1, 16, 9, 5, 0),
                updatedAt: Carbon::create($year, 1, 16, 9, 5, 0),
                evidenceExt: 'jpg',
                seedKey: 'seed_3',
                histories: [
                    [
                        'status' => 'pending',
                        'note_key' => 'system_received',
                        'verifier' => null,
                        'created_at' => Carbon::create($year, 1, 16, 9, 5, 0),
                    ],
                ],
            ),
        ];
    }

    /**
     * Gabungkan laporan custom dari cookie (terbaru di atas) + 3 seed statis.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allForRequest(Request $request): array
    {
        $custom = array_reverse(
            array_map(
                static fn (array $raw): array => self::hydrateCustomReport($raw),
                DemoSession::getCustomReports($request)
            )
        );

        return array_merge($custom, self::seeds());
    }

    /**
     * Cari laporan berdasarkan ID hanya dari seed + cookie pengunjung sendiri.
     *
     * @return array<string, mixed>|null
     */
    public static function findForRequest(Request $request, int $id): ?array
    {
        foreach (self::allForRequest($request) as $report) {
            if ((int) $report['id'] === $id) {
                return $report;
            }
        }

        return null;
    }

    public static function generateTicketCode(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $maxIndex = strlen($alphabet) - 1;
        $suffix = '';

        for ($i = 0; $i < 4; $i++) {
            $suffix .= $alphabet[random_int(0, $maxIndex)];
        }

        return 'SIM-' . now()->year . '-' . $suffix;
    }

    public static function categoryIndex(string $category): int
    {
        $idx = array_search($category, self::CATEGORIES, true);

        return $idx === false ? 0 : (int) $idx;
    }

    public static function categoryByIndex(int $index): string
    {
        return self::CATEGORIES[$index] ?? self::CATEGORIES[0];
    }

    public static function maskNik(?string $raw): string
    {
        $value = trim((string) ($raw ?? ''));
        if ($value === '') {
            return '-';
        }

        $len = mb_strlen($value, 'UTF-8');
        if ($len >= 10) {
            return mb_substr($value, 0, 4, 'UTF-8')
                . str_repeat('•', max(4, min(8, $len - 8)))
                . mb_substr($value, -4, null, 'UTF-8');
        }
        if ($len >= 5) {
            return mb_substr($value, 0, 2, 'UTF-8')
                . '••••'
                . mb_substr($value, -2, null, 'UTF-8');
        }

        return '••••';
    }

    public static function maskPhone(?string $raw): string
    {
        $value = trim((string) ($raw ?? ''));
        if ($value === '') {
            return '-';
        }

        $len = mb_strlen($value, 'UTF-8');
        if ($len >= 10) {
            return mb_substr($value, 0, 4, 'UTF-8')
                . str_repeat('•', max(4, min(8, $len - 8)))
                . mb_substr($value, -4, null, 'UTF-8');
        }
        if ($len >= 6) {
            return mb_substr($value, 0, 2, 'UTF-8')
                . '••••'
                . mb_substr($value, -2, null, 'UTF-8');
        }

        return '••••';
    }

    /**
     * @param  array<int, array<string, mixed>>  $histories
     * @return array<string, mixed>
     */
    private static function buildSeed(
        int $id,
        string $ticketCode,
        string $status,
        string $category,
        string $maskedNik,
        string $maskedPhone,
        Carbon $incidentDate,
        Carbon $createdAt,
        Carbon $updatedAt,
        string $evidenceExt,
        string $seedKey,
        array $histories,
    ): array {
        $resolvedHistories = array_map(static function (array $entry): array {
            return [
                'status' => $entry['status'],
                'admin_note' => __('demo.seeds.' . $entry['note_key']),
                'verifier' => $entry['verifier'],
                'created_at' => $entry['created_at'],
            ];
        }, $histories);

        return [
            'id' => $id,
            'is_seed' => true,
            'ticket_code' => $ticketCode,
            'reporter_name' => __('demo.common.reporter_name'),
            'masked_nik' => $maskedNik,
            'masked_phone' => $maskedPhone,
            'title' => __('demo.seeds.' . $seedKey . '_title'),
            'category' => $category,
            'incident_date' => $incidentDate,
            'incident_location' => __('demo.seeds.' . $seedKey . '_location'),
            'description' => __('demo.seeds.' . $seedKey . '_description'),
            'evidence_ext' => $evidenceExt,
            'evidence_label' => $evidenceExt !== ''
                ? __('demo.show.evidence_simulated_label', ['ext' => strtoupper($evidenceExt)])
                : null,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
            'histories' => $resolvedHistories,
        ];
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    private static function hydrateCustomReport(array $raw): array
    {
        $createdAt = Carbon::createFromTimestamp((int) ($raw['u'] ?? now()->timestamp));
        $incidentDateRaw = is_string($raw['d'] ?? null) ? $raw['d'] : $createdAt->toDateString();

        try {
            $incidentDate = Carbon::createFromFormat('Y-m-d', $incidentDateRaw)->startOfDay();
        } catch (\Throwable) {
            $incidentDate = $createdAt->copy()->startOfDay();
        }

        $evidenceExt = is_string($raw['e'] ?? null) && in_array($raw['e'], self::ALLOWED_EVIDENCE_EXTS, true)
            ? $raw['e']
            : '';

        return [
            'id' => (int) ($raw['i'] ?? 101),
            'is_seed' => false,
            'ticket_code' => (string) ($raw['k'] ?? 'SIM-' . now()->year . '-DEMO'),
            'reporter_name' => __('demo.common.reporter_name'),
            'masked_nik' => (string) ($raw['n'] ?? '••••'),
            'masked_phone' => (string) ($raw['p'] ?? '••••'),
            'title' => (string) ($raw['t'] ?? ''),
            'category' => self::categoryByIndex((int) ($raw['c'] ?? 0)),
            'incident_date' => $incidentDate,
            'incident_location' => (string) ($raw['l'] ?? ''),
            'description' => (string) ($raw['x'] ?? ''),
            'evidence_ext' => $evidenceExt,
            'evidence_label' => $evidenceExt !== ''
                ? __('demo.show.evidence_simulated_label', ['ext' => strtoupper($evidenceExt)])
                : null,
            'status' => 'pending',
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
            'histories' => [
                [
                    'status' => 'pending',
                    'admin_note' => __('demo.seeds.system_received'),
                    'verifier' => null,
                    'created_at' => $createdAt,
                ],
            ],
        ];
    }
}