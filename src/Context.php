<?php
namespace AgriCommons\FeatureSDK;

class Context
{
    /** @var bool */
    public $is_admin;

    /** @var bool */
    public $is_frontend;

    /** @var bool */
    public $is_rest;

    /** @var int|null */
    public $post_id;

    public static function detect(): self
    {
        $ctx = new self();

        $ctx->is_admin    = is_admin();
        $ctx->is_rest     = defined('REST_REQUEST') && REST_REQUEST;
        $ctx->is_frontend = !$ctx->is_admin && !$ctx->is_rest;

        $queried = get_queried_object();
        $ctx->post_id = is_object($queried) && isset($queried->ID) ? (int) $queried->ID : null;

        return $ctx;
    }
}

