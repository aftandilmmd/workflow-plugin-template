# Workflow Plugin Template

A starter template for creating [Laravel Workflow Automation](https://github.com/aftandilmmd/laravel-workflow-automation) plugins.

## Quick Start

1. Click **"Use this template"** on GitHub to create your own repository
2. Find and replace these placeholders across all files:

| Placeholder | Replace With | Example |
|-------------|-------------|---------|
| `vendor-name` | Your Composer vendor | `acme` |
| `workflow-plugin-name` | Your package name | `workflow-slack` |
| `VendorName` | Your PHP namespace vendor | `Acme` |
| `WorkflowPluginName` | Your PHP namespace package | `WorkflowSlack` |
| `My Plugin` / `My Action` | Your plugin/node names | `Slack Integration` |
| `my_action` / `my_trigger` | Your node keys | `slack_send_message` |

3. Run `composer install`
4. Build your nodes in `src/Nodes/`
5. Run tests: `./vendor/bin/pest`

## Structure

```
src/
├── MyPlugin.php              # Plugin definition (register nodes, functions, middleware)
├── PluginServiceProvider.php  # Laravel auto-discovery entry point
├── Nodes/
│   ├── MyActionNode.php       # Example action node
│   └── MyTriggerNode.php      # Example trigger node
├── Middleware/
│   └── MyRateLimiter.php      # Example node middleware
└── Credentials/
    └── MyApiCredential.php    # Example credential type
docs/
└── my-action.md               # Node documentation (shown in editor Docs tab)
tests/
├── TestCase.php               # Base test case with Testbench
├── Pest.php                   # Pest config
├── PluginRegistrationTest.php # Plugin & node registration tests
└── MyActionNodeTest.php       # Node execution tests
```

## Installation (for users of your plugin)

```bash
composer require vendor-name/workflow-plugin-name
```

That's it. Nodes appear in the editor palette automatically via Laravel's package auto-discovery.

## Creating Nodes

### Action Node

Extend `BaseNode` and add the `#[AsWorkflowNode]` attribute:

```php
#[AsWorkflowNode(key: 'my_action', type: NodeType::Action, label: 'My Action')]
class MyActionNode extends BaseNode
{
    public static function configSchema(): array { /* editor form fields */ }
    public static function outputSchema(): array { /* output variable declarations */ }
    public function execute(NodeInput $input, array $config): NodeOutput { /* your logic */ }
}
```

### Trigger Node

Implement `TriggerInterface` — triggers have no input ports and include `register()`/`unregister()` lifecycle hooks.

### Middleware

Implement `NodeMiddlewareInterface` to wrap node execution with cross-cutting concerns (logging, rate limiting, metrics).

### Credentials

Implement `CredentialTypeInterface` to add a credential type to the vault. Users can then select it in nodes that support credentials.

## Testing

```bash
./vendor/bin/pest
```

Tests use Orchestra Testbench with SQLite in-memory, matching the main package's test setup.

## License

MIT
