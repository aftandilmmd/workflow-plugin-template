<?php

namespace VendorName\WorkflowPluginName\Nodes;

use Aftandilmmd\WorkflowAutomation\Attributes\AsWorkflowNode;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeInput;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeOutput;
use Aftandilmmd\WorkflowAutomation\Enums\NodeType;
use Aftandilmmd\WorkflowAutomation\Nodes\BaseNode;

#[AsWorkflowNode(key: 'my_action', type: NodeType::Action, label: 'My Action')]
class MyActionNode extends BaseNode
{
    public static function configSchema(): array
    {
        return [
            ['key' => 'api_url', 'type' => 'url', 'label' => 'API URL', 'required' => true, 'supports_expression' => true],
            ['key' => 'message', 'type' => 'textarea', 'label' => 'Message', 'required' => true, 'supports_expression' => true],
        ];
    }

    public static function outputSchema(): array
    {
        return [
            'main' => [
                ['key' => 'success', 'type' => 'boolean', 'label' => 'Success'],
                ['key' => 'response_id', 'type' => 'string', 'label' => 'Response ID'],
            ],
        ];
    }

    public function execute(NodeInput $input, array $config): NodeOutput
    {
        $results = [];

        foreach ($input->items as $item) {
            try {
                // TODO: Replace with your actual logic
                $response = \Illuminate\Support\Facades\Http::post($config['api_url'], [
                    'message' => $config['message'],
                ]);

                $results[] = array_merge($item, [
                    'success' => $response->successful(),
                    'response_id' => $response->json('id'),
                ]);
            } catch (\Throwable $e) {
                return NodeOutput::ports([
                    'main' => $results,
                    'error' => [array_merge($item, ['error' => $e->getMessage()])],
                ]);
            }
        }

        return NodeOutput::main($results);
    }

    public static function documentation(): ?string
    {
        return file_get_contents(__DIR__.'/../../docs/my-action.md');
    }
}
