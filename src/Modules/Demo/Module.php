<?php
namespace AgriCommons\FeatureSDK\Modules\Demo;

use AgriCommons\FeatureSDK\Contracts\ModuleInterface;
use AgriCommons\FeatureSDK\Context;

class Module implements ModuleInterface
{
    public function getSlug(): string
    {
        return 'demo';
    }

    public function boot(Context $context): void
    {
        if ($context->is_admin) {
            add_action('admin_notices', [$this, 'adminNotice']);
        }
    }

    public function adminNotice(): void
    {
        echo '<div class="notice notice-info"><p>';
        echo esc_html__('Commons Feature SDK demo module is active.', 'commons-feature-sdk');
        echo '</p></div>';
    }
}

