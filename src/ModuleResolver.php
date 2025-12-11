<?php
namespace AgriCommons\FeatureSDK;

class ModuleResolver
{
    /** @var ModuleRegistry */
    protected $registry;

    public function __construct(ModuleRegistry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * Determine whether a module should be active in this context.
     * For Week 1, we enable everything. Later, this will consult settings.
     */
    public function isActive(string $slug, Context $context): bool
    {
        // Week 1: always true if module is registered.
        return $this->registry->get($slug) !== null;
    }
}

