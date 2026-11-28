<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display landing page and safe parameterized ticket search (A05:2025).
     */
    public function index(Request $request): View
    {
        $searchResults = collect();
        $query = $request->input('q');
        $selectedCategory = $request->input('category');

        $hasSearch = $request->filled('q') || ($request->filled('category') && $selectedCategory !== 'all');

        if ($hasSearch) {
            $reportsQuery = Report::query();

            if ($request->filled('q')) {
                $q = trim((string) $query);
                $reportsQuery->where(function ($builder) use ($q) {
                    $builder->where('ticket_code', 'ILIKE', '%' . $q . '%')
                        ->orWhere('title', 'ILIKE', '%' . $q . '%');
                });
            }

            if ($request->filled('category') && $selectedCategory !== 'all') {
                $reportsQuery->where('category', $selectedCategory);
            }

            $searchResults = $reportsQuery->latest()->get();
        }

        $stats = [
            'total' => Report::count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('home', compact('searchResults', 'stats', 'query', 'selectedCategory'));
    }
}