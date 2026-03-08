<?php

use Aftandilmmd\WorkflowAutomation\Facades\WorkflowAutomation;
use Aftandilmmd\WorkflowAutomation\Registry\NodeRegistry;

it('registers the plugin', function () {
    expect(WorkflowAutomation::plugins()->has('vendor-name/workflow-plugin-name'))->toBeTrue();
});

it('registers action node in registry', function () {
    $registry = app(NodeRegistry::class);

    expect($registry->has('my_action'))->toBeTrue();
});

it('registers trigger node in registry', function () {
    $registry = app(NodeRegistry::class);

    expect($registry->has('my_trigger'))->toBeTrue();
});

it('resolves action node to correct class', function () {
    $registry = app(NodeRegistry::class);
    $node = $registry->resolve('my_action');

    expect($node)->toBeInstanceOf(\VendorName\WorkflowPluginName\Nodes\MyActionNode::class);
});

it('has correct config schema for action node', function () {
    $schema = \VendorName\WorkflowPluginName\Nodes\MyActionNode::configSchema();

    expect($schema)->toHaveCount(2)
        ->and($schema[0]['key'])->toBe('api_url')
        ->and($schema[1]['key'])->toBe('message');
});

it('has correct output schema for action node', function () {
    $schema = \VendorName\WorkflowPluginName\Nodes\MyActionNode::outputSchema();

    expect($schema)->toHaveKey('main')
        ->and($schema['main'])->toHaveCount(2);
});
