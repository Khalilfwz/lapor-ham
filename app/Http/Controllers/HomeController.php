<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Support\PortfolioLock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Daftar kategori resmi yang diizinkan pada filter pelacakan publik.
     *
     * @var array<int, string>
     */
    private const ALLOWED_CATEGORIES = [
        'all',
        'Kebebasan Berpendapat & Berkumpul',
        'Hak atas Rasa Aman & Tempat Tinggal',
        'Diskriminasi & Intoleransi',
        'Penyalahgunaan Wewenang',
        'Hak Sipil & Politik',
    ];

    /**
     * Display landing page and strictly validated, parameterized ticket search (A05:2025).
     */
    public function index(Request $request): View
    {
        if (PortfolioLock::isEnabled()) {
            return view('home', [
                'searchResults' => collect(),
                'stats' => [
                    'total' => 0,
                    'diproses' => 0,
                    'selesai' => 0,
                ],
                'query' => '',
                'selectedCategory' => 'all',
                'hasSearch' => false,
                'searchInvalid' => false,
            ]);
        }

        $validator = Validator::make($request->query(), [
            'q' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-_.,\/()]+$/',
            ],
            'category' => [
                'nullable',
                'string',
                Rule::in(self::ALLOWED_CATEGORIES),
            ],
        ]);

        $searchResults = collect();
        $query = '';
        $selectedCategory = 'all';
        $hasSearch = false;
        $searchInvalid = $validator->fails();

        if (! $searchInvalid) {
            $validated = $validator->validated();
            $rawQuery = isset($validated['q']) ? trim($validated['q']) : '';
            $selectedCategory = $validated['category'] ?? 'all';

            $hasQuery = $rawQuery !== '';
            $hasCategoryFilter = $selectedCategory !== 'all';
            $hasSearch = $hasQuery || $hasCategoryFilter;

            if ($hasSearch) {
                $reportsQuery = Report::query();

                if ($hasQuery) {
                    $query = $rawQuery;
                    $escapedQuery = addcslashes($query, '\\%_');

                    $reportsQuery->where(function ($builder) use ($escapedQuery) {
                        $builder->where('ticket_code', 'ILIKE', '%' . $escapedQuery . '%')
                            ->orWhere('title', 'ILIKE', '%' . $escapedQuery . '%');
                    });
                }

                if ($hasCategoryFilter) {
                    $reportsQuery->where('category', $selectedCategory);
                }

                $searchResults = $reportsQuery->latest()->get();
            }
        }

        $stats = [
            'total' => Report::count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('home', compact(
            'searchResults',
            'stats',
            'query',
            'selectedCategory',
            'hasSearch',
            'searchInvalid'
        ));
    }
}