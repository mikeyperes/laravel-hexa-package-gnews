<?php

declare(strict_types=1);

namespace hexa_package_gnews\Services;

use hexa_core\Library\ServiceSettings\ServiceSettings;

/** GNews's settings: how to get its key, and its connection test, kept by Core's shared settings. It cannot be switched off here. */
final class SettingsService extends ServiceSettings
{
    /** Names the service, the key it needs, its test and its addresses, which begin with "settings.". */
    public function __construct(GNewsService $gNews)
    {
        parent::__construct(
            slug: 'gnews',
            title: 'GNews',
            intro: 'Searches the GNews news service for stories. This page keeps the token it asks with.',
            test: $gNews->testApiKey(...),
            credential: ['key' => 'api_key', 'label' => 'GNews API Token', 'help' => 'Paste the API Token from your GNews Dashboard.'],
            steps: [
                'Go to [gnews.io](https://gnews.io).',
                'Create a free account (100 requests/day on free tier).',
                'Go to your Dashboard and copy your API Token.',
            ],
            hasSwitch: false,
            routeName: 'settings.gnews',
        );
    }
}
