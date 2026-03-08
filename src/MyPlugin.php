<?php

namespace VendorName\WorkflowPluginName;

use Aftandilmmd\WorkflowAutomation\Plugin\BasePlugin;
use Aftandilmmd\WorkflowAutomation\Plugin\PluginContext;

class MyPlugin extends BasePlugin
{
    public function getId(): string
    {
        return 'vendor-name/workflow-plugin-name';
    }

    public function getName(): string
    {
        return 'My Workflow Plugin';
    }

    public function register(PluginContext $context): void
    {
        // Register all nodes from the Nodes directory
        $context->discoverNodes(__DIR__.'/Nodes');

        // Or register individually:
        // $context->registerNode(Nodes\MyActionNode::class);

        // Register custom expression functions (optional)
        // $context->registerExpressionFunction('my_helper', fn (string $val) => strtoupper($val));

        // Register custom credential types (optional)
        // $context->registerCredentialType(Credentials\MyApiCredential::class);
    }

    public function boot(PluginContext $context): void
    {
        // Register middleware (optional)
        // $context->registerMiddleware(Middleware\MyRateLimiter::class);
    }
}
