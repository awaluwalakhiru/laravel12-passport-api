Testing the Laravel API (Passport + PHPUnit)

Overview
- Tests are configured to use an in-memory SQLite database via `phpunit.xml`.
- Feature tests are located in `tests/Feature` and use `RefreshDatabase`.
- Passport is used in tests via `Laravel\Passport\Passport::actingAs($user)`.

Common commands

```bash
# Run the test suite
php artisan test --verbose
# or
vendor/bin/phpunit --verbose
```

Troubleshooting: PHP version mismatch
- If you see an error like:
  "Composer detected issues in your platform: Your Composer dependencies require a PHP version \">= 8.3.0\". You are running 7.4.33."
  then your CLI PHP is older than required.

Laragon (switch PHP version)
1. Open Laragon.
2. Menu -> PHP -> Version -> choose `8.3.x` (install if not present).
3. Restart Laragon (Menu -> Restart).
4. From project folder, run tests again:

```bash
cd /c/laragon/www/laravel12-passport-api
php artisan test --verbose
```

Alternative: run tests in Docker
- If you prefer Docker, create a container with PHP 8.3 and run the commands there. I can scaffold a `docker-compose.yml` if you want.

Notes
- Make sure `APP_KEY` is set for the app; generate one if needed:

```bash
php artisan key:generate --env=testing
```

- `phpunit.xml` already sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` so tests run without additional DB setup.

If you'd like, I can:
- Try to run the tests inside a Docker container here and report results.
- Scaffold a `docker-compose.yml` + Dockerfile to run tests with PHP 8.3.
