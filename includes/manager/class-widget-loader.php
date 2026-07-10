<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Widget_Loader
 * Handles loading controls, helpers, traits, and registering widgets.
 * PHP 8.2+ compatible.
 */
class Widget_Loader {

    /**
     * Widget_Loader constructor.
     */
    public function __construct() {
        require_once AEO_CORE_PATH . 'includes/helpers/class-hover-binder.php';
        new Hover_Binder();

        require_once AEO_CORE_PATH . 'includes/helpers/class-icon-list-extender.php';
        new Icon_List_Extender();

        add_action(
            'elementor/widgets/register',
            [$this, 'register_widgets']
        );
    }

    /**
     * Register the custom Elementor widgets.
     *
     * @param \Elementor\Widgets_Manager $widgets_manager
     * @return void
     */
    public function register_widgets($widgets_manager): void {
        /*
        |-------------------------------------
        | CONTROLS
        |-------------------------------------
        */
        require_once AEO_CORE_PATH . 'includes/controls/class-style-controls.php';

        /*
        |-------------------------------------
        | HELPERS
        |-------------------------------------
        */
        require_once AEO_CORE_PATH . 'includes/helpers/class-render-helper.php';

        /*
        |-------------------------------------
        | TRAITS
        |-------------------------------------
        */
        require_once AEO_CORE_PATH . 'includes/traits/trait-query.php';

        /*
        |-------------------------------------
        | WIDGETS
        |-------------------------------------
        */
        require_once AEO_CORE_PATH . 'includes/widgets/class-dynamic-post-grid-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-dynamic-post-carousel-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-advanced-dynamic-carousel-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-slider-builder-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-advanced-cf7-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-dynamic-heading-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-timeline-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-advanced-button-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/class-our-process-widget.php';

        $widgets_manager->register(
            new Dynamic_Post_Grid_Widget()
        );

        $widgets_manager->register(
            new Dynamic_Post_Carousel_Widget()
        );

        $widgets_manager->register(
            new Advanced_Dynamic_Carousel_Widget()
        );

        $widgets_manager->register(
            new Slider_Builder_Widget()
        );

        $widgets_manager->register(
            new Advanced_CF7_Widget()
        );

        $widgets_manager->register(
            new Dynamic_Heading_Widget()
        );

        $widgets_manager->register(
            new Timeline_Widget()
        );

        $widgets_manager->register(
            new Advanced_Button_Widget()
        );

        $widgets_manager->register(
            new Our_Process_Widget()
        );
    }
}