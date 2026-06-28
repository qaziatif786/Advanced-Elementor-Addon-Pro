<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Custom_CSS {

    public function __construct() {

        /*
        |--------------------------------------------------------------------------
        | HIDE ELEMENTOR'S BUILT-IN CUSTOM CSS SECTION
        |--------------------------------------------------------------------------
        | Free Elementor: adds "section_custom_css_pro" (upsell promo box).
        | Elementor Pro:  replaces it with "section_custom_css" (real code editor).
        | We hide both via editor CSS and replace them with our own box.
        */

        add_action(
            'elementor/editor/wp_head',
            [$this, 'hide_default_custom_css']
        );

        /*
        |--------------------------------------------------------------------------
        | ADD OUR CUSTOM CSS SECTION — ALL ELEMENTOR ELEMENTS
        |--------------------------------------------------------------------------
        | Widget_Common_Base::register_controls() always ends by calling
        | add_custom_css_controls(), which registers "section_custom_css_pro".
        | Elementor Pro replaces that with "section_custom_css".
        |
        | We hook after "section_custom_css_pro" (free) OR after "_section_responsive"
        | (the last manually-registered section) to insert ours right at the bottom
        | of the Advanced tab for EVERY widget. We also handle containers separately.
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

    /*
    |--------------------------------------------------------------------------
    | HIDE DEFAULT CUSTOM CSS
    |--------------------------------------------------------------------------
    | Hides both the free Elementor upsell box and the Elementor Pro real CSS
    | editor from the panel so only our custom box is visible.
    |
    | Free:  section_custom_css_pro  / control custom_css_pro
    | Pro:   section_custom_css      / control custom_css
    */

    public function hide_default_custom_css() {
        ?>
        <style id="amna-hide-default-custom-css">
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

    /*
    |--------------------------------------------------------------------------
    | ADD CUSTOM CSS SECTION
    |--------------------------------------------------------------------------
    | "_section_responsive" is the last manually-registered section on
    | Widget_Common_Base for ALL widgets (widgets, containers, sections).
    | After it closes, add_custom_css_controls() runs and adds section_custom_css_pro
    | (or Pro replaces it). We hook after "_section_responsive" — which fires
    | BEFORE those — so our section appears right at the bottom of Advanced tab.
    |
    | For containers: the last section before custom CSS is "_section_responsive"
    | too, since Container also uses Widget_Common_Base logic.
    */

    public function add_custom_css_section($element, $section_id, $args) {

        if ('_section_responsive' !== $section_id) {
            return;
        }

        $element->start_controls_section(
            'amna_custom_css_section',
            [
                'label' => __('Custom CSS', 'amna-core'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'amna_custom_css',
            [
                'type'        => \Elementor\Controls_Manager::CODE,
                'label'       => __('CSS', 'amna-core'),
                'language'    => 'css',
                'render_type' => 'ui',
                'rows'        => 20,
            ]
        );

        $element->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | PARSE CUSTOM CSS
    |--------------------------------------------------------------------------
    | Reads CSS entered by the user and injects it into the element's generated
    | stylesheet. "selector" is replaced with the element's unique CSS selector
    | so styles are scoped to that specific widget instance only.
    */

    public function parse_custom_css($post_css, $element) {

        $settings = $element->get_settings();

        if (empty($settings['amna_custom_css'])) {
            return;
        }

        $css      = $settings['amna_custom_css'];
        $selector = $post_css->get_element_unique_selector($element);

        $css = str_replace('selector', $selector, $css);

        $post_css->get_stylesheet()->add_raw_css($css);
    }
}
