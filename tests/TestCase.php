<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Refuse to run against anything but in-memory SQLite. A cached config
     * (bootstrap/cache/config.php) overrides phpunit.xml, and RefreshDatabase
     * would then wipe the real database from .env.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $default = $app['config']->get('database.default');
        if ($app->environment() !== 'testing' || $default !== 'sqlite'
            || $app['config']->get("database.connections.{$default}.database") !== ':memory:') {
            fwrite(STDERR, "\nABORT: tests must run on in-memory SQLite (env={$app->environment()}, db={$default}). Run `php artisan config:clear` first.\n");
            exit(1); // exit, not an exception: PHPUnit would catch it and carry on with the next test
        }

        return $app;
    }
}
