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
        require_once AEO_CORE_PATH . 'includes/helpers/class-loop-post-helper.php';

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
        require_once AEO_CORE_PATH . 'includes/widgets/class-template-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-featured-image/class-blog-featured-image-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-post-title/class-blog-post-title-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-post-author/class-blog-post-author-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-author-box/class-blog-author-box-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-post-category/class-blog-post-category-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-publish-date/class-blog-publish-date-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-updated-date/class-blog-updated-date-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-post-content/class-blog-post-content-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-post-excerpt/class-blog-post-excerpt-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-reading-time/class-blog-reading-time-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-table-of-contents/class-blog-table-of-contents-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-read-more/class-blog-read-more-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-social-share/class-blog-social-share-widget.php';
        require_once AEO_CORE_PATH . 'includes/widgets/blog-loop-grid/class-blog-loop-grid-widget.php';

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

        $widgets_manager->register(
            new Template_Widget()
        );

        $widgets_manager->register(
            new Blog_Featured_Image_Widget()
        );

        $widgets_manager->register(
            new Blog_Post_Title_Widget()
        );

        $widgets_manager->register(
            new Blog_Post_Author_Widget()
        );

        $widgets_manager->register(
            new Blog_Author_Box_Widget()
        );

        $widgets_manager->register(
            new Blog_Post_Category_Widget()
        );

        $widgets_manager->register(
            new Blog_Publish_Date_Widget()
        );

        $widgets_manager->register(
            new Blog_Updated_Date_Widget()
        );

        $widgets_manager->register(
            new Blog_Post_Content_Widget()
        );

        $widgets_manager->register(
            new Blog_Post_Excerpt_Widget()
        );

        $widgets_manager->register(
            new Blog_Reading_Time_Widget()
        );

        $widgets_manager->register(
            new Blog_Table_Of_Contents_Widget()
        );

        $widgets_manager->register(
            new Blog_Read_More_Widget()
        );

        $widgets_manager->register(
            new Blog_Social_Share_Widget()
        );

        $widgets_manager->register(
            new Blog_Loop_Grid_Widget()
        );
    }
}