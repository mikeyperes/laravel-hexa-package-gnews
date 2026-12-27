<?php

namespace hexa_package_gnews\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use hexa_package_gnews\Services\GNewsService;

/**
 * GNewsController — the test page and its searches; the settings page is SettingsController's.
 */
class GNewsController extends Controller
{
    /**
     * Show the raw development/test page.
     *
     * @return \Illuminate\View\View
     */
    public function raw()
    {
        return view('gnews::raw.index');
    }

    /**
     * Search articles via GNews API (for raw page testing).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchArticles(Request $request)
    {
        $request->validate(['query' => 'required|string']);

        $service = app(GNewsService::class);
        $result = $service->searchArticles(
            $request->input('query'),
            $request->input('max', 10),
            $request->input('lang', 'en')
        );

        return response()->json($result);
    }
}
