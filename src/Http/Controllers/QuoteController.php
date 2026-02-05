<?php

namespace FmTod\Quotes\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use FmTod\Quotes\Repositories\QuoteRepository;

class QuoteController extends Controller
{
    protected QuoteRepository $repository;

    public function __construct(QuoteRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request) {
        $manifestPath = public_path('vendor/quotes/.vite/manifest.json');
        
        if (!file_exists($manifestPath)) {
             $manifestPath = public_path('vendor/quotes/manifest.json');
        }

        $js = 'assets/main.js';
        $css = null;

        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (isset($manifest['resources/js/main.ts'])) {
                $js = $manifest['resources/js/main.ts']['file'];
                $css = $manifest['resources/js/main.ts']['css'][0] ?? null;
            }
        }
        
        return view('quotes::index', compact('js', 'css'));
    }

    public function apiIndex(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 15);
        return response()->json($this->repository->getAll($perPage, $page));
    }

    public function apiShow($id)
    {
        return response()->json($this->repository->getQuote((int)$id));
    }
}
