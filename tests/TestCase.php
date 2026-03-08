<?php

namespace VendorName\WorkflowPluginName\Tests;

use Aftandilmmd\WorkflowAutomation\WorkflowAutomationServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as BaseTestCase;
use VendorName\WorkflowPluginName\PluginServiceProvider;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [
            WorkflowAutomationServiceProvider::class,
            PluginServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('workflow-automation.async', false);
    }
}
