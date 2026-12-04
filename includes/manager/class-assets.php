<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Assets
 * Handles registering and enqueuing stylesheets and scripts for frontend and editor.
 * PHP 8.2+ compatible.
 */
class Assets {

    /**
     * Assets constructor.
     */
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

    /**
     * Enqueue styles specifically for the Elementor Editor.
     *
     * @return void
     */
    public function enqueue_editor_styles(): void {
        wp_enqueue_style(
            'aeo-core-editor',
            set_url_scheme(AEO_CORE_URL . 'assets/css/editor.css'),
            [],
            time()
        );
    }

    /**
     * Enqueue scripts specifically for the Elementor Editor.
     *
     * @return void
     */
    public function enqueue_editor_scripts(): void {
        wp_enqueue_script(
            'aeo-core-editor-js',
            set_url_scheme(AEO_CORE_URL . 'assets/js/editor.js'),
            ['jquery'],
            time(),
            true
        );

        $loop_editor_rel = 'includes/widgets/blog-loop-grid/editor.js';
        $loop_editor_abs = AEO_CORE_PATH . $loop_editor_rel;
        $loop_editor_ver = file_exists($loop_editor_abs) ? (string) filemtime($loop_editor_abs) : AEO_CORE_VERSION;

        wp_enqueue_script(
            'aeo-blog-loop-grid-editor',
            set_url_scheme(AEO_CORE_URL . $loop_editor_rel),
            ['jquery', 'elementor-editor'],
            $loop_editor_ver,
            true
        );
    }

    /**
     * Print editor styling overrides (including corner badges for widgets).
     *
     * @return void
     */
    public function print_editor_styles(): void {
        ?>
        <style>
            /*
            |--------------------------------------------------------------------------
            | WIDGET CORNER BADGES
            |--------------------------------------------------------------------------
            */
            .elementor-element-aeo_dynamic_post_grid,
            .elementor-element-aeo-dynamic-post-grid,
            .elementor-element-aeo_dynamic_post_carousel,
            .elementor-element-aeo-dynamic-post-carousel,
            .elementor-element-aeo_advanced_cf7,
            .elementor-element-aeo_timeline,
            .elementor-element-aeo_advanced_button,
            .elementor-element-aeo_our_process,
            .elementor-element-aeo_template,
            .elementor-widget-aeo_dynamic_post_grid,
            .elementor-widget-aeo-dynamic-post-grid,
            .elementor-widget-aeo_dynamic_post_carousel,
            .elementor-widget-aeo-dynamic-post-carousel,
            .elementor-widget-aeo_advanced_cf7,
            .elementor-widget-aeo_timeline,
            .elementor-widget-aeo_advanced_button,
            .elementor-widget-aeo_our_process,
            .elementor-widget-aeo_template,
            .aeo_dynamic_post_grid,
            .aeo-dynamic-post-grid,
            .aeo_dynamic_post_carousel,
            .aeo-dynamic-post-carousel,
            .aeo_advanced_cf7,
            .aeo_dynamic_heading,
            .aeo-dynamic-heading,
            .aeo_timeline,
            .aeo_advanced_button,
            .aeo_our_process,
            .aeo_template,
            .elementor-element[data-element_type="aeo_dynamic_post_grid"],
            .elementor-element[data-element_type="aeo_dynamic_post_carousel"],
            .elementor-element[data-element_type="aeo_advanced_dynamic_carousel"],
            .elementor-element[data-element_type="aeo_slider_builder"],
            .elementor-element[data-element_type="aeo_advanced_cf7"],
            .elementor-element[data-element_type="aeo_dynamic_heading"],
            .elementor-element[data-element_type="aeo_timeline"],
            .elementor-element[data-element_type="aeo_advanced_button"],
            .elementor-element[data-element_type="aeo_our_process"],
            .elementor-element[data-element_type="aeo_template"],
            .elementor-element[data-library-element-type="aeo_dynamic_post_grid"],
            .elementor-element[data-library-element-type="aeo_dynamic_post_carousel"],
            .elementor-element[data-library-element-type="aeo_advanced_dynamic_carousel"],
            .elementor-element[data-library-element-type="aeo_slider_builder"],
            .elementor-element[data-library-element-type="aeo_advanced_cf7"],
            .elementor-element[data-library-element-type="aeo_dynamic_heading"],
            .elementor-element[data-library-element-type="aeo_timeline"],
            .elementor-element[data-library-element-type="aeo_advanced_button"],
            .elementor-element[data-library-element-type="aeo_our_process"],
            .elementor-element[data-library-element-type="aeo_template"] {
                position: relative !important;
            }

            .elementor-element-aeo_dynamic_post_grid::after,
            .elementor-element-aeo-dynamic-post-grid::after,
            .elementor-element-aeo_dynamic_post_carousel::after,
            .elementor-element-aeo-dynamic-post-carousel::after,
            .elementor-element-aeo_advanced_cf7::after,
            .elementor-element-aeo_timeline::after,
            .elementor-element-aeo_advanced_button::after,
            .elementor-element-aeo_our_process::after,
            .elementor-element-aeo_template::after,
            .elementor-widget-aeo_dynamic_post_grid::after,
            .elementor-widget-aeo-dynamic-post-grid::after,
            .elementor-widget-aeo_dynamic_post_carousel::after,
            .elementor-widget-aeo-dynamic-post-carousel::after,
            .elementor-widget-aeo_advanced_cf7::after,
            .elementor-widget-aeo_timeline::after,
            .elementor-widget-aeo_advanced_button::after,
            .elementor-widget-aeo_our_process::after,
            .elementor-widget-aeo_template::after,
            .aeo_dynamic_post_grid::after,
            .aeo-dynamic-post-grid::after,
            .aeo_dynamic_post_carousel::after,
            .aeo-dynamic-post-carousel::after,
            .aeo_advanced_cf7::after,
            .aeo_dynamic_heading::after,
            .aeo-dynamic-heading::after,
            .aeo_timeline::after,
            .aeo_advanced_button::after,
            .aeo_our_process::after,
            .aeo_template::after,
            .elementor-element[data-element_type="aeo_dynamic_post_grid"]::after,
            .elementor-element[data-element_type="aeo_dynamic_post_carousel"]::after,
            .elementor-element[data-element_type="aeo_advanced_dynamic_carousel"]::after,
            .elementor-element[data-element_type="aeo_slider_builder"]::after,
            .elementor-element[data-element_type="aeo_advanced_cf7"]::after,
            .elementor-element[data-element_type="aeo_dynamic_heading"]::after,
            .elementor-element[data-element_type="aeo_timeline"]::after,
            .elementor-element[data-element_type="aeo_advanced_button"]::after,
            .elementor-element[data-element_type="aeo_our_process"]::after,
            .elementor-element[data-element_type="aeo_template"]::after,
            .elementor-element[data-library-element-type="aeo_dynamic_post_grid"]::after,
            .elementor-element[data-library-element-type="aeo_dynamic_post_carousel"]::after,
            .elementor-element[data-library-element-type="aeo_advanced_dynamic_carousel"]::after,
            .elementor-element[data-library-element-type="aeo_slider_builder"]::after,
            .elementor-element[data-library-element-type="aeo_advanced_cf7"]::after,
            .elementor-element[data-library-element-type="aeo_dynamic_heading"]::after,
            .elementor-element[data-library-element-type="aeo_timeline"]::after,
            .elementor-element[data-library-element-type="aeo_advanced_button"]::after,
            .elementor-element[data-library-element-type="aeo_our_process"]::after,
            .elementor-element[data-library-element-type="aeo_template"]::after {
                content: "AEO" !important;
                position: absolute !important;
                top: 5px !important;
                right: 5px !important;
                font-size: 8px !important;
                font-weight: 500 !important;
                background-color: #d4008e14 !important;
                color: #d4008e !important;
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

    /**
     * Register scripts and styles for frontend and editor rendering.
     *
     * @return void
     */
    public function register_assets(): void {
        /*
        |--------------------------------------------------------------------------
        | WIDGET CSS
        |--------------------------------------------------------------------------
        */
        wp_register_style(
            'aeo-core-dynamic-posts',
            AEO_CORE_URL . 'assets/css/widget.css',
            ['swiper'],
            AEO_CORE_VERSION
        );

        wp_register_style(
            'aeo-core-cf7-widget',
            AEO_CORE_URL . 'assets/css/cf7-widget.css',
            [],
            AEO_CORE_VERSION
        );

        wp_register_style(
            'aeo-core-dynamic-heading',
            AEO_CORE_URL . 'assets/css/dynamic-heading.css',
            [],
            AEO_CORE_VERSION
        );

        wp_register_style(
            'aeo-core-timeline',
            AEO_CORE_URL . 'assets/css/timeline.css',
            [],
            AEO_CORE_VERSION
        );

        wp_register_style(
            'aeo-core-button',
            AEO_CORE_URL . 'assets/css/advanced-button.css',
            [],
            time()
        );

        wp_register_style(
            'aeo-core-our-process',
            AEO_CORE_URL . 'assets/css/our-process.css',
            [],
            AEO_CORE_VERSION
        );

        $blog_style_widgets = [
            'aeo-blog-featured-image'    => 'blog-featured-image',
            'aeo-blog-post-title'        => 'blog-post-title',
            'aeo-blog-post-author'       => 'blog-post-author',
            'aeo-blog-author-box'        => 'blog-author-box',
            'aeo-blog-post-category'     => 'blog-post-category',
            'aeo-blog-publish-date'      => 'blog-publish-date',
            'aeo-blog-updated-date'      => 'blog-updated-date',
            'aeo-blog-post-content'      => 'blog-post-content',
            'aeo-blog-post-excerpt'      => 'blog-post-excerpt',
            'aeo-blog-reading-time'      => 'blog-reading-time',
            'aeo-blog-table-of-contents' => 'blog-table-of-contents',
            'aeo-blog-read-more'         => 'blog-read-more',
            'aeo-blog-social-share'      => 'blog-social-share',
            'aeo-blog-loop-grid'         => 'blog-loop-grid',
        ];

        foreach ($blog_style_widgets as $handle => $folder) {
            $rel_path = 'includes/widgets/' . $folder . '/style.css';
            $abs_path = AEO_CORE_PATH . $rel_path;
            $version  = file_exists($abs_path) ? (string) filemtime($abs_path) : AEO_CORE_VERSION;

            wp_register_style(
                $handle,
                AEO_CORE_URL . $rel_path,
                [],
                $version
            );
        }

        /*
        |--------------------------------------------------------------------------
        | WIDGET JS
        |--------------------------------------------------------------------------
        */
        wp_register_script(
            'aeo-core-widget',
            AEO_CORE_URL . 'assets/js/widget.js',
            ['jquery', 'swiper'],
            AEO_CORE_VERSION,
            true
        );

        wp_register_script(
            'aeo-core-cf7-widget',
            AEO_CORE_URL . 'assets/js/cf7-widget.js',
            ['jquery', 'elementor-frontend'],
            AEO_CORE_VERSION,
            true
        );

        wp_register_script(
            'aeo-core-timeline',
            AEO_CORE_URL . 'assets/js/timeline.js',
            ['jquery', 'elementor-frontend'],
            AEO_CORE_VERSION,
            true
        );

        wp_register_script(
            'aeo-core-button',
            AEO_CORE_URL . 'assets/js/advanced-button.js',
            ['jquery', 'elementor-frontend'],
            time(),
            true
        );

        wp_register_script(
            'aeo-core-our-process',
            AEO_CORE_URL . 'assets/js/our-process.js',
            ['jquery', 'elementor-frontend'],
            AEO_CORE_VERSION,
            true
        );

        $blog_script_widgets = [
            'aeo-blog-table-of-contents' => 'blog-table-of-contents',
            'aeo-blog-social-share'      => 'blog-social-share',
            'aeo-blog-loop-grid'         => 'blog-loop-grid',
        ];

        foreach ($blog_script_widgets as $handle => $folder) {
            $rel_path = 'includes/widgets/' . $folder . '/script.js';
            $abs_path = AEO_CORE_PATH . $rel_path;
            $version  = file_exists($abs_path) ? (string) filemtime($abs_path) : AEO_CORE_VERSION;

            wp_register_script(
                $handle,
                AEO_CORE_URL . $rel_path,
                ['jquery', 'elementor-frontend'],
                $version,
                true
            );
        }

        wp_localize_script(
            'aeo-blog-loop-grid',
            'aeoCoreLoopGrid',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('aeo-core-load-more-nonce'),
            ]
        );
    }

    /**
     * Print frontend styling overrides (such as responsive overrides).
     *
     * @return void
     */
    public function print_frontend_styles(): void {
        ?>
        <style id="aeo-core-position-responsive">
            /* AEO Custom Position CSS — static / relative / sticky (absolute & fixed are handled by Elementor natively) */
            .elementor-static  { position: static  !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
            .elementor-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
            .elementor-sticky  { position: sticky  !important; }

            /* Ensure any container that contains an absolutely-positioned widget is a positioning context */
            .e-con:has(> .elementor-widget-wrap > .elementor-absolute),
            .e-con:has(> .elementor-absolute) {
                position: relative;
            }

            @media (max-width: 1024px) {
                .elementor-tablet-static   { position: static   !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-tablet-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-tablet-absolute { position: absolute !important; }
                .elementor-tablet-fixed    { position: fixed    !important; }
                .elementor-tablet-sticky   { position: sticky   !important; }
            }
            @media (max-width: 767px) {
                .elementor-mobile-static   { position: static   !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-mobile-relative { position: relative !important; top: auto !important; bottom: auto !important; left: auto !important; right: auto !important; }
                .elementor-mobile-absolute { position: absolute !important; }
                .elementor-mobile-fixed    { position: fixed    !important; }
                .elementor-mobile-sticky   { position: sticky   !important; }
            }
        </style>

        <?php
    }
}