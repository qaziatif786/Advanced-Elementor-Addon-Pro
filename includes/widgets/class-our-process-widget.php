<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Our_Process_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_our_process';
    }

    public function get_title() {
        return 'Our Process Steps';
    }

    public function get_description() {
        return 'Create modern, interactive vertical or horizontal process steps and timelines with dynamic scroll tracking.';
    }

    public function get_icon() {
        return 'eicon-navigation-horizontal';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-our-process'];
    }

    public function get_script_depends() {
        return ['aeo-core-our-process'];
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - STEPS REPEATER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'steps_section',
            [
                'label' => 'Process Steps',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->start_controls_tabs( 'step_tabs' );

        $repeater->start_controls_tab( 'step_content_tab', [ 'label' => 'Content' ] );

        $repeater->add_control(
            'step_number',
            [
                'label' => 'Manual Number / Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '01',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'marker_type',
            [
                'label' => 'Marker Content',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'number' => 'Number Only',
                    'icon' => 'Icon Only',
                    'both' => 'Number & Icon',
                ],
                'default' => 'number',
            ]
        );

        $repeater->add_control(
            'marker_icon',
            [
                'label' => 'Marker Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'marker_type' => ['icon', 'both'],
                ],
            ]
        );

        $repeater->add_control(
            'card_position',
            [
                'label' => 'Card Placement',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => 'Default (Follow Global Settings)',
                    'above' => 'Above Node (For Horizontal) / Left (For Vertical)',
                    'below' => 'Below Node (For Horizontal) / Right (For Vertical)',
                ],
                'default' => 'default',
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => 'Choose Image',
                'type' => \Elementor\Controls_Manager::MEDIA,
            ]
        );

        $repeater->add_control(
            'icon',
            [
                'label' => 'Choose Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
            ]
        );

        $repeater->add_control(
            'heading',
            [
                'label' => 'Step Title',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Discover',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'text',
            [
                'label' => 'Step Description',
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => 'In-depth analysis of the client\'s specific financial service needs.',
            ]
        );

        $repeater->end_controls_tab();

        $repeater->start_controls_tab( 'step_layout_tab', [ 'label' => 'Layout' ] );

        $repeater->add_control(
            'content_start_align',
            [
                'label' => 'Content Start Align (Media)',
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => 'Left',
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => 'Center',
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => 'Right',
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-start-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $repeater->add_control(
            'content_end_align',
            [
                'label' => 'Content End Align (Text)',
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => 'Left',
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => 'Center',
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => 'Right',
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-end-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater->start_controls_tab( 'step_style_tab', [ 'label' => 'Style' ] );

        $repeater->add_control(
            'custom_item_style',
            [
                'label' => 'Override Style per Item',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]
        );

        $repeater->add_control(
            'item_bg',
            [
                'label' => 'Card Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'custom_item_style' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $repeater->add_control(
            'item_accent',
            [
                'label' => 'Accent / Active Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'custom_item_style' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-node-bg' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-icon-box' => 'color: {{VALUE}}; background-color: color-mix(in srgb, {{VALUE}} 12%, transparent);',
                ],
            ]
        );

        $repeater->add_control(
            'item_padding',
            [
                'label' => 'Card Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'condition' => [
                    'custom_item_style' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-process-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $repeater->add_control(
            'item_margin',
            [
                'label' => 'Offset Spacing',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'condition' => [
                    'custom_item_style' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater->end_controls_tabs();

        // Register steps list
        $this->add_control(
            'steps_list',
            [
                'label' => 'Process Steps',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'step_number' => '01',
                        'heading' => 'Discover',
                        'text' => 'In-depth analysis of the client\'s specific financial service needs.',
                        'card_position' => 'default',
                    ],
                    [
                        'step_number' => '02',
                        'heading' => 'Design',
                        'text' => 'Tailor ESP-Link™ modules to your operational and regulatory context.',
                        'card_position' => 'default',
                    ],
                    [
                        'step_number' => '03',
                        'heading' => 'Integrate',
                        'text' => 'Seamless integration with existing systems and payment networks.',
                        'card_position' => 'default',
                    ],
                    [
                        'step_number' => '04',
                        'heading' => 'Operate',
                        'text' => 'Real-time switching, monitoring and continuous optimisation.',
                        'card_position' => 'default',
                    ],
                ],
                'title_field' => 'Step {{{ step_number }}}: {{{ heading }}}',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - LAYOUT SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'layout_section',
            [
                'label' => 'Layout Settings',
            ]
        );

        $this->add_control(
            'layout_orientation',
            [
                'label' => 'Orientation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'horizontal' => 'Horizontal Line',
                    'vertical' => 'Vertical Line',
                ],
                'default' => 'horizontal',
                'prefix_class' => 'aeo-process-layout-',
            ]
        );

        $this->add_control(
            'global_card_position',
            [
                'label' => 'Card Placement Mode',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'below' => 'Always Below (Horizontal) / Right (Vertical)',
                    'above' => 'Always Above (Horizontal) / Left (Vertical)',
                    'alternate' => 'Alternate Positions (Zigzag First Below/Right)',
                    'alternate_above' => 'Alternate Positions (Zigzag First Above/Left)',
                ],
                'default' => 'below',
            ]
        );

        $this->add_control(
            'mobile_layout',
            [
                'label' => 'Mobile Layout Override',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'stack' => 'Vertical Stack (Standard)',
                    'scroll' => 'Horizontal Scroll Container',
                ],
                'default' => 'stack',
                'condition' => [
                    'layout_orientation' => 'horizontal',
                ],
            ]
        );

        $this->add_responsive_control(
            'items_per_view',
            [
                'label' => 'Columns per Slide (Horizontal Scroll)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 6,
                        'step' => 0.5,
                    ],
                ],
                'default' => [
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--items-per-view: {{SIZE}};',
                ],
                'condition' => [
                    'layout_orientation' => 'horizontal',
                    'mobile_layout' => 'scroll',
                ],
            ]
        );

        $this->add_responsive_control(
            'items_min_width',
            [
                'label' => 'Minimum Card Width (px)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 180,
                        'max' => 500,
                    ],
                ],
                'default' => [
                    'size' => 280,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--horizontal-min-width: {{SIZE}}px;',
                ],
                'condition' => [
                    'layout_orientation' => 'horizontal',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - LINE / TRACK STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'line_style_section',
            [
                'label' => 'Connector Line',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'connector_style',
            [
                'label' => 'Line Style',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'solid' => 'Solid Line',
                    'dashed' => 'Dashed Line',
                    'dotted' => 'Dotted Line',
                ],
                'default' => 'solid',
            ]
        );

        $this->add_control(
            'connector_effect',
            [
                'label' => 'Line Flow Effect',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none' => 'None (Static)',
                    'flow' => 'Animated Gradient Flow',
                ],
                'default' => 'none',
            ]
        );

        $this->add_control(
            'show_scroll_progress',
            [
                'label' => 'Scroll Progress Tracking',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'line_thickness',
            [
                'label' => 'Line Thickness',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'size' => 3,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--line-thickness: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'line_color',
            [
                'label' => 'Fallback Base Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#d7deef',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--line-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_color',
            [
                'label' => 'Active Progress Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00186b',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--progress-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - NODES STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'nodes_style_section',
            [
                'label' => 'Step Nodes',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'node_size',
            [
                'label' => 'Node Circle Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 54,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--node-size: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'node_bg',
            [
                'label' => 'Node Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00186b',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-node-bg' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_color',
            [
                'label' => 'Node Font/Icon Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-node' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_hover_bg',
            [
                'label' => 'Node Hover Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#d4008e',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-item:hover .aeo-process-node-bg' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_hover_color',
            [
                'label' => 'Node Hover Font/Icon Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-item:hover .aeo-process-node' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'marker_icon_size',
            [
                'label' => 'Marker Icon Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-node-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-node-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'node_frame_style',
            [
                'label' => 'Frame Style',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none' => 'None',
                    'solid' => 'Solid Ring Outer',
                    'ring' => 'Ring with Accent Shadow',
                    'glass' => 'Glass Overlay Frame',
                ],
                'default' => 'none',
            ]
        );

        $this->add_control(
            'node_frame_width',
            [
                'label' => 'Frame Border Thickness',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 6,
                    ],
                ],
                'default' => [
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--aj-node-frame-width: {{SIZE}}px;',
                ],
                'condition' => [
                    'node_frame_style!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'node_frame_gap',
            [
                'label' => 'Frame Distance Gap',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 15,
                    ],
                ],
                'default' => [
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--aj-node-frame-gap: {{SIZE}}px;',
                ],
                'condition' => [
                    'node_frame_style!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'node_hover_effect',
            [
                'label' => 'Hover Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none' => 'None',
                    'pulse' => 'Pulse Scale',
                    'spin' => 'Spin Icon/Number',
                    'float' => 'Float Upward',
                    'live' => 'Glowing Ring Pulse',
                ],
                'default' => 'pulse',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - CARDS STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'cards_style_section',
            [
                'label' => 'Step Cards',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label' => 'Card Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => 'Card Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'card_radius',
            [
                'label' => 'Card Border Radius',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-card' => 'border-radius: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .aeo-process-card',
            ]
        );

        $this->add_control(
            'card_shadow',
            [
                'label' => 'Card Box Shadow',
                'type' => \Elementor\Controls_Manager::BOX_SHADOW,
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-card' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};',
                ],
            ]
        );

        $this->add_control(
            'card_hover_effect',
            [
                'label' => 'Hover Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none' => 'None',
                    'translate' => 'Translate Up (-8px)',
                    'scale' => 'Scale Up (+3%)',
                    'shadow' => 'Glow Active Shadow',
                ],
                'default' => 'translate',
            ]
        );

        $this->add_responsive_control(
            'card_spacing',
            [
                'label' => 'Distance from Node Line',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 24,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--card-spacing: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_width',
            [
                'label' => 'Card Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 800,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-card' => 'width: {{SIZE}}{{UNIT}}; max-width: 100%;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - STEP IMAGES
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'images_style_section',
            [
                'label' => 'Step Images',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => 'Image Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vh', 'em'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 600,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 160,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--item-image-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label' => 'Image Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw', 'em'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 600,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-image-wrap' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_radius',
            [
                'label' => 'Image Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-timeline' => '--item-image-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => 'Image Margin',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-start-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_hover_zoom',
            [
                'label' => 'Hover Zoom Effect',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'prefix_class' => 'aeo-process-image-zoom-',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - STEP ICONS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'icons_style_section',
            [
                'label' => 'Step Icons',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => 'Icon Font Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_box_size',
            [
                'label' => 'Icon Container Size (Width & Height)',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 150,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
                ],
            ]
        );

        $this->start_controls_tabs( 'icon_colors_tabs' );

        $this->start_controls_tab(
            'icon_colors_normal_tab',
            [
                'label' => 'Normal',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => 'Icon Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'icon_colors_hover_tab',
            [
                'label' => 'Hover',
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label' => 'Icon Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-item:hover .aeo-process-icon-box' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_bg_color',
            [
                'label' => 'Background Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-item:hover .aeo-process-icon-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'icon_border',
                'selector' => '{{WRAPPER}} .aeo-process-icon-box',
            ]
        );

        $this->add_responsive_control(
            'icon_margin',
            [
                'label' => 'Icon Margin',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-icon-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - TYPOGRAPHY & TEXT STYLES
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'typography_style_section',
            [
                'label' => 'Typography',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => 'Title Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => 'Title Typography',
                'selector' => '{{WRAPPER}} .aeo-process-title',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => 'Description Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6b7280',
                'selectors' => [
                    '{{WRAPPER}} .aeo-process-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => 'Description Typography',
                'selector' => '{{WRAPPER}} .aeo-process-text',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'node_typography',
                'label' => 'Node Number Typography',
                'selector' => '{{WRAPPER}} .aeo-process-node',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $steps = $settings['steps_list'];

        if (empty($steps)) {
            return;
        }

        $orientation = $settings['layout_orientation'];
        $card_pos_mode = $settings['global_card_position'];
        
        // Determine layout mode: below, above, or zigzag
        $layout_mode = 'below';
        if ($card_pos_mode === 'above') {
            $layout_mode = 'above';
        } elseif ($card_pos_mode === 'alternate' || $card_pos_mode === 'alternate_above') {
            $layout_mode = 'zigzag';
        }
        
        // Force zigzag if any item has a manual placement override that differs
        foreach ($steps as $item) {
            if ($item['card_position'] !== 'default') {
                if (($card_pos_mode === 'above' && $item['card_position'] === 'below') || 
                    ($card_pos_mode === 'below' && $item['card_position'] === 'above')) {
                    $layout_mode = 'zigzag';
                    break;
                }
            }
        }
        
        // Define timeline classes
        $timeline_classes = [
            'aeo-process-timeline',
            'aeo-layout-' . $orientation,
            'aeo-cards-' . $layout_mode,
        ];

        if ($orientation === 'horizontal') {
            if ($settings['mobile_layout'] === 'scroll') {
                $timeline_classes[] = 'aeo-timeline-scroll';
            }
        }

        if ($settings['show_scroll_progress'] === 'yes') {
            $timeline_classes[] = 'aeo-scroll-progress-active';
        }

        // Apply dashed/dotted track classes
        if ($settings['connector_style'] !== 'solid') {
            $timeline_classes[] = 'aeo-style-' . $settings['connector_style'];
        }

        // Line Flow Animation Effect class
        if ($settings['connector_effect'] !== 'none') {
            $timeline_classes[] = 'aeo-connector-effect-' . $settings['connector_effect'];
        }

        // Node hover animation style class
        $node_hover_effect = $settings['node_hover_effect'];
        $node_hover_class = ($node_hover_effect !== 'none') ? ' aeo-node-hover-' . $node_hover_effect : '';

        // Card hover animation style class
        $card_hover_effect = $settings['card_hover_effect'];
        $card_hover_class = ($card_hover_effect !== 'none') ? ' aeo-card-hover-' . $card_hover_effect : '';

        // Node frame structure classes
        $node_frame_style = $settings['node_frame_style'];
        $node_frame_class = ($node_frame_style !== 'none') ? ' aeo-node-frame-' . $node_frame_style : '';

        ?>
        <div class="aeo-process-shell">
            <div class="<?php echo esc_attr( implode( ' ', $timeline_classes ) ); ?>">
                
                <!-- The Connecting Progress Line Track -->
                <div class="aeo-process-track">
                    <span class="aeo-process-progress"></span>
                </div>

                <?php 
                $count = 0;
                foreach ( $steps as $index => $item ) : 
                    $count++;

                    // Determine Card Placement (Above/Left vs. Below/Right)
                    $resolved_pos = 'below'; // default
                    
                    if ($item['card_position'] !== 'default') {
                        $resolved_pos = $item['card_position'];
                    } else {
                        // Apply alternating or static global card position rules
                        if ($card_pos_mode === 'above') {
                            $resolved_pos = 'above';
                        } elseif ($card_pos_mode === 'alternate') {
                            // Alternating pattern: Even steps below, odd steps above (or vice versa)
                            $resolved_pos = ($index % 2 === 0) ? 'below' : 'above';
                        } elseif ($card_pos_mode === 'alternate_above') {
                            $resolved_pos = ($index % 2 === 0) ? 'above' : 'below';
                        }
                    }

                    // Map Card Position Class based on layout orientation
                    $pos_class = '';
                    if ($orientation === 'horizontal') {
                        $pos_class = ($resolved_pos === 'above') ? ' aeo-card-above' : '';
                    } else {
                        $pos_class = ($resolved_pos === 'above') ? ' aeo-card-left' : '';
                    }

                    // Build item classes
                    $item_classes = [
                        'aeo-process-item',
                        'elementor-repeater-item-' . $item['_id'],
                    ];
                    if ($settings['show_scroll_progress'] !== 'yes') {
                        $item_classes[] = 'is-active';
                    }
                    $item_class_str = implode(' ', $item_classes) . $node_hover_class . $card_hover_class . $node_frame_class;
                    ?>
                    
                    <div class="<?php echo esc_attr($item_class_str); ?>">
                        
                        <!-- Step Circle Node -->
                        <div class="aeo-process-node-wrap">
                            <div class="aeo-process-node-frame"></div>
                            <div class="aeo-process-node-bg"></div>
                            <div class="aeo-process-node">
                                <?php if ($item['marker_type'] === 'both' || $item['marker_type'] === 'number') : ?>
                                    <span class="aeo-node-number"><?php echo esc_html($item['step_number']); ?></span>
                                <?php endif; ?>
                                
                                <?php if ($item['marker_type'] === 'both' || $item['marker_type'] === 'icon') : ?>
                                    <?php if ( ! empty( $item['marker_icon']['value'] ) ) : ?>
                                        <span class="aeo-node-icon"><?php \Elementor\Icons_Manager::render_icon( $item['marker_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Step Content Card -->
                        <div class="aeo-process-card<?php echo esc_attr($pos_class); ?>">
                            <div class="aeo-process-card-overlay"></div>
                            <div class="aeo-process-card-inner">
                                
                                <!-- Content Start Block (Image / Icon) -->
                                <?php if ( !empty($item['image']['url']) || !empty($item['icon']['value']) ) : ?>
                                    <div class="aeo-process-start-wrap">
                                        <?php if ( !empty($item['image']['url']) ) : ?>
                                            <div class="aeo-process-image-wrap">
                                                <img class="aeo-process-image" src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr($item['heading']); ?>" />
                                            </div>
                                        <?php elseif ( !empty($item['icon']['value']) ) : ?>
                                            <div class="aeo-process-icon-box">
                                                <?php \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Content End Block (Title & Body Copy) -->
                                <div class="aeo-process-end-wrap">
                                    <?php if ( ! empty( $item['heading'] ) ) : ?>
                                        <h3 class="aeo-process-title"><?php echo esc_html($item['heading']); ?></h3>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $item['text'] ) ) : ?>
                                        <div class="aeo-process-text"><?php echo wp_kses_post($item['text']); ?></div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            </div>
        </div>
        <?php
    }

    protected function content_template() {
        // Javascript-based HTML template for real-time live preview rendering inside the Elementor Editor
        ?>
        <# 
        var steps = settings.steps_list;
        if ( steps.length ) { 
            var orientation = settings.layout_orientation;
            var card_pos_mode = settings.global_card_position;
            
            var layout_mode = 'below';
            if (card_pos_mode === 'above') {
                layout_mode = 'above';
            } else if (card_pos_mode === 'alternate' || card_pos_mode === 'alternate_above') {
                layout_mode = 'zigzag';
            }
            
            _.each(steps, function(item) {
                if (item.card_position !== 'default') {
                    if ((card_pos_mode === 'above' && item.card_position === 'below') || 
                        (card_pos_mode === 'below' && item.card_position === 'above')) {
                        layout_mode = 'zigzag';
                    }
                }
            });
            
            var timelineClasses = [
                'aeo-process-timeline',
                'aeo-layout-' + orientation,
                'aeo-cards-' + layout_mode
            ];
            
            if (orientation === 'horizontal' && settings.mobile_layout === 'scroll') {
                timelineClasses.push('aeo-timeline-scroll');
            }
            
            if (settings.show_scroll_progress === 'yes') {
                timelineClasses.push('aeo-scroll-progress-active');
            }
            
            if (settings.connector_style !== 'solid') {
                timelineClasses.push('aeo-style-' + settings.connector_style);
            }
            
            if (settings.connector_effect !== 'none') {
                timelineClasses.push('aeo-connector-effect-' + settings.connector_effect);
            }
            
            var nodeHoverClass = (settings.node_hover_effect !== 'none') ? ' aeo-node-hover-' + settings.node_hover_effect : '';
            var cardHoverClass = (settings.card_hover_effect !== 'none') ? ' aeo-card-hover-' + settings.card_hover_effect : '';
            var nodeFrameClass = (settings.node_frame_style !== 'none') ? ' aeo-node-frame-' + settings.node_frame_style : '';
        #>
        <div class="aeo-process-shell">
            <div class="{{ timelineClasses.join(' ') }}">
                
                <div class="aeo-process-track">
                    <span class="aeo-process-progress"></span>
                </div>

                <# _.each( steps, function( item, index ) { 
                    var resolved_pos = 'below';
                    
                    if (item.card_position !== 'default') {
                        resolved_pos = item.card_position;
                    } else {
                        if (card_pos_mode === 'above') {
                            resolved_pos = 'above';
                        } else if (card_pos_mode === 'alternate') {
                            resolved_pos = (index % 2 === 0) ? 'below' : 'above';
                        } else if (card_pos_mode === 'alternate_above') {
                            resolved_pos = (index % 2 === 0) ? 'above' : 'below';
                        }
                    }
                    
                    var posClass = '';
                    if (orientation === 'horizontal') {
                        posClass = (resolved_pos === 'above') ? ' aeo-card-above' : '';
                    } else {
                        posClass = (resolved_pos === 'above') ? ' aeo-card-left' : '';
                    }
                    
                    var itemClass = 'aeo-process-item elementor-repeater-item-' + item._id + nodeHoverClass + cardHoverClass + nodeFrameClass;
                    if (settings.show_scroll_progress !== 'yes') {
                        itemClass += ' is-active';
                    }
                #>
                
                <div class="{{ itemClass }}">
                    
                    <div class="aeo-process-node-wrap">
                        <div class="aeo-process-node-frame"></div>
                        <div class="aeo-process-node-bg"></div>
                        <div class="aeo-process-node">
                            <# if ( item.marker_type === 'both' || item.marker_type === 'number' ) { #>
                                <span class="aeo-node-number">{{{ item.step_number }}}</span>
                            <# } #>
                            
                            <# if ( item.marker_type === 'both' || item.marker_type === 'icon' ) { 
                                var iconHTML = elementor.helpers.renderIcon( view, item.marker_icon, { 'aria-hidden': true }, 'i' , 'object' );
                                if ( iconHTML && iconHTML.value ) { #>
                                    <span class="aeo-node-icon">{{{ iconHTML.value }}}</span>
                                <# } #>
                            <# } #>
                        </div>
                    </div>

                    <div class="aeo-process-card{{{ posClass }}}">
                        <div class="aeo-process-card-overlay"></div>
                        <div class="aeo-process-card-inner">
                            
                            <# if ( item.image.url || (item.icon && item.icon.value) ) { #>
                                <div class="aeo-process-start-wrap">
                                    <# if ( item.image.url ) { #>
                                        <div class="aeo-process-image-wrap">
                                            <img class="aeo-process-image" src="{{{ item.image.url }}}" alt="{{{ item.heading }}}" />
                                        </div>
                                    <# } else if ( item.icon && item.icon.value ) { 
                                        var stepIconHTML = elementor.helpers.renderIcon( view, item.icon, { 'aria-hidden': true }, 'i' , 'object' );
                                        if ( stepIconHTML && stepIconHTML.value ) { #>
                                            <div class="aeo-process-icon-box">
                                                {{{ stepIconHTML.value }}}
                                            </div>
                                        <# } #>
                                    <# } #>
                                </div>
                            <# } #>

                            <div class="aeo-process-end-wrap">
                                <# if ( item.heading ) { #>
                                    <h3 class="aeo-process-title">{{{ item.heading }}}</h3>
                                <# } #>
                                
                                <# if ( item.text ) { #>
                                    <div class="aeo-process-text">{{{ item.text }}}</div>
                                <# } #>
                            </div>

                        </div>
                    </div>

                </div>
                <# }); #>

            </div>
        </div>
        <# } #>
        <?php
    }
}
