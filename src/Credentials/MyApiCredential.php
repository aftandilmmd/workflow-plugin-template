<?php

namespace VendorName\WorkflowPluginName\Credentials;

use Aftandilmmd\WorkflowAutomation\Credentials\CredentialTypeInterface;

class MyApiCredential implements CredentialTypeInterface
{
    public static function getKey(): string
    {
        return 'my_api';
    }

    public static function getLabel(): string
    {
        return 'My API Credentials';
    }

    public static function schema(): array
    {
        return [
            ['key' => 'api_key', 'type' => 'password', 'label' => 'API Key', 'required' => true],
            ['key' => 'api_secret', 'type' => 'password', 'label' => 'API Secret', 'required' => true],
        ];
    }
}
