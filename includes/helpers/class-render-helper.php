<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Render_Helper
 * Provides static helper methods to render various post elements for widgets.
 * PHP 8.2+ compatible.
 */
class Render_Helper {

    /**
     * Render the post title.
     *
     * @param array $item
     * @return void
     */
    public static function render_title(array $item = []): void {
        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<h3 class="aeo-core-title' . esc_attr($repeater_class) . '">';
        the_title();
        echo '</h3>';
    }

    /**
     * Render the post excerpt.
     *
     * @param array $item
     * @return void
     */
    public static function render_excerpt(array $item = []): void {
        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-excerpt' . esc_attr($repeater_class) . '">';
        echo wp_kses_post(get_the_excerpt());
        echo '</div>';
    }

    /**
     * Render the post thumbnail image.
     *
     * @param array $item
     * @return void
     */
    public static function render_image(array $item = []): void {
        if (!has_post_thumbnail()) {
            return;
        }

        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-image' . esc_attr($repeater_class) . '">';
        the_post_thumbnail('large');
        echo '</div>';
    }

    /**
     * Render the post date.
     *
     * @param array $item
     * @return void
     */
    public static function render_date(array $item = []): void {
        $repeater_class = '';

        if (!empty($item['_id'])) {
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-date' . esc_attr($repeater_class) . '">';
        echo esc_html(get_the_date());
        echo '</div>';
    }

    /**
     * Render custom post meta value.
     *
     * @param string $meta_key
     * @param array $item
     * @return void
     */
    public static function render_meta(string $meta_key, array $item = []): void {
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
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-meta-item' . esc_attr($repeater_class) . '">';
        echo esc_html($value);
        echo '</div>';
    }

    /**
     * Render custom star rating based on meta value.
     *
     * @param string $meta_key
     * @param array $item
     * @return void
     */
    public static function render_rating(string $meta_key, array $item = []): void {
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
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-rating' . esc_attr($repeater_class) . '">';

        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                echo '<span class="aeo-core-star filled">★</span>';
            } else {
                echo '<span class="aeo-core-star empty">★</span>';
            }
        }

        echo '</div>';
    }

    /**
     * Render a custom meta URL link.
     *
     * @param string $meta_key
     * @param array $item
     * @return void
     */
    public static function render_link(string $meta_key, array $item = []): void {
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
            $repeater_class = ' elementor-repeater-item-' . $item['_id'];
        }

        echo '<div class="aeo-core-link-wrap' . esc_attr($repeater_class) . '">';
        echo '<a href="' . esc_url($url) . '" class="aeo-core-link">';
        echo esc_html($url);
        echo '</a>';
        echo '</div>';
    }
}