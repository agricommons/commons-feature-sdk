<?php
namespace AgriCommons\FeatureSDK;

use AgriCommons\FeatureSDK\Contracts\ModuleInterface;

class ModuleRegistry
{
    /** @var array<string, class-string<ModuleInterface>> */
    protected $modules = [];

    /**
     * Register a module class under a slug.
     */
    public function register(string $slug, string $class): void
    {
        $this->modules[$slug] = $class;
    }

    /**
     * @return array<string, class-string<ModuleInterface>>
     */
    public function all(): array
    {
        return $this->modules;
    }

    public function get(string $slug): ?string
    {
        return $this->modules[$slug] ?? null;
    }
}

