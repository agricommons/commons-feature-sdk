<?php
namespace AgriCommons\FeatureSDK\Contracts;

use AgriCommons\FeatureSDK\Context;

interface ModuleInterface
{
    public function getSlug(): string;

    public function boot(Context $context): void;
}

