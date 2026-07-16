<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;
use Elementor\Modules\NestedElements\Controls\Control_Nested_Repeater;

class Slider_Builder_Widget extends Widget_Nested_Base {

    public function get_name() {
        return 'aeo_slider_builder';
    }

    public function get_title() {
        return 'Slider Builder (Drag & Drop)';
    }

    public function get_description() {
        return 'Create custom sliders by dragging and dropping any Elementor widgets directly inside each slide. Perfect for testimonials or custom layouts.';
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-dynamic-posts', 'swiper'];
    }

    public function get_script_depends() {
        return ['aeo-core-widget', 'swiper'];
    }

    protected function get_default_children_elements(): array {
        return [
            [
                'id' => $this->generate_elementor_id(),
                'elType' => 'container',
                'settings' => [
                    '_title' => esc_html__( 'Slide #1', 'aeo-core' ),
                    'content_width' => 'full',
                    'min_height' => [
                        'size' => 600,
                        'unit' => 'px',
                    ],
                    'flex_direction' => 'column',
                    'flex_justify_content' => 'center',
                    'flex_align_items' => 'flex-start',
                    'align_content' => 'center',
                    'background_background' => 'classic',
                    'background_image' => [
                        'url' => AEO_CORE_URL . 'assets/images/neotokyo.png',
                        'id' => '',
                    ],
                    'background_position' => 'center center',
                    'background_repeat' => 'no-repeat',
                    'background_size' => 'cover',
                    'background_overlay_background' => 'classic',
                    'background_overlay_color' => '#000000BD',
                    'border_radius' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '0',
                        'unit' => 'px',
                        'isLinked' => true,
                    ],
                    'padding' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '100',
                        'unit' => 'px',
                        'isLinked' => false,
                    ],
                ],
                'elements' => [
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'NEO-TOKYO<br>HORIZON',
                            'header_size' => 'h2',
                            'title_color' => '#ffffff',
                            'align' => 'left',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_weight' => '800',
                            'typography_font_size' => [
                                'size' => 48,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '15',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => 'Step into a world where high tech meets low life. Experience the neon rain reflections, autonomous drones, and digital dreams of a city that never sleeps.',
                            'align' => 'left',
                            'text_color' => '#e1e1e1',
                            '_element_width' => 'initial',
                            '_element_custom_width' => [
                                'size' => 600,
                                'unit' => 'px',
                            ],
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_size' => [
                                'size' => 16,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '25',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Enter Dome',
                            'align' => 'left',
                            'button_text_color' => '#ffffff',
                            'background_color' => '#d4008e',
                            'border_radius' => [
                                'top' => '8',
                                'right' => '8',
                                'bottom' => '8',
                                'left' => '8',
                                'unit' => 'px',
                                'isLinked' => true,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'id' => $this->generate_elementor_id(),
                'elType' => 'container',
                'settings' => [
                    '_title' => esc_html__( 'Slide #2', 'aeo-core' ),
                    'content_width' => 'full',
                    'min_height' => [
                        'size' => 600,
                        'unit' => 'px',
                    ],
                    'flex_direction' => 'column',
                    'flex_justify_content' => 'center',
                    'flex_align_items' => 'flex-start',
                    'align_content' => 'center',
                    'background_background' => 'classic',
                    'background_image' => [
                        'url' => AEO_CORE_URL . 'assets/images/cosmic.png',
                        'id' => '',
                    ],
                    'background_position' => 'center center',
                    'background_repeat' => 'no-repeat',
                    'background_size' => 'cover',
                    'background_overlay_background' => 'classic',
                    'background_overlay_color' => '#000000BD',
                    'border_radius' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '0',
                        'unit' => 'px',
                        'isLinked' => true,
                    ],
                    'padding' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '100',
                        'unit' => 'px',
                        'isLinked' => false,
                    ],
                ],
                'elements' => [
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'COSMIC<br>CRADLE',
                            'header_size' => 'h2',
                            'title_color' => '#ffffff',
                            'align' => 'left',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_weight' => '800',
                            'typography_font_size' => [
                                'size' => 48,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '15',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => 'Journey to the outer edges of the galaxy where giant stars are born in clouds of dust and colored gas. Witness creation on a celestial scale.',
                            'align' => 'left',
                            'text_color' => '#e1e1e1',
                            '_element_width' => 'initial',
                            '_element_custom_width' => [
                                'size' => 600,
                                'unit' => 'px',
                            ],
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_size' => [
                                'size' => 16,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '25',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Voyage',
                            'align' => 'left',
                            'button_text_color' => '#ffffff',
                            'background_color' => '#d4008e',
                            'border_radius' => [
                                'top' => '8',
                                'right' => '8',
                                'bottom' => '8',
                                'left' => '8',
                                'unit' => 'px',
                                'isLinked' => true,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'id' => $this->generate_elementor_id(),
                'elType' => 'container',
                'settings' => [
                    '_title' => esc_html__( 'Slide #3', 'aeo-core' ),
                    'content_width' => 'full',
                    'min_height' => [
                        'size' => 600,
                        'unit' => 'px',
                    ],
                    'flex_direction' => 'column',
                    'flex_justify_content' => 'center',
                    'flex_align_items' => 'flex-start',
                    'align_content' => 'center',
                    'background_background' => 'classic',
                    'background_image' => [
                        'url' => AEO_CORE_URL . 'assets/images/solaris.png',
                        'id' => '',
                    ],
                    'background_position' => 'center center',
                    'background_repeat' => 'no-repeat',
                    'background_size' => 'cover',
                    'background_overlay_background' => 'classic',
                    'background_overlay_color' => '#000000BD',
                    'border_radius' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '0',
                        'unit' => 'px',
                        'isLinked' => true,
                    ],
                    'padding' => [
                        'top' => '0',
                        'right' => '0',
                        'bottom' => '0',
                        'left' => '100',
                        'unit' => 'px',
                        'isLinked' => false,
                    ],
                ],
                'elements' => [
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'SOLARIS<br>SANCTUARY',
                            'header_size' => 'h2',
                            'title_color' => '#ffffff',
                            'align' => 'left',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_weight' => '800',
                            'typography_font_size' => [
                                'size' => 48,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '15',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => 'A self-sustaining bio-dome oasis engineered on the sun-scorched dunes of Solaris-IV. Witness the triumph of synthetic botany.',
                            'align' => 'left',
                            'text_color' => '#e1e1e1',
                            '_element_width' => 'initial',
                            '_element_custom_width' => [
                                'size' => 600,
                                'unit' => 'px',
                            ],
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Outfit',
                            'typography_font_size' => [
                                'size' => 16,
                                'unit' => 'px',
                            ],
                            'margin' => [
                                'bottom' => '25',
                                'unit' => 'px',
                            ],
                        ],
                    ],
                    [
                        'id' => $this->generate_elementor_id(),
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Enter Dome',
                            'align' => 'left',
                            'button_text_color' => '#ffffff',
                            'background_color' => '#d4008e',
                            'border_radius' => [
                                'top' => '8',
                                'right' => '8',
                                'bottom' => '8',
                                'left' => '8',
                                'unit' => 'px',
                                'isLinked' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function get_default_children_placeholder_selector(): string {
        return '.aeo-advanced-swiper-wrapper';
    }

    protected function get_default_repeater_title_setting_key(): string {
        return 'slide_name';
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - SLIDES (NESTED REPEATER)
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_slides',
            [
                'label' => 'Slides',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'slide_name',
            [
                'label' => 'Slide Label',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Slide Item',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => 'Carousel Slides',
                'type' => Control_Nested_Repeater::CONTROL_TYPE,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'slide_name' => 'Slide 1',
                    ],
                    [
                        'slide_name' => 'Slide 2',
                    ],
                    [
                        'slide_name' => 'Slide 3',
                    ],
                    [
                        'slide_name' => 'Slide 4',
                    ],
                ],
                'title_field' => '{{{ slide_name }}}',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CAROUSEL LAYOUT & OPTIONS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_layout',
            [
                'label' => 'Layout Settings',
            ]
        );

        $this->add_control(
            'carousel_type',
            [
                'label' => 'Carousel Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'standard',
                'render_type' => 'template',
                'options' => [
                    'standard' => 'Standard Carousel',
                    'center' => 'Center Mode',
                    'coverflow' => 'Coverflow',
                    'fade' => 'Fade',
                    'marquee' => 'Continuous Marquee',
                ],
            ]
        );


        $this->add_responsive_control(
            'slides_per_view',
            [
                'label' => 'Slides Per View',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '1',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'render_type' => 'template',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                    'auto' => 'Auto',
                ],
                'condition' => [
                    'carousel_type!' => 'fade',
                ],
            ]
        );

        $this->add_responsive_control(
            'slides_to_scroll',
            [
                'label' => 'Slides to Scroll',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '1',
                'tablet_default' => '1',
                'mobile_default' => '1',
                'render_type' => 'template',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'condition' => [
                    'carousel_type!' => ['fade', 'marquee'],
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_gap',
            [
                'label' => 'Slide Gap (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'fade',
                ],
            ]
        );

        $this->add_control(
            'equal_height',
            [
                'label' => 'Equal Height',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'adaptive_height',
            [
                'label' => 'Adaptive Height',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => 'Infinite Loop',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'rewind',
            [
                'label' => 'Rewind',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
                'condition' => [
                    'loop' => 'no',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | AUTOPLAY SETTINGS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_autoplay',
            [
                'label' => 'Autoplay',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => 'Enable Autoplay',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => 'Autoplay Delay (ms)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 500,
                'step' => 100,
                'render_type' => 'template',
                'condition' => [
                    'autoplay' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => 'Pause On Hover',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'autoplay' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'pause_on_interaction',
            [
                'label' => 'Pause On Interaction',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'autoplay' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'reverse_direction',
            [
                'label' => 'Reverse Direction',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'stop_on_last',
            [
                'label' => 'Stop On Last Slide',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
                'condition' => [
                    'autoplay' => 'yes',
                    'loop' => 'no',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | TRANSITIONS & ANIMATIONS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_animations',
            [
                'label' => 'Transitions & Animation',
            ]
        );

        $this->add_control(
            'transition_effect',
            [
                'label' => 'Transition Effect',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'slide',
                'render_type' => 'template',
                'options' => [
                    'slide' => 'Slide',
                    'fade' => 'Fade',
                    'cube' => 'Cube',
                    'flip' => 'Flip',
                    'coverflow' => 'Coverflow',
                    'creative' => 'Creative',
                    'cards' => 'Cards',
                ],
                'condition' => [
                    'carousel_type!' => ['marquee', 'fade'],
                ],
            ]
        );

        $this->add_control(
            'transition_speed',
            [
                'label' => 'Transition Speed (ms)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
                'min' => 100,
                'step' => 50,
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'easing',
            [
                'label' => 'Easing',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ease',
                'render_type' => 'template',
                'options' => [
                    'linear' => 'Linear',
                    'ease' => 'Ease',
                    'ease-in' => 'Ease In',
                    'ease-out' => 'Ease Out',
                    'ease-in-out' => 'Ease In Out',
                    'custom' => 'Custom Cubic Bezier',
                ],
            ]
        );

        $this->add_control(
            'custom_bezier',
            [
                'label' => 'Cubic Bezier Values',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '0.25, 0.1, 0.25, 1.0',
                'placeholder' => '0.25, 0.1, 0.25, 1.0',
                'render_type' => 'template',
                'condition' => [
                    'easing' => 'custom',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | DRAG & GESTURE CONTROLS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_drag',
            [
                'label' => 'Drag & Gesture Controls',
            ]
        );

        $this->add_control(
            'mouse_drag',
            [
                'label' => 'Mouse Drag',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'touch_drag',
            [
                'label' => 'Touch Drag',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'drag_threshold',
            [
                'label' => 'Threshold (px)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5,
                'min' => 0,
                'render_type' => 'template',
            ]
        );

        $this->add_control(
            'free_mode',
            [
                'label' => 'Free Mode',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'momentum',
            [
                'label' => 'Momentum',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'free_mode' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'centered_slides',
            [
                'label' => 'Centered Slides',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'initial_slide',
            [
                'label' => 'Initial Slide Index',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | NAVIGATION & PAGINATION CONTROLS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_navigation_controls',
            [
                'label' => 'Navigation & Pagination',
            ]
        );

        /* Arrows Group */
        $this->add_control(
            'show_arrows',
            [
                'label' => 'Show Arrows',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'prev_arrow_icon',
            [
                'label' => 'Previous Arrow Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ],
                'render_type' => 'template',
                'condition' => [
                    'show_arrows' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'next_arrow_icon',
            [
                'label' => 'Next Arrow Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-right',
                    'library' => 'fa-solid',
                ],
                'render_type' => 'template',
                'condition' => [
                    'show_arrows' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'arrow_position_preset',
            [
                'label' => 'Arrow Position Preset',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'middle-left',
                'render_type' => 'template',
                'options' => [
                    'top-left' => 'Top Left',
                    'top-center' => 'Top Center',
                    'top-right' => 'Top Right',
                    'middle-left' => 'Middle Sides',
                    'bottom-left' => 'Bottom Left',
                    'bottom-center' => 'Bottom Center',
                    'bottom-right' => 'Bottom Right',
                    'custom' => 'Custom Positioning',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_pos_top',
            [
                'label' => 'Arrow Top/Bottom Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vh'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'arrow_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_pos_left',
            [
                'label' => 'Previous Arrow Left Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'arrow_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_pos_right',
            [
                'label' => 'Next Arrow Right Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'arrow_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-next' => 'right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_alignment',
            [
                'label' => 'Arrow Flex Alignment',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'center',
                'render_type' => 'template',
                'options' => [
                    'start' => 'Start',
                    'center' => 'Center',
                    'end' => 'End',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'arrow_z_index',
            [
                'label' => 'Arrows Z-Index',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 10,
                'render_type' => 'template',
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'z-index: {{VALUE}};',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        /* Pagination Group */
        $this->add_control(
            'pagination_type',
            [
                'label' => 'Pagination Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'bullets',
                'render_type' => 'template',
                'options' => [
                    'none' => 'None',
                    'bullets' => 'Bullets',
                    'fraction' => 'Fraction',
                    'progressbar' => 'Progress Bar',
                    'dynamic' => 'Dynamic Bullets',
                ],
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'pagination_position_preset',
            [
                'label' => 'Pagination Position Preset',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'bottom-center',
                'render_type' => 'template',
                'options' => [
                    'top-left' => 'Top Left',
                    'top-center' => 'Top Center',
                    'top-right' => 'Top Right',
                    'bottom-left' => 'Bottom Left',
                    'bottom-center' => 'Bottom Center',
                    'bottom-right' => 'Bottom Right',
                    'custom' => 'Custom Positioning',
                ],
                'condition' => [
                    'pagination_type!' => 'none',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_pos_top',
            [
                'label' => 'Pagination Top/Bottom Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'render_type' => 'template',
                'condition' => [
                    'pagination_type!' => 'none',
                    'pagination_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination' => 'top: {{SIZE}}{{UNIT}}; bottom: auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_pos_left',
            [
                'label' => 'Pagination Left/Right Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'render_type' => 'template',
                'condition' => [
                    'pagination_type!' => 'none',
                    'pagination_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination' => 'left: {{SIZE}}{{UNIT}}; right: auto;',
                ],
            ]
        );

        /* Slide Number Navigation Group */
        $this->add_control(
            'show_slide_numbers',
            [
                'label' => 'Show Slide Numbers (Custom UI)',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'render_type' => 'template',
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'number_format',
            [
                'label' => 'Number Format',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'fraction',
                'render_type' => 'template',
                'options' => [
                    'fraction' => '1 / 10',
                    'padded' => '01 / 10',
                    'dash' => '1 - 10',
                    'current' => 'Current Slide Only',
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_control(
            'number_position_preset',
            [
                'label' => 'Number Position Preset',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'top-right',
                'render_type' => 'template',
                'options' => [
                    'top-left' => 'Top Left',
                    'top-center' => 'Top Center',
                    'top-right' => 'Top Right',
                    'bottom-left' => 'Bottom Left',
                    'bottom-center' => 'Bottom Center',
                    'bottom-right' => 'Bottom Right',
                    'custom' => 'Custom Positioning',
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_responsive_control(
            'number_pos_top',
            [
                'label' => 'Number Top Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'render_type' => 'template',
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'number_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'top: {{SIZE}}{{UNIT}}; bottom: auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'number_pos_left',
            [
                'label' => 'Number Left Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'render_type' => 'template',
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'number_position_preset' => 'custom',
                    'carousel_type!' => 'marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'left: {{SIZE}}{{UNIT}}; right: auto;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - ARROWS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_arrows',
            [
                'label' => 'Arrow/Navigation Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_size',
            [
                'label' => 'Arrow Size (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 18,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev i, {{WRAPPER}} .aeo-carousel-next i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-carousel-prev svg, {{WRAPPER}} .aeo-carousel-next svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_box_width',
            [
                'label' => 'Box Width / Height (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 150,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 45,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important; min-width: {{SIZE}}{{UNIT}} !important; min-height: {{SIZE}}{{UNIT}} !important; line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_padding',
            [
                'label' => 'Arrow Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_arrow_style');

        $this->start_controls_tab(
            'tab_arrow_normal',
            [
                'label' => 'Normal',
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label' => 'Arrow Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'arrow_border',
                'selector' => '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next',
            ]
        );

        $this->add_control(
            'arrow_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrow_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next',
            ]
        );

        $this->add_control(
            'arrow_opacity',
            [
                'label' => 'Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev, {{WRAPPER}} .aeo-carousel-next' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_arrow_hover',
            [
                'label' => 'Hover',
            ]
        );

        $this->add_control(
            'arrow_hover_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev:hover, {{WRAPPER}} .aeo-carousel-next:hover' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_hover_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev:hover, {{WRAPPER}} .aeo-carousel-next:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'arrow_hover_border',
                'selector' => '{{WRAPPER}} .aeo-carousel-prev:hover, {{WRAPPER}} .aeo-carousel-next:hover',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrow_hover_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-carousel-prev:hover, {{WRAPPER}} .aeo-carousel-next:hover',
            ]
        );

        $this->add_control(
            'arrow_hover_scale',
            [
                'label' => 'Transform Scale on Hover',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.5,
                        'max' => 2.0,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-prev:hover, {{WRAPPER}} .aeo-carousel-next:hover' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - PAGINATION BULLETS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_pagination',
            [
                'label' => 'Pagination Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'pagination_type!' => 'none',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_offset_y',
            [
                'label' => 'Vertical Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => -200,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination' => '--aeo-pag-y: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_offset_x',
            [
                'label' => 'Horizontal Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => -200,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination' => '--aeo-pag-x: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bullet_gap',
            [
                'label' => 'Gap Between Bullets (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'margin-left: {{SIZE}}px; margin-right: {{SIZE}}px;',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_bullets_style');

        $this->start_controls_tab(
            'tab_bullet_normal',
            [
                'label' => 'Normal',
            ]
        );

        $this->add_responsive_control(
            'bullet_width',
            [
                'label' => 'Bullet Width (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 2,
                        'max' => 40,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'width: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_height',
            [
                'label' => 'Bullet Height (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 2,
                        'max' => 40,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'height: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'bullet_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bullet_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'border-radius: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'bullet_border',
                'selector' => '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet',
            ]
        );

        $this->add_control(
            'bullet_opacity',
            [
                'label' => 'Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_bullet_active',
            [
                'label' => 'Active',
            ]
        );

        $this->add_responsive_control(
            'bullet_active_width',
            [
                'label' => 'Bullet Active Width (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 2,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active' => 'width: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_active_height',
            [
                'label' => 'Bullet Active Height (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 2,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active' => 'height: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'bullet_active_color',
            [
                'label' => 'Active Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}; opacity: 1;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'bullet_active_border',
                'selector' => '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'bullet_active_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active',
            ]
        );

        $this->add_control(
            'bullet_active_scale',
            [
                'label' => 'Active Transform Scale',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.5,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-pagination .swiper-pagination-bullet-active' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - SLIDE NUMBERS NAVIGATION
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_slide_numbers',
            [
                'label' => 'Slide Numbers Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'carousel_type!' => 'marquee',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'numbers_typography',
                'selector' => '{{WRAPPER}} .aeo-carousel-numbers',
            ]
        );

        $this->add_control(
            'numbers_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'numbers_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'numbers_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'numbers_border',
                'selector' => '{{WRAPPER}} .aeo-carousel-numbers',
            ]
        );

        $this->add_control(
            'numbers_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'numbers_box_width',
            [
                'label' => 'Fixed Width (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'width: {{SIZE}}px; text-align: center; justify-content: center;',
                ],
            ]
        );

        $this->add_responsive_control(
            'numbers_box_height',
            [
                'label' => 'Fixed Height (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'height: {{SIZE}}px; line-height: {{SIZE}}px; display: inline-flex; align-items: center;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'numbers_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-carousel-numbers',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - SLIDE CONTAINER
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_slide_container',
            [
                'label' => 'Slide Container Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slide_max_width',
            [
                'label' => 'Max Width (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element' => 'max-width: {{SIZE}}{{UNIT}}; margin-left: auto; margin-right: auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_margin',
            [
                'label' => 'Margin',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'slide_background',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'slide_border',
                'selector' => '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element',
            ]
        );

        $this->add_control(
            'slide_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'slide_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element',
            ]
        );

        /* Active vs Inactive slide styles */
        $this->add_control(
            'heading_active_effects',
            [
                'label' => 'Active Slide Visual Effects',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'active_scale',
            [
                'label' => 'Active Scale',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.5,
                        'max' => 1.5,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide-active .aeo-advanced-swiper-slide' => 'transform: scale({{SIZE}}); transition: transform 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'active_opacity',
            [
                'label' => 'Active Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide-active .aeo-advanced-swiper-slide' => 'opacity: {{SIZE}}; transition: opacity 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'active_blur',
            [
                'label' => 'Active Blur (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide-active .aeo-advanced-swiper-slide' => 'filter: blur({{SIZE}}px); transition: filter 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'heading_inactive_effects',
            [
                'label' => 'Inactive Slide Visual Effects',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'inactive_scale',
            [
                'label' => 'Inactive Scale',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.5,
                        'max' => 1.5,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .aeo-advanced-swiper-slide' => 'transform: scale({{SIZE}}); transition: transform 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'inactive_opacity',
            [
                'label' => 'Inactive Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .aeo-advanced-swiper-slide' => 'opacity: {{SIZE}}; transition: opacity 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'inactive_blur',
            [
                'label' => 'Inactive Blur (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .aeo-advanced-swiper-slide' => 'filter: blur({{SIZE}}px); transition: filter 0.5s ease;',
                ],
            ]
        );

        $this->add_control(
            'inactive_grayscale',
            [
                'label' => 'Inactive Grayscale (%)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .aeo-advanced-swiper-slide' => 'filter: grayscale({{SIZE}}%); transition: filter 0.5s ease;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - CAROUSEL CONTAINER
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_carousel_container',
            [
                'label' => 'Carousel Container Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'carousel_width',
            [
                'label' => 'Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1600,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-carousel-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'carousel_max_width',
            [
                'label' => 'Max Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1600,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-carousel-wrapper' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'carousel_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper-slide > .elementor-element, {{WRAPPER}} .aeo-advanced-swiper-wrapper > .elementor-element' => 'min-height: {{SIZE}}{{UNIT}}; display: flex; flex-direction: column;',
                ],
            ]
        );


        $this->add_control(
            'carousel_overflow',
            [
                'label' => 'Container Overflow',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'hidden',
                'options' => [
                    'hidden' => 'Hidden',
                    'visible' => 'Visible',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper' => 'overflow: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'enable_fade_edges',
            [
                'label' => 'Fade Edges (Shadow Effect)',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'prefix_class' => 'aeo-fade-edges-',
                'render_type' => 'template',
                'selectors' => [
                    '{{WRAPPER}}.aeo-fade-edges-yes .aeo-advanced-swiper' => '-webkit-mask-image: linear-gradient(90deg, rgba(0,0,0,0), rgba(0,0,0,1) var(--aeo-fade-width, 10%), rgba(0,0,0,1) calc(100% - var(--aeo-fade-width, 10%)), rgba(0,0,0,0)); mask-image: linear-gradient(90deg, rgba(0,0,0,0), rgba(0,0,0,1) var(--aeo-fade-width, 10%), rgba(0,0,0,1) calc(100% - var(--aeo-fade-width, 10%)), rgba(0,0,0,0));',
                ],
            ]
        );

        $this->add_responsive_control(
            'fade_width',
            [
                'label' => 'Fade Width (%)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 10,
                ],
                'render_type' => 'template',
                'condition' => [
                    'enable_fade_edges' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-swiper' => '--aeo-fade-width: {{SIZE}}%;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'carousel_background',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-advanced-carousel-wrapper',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'carousel_border',
                'selector' => '{{WRAPPER}} .aeo-advanced-carousel-wrapper',
            ]
        );

        $this->add_control(
            'carousel_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-carousel-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'carousel_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-carousel-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'carousel_margin',
            [
                'label' => 'Margin',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-advanced-carousel-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'carousel_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-advanced-carousel-wrapper',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['slides'])) {
            return;
        }

        // Prepare Swiper Attributes
        $swiper_attrs = [];
        $swiper_attrs['data-type'] = esc_attr($settings['carousel_type']);
        $swiper_attrs['data-direction'] = esc_attr(!empty($settings['direction']) ? $settings['direction'] : 'horizontal');
        $swiper_attrs['data-speed'] = esc_attr($settings['transition_speed']);
        $swiper_attrs['data-easing'] = esc_attr($settings['easing']);
        $swiper_attrs['data-loop'] = esc_attr($settings['loop']);
        $swiper_attrs['data-rewind'] = esc_attr($settings['rewind']);
        
        // Responsive Columns
        $swiper_attrs['data-spv'] = esc_attr(!empty($settings['slides_per_view']) ? $settings['slides_per_view'] : '1');
        $swiper_attrs['data-spv-tablet'] = esc_attr(!empty($settings['slides_per_view_tablet']) ? $settings['slides_per_view_tablet'] : (!empty($settings['slides_per_view']) ? $settings['slides_per_view'] : '2'));
        $swiper_attrs['data-spv-mobile'] = esc_attr(!empty($settings['slides_per_view_mobile']) ? $settings['slides_per_view_mobile'] : (!empty($settings['slides_per_view']) ? $settings['slides_per_view'] : '1'));
        
        // Responsive Slides to Scroll
        $swiper_attrs['data-slides-to-scroll'] = esc_attr(!empty($settings['slides_to_scroll']) ? $settings['slides_to_scroll'] : '1');
        $swiper_attrs['data-slides-to-scroll-tablet'] = esc_attr(!empty($settings['slides_to_scroll_tablet']) ? $settings['slides_to_scroll_tablet'] : (!empty($settings['slides_to_scroll']) ? $settings['slides_to_scroll'] : '1'));
        $swiper_attrs['data-slides-to-scroll-mobile'] = esc_attr(!empty($settings['slides_to_scroll_mobile']) ? $settings['slides_to_scroll_mobile'] : (!empty($settings['slides_to_scroll']) ? $settings['slides_to_scroll'] : '1'));
        
        // Slide Gap
        $gap_desktop = isset( $settings['slide_gap']['size'] ) && $settings['slide_gap']['size'] !== '' ? $settings['slide_gap']['size'] : 20;
        $gap_tablet  = isset( $settings['slide_gap_tablet']['size'] ) && $settings['slide_gap_tablet']['size'] !== '' ? $settings['slide_gap_tablet']['size'] : $gap_desktop;
        $gap_mobile  = isset( $settings['slide_gap_mobile']['size'] ) && $settings['slide_gap_mobile']['size'] !== '' ? $settings['slide_gap_mobile']['size'] : $gap_desktop;
        $swiper_attrs['data-gap']        = esc_attr( $gap_desktop );
        $swiper_attrs['data-gap-tablet'] = esc_attr( $gap_tablet );
        $swiper_attrs['data-gap-mobile'] = esc_attr( $gap_mobile );

        // Height Settings
        $id = $this->get_id();
        $carousel_height = !empty($settings['carousel_height']['size']) ? $settings['carousel_height']['size'] . $settings['carousel_height']['unit'] : '';
        $swiper_attrs['data-equal-height'] = esc_attr($settings['equal_height']);
        $swiper_attrs['data-adaptive-height'] = esc_attr($settings['adaptive_height']);

        // Autoplay
        $swiper_attrs['data-autoplay'] = esc_attr($settings['autoplay']);
        $swiper_attrs['data-autoplay-delay'] = esc_attr($settings['autoplay_delay']);
        $swiper_attrs['data-pause-hover'] = esc_attr($settings['pause_on_hover']);
        $swiper_attrs['data-pause-interaction'] = esc_attr($settings['pause_on_interaction']);
        $swiper_attrs['data-reverse'] = esc_attr($settings['reverse_direction']);
        $swiper_attrs['data-stop-last'] = esc_attr($settings['stop_on_last']);

        // Transitions
        $swiper_attrs['data-effect'] = esc_attr($settings['transition_effect']);
        if ($settings['easing'] === 'custom' && !empty($settings['custom_bezier'])) {
            $swiper_attrs['data-bezier'] = esc_attr($settings['custom_bezier']);
        }

        // Drag Controls
        $swiper_attrs['data-mouse-drag'] = esc_attr($settings['mouse_drag']);
        $swiper_attrs['data-touch-drag'] = esc_attr($settings['touch_drag']);
        $swiper_attrs['data-drag-threshold'] = esc_attr($settings['drag_threshold']);
        $swiper_attrs['data-free-mode'] = esc_attr($settings['free_mode']);
        $swiper_attrs['data-momentum'] = esc_attr($settings['momentum']);
        $swiper_attrs['data-centered'] = esc_attr($settings['centered_slides']);
        $swiper_attrs['data-initial'] = esc_attr($settings['initial_slide']);

        // Navigation/Pagination presence
        $swiper_attrs['data-has-arrows'] = esc_attr($settings['show_arrows']);
        $swiper_attrs['data-has-pagination'] = esc_attr($settings['pagination_type'] !== 'none' ? 'yes' : 'no');
        $swiper_attrs['data-pagination-type'] = esc_attr($settings['pagination_type']);

        // Build container class list
        $wrapper_classes = [
            'aeo-advanced-carousel-wrapper',
            'arrow-align-' . esc_attr($settings['arrow_alignment']),
            'arrow-pos-' . esc_attr($settings['arrow_position_preset']),
            'pag-pos-' . esc_attr($settings['pagination_position_preset']),
            'num-pos-' . esc_attr($settings['number_position_preset']),
        ];

        if ($settings['equal_height'] === 'yes') {
            $wrapper_classes[] = 'aeo-carousel-equal-height';
        }

        // Convert attributes array to string
        $attributes_string = '';
        foreach ($swiper_attrs as $key => $value) {
            $attributes_string .= ' ' . $key . '="' . esc_attr($value) . '"';
        }
        
        ?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>">
            <?php if (!empty($carousel_height)) : ?>
                <style>
                    .elementor-element-<?php echo esc_attr($id); ?> .aeo-advanced-swiper-slide > .elementor-element,
                    .elementor-element-<?php echo esc_attr($id); ?> .aeo-advanced-swiper-wrapper > .elementor-element {
                        min-height: <?php echo esc_html($carousel_height); ?> !important;
                    }
                </style>
            <?php endif; ?>
            
            <div class="swiper aeo-advanced-swiper"<?php echo $attributes_string; ?>>
                
                <div class="swiper-wrapper aeo-advanced-swiper-wrapper">
                    <?php 
                    $children = $this->get_children();
                    $children_by_slide_id = [];
                    $unmapped_children = [];

                    foreach ( $children as $i => $child ) {
                        $child_settings = $child->get_settings();
                        $slide_id = !empty( $child_settings['_slide_id'] ) ? $child_settings['_slide_id'] : '';
                        if ( !empty( $slide_id ) ) {
                            $children_by_slide_id[ $slide_id ] = $child;
                        } else {
                            $unmapped_children[ $i ] = $child;
                        }
                    }

                    // Map unmapped children based on index fallback
                    foreach ( $unmapped_children as $i => $child ) {
                        if ( isset( $settings['slides'][ $i ] ) ) {
                            $slide_id = $settings['slides'][ $i ]['_id'];
                            if ( !isset( $children_by_slide_id[ $slide_id ] ) ) {
                                $children_by_slide_id[ $slide_id ] = $child;
                            }
                        }
                    }

                    // Loop through slides in the order they are defined in settings, printing the mapped children
                    foreach ( $settings['slides'] as $slide ) {
                        $slide_id = $slide['_id'];
                        if ( isset( $children_by_slide_id[ $slide_id ] ) ) {
                            $children_by_slide_id[ $slide_id ]->print_element();
                        }
                    }
                    ?>
                </div>

            </div>

            <!-- Pagination Bullets -->
            <?php if ($settings['pagination_type'] !== 'none') : ?>
                <div class="swiper-pagination aeo-carousel-pagination"></div>
            <?php endif; ?>

            <!-- Custom Slide Numbers Navigation -->
            <?php if ($settings['show_slide_numbers'] === 'yes') : ?>
                <div class="aeo-carousel-numbers" data-format="<?php echo esc_attr($settings['number_format']); ?>">
                    <span class="aeo-carousel-number-current">1</span>
                    <?php if ($settings['number_format'] !== 'current') : ?>
                        <span class="aeo-carousel-number-separator">
                            <?php echo ($settings['number_format'] === 'dash') ? '-' : '/'; ?>
                        </span>
                        <span class="aeo-carousel-number-total"><?php echo str_pad(count($settings['slides']), ($settings['number_format'] === 'padded' ? 2 : 1), '0', STR_PAD_LEFT); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Navigation Arrows -->
            <?php if ($settings['show_arrows'] === 'yes') : ?>
                <button class="swiper-button-prev aeo-carousel-prev elementor-clickable" type="button" aria-label="Previous slide">
                    <?php \Elementor\Icons_Manager::render_icon($settings['prev_arrow_icon'], ['aria-hidden' => 'true']); ?>
                </button>
                <button class="swiper-button-next aeo-carousel-next elementor-clickable" type="button" aria-label="Next slide">
                    <?php \Elementor\Icons_Manager::render_icon($settings['next_arrow_icon'], ['aria-hidden' => 'true']); ?>
                </button>
            <?php endif; ?>

        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <div class="aeo-advanced-carousel-wrapper arrow-align-{{ settings.arrow_alignment }} arrow-pos-{{ settings.arrow_position_preset || 'middle-left' }} pag-pos-{{ settings.pagination_position_preset || 'bottom-center' }} num-pos-{{ settings.number_position_preset || 'top-right' }} {{ settings.equal_height === 'yes' ? 'aeo-carousel-equal-height' : '' }}">
            <# if ( settings.carousel_height && settings.carousel_height.size ) { #>
                <style>
                    .elementor-element-{{ id }} .aeo-advanced-swiper-slide > .elementor-element,
                    .elementor-element-{{ id }} .aeo-advanced-swiper-wrapper > .elementor-element {
                        min-height: {{ settings.carousel_height.size }}{{ settings.carousel_height.unit }} !important;
                    }
                </style>
            <# } #>
            <div class="swiper aeo-advanced-swiper"
                data-spv="{{ settings.slides_per_view || '1' }}"
                data-spv-tablet="{{ settings.slides_per_view_tablet || settings.slides_per_view || '2' }}"
                data-spv-mobile="{{ settings.slides_per_view_mobile || settings.slides_per_view || '1' }}"
                data-slides-to-scroll="{{ settings.slides_to_scroll || '1' }}"
                data-slides-to-scroll-tablet="{{ settings.slides_to_scroll_tablet || settings.slides_to_scroll || '1' }}"
                data-slides-to-scroll-mobile="{{ settings.slides_to_scroll_mobile || settings.slides_to_scroll || '1' }}"
                data-gap="{{ settings.slide_gap && settings.slide_gap.size !== undefined ? settings.slide_gap.size : 20 }}"
                data-gap-tablet="{{ settings.slide_gap_tablet && settings.slide_gap_tablet.size !== undefined ? settings.slide_gap_tablet.size : (settings.slide_gap && settings.slide_gap.size !== undefined ? settings.slide_gap.size : 20) }}"
                data-gap-mobile="{{ settings.slide_gap_mobile && settings.slide_gap_mobile.size !== undefined ? settings.slide_gap_mobile.size : (settings.slide_gap && settings.slide_gap.size !== undefined ? settings.slide_gap.size : 20) }}"
                data-type="{{ settings.carousel_type || 'standard' }}"
                data-direction="{{ settings.direction || 'horizontal' }}"
                data-loop="{{ settings.loop || 'yes' }}"
                data-has-arrows="{{ settings.show_arrows || 'yes' }}"
                data-has-pagination="{{ settings.pagination_type !== 'none' ? 'yes' : 'no' }}"
                data-pagination-type="{{ settings.pagination_type || 'bullets' }}"
                data-autoplay="{{ settings.autoplay || 'no' }}"
                data-autoplay-delay="{{ settings.autoplay_delay || 3000 }}"
                data-pause-hover="{{ settings.pause_on_hover || 'yes' }}"
                data-pause-interaction="{{ settings.pause_on_interaction || 'yes' }}"
                data-reverse="{{ settings.reverse_direction || 'no' }}"
            >
                <div class="swiper-wrapper aeo-advanced-swiper-wrapper"></div>
            </div>

            <# if ( settings.pagination_type && settings.pagination_type !== 'none' ) { #>
                <div class="swiper-pagination aeo-carousel-pagination"></div>
            <# } #>

            <# if ( settings.show_slide_numbers === 'yes' ) { #>
                <div class="aeo-carousel-numbers" data-format="{{ settings.number_format || 'fraction' }}">
                    <span class="aeo-carousel-number-current">1</span>
                    <# if ( settings.number_format !== 'current' ) { #>
                        <span class="aeo-carousel-number-separator">{{ settings.number_format === 'dash' ? '-' : '/' }}</span>
                        <span class="aeo-carousel-number-total">?</span>
                    <# } #>
                </div>
            <# } #>

            <# if ( settings.show_arrows === 'yes' ) { #>
                <button class="swiper-button-prev aeo-carousel-prev elementor-clickable" type="button" aria-label="Previous slide">
                    <#
                    var iconHTML = elementor.helpers.renderIcon( view, settings.prev_arrow_icon, { 'aria-hidden': true }, 'i', 'object' );
                    if ( iconHTML && iconHTML.value ) { #>
                        {{{ iconHTML.value }}}
                    <# } else { #>
                        <i class="fas fa-chevron-left"></i>
                    <# } #>
                </button>
                <button class="swiper-button-next aeo-carousel-next elementor-clickable" type="button" aria-label="Next slide">
                    <#
                    var iconHTMLNext = elementor.helpers.renderIcon( view, settings.next_arrow_icon, { 'aria-hidden': true }, 'i', 'object' );
                    if ( iconHTMLNext && iconHTMLNext.value ) { #>
                        {{{ iconHTMLNext.value }}}
                    <# } else { #>
                        <i class="fas fa-chevron-right"></i>
                    <# } #>
                </button>
            <# } #>
        </div>
        <?php
    }

    private function generate_elementor_id() {
        return substr(md5(uniqid(mt_rand(), true)), 0, 7);
    }
}
