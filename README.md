# laravel-hexa-package-gnews

Searches the GNews news service and returns every story in one fixed set of fields. It does not read the full page of a story, store stories or decide which ones to use.

## Identity

- Kind: Laravel package
- Package slug: `gnews`
- Composer name: `hexawebsystems/laravel-hexa-package-gnews`
- PHP namespace: `hexa_package_gnews`
- Version: `2.0.9`
- Installed on: Publish

## Required packages and tools

- PHP `^8.2`: the language, declared in `composer.json`.
- Laravel: routes, views and logging. Not declared in `composer.json`.
- Hexa Core: credential storage, page layout, sign-in and role checks, sidebar links, activity log, package card, script registration and the protected web client. Not declared in `composer.json`.

## Features

- **Article search.** `GNewsService::searchArticles($query, $max = 10, $lang = 'en', $country = null)` returns `success`, `message` and `data` with `articles` and `total`. It asks for 1 to 10 stories. Main file: `src/Services/GNewsService.php`.
- **Country filter.** The country is not sent to GNews. Stories are filtered after they arrive, by the country GNews gives for the source, and a story without one is kept. `$country` takes one code or several separated by commas; without it the default country setting applies. `total` is the number GNews reports, before the filter.
- **One story shape.** Every story has `source_api`, `title`, `description`, `content`, `url`, `image`, `published_at`, `source_name`, `source_url`, `author`, `categories`, `keywords`, `language` and `country`. `author` and `country` are always `null`, and `categories` and `keywords` are always empty.
- **Key test.** `GNewsService::testApiKey($apiKey = null)` asks for one headline and reports whether the key works. Without an argument it tests the saved key.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /gnews` | `gnews.index` | Test page for searches |
| `GET /raw-gnews` | `gnews.raw` | The same test page |
| `GET /settings/gnews` | `settings.gnews` | Settings page |
| `POST /settings/gnews/save` | `settings.gnews.save` | Saves the key and answers with its last four characters |
| `POST /settings/gnews/test` | `settings.gnews.test` | Tests the key sent, or the saved one |
| `POST /gnews/search` | `gnews.search` | Searches; needs `query`, takes `max` and `lang` |

The package has no commands.

## Settings

- The GNews key: Hexa Core credential `gnews` / `api_key`, no default. Set it at `/settings/gnews`, which shows its last four characters and has the Test button.
- `gnews.default_country` in `config/gnews.php`: country codes kept when a search names none. Default `us,gb,ca,au`, changed with the environment value `GNEWS_DEFAULT_COUNTRY`. Empty keeps every country.
- `gnews.version` in `config/gnews.php`: the package version.

## Extension points

- `gnews.default_country`: the host sets its own countries.
- `GNewsService` takes an optional web client in its constructor, so a test or a host can pass its own.
- The package offers no events and no contracts.

## What it calls

- Hexa Core: `CredentialService`, `ActivityLog`, `SafeOutboundHttpClient`, `PackageRegistryService` and `PackageAssetRegistry`.
- GNews, at `gnews.io`: `search` and `top-headlines` of version 4. One request each, no redirects, at most 2 MB and 15 seconds (10 for the key test).

## Code layout

- `src/Services/`: the connection to GNews.
- `src/Http/Controllers/`: the pages and their actions.
- `src/Providers/`: the service provider.
- `config/` and `routes/`: defaults and routes.
- `resources/views/`: the settings page, its card on the application's settings page, and the test page.
- `resources/js/`: the settings page's script.
- `tests/`: the tests.
- `BUGLOG.md`: the bug log. Its entries are named `GNEWS-BUG-<number>`.

## Tests

Covered: the search request, the story fields, a missing key, bad and oversized answers, redirects and failures without showing the key, saving a key without showing it, the key test, the settings script, and that the package starts with every route behind sign-in.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-gnews`
