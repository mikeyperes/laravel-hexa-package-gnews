<?php

namespace hexa_package_gnews\Http\Controllers;

use hexa_core\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use hexa_package_gnews\Services\GNewsService;

/**
 * GNewsController — handles settings, raw view, and API test endpoints.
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
     * Show the GNews settings page.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('gnews::settings.index', [
            'apiKey' => app(\hexa_core\Services\CredentialService::class)->getMasked('gnews', 'api_key'),
        ]);
    }

    /**
     * Save the GNews API key.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveSettings(Request $request)
    {
        $request->validate(['api_key' => 'required|string']);

        // CRITICAL - see BUGLOG.md GNEWS-BUG-001.
        // Summary: saves the GNews key and answers with its masked form only.
        // Issue: the answer to a save carried the whole key back to the browser (found 2026-12-26).
        // Solution: the page gets Hexa Core's own mask, the last four characters, so there is no
        // whole key to show; hiding it in the page alone would still have sent it.
        // Test: SettingsKeyTest::test_a_saved_key_never_comes_back.
        app(\hexa_core\Services\CredentialService::class)->store('gnews', 'api_key', trim((string) $request->input('api_key')));
        ActivityLog::log('gnews', 'api_key_saved', 'The GNews API key was saved.');

        return response()->json([
            'success' => true,
            'message' => 'GNews API key saved successfully.',
            'masked_key' => app(\hexa_core\Services\CredentialService::class)->getMasked('gnews', 'api_key'),
        ]);
    }

    /**
     * Test the GNews API key.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testApiKey(Request $request)
    {
        $service = app(GNewsService::class);
        $apiKey = $request->input('api_key') ?: null;
        $result = $service->testApiKey($apiKey);

        return response()->json($result);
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
