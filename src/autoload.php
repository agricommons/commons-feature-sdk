<?php

spl_autoload_register(function ($class) {
    // Only handle our namespace.
    $prefix   = 'AgriCommons\\FeatureSDK\\';
    $base_dir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // Not our class.
        return;
    }

    $relative_class = substr($class, $len);
    $relative_path  = str_replace('\\', '/', $relative_class) . '.php';

    $file = $base_dir . $relative_path;

    if (file_exists($file)) {
        require $file;
    }
});

