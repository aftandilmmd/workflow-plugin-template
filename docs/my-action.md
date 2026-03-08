# My Action

Sends data to an external API endpoint.

## Config

| Key | Type | Required | Description |
|-----|------|----------|-------------|
| api_url | url | Yes | The API endpoint URL (supports expressions) |
| message | textarea | Yes | Message body (supports expressions) |

## Output

| Key | Type | Description |
|-----|------|-------------|
| success | boolean | Whether the request was successful |
| response_id | string | The ID returned by the API |

## Usage

Use expressions to include dynamic data from previous nodes:

```
api_url: https://api.example.com/messages
message: Hello {{ item.name }}, your order #{{ item.order_id }} is confirmed.
```
