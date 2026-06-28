<?php

if (!defined('ABSPATH')) exit;

class Amna_Core_Widget_Loader {

    public function __construct() {

        require_once AMNA_CORE_PATH . 'includes/helpers/class-hover-binder.php';
        new \Amna_Core_Hover_Binder();

        require_once AMNA_CORE_PATH . 'includes/helpers/class-icon-list-extender.php';
        new \Amna_Core_Icon_List_Extender();

        add_action(
            'elementor/widgets/register',
            [$this, 'register_widgets']
        );
    }

    public function register_widgets($widgets_manager) {

        /*
        |-------------------------------------
        | CONTROLS
        |-------------------------------------
        */

        require_once AMNA_CORE_PATH . 'includes/controls/class-style-controls.php';

        /*
        |-------------------------------------
        | HELPERS
        |-------------------------------------
        |*/

        require_once AMNA_CORE_PATH . 'includes/helpers/class-render-helper.php';

        /*
        |-------------------------------------
        | TRAITS
        |-------------------------------------
        */

        require_once AMNA_CORE_PATH . 'includes/traits/trait-query.php';

        /*
        |-------------------------------------
        | WIDGETS
        |-------------------------------------
        */

        require_once AMNA_CORE_PATH . 'includes/widgets/class-dynamic-post-grid-widget.php';
        require_once AMNA_CORE_PATH . 'includes/widgets/class-dynamic-post-carousel-widget.php';
        require_once AMNA_CORE_PATH . 'includes/widgets/class-advanced-dynamic-carousel-widget.php';
        require_once AMNA_CORE_PATH . 'includes/widgets/class-advanced-cf7-widget.php';
        require_once AMNA_CORE_PATH . 'includes/widgets/class-dynamic-heading-widget.php';
        require_once AMNA_CORE_PATH . 'includes/widgets/class-timeline-widget.php';

        $widgets_manager->register(
			new \Amna_Core_Dynamic_Post_Grid_Widget()
		);

		$widgets_manager->register(
			new \Amna_Core_Dynamic_Post_Carousel_Widget()
		);

		$widgets_manager->register(
			new \Amna_Core_Advanced_Dynamic_Carousel_Widget()
		);

		$widgets_manager->register(
			new \Amna_Core_Advanced_CF7_Widget()
		);

		$widgets_manager->register(
			new \Amna_Core_Dynamic_Heading_Widget()
		);

		$widgets_manager->register(
			new \Amna_Core_Timeline_Widget()
		);
    }
}