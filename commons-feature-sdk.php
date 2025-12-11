<?php
/**
 * Plugin Name:       Commons Feature SDK
 * Plugin URI:        https://github.com/agricommons/commons-feature-sdk
 * Description:       A foundational developer framework for creating modular, high-performance WordPress plugins with conditional feature loading.
 * Version:           0.1.0
 * Author:            AgriCommons Foundation
 * Author URI:        https://agricommons.org
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       commons-feature-sdk
 */

if (!defined('ABSPATH')) {
    exit;
}

// Basic autoloader (we will add implementation on Day 2).
require_once __DIR__ . '/src/autoload.php';

// Bootstrap the SDK.
AgriCommons\FeatureSDK\SDK::init();

