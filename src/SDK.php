<?php
namespace AgriCommons\FeatureSDK;

class SDK
{
    protected static $instance;

    /** @var ModuleRegistry */
    protected $registry;

    /** @var ModuleResolver */
    protected $resolver;

    /** @var Context */
    protected $context;

    public static function init(): void
    {
        if (isset(self::$instance)) {
            return;
        }

        self::$instance = new self();
        self::$instance->boot();
    }

    protected function boot(): void
    {
        $this->context  = Context::detect();
        $this->registry = new ModuleRegistry();
        $this->resolver = new ModuleResolver($this->registry);

        // Day 7: we will register a Demo module here.
        $this->registerModules();
        $this->bootModules();
    }

    protected function bootModules(): void
    {
        foreach ($this->registry->all() as $slug => $class) {
            if (!$this->resolver->isActive($slug, $this->context)) {
                continue;
            }

            $module = new $class();

            if (!($module instanceof \AgriCommons\FeatureSDK\Contracts\ModuleInterface)) {
                // Optional: trigger a _doing_it_wrong warning later.
                continue;
            }

            $module->boot($this->context);
        }
    }

    protected function registerModules(): void
    {
        $this->registry->register(
            'demo',
            \AgriCommons\FeatureSDK\Modules\Demo\Module::class
        );
    }

    public static function context(): Context
    {
        return self::$instance->context;
    }

    public static function registry(): ModuleRegistry
    {
        return self::$instance->registry;
    }

    public static function resolver(): ModuleResolver
    {
        return self::$instance->resolver;
    }
}

