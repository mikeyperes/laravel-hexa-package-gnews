# laravel-hexa-package-gnews

Search GNews and normalize returned articles for callers and the raw test page.

## Identity

- Kind · Laravel package
- Package slug · `gnews`
- Composer · `hexawebsystems/laravel-hexa-package-gnews`
- PHP namespace · `hexa_package_gnews`
- Version · `2.0.7`
- Requires PHP · `^8.2`
- Installed on · Publish

## Features

- Call `GNewsService::searchArticles()` in `src/Services/GNewsService.php` with a search phrase, language, result limit, and optionally a country.
- Use the settings screen to save a provider key and test it.

## How it is used

These routes use the application’s authenticated web and role middleware.

| Route | Name |
| --- | --- |
| `GET /gnews` | `gnews.index` |
| `GET /raw-gnews` | `gnews.raw` |
| `GET /settings/gnews` | `settings.gnews` |
| `POST /settings/gnews/save` | `settings.gnews.save` |
| `POST /settings/gnews/test` | `settings.gnews.test` |
| `POST /gnews/search` | `gnews.search` |

## Settings

- The Core credential vault stores `gnews` / `api_key`. Set it on the GNews settings page.
- `gnews.default_country` reads `GNEWS_DEFAULT_COUNTRY` and defaults to `us,gb,ca,au`.

## What it calls

GNews API and Hexa Core credential storage, package and asset registries, and outbound HTTP client.

## Code layout

- `src/` contains the provider and package implementation.
- `routes/` registers the package’s web routes.
- `config/` holds package defaults.
- `resources/` contains the package views and any browser assets.

## Tests

Coverage lives in `tests/Feature/FrontendArchitectureTest.php`, `tests/Feature/GNewsServiceTransportTest.php`.

From the Publish application root, run `vendor/bin/phpunit packages/hexawebsystems/laravel-hexa-package-gnews/tests`.
