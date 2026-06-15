<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Render_Helper {

    /*
    |--------------------------------------------------------------------------
    | TITLE
    |--------------------------------------------------------------------------
    */

    public static function render_title($item = []) {

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<h3 class="amna-core-title' . esc_attr($repeater_class) . '">';

        the_title();

        echo '</h3>';
    }

    /*
    |--------------------------------------------------------------------------
    | EXCERPT
    |--------------------------------------------------------------------------
    */

    public static function render_excerpt($item = []) {

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-excerpt' . esc_attr($repeater_class) . '">';

        echo get_the_excerpt();

        echo '</div>';
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE
    |--------------------------------------------------------------------------
    */

    public static function render_image($item = []) {

        if (!has_post_thumbnail()) {
            return;
        }

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-image' . esc_attr($repeater_class) . '">';

        the_post_thumbnail('large');

        echo '</div>';
    }

    /*
    |--------------------------------------------------------------------------
    | DATE
    |--------------------------------------------------------------------------
    */

    public static function render_date($item = []) {

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-date' . esc_attr($repeater_class) . '">';

        echo get_the_date();

        echo '</div>';
    }

    /*
    |--------------------------------------------------------------------------
    | META
    |--------------------------------------------------------------------------
    */

    public static function render_meta($meta_key, $item = []) {

        if (empty($meta_key)) {
            return;
        }

        $value = get_post_meta(
            get_the_ID(),
            $meta_key,
            true
        );

        if (!$value) {
            return;
        }

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-meta-item' . esc_attr($repeater_class) . '">';

        echo esc_html($value);

        echo '</div>';
    }

    /*
    |--------------------------------------------------------------------------
    | RATING
    |--------------------------------------------------------------------------
    */

    public static function render_rating($meta_key, $item = []) {

        if (empty($meta_key)) {
            return;
        }

        $rating = get_post_meta(
            get_the_ID(),
            $meta_key,
            true
        );

        if (!$rating) {
            return;
        }

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-rating' . esc_attr($repeater_class) . '">';

        for ($i = 1; $i <= 5; $i++) {

            if ($i <= $rating) {

                echo '<span class="amna-core-star filled">★</span>';

            } else {

                echo '<span class="amna-core-star empty">★</span>';
            }
        }

        echo '</div>';
    }

    /*
    |--------------------------------------------------------------------------
    | LINK
    |--------------------------------------------------------------------------
    */

    public static function render_link($meta_key, $item = []) {

        if (empty($meta_key)) {
            return;
        }

        $url = get_post_meta(
            get_the_ID(),
            $meta_key,
            true
        );

        if (!$url) {
            return;
        }

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class =
                ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="amna-core-link-wrap' . esc_attr($repeater_class) . '">';

        echo '<a href="' . esc_url($url) . '" class="amna-core-link">';

        echo esc_html($url);

        echo '</a>';

        echo '</div>';
    }
}