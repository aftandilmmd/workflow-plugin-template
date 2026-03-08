<?php

namespace VendorName\WorkflowPluginName;

use Aftandilmmd\WorkflowAutomation\Facades\WorkflowAutomation;
use Illuminate\Support\ServiceProvider;

class PluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        WorkflowAutomation::plugin(MyPlugin::make());
    }
}
