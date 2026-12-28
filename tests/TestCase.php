<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');

        if ($connection === 'sqlite') {
            if ($app['config']->get('database.connections.sqlite.database') !== ':memory:') {
                throw new \RuntimeException('Pengujian SQLite harus menggunakan database :memory:.');
            }

            return $app;
        }

        if ($connection === 'mysql') {
            return $app;
        }

        throw new \RuntimeException('Pengujian harus menggunakan SQLite :memory: atau MySQL.');

        return $app;
    }
}
