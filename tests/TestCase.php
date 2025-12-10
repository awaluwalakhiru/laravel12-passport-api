<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Prepare the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // // Ensure a personal access client exists for Passport so createToken() works in tests.
        // try {
        //     $exists = \DB::table('oauth_clients')->where('personal_access_client', 1)->exists();
        // } catch (\Exception $e) {
        //     // Table might not exist yet (if a test doesn't run migrations). Skip in that case.
        //     $exists = false;
        // }

        // if (! $exists) {
        //     try {
        //         $clientId = \DB::table('oauth_clients')->insertGetId([
        //             'user_id' => null,
        //             'name' => 'Test Personal Access Client',
        //             'secret' => \Illuminate\Support\Str::random(40),
        //             'redirect' => 'http://localhost',
        //             'personal_access_client' => 1,
        //             'password_client' => 0,
        //             'revoked' => 0,
        //             'provider' => 'users',
        //         ]);

        //         \DB::table('oauth_personal_access_clients')->insert([
        //             'client_id' => $clientId,
        //         ]);
        //     } catch (\Exception $e) {
        //         // If insertion fails, ignore — some tests may not need Passport clients.
        //     }
        // }
    }
}
