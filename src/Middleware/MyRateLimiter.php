<?php

namespace VendorName\WorkflowPluginName\Middleware;

use Aftandilmmd\WorkflowAutomation\Contracts\NodeInterface;
use Aftandilmmd\WorkflowAutomation\Contracts\NodeMiddlewareInterface;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeInput;
use Aftandilmmd\WorkflowAutomation\DTOs\NodeOutput;
use Closure;
use Illuminate\Support\Facades\RateLimiter;
use VendorName\WorkflowPluginName\Nodes\MyActionNode;

class MyRateLimiter implements NodeMiddlewareInterface
{
    public function handle(
        NodeInterface $node,
        NodeInput $input,
        array $config,
        Closure $next,
    ): NodeOutput {
        // Only rate-limit your own nodes
        if (! $node instanceof MyActionNode) {
            return $next($node, $input, $config);
        }

        RateLimiter::attempt(
            key: 'my-plugin:'.($config['api_url'] ?? 'default'),
            maxAttempts: 60,
            callback: fn () => null,
            decaySeconds: 60,
        );

        return $next($node, $input, $config);
    }
}
