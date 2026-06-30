<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Assets {

    public function __construct() {

        add_action(
            'wp_enqueue_scripts',
            [$this, 'register_assets']
        );

        add_action(
            'elementor/frontend/after_register_scripts',
            [$this, 'register_assets']
        );

        add_action(
            'elementor/editor/before_enqueue_styles',
            [$this, 'enqueue_editor_styles']
        );

        add_action(
            'elementor/editor/after_enqueue_scripts',
            [$this, 'enqueue_editor_scripts']
        );

        add_action(
            'elementor/editor/wp_head',
            [$this, 'print_editor_styles']
        );

        add_action(
            'wp_head',
            [$this, 'print_frontend_styles']
        );
    }

    public function enqueue_editor_styles() {

        wp_enqueue_style(
            'amna-core-editor',
            set_url_scheme(AMNA_CORE_URL . 'assets/css/editor.css'),
            [],
            time()
        );
    }

    public function enqueue_editor_scripts() {

        wp_enqueue_script(
            'amna-core-editor-js',
            set_url_scheme(AMNA_CORE_URL . 'assets/js/editor.js'),
            ['jquery'],
            time(),
            true
        );
    }

    public function print_editor_styles() {
        ?>
        <style>
            /*
            |--------------------------------------------------------------------------
            | WIDGET CORNER BADGES
            |--------------------------------------------------------------------------
            */
            .elementor-element-amna_dynamic_post_grid,
            .elementor-element-amna-dynamic-post-grid,
            .elementor-element-amna_dynamic_post_carousel,
            .elementor-element-amna-dynamic-post-carousel,
            .elementor-element-amna_advanced_cf7,
            .elementor-element-amna_timeline,
            .elementor-widget-amna_dynamic_post_grid,
            .elementor-widget-amna-dynamic-post-grid,
            .elementor-widget-amna_dynamic_post_carousel,
            .elementor-widget-amna-dynamic-post-carousel,
            .elementor-widget-amna_advanced_cf7,
            .elementor-widget-amna_timeline,
            .amna_dynamic_post_grid,
            .amna-dynamic-post-grid,
            .amna_dynamic_post_carousel,
            .amna-dynamic-post-carousel,
            .amna_advanced_cf7,
            .amna_dynamic_heading,
            .amna-dynamic-heading,
            .amna_timeline,
            .elementor-element[data-element_type="amna_dynamic_post_grid"],
            .elementor-element[data-element_type="amna_dynamic_post_carousel"],
            .elementor-element[data-element_type="amna_advanced_dynamic_carousel"],
            .elementor-element[data-element_type="amna_advanced_cf7"],
            .elementor-element[data-element_type="amna_dynamic_heading"],
            .elementor-element[data-element_type="amna_timeline"],
            .elementor-element[data-library-element-type="amna_dynamic_post_grid"],
            .elementor-element[data-library-element-type="amna_dynamic_post_carousel"],
            .elementor-element[data-library-element-type="amna_dynamic_posts"],
            .elementor-element[data-library-element-type="amna_advanced_dynamic_carousel"],
            .elementor-element[data-library-element-type="amna_advanced_cf7"],
            .elementor-element[data-library-element-type="amna_dynamic_heading"],
            .elementor-element[data-library-element-type="amna_timeline"] {
                position: relative !important;
            }

            .elementor-element-amna_dynamic_post_grid::after,
            .elementor-element-amna-dynamic-post-grid::after,
            .elementor-element-amna_dynamic_post_carousel::after,
            .elementor-element-amna-dynamic-post-carousel::after,
            .elementor-element-amna_advanced_cf7::after,
            .elementor-element-amna_timeline::after,
            .elementor-widget-amna_dynamic_post_grid::after,
            .elementor-widget-amna-dynamic-post-grid::after,
            .elementor-widget-amna_dynamic_post_carousel::after,
            .elementor-widget-amna-dynamic-post-carousel::after,
            .elementor-widget-amna_advanced_cf7::after,
            .elementor-widget-amna_timeline::after,
            .amna_dynamic_post_grid::after,
            .amna-dynamic-post-grid::after,
            .amna_dynamic_post_carousel::after,
            .amna-dynamic-post-carousel::after,
            .amna_advanced_cf7::after,
            .amna_dynamic_heading::after,
            .amna-dynamic-heading::after,
            .amna_timeline::after,
            .elementor-element[data-element_type="amna_dynamic_post_grid"]::after,
            .elementor-element[data-element_type="amna_dynamic_post_carousel"]::after,
            .elementor-element[data-element_type="amna_advanced_dynamic_carousel"]::after,
            .elementor-element[data-element_type="amna_advanced_cf7"]::after,
            .elementor-element[data-element_type="amna_dynamic_heading"]::after,
            .elementor-element[data-element_type="amna_timeline"]::after,
            .elementor-element[data-library-element-type="amna_dynamic_post_grid"]::after,
            .elementor-element[data-library-element-type="amna_dynamic_post_carousel"]::after,
            .elementor-element[data-library-element-type="amna_dynamic_posts"]::after,
            .elementor-element[data-library-element-type="amna_advanced_dynamic_carousel"]::after,
            .elementor-element[data-library-element-type="amna_advanced_cf7"]::after,
            .elementor-element[data-library-element-type="amna_dynamic_heading"]::after,
            .elementor-element[data-library-element-type="amna_timeline"]::after {
                content: "Amna" !important;
                position: absolute !important;
                top: 5px !important;
                right: 5px !important;
                font-size: 8px !important;
                font-weight: 700 !important;
                background-color: #d4008e !important;
                color: #fff !important;
                padding: 2px 4px !important;
                border-radius: 3px !important;
                line-height: 1 !important;
                z-index: 99999 !important;
                pointer-events: none !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
            }
        </style>
        <?php
    }

    public function register_assets() {

        /*
        |--------------------------------------------------------------------------
        | SWIPER CSS
        |--------------------------------------------------------------------------
        */

        wp_register_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            [],
            '11.0.0'
        );

        /*
        |--------------------------------------------------------------------------
        | SWIPER JS
        |--------------------------------------------------------------------------
        */

        wp_register_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [],
            '11.0.0',
            true
        );

        /*
        |--------------------------------------------------------------------------
        | WIDGET CSS
        |--------------------------------------------------------------------------
        */

        wp_register_style(
            'amna-core-dynamic-posts',
            AMNA_CORE_URL . 'assets/css/widget.css',
            ['swiper'],
            time()
        );

        wp_register_style(
            'amna-core-cf7-widget',
            AMNA_CORE_URL . 'assets/css/cf7-widget.css',
            [],
            time()
        );

        wp_register_style(
            'amna-core-dynamic-heading',
            AMNA_CORE_URL . 'assets/css/dynamic-heading.css',
            [],
            time()
        );

        wp_register_style(
            'amna-core-timeline',
            AMNA_CORE_URL . 'assets/css/timeline.css',
            [],
            time()
        );


        /*
        |--------------------------------------------------------------------------
        | WIDGET JS
        |--------------------------------------------------------------------------
        */

        wp_register_script(
            'amna-core-widget',
            AMNA_CORE_URL . 'assets/js/widget.js',
            ['jquery', 'swiper'],
            time(),
            true
        );

        wp_register_script(
            'amna-core-cf7-widget',
            AMNA_CORE_URL . 'assets/js/cf7-widget.js',
            ['jquery'],
            time(),
            true
        );

        wp_register_script(
            'amna-core-timeline',
            AMNA_CORE_URL . 'assets/js/timeline.js',
            ['jquery', 'elementor-frontend'],
            time(),
            true
        );

    }

    public function print_frontend_styles() {
        ?>
        <style id="amna-core-position-responsive">
            /* Custom Responsive Position CSS overrides */
            .elementor-position-static { position: static !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
            .elementor-position-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
            .elementor-position-sticky { position: sticky !important; }
            
            @media (max-width: 1024px) {
                .elementor-tablet-position-static { position: static !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-tablet-position-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-tablet-position-absolute { position: absolute !important; }
                .elementor-tablet-position-fixed { position: fixed !important; }
                .elementor-tablet-position-sticky { position: sticky !important; }
            }
            @media (max-width: 767px) {
                .elementor-mobile-position-static { position: static !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-mobile-position-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-mobile-position-absolute { position: absolute !important; }
                .elementor-mobile-position-fixed { position: fixed !important; }
                .elementor-mobile-position-sticky { position: sticky !important; }
            }
        </style>
        <?php
    }
}