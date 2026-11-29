<?php

namespace App\Http\Controllers;

use App\Services\PublicSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicSearchController extends Controller
{
    /**
     * Halaman hasil pencarian lintas modul publik.
     */
    public function index(Request $request, PublicSearchService $service): View
    {
        return view('public.search.index', $this->dataPencarian($request, $service));
    }

    /**
     * Hasil pencarian sebagai fragmen HTML untuk update tanpa reload.
     */
    public function live(Request $request, PublicSearchService $service): Response
    {
        $html = view('public.search.results', $this->dataPencarian($request, $service))->render();

        return response($html, 200, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    /**
     * Saran ringkas untuk dropdown searchbar (JSON).
     */
    public function suggest(Request $request, PublicSearchService $service): JsonResponse
    {
        $query = $this->queryDariRequest($request);

        if ($query === '') {
            return response()->json([
                'status' => 'success',
                'items' => [],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'items' => $service->suggestions($query),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataPencarian(Request $request, PublicSearchService $service): array
    {
        $data = $service->search(
            $this->queryDariRequest($request),
            $this->modulDariRequest($request),
            6
        );

        return array_merge($data, [
            'moduls' => PublicSearchService::moduls(),
        ]);
    }

    private function queryDariRequest(Request $request): string
    {
        $query = trim((string) $request->query('q', ''));

        return mb_strlen($query) > 100 ? mb_substr($query, 0, 100) : $query;
    }

    private function modulDariRequest(Request $request): string
    {
        $modul = (string) $request->query('modul', 'all');

        if ($modul !== 'all' && ! array_key_exists($modul, PublicSearchService::moduls())) {
            return 'all';
        }

        return $modul;
    }
}
