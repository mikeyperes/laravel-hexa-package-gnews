<?php

declare(strict_types=1);

namespace hexa_package_gnews\Http\Controllers;

use hexa_core\Library\ServiceSettings\ServiceSettingsController;
use hexa_package_gnews\Services\SettingsService;

/** GNews's settings page and test button: Core's shared ones, with GNews's settings. */
final class SettingsController extends ServiceSettingsController
{
    /** Gives Core's page GNews's settings. */
    public function __construct(SettingsService $settings)
    {
        parent::__construct($settings);
    }
}
