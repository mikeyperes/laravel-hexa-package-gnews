# What this package owns

The connection to GNews, the outside service that gives us news stories.

- `https://gnews.io/api/v4/`: the address its requests go to; only this package sends them.

## How to call it

- Call `hexa_package_gnews\Services\GNewsService`: news stories from GNews.
