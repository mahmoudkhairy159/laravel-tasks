# GitHub repository explorer

Search public GitHub repositories by programming language, creation date and star count. A native PHP endpoint calls GitHub’s REST API, and JavaScript updates the results table without reloading the page.

## Run locally

Use PHP 8.2 with OpenSSL and `allow_url_fopen` enabled. The app needs internet access and runs without Composer or a database. Start the server from this directory.

```sh
php -S 127.0.0.1:8080
```

Open [the explorer](http://127.0.0.1:8080/). Choose PHP, enter 100 stars and request five results. The table lists repositories with more than 100 stars, highest first. The creation date filter includes the selected day.

## Try the endpoints

- [Search for PHP repositories](http://127.0.0.1:8080/api/fetchPopularRepositories.php?language=PHP&stars=100&per_page=5) returns JSON. Add `creation_date=2024-01-01` to limit results to newer projects.
- [Look up one repository](http://127.0.0.1:8080/api/fetchOneRepository.php?repository_id=170355508) returns HTML. Replace `repository_id` with an ID from the search results.

Import the [Postman collection](json_collection/github-explorer.postman_collection.json) to run both requests. If PHP reports a certificate verification error, set `openssl.cafile` in the active `php.ini` to a trusted CA bundle and restart the server. The [PHP client](core/Repository.php) makes unauthenticated requests. If results stop loading, check the PHP server log for network errors or GitHub rate limits.
