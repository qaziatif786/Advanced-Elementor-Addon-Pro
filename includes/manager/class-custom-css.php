<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Custom_CSS
 * Replaces Elementor's native/Pro Custom CSS area with a custom responsive CSS editor.
 * PHP 8.2+ compatible.
 */
class Custom_CSS {

    /**
     * Custom_CSS constructor.
     */
    public function __construct() {
        /*
        |--------------------------------------------------------------------------
        | HIDE ELEMENTOR'S BUILT-IN CUSTOM CSS SECTION
        |--------------------------------------------------------------------------
        */
        add_action(
            'elementor/editor/wp_head',
            [$this, 'hide_default_custom_css']
        );

        /*
        |--------------------------------------------------------------------------
        | ADD OUR CUSTOM CSS SECTION — ALL ELEMENTOR ELEMENTS
        |--------------------------------------------------------------------------
        */
        add_action(
            'elementor/element/after_section_end',
            [$this, 'add_custom_css_section'],
            10,
            3
        );

        /*
        |--------------------------------------------------------------------------
        | PARSE & APPLY CUSTOM CSS ON THE FRONTEND
        |--------------------------------------------------------------------------
        */
        add_action(
            'elementor/element/parse_css',
            [$this, 'parse_custom_css'],
            10,
            2
        );
    }

    /**
     * Hide the default Elementor and Elementor Pro custom CSS panels via CSS.
     *
     * @return void
     */
    public function hide_default_custom_css(): void {
        ?>
        <style id="aeo-hide-default-custom-css">
            /* Hide free Elementor upsell / Elementor Pro native Custom CSS section */
            .elementor-control-section_custom_css_pro,
            .elementor-control-custom_css_pro,
            .elementor-control-section_custom_css,
            .elementor-control-custom_css {
                display: none !important;
            }
        </style>
        <?php
    }

    /**
     * Add our custom CSS panel section at the bottom of the Advanced tab.
     *
     * @param \Elementor\Element_Base $element
     * @param string $section_id
     * @param array $args
     * @return void
     */
    public function add_custom_css_section($element, $section_id, $args): void {
        if ('_section_responsive' !== $section_id) {
            return;
        }

        $element->start_controls_section(
            'aeo_custom_css_section',
            [
                'label' => __('Custom CSS', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'aeo_custom_css',
            [
                'type'        => \Elementor\Controls_Manager::CODE,
                'label'       => __('CSS', 'advanced-elementor-addon'),
                'language'    => 'css',
                'render_type' => 'ui',
                'rows'        => 20,
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Parse the custom CSS and inject it into the generated Elementor stylesheet.
     *
     * @param \Elementor\Core\Files\CSS\Base $post_css
     * @param \Elementor\Element_Base $element
     * @return void
     */
    public function parse_custom_css($post_css, $element): void {
        $settings = $element->get_settings();

        if (empty($settings['aeo_custom_css'])) {
            return;
        }

        $css      = $settings['aeo_custom_css'];
        $selector = $post_css->get_element_unique_selector($element);

        $css = str_replace('selector', $selector, $css);

        $post_css->get_stylesheet()->add_raw_css($css);
    }
}
