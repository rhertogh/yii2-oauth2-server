Yii2-Oauth2-Server tests
========================

## Requirements

- PHP 8.2 or newer, Composer, and the PHP extensions required by `composer.json`.
- SQLite with PDO SQLite for the simplest local setup. MySQL and PostgreSQL can also be used; their connection variables are listed in `.github/workflows/build.yml`.

The CI matrix tests PHP 8.2 through 8.6, matching the minimum declared in `composer.json` and covering the current PHP releases.

Check the installed PHP extensions with:

```sh
composer check-platform-reqs --dev
```

## Install dependencies

From the repository root, install the locked dependencies:

```sh
composer install
```

## Configure a local SQLite test run

Copy the test environment template to the repository-root `.env` file. The test bootstrap loads that file, and `.env` is ignored by Git:

```sh
cp tests/.env.example .env
```

The template contains test-only OAuth keys and credentials. Never use those values in an application or production environment. For a local SQLite run, edit `.env` and set:

```dotenv
YII_DB_DRIVER=SQLite
SQLITE_DB_FILE=/tmp/Yii2-Oauth2-Server.sqlite
```

The MySQL and PostgreSQL connection variables are also listed in `tests/.env.example`; use those when selecting either database driver. Their test service setup is in `tests/docker-compose.yml` and `.github/workflows/build.yml`.

Set the test key files to mode `600` or `660` before running tests; League OAuth Server warns on broader modes such as `644`:

```sh
chmod 600 tests/_config/keys/private.key tests/_config/keys/public.key
```

Run the full suite:

```sh
php -d register_argc_argv=On -d output_buffering=10485760 vendor/bin/codecept run
```

The flags match CI and keep Codeception CLI output from sending headers before Yii session tests configure their cookie parameters. To run a single suite, add `unit`, `functional`, or `acceptance` after `run`. To run one test file, add its path after the suite name.

## Run against MySQL or PostgreSQL

Set `YII_DB_DRIVER` to `MySQL` or `PostgreSQL` and provide the matching connection variables used by `tests/_data/config.php`. The complete variable names and example service credentials are in `.github/workflows/build.yml`. The equivalent local Docker services are defined in `tests/docker-compose.yml`.

## If setup fails

- `codesEncryptionKey must be set` or an encryption-key checksum error: check that `.env` contains the variables above and that the copied values match the workflow exactly.
- SQLite cannot open the database: make sure the parent directory in `SQLITE_DB_FILE` exists and is writable.
- A key-permission warning: rerun the `chmod 600` command above.
- `session_set_cookie_params()` reports that headers were already sent: run Codeception with the output-buffering command above.
