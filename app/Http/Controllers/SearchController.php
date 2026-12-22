<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The search results page (P2-14, F29). Fewer than two characters search nothing.
 */
class SearchController extends Controller
{
    public function __construct(private readonly SearchService $search) {}

    public function index(Request $request): View
    {
        $term = trim((string) ($request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? ''));
        $longEnough = mb_strlen($term) >= SearchService::MIN_LENGTH;

        return view('dashboard.search', [
            'term' => $term,
            'results' => $longEnough ? $this->search->search($request->user(), $term) : null,
        ]);
    }
}
