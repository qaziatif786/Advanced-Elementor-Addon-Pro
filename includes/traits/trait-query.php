<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Trait Query_Trait
 * Provides query helpers for retrieving posts.
 * PHP 8.2+ compatible.
 */
trait Query_Trait {

    /**
     * Get a WP_Query instance based on widget settings.
     *
     * @param array $settings
     * @return \WP_Query
     */
    public function aeo_core_get_query(array $settings): \WP_Query {
        return new \WP_Query([
            'post_type' => isset($settings['post_type']) ? sanitize_text_field($settings['post_type']) : 'post',
            'posts_per_page' => isset($settings['posts_per_page']) ? intval($settings['posts_per_page']) : 10,
        ]);
    }
}