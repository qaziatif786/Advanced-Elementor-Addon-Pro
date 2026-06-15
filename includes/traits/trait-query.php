<?php

if (!defined('ABSPATH')) exit;

trait Amna_Core_Query_Trait {

    public function amna_core_get_query($settings) {

        return new WP_Query([
            'post_type' => $settings['post_type'],
            'posts_per_page' => $settings['posts_per_page'],
        ]);
    }
}