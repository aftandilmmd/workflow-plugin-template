<?php

use Aftandilmmd\WorkflowAutomation\DTOs\ExecutionContext;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeInput;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeOutput;
use Illuminate\Support\Facades\Http;
use VendorName\WorkflowPluginName\Nodes\MyActionNode;

it('sends request and returns success', function () {
    Http::fake([
        'api.example.com/*' => Http::response(['id' => 'abc-123'], 200),
    ]);

    $node = new MyActionNode;
    $context = new ExecutionContext(workflowRunId: 1, workflowId: 1);

    $output = $node->execute(
        new NodeInput(items: [['name' => 'Test']], context: $context),
        config: ['api_url' => 'https://api.example.com/send', 'message' => 'Hello'],
    );

    expect($output->items('main'))->toHaveCount(1)
        ->and($output->items('main')[0]['success'])->toBeTrue()
        ->and($output->items('main')[0]['response_id'])->toBe('abc-123');
});

it('routes errors to error port', function () {
    Http::fake([
        '*' => Http::response(null, 500)->throw(),
    ]);

    $node = new MyActionNode;
    $context = new ExecutionContext(workflowRunId: 1, workflowId: 1);

    $output = $node->execute(
        new NodeInput(items: [['name' => 'Test']], context: $context),
        config: ['api_url' => 'https://api.example.com/fail', 'message' => 'Hello'],
    );

    expect($output->hasItems('error'))->toBeTrue()
        ->and($output->items('error')[0])->toHaveKey('error');
});

it('processes multiple items', function () {
    Http::fake([
        '*' => Http::response(['id' => 'xyz'], 200),
    ]);

    $node = new MyActionNode;
    $context = new ExecutionContext(workflowRunId: 1, workflowId: 1);

    $output = $node->execute(
        new NodeInput(
            items: [['name' => 'Alice'], ['name' => 'Bob']],
            context: $context,
        ),
        config: ['api_url' => 'https://api.example.com/send', 'message' => 'Hi'],
    );

    expect($output->items('main'))->toHaveCount(2)
        ->and($output->items('main')[0]['name'])->toBe('Alice')
        ->and($output->items('main')[1]['name'])->toBe('Bob');
});
