<?php

namespace HexaPackageSmokeTests\LaravelHexaPackageGNews;

use hexa_core\Models\ActivityLog;
use hexa_core\Models\Setting;
use hexa_core\Services\CredentialService;
use hexa_package_gnews\Http\Controllers\GNewsController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The GNews key is saved in the credential store and never sent back whole (GNEWS-BUG-001). */
final class SettingsKeyTest extends TestCase
{
    use RefreshDatabase;

    /** An invented key, long enough to tell it from its mask. */
    private const KEY = 'fixture-secret-key-1234';

    /** Saving answers with the last four characters at most, stores the key encrypted and records the save without it. */
    public function test_a_saved_key_never_comes_back(): void
    {
        $answer = app(GNewsController::class)->saveSettings(Request::create('/', 'POST', ['api_key' => self::KEY]));

        $this->assertTrue($answer->getData(true)['success']);
        $this->assertStringNotContainsString(self::KEY, (string) $answer->getContent());
        $this->assertStringEndsWith('1234', $answer->getData(true)['masked_key']);
        $this->assertSame(self::KEY, app(CredentialService::class)->get('gnews', 'api_key'));
        $this->assertSame(0, DB::table('settings')->where('value', 'like', '%'.self::KEY.'%')->count());
        $entry = ActivityLog::query()->where('category', 'gnews')->where('action', 'api_key_saved')->firstOrFail();
        $this->assertStringNotContainsString(self::KEY, (string) $entry->toJson());
    }

    /** Neither page of the package contains the whole key, only its mask. */
    public function test_no_page_contains_the_whole_key(): void
    {
        app(CredentialService::class)->store('gnews', 'api_key', self::KEY);
        Setting::flushRuntimeCache();
        $this->withoutMiddleware();

        $settings = (string) $this->get(route('settings.gnews'))->assertOk()->getContent();
        $this->assertStringNotContainsString(self::KEY, $settings);
        $this->assertStringContainsString(str_repeat('•', 8).'1234', $settings);
        $this->assertStringNotContainsString(self::KEY, (string) $this->get(route('gnews.index'))->assertOk()->getContent());
    }
}
