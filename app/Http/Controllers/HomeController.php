<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the LaporHAM landing page and public ticket search results.
     *
     * [v1 Intentional A05]: Unparameterized raw PostgreSQL concatenation on ?q= search.
     */
    public function index(Request $request): View
    {
        $searchResults = collect();
        $query = $request->q;
        $selectedCategory = $request->category;

        if ($request->filled('q')) {
            $rawResults = DB::select(
                "SELECT * FROM reports WHERE ticket_code ILIKE '%" . $request->q . "%' OR title ILIKE '%" . $request->q . "%'"
            );

            $searchResults = collect($rawResults);

            if ($request->filled('category') && $request->category !== 'all') {
                $searchResults = $searchResults
                    ->where('category', $request->category)
                    ->values();
            }
        } elseif ($request->filled('category') && $request->category !== 'all') {
            $searchResults = Report::where('category', $request->category)
                ->latest()
                ->get();
        }

        $stats = [
            'total' => Report::count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('home', compact('searchResults', 'stats', 'query', 'selectedCategory'));
    }
}