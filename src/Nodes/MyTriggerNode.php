<?php

namespace VendorName\WorkflowPluginName\Nodes;

use Aftandilmmd\WorkflowAutomation\Attributes\AsWorkflowNode;
use Aftandilmmd\WorkflowAutomation\Contracts\TriggerInterface;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeInput;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeOutput;
use Aftandilmmd\WorkflowAutomation\Enums\NodeType;

#[AsWorkflowNode(key: 'my_trigger', type: NodeType::Trigger, label: 'My Trigger')]
class MyTriggerNode implements TriggerInterface
{
    public function inputPorts(): array
    {
        return [];
    }

    public function outputPorts(): array
    {
        return ['main'];
    }

    public static function configSchema(): array
    {
        return [
            ['key' => 'event_type', 'type' => 'select', 'label' => 'Event Type', 'required' => true, 'options' => ['created', 'updated', 'deleted']],
        ];
    }

    public static function outputSchema(): array
    {
        return [
            'main' => [
                ['key' => 'event_type', 'type' => 'string', 'label' => 'Event Type'],
                ['key' => 'payload', 'type' => 'object', 'label' => 'Event Payload'],
            ],
        ];
    }

    public function register(int $workflowId, int $nodeId, array $config): void
    {
        // Called when the workflow is activated.
        // Set up listeners, webhooks, or subscriptions here.
    }

    public function unregister(int $workflowId, int $nodeId, array $config): void
    {
        // Called when the workflow is deactivated.
        // Clean up listeners, webhooks, or subscriptions here.
    }

    public function extractPayload(mixed $event): array
    {
        return is_array($event) ? $event : [[]];
    }

    public function execute(NodeInput $input, array $config): NodeOutput
    {
        return NodeOutput::main($input->items);
    }

    public static function documentation(): ?string
    {
        return null;
    }

    public static function inputSchema(): array
    {
        return [];
    }
}
