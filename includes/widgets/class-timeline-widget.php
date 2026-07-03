<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Timeline_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_timeline';
    }

    public function get_title() {
        return 'Roadmap & History Timeline';
    }

    public function get_description() {
        return 'Showcase your company milestones, project history, or product roadmap in a beautiful vertical timeline with custom icons, images, and text.';
    }

    public function get_icon() {
        return 'eicon-time-line';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-timeline'];
    }

    public function get_script_depends() {
        return ['aeo-core-timeline'];
    }

    protected function register_controls() {
        
        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - GENERAL
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'general_section',
            [
                'label' => 'General Settings',
            ]
        );

        $this->add_control(
            'timeline_alignment',
            [
                'label' => 'Timeline Alignment',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'alternate',
                'options' => [
                    'left' => 'Left Aligned Content',
                    'right' => 'Right Aligned Content',
                    'alternate' => 'Alternating Columns',
                ],
            ]
        );

        $this->add_control(
            'item_spacing',
            [
                'label' => 'Space Between Items',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 80,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_html_tag',
            [
                'label' => 'Title HTML Tag',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
            ]
        );

        $this->add_control(
            'desc_html_tag',
            [
                'label' => 'Description HTML Tag',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'div',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
            ]
        );

        $this->add_control(
            'global_item_animation',
            [
                'label' => 'Entrance Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'fade-up',
                'options' => [
                    'fade-up' => 'Fade Up',
                    'fade-in' => 'Fade In',
                    'zoom-in' => 'Zoom In',
                    'slide-left' => 'Slide Left',
                    'slide-right' => 'Slide Right',
                    'flip-x' => 'Flip X',
                    'flip-y' => 'Flip Y',
                    'bounce-in' => 'Bounce In',
                    'rotate-in' => 'Rotate In',
                    'roll-in' => 'Roll In',
                    'none' => 'None',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - CUSTOM ITEMS REPEATER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'items_section',
            [
                'label' => 'Timeline Items',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'badge_text',
            [
                'label' => 'Badge Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'MILESTONE',
            ]
        );

        $repeater->add_control(
            'badge_color_type',
            [
                'label' => 'Badge Color Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'preset',
                'options' => [
                    'preset'  => 'Preset',
                    'custom' => 'Custom',
                ],
            ]
        );

        $repeater->add_control(
            'badge_color',
            [
                'label' => 'Preset Color',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'blue',
                'options' => [
                    'blue'  => 'Blue',
                    'green' => 'Green',
                    'purple' => 'Purple',
                    'orange' => 'Orange',
                ],
                'condition' => [
                    'badge_color_type' => 'preset',
                ],
            ]
        );

        $repeater->add_control(
            'custom_badge_color',
            [
                'label' => 'Custom Badge Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FF0000',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-badge' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'badge_color_type' => 'custom',
                ],
            ]
        );

        $repeater->add_control(
            'custom_badge_border_color',
            [
                'label' => 'Custom Badge Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FF0000',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-badge' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'badge_color_type' => 'custom',
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => 'Title',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Timeline Title',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => 'Description',
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => 'Add your timeline description here. You can customize layout and overrides.',
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => 'Image',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        
        $repeater->add_control(
            'node_number',
            [
                'label' => 'Node Number',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '01',
            ]
        );

        $repeater->add_control(
            'item_link',
            [
                'label' => 'Custom Link',
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        // Per-item layout overrides
        $repeater->add_control(
            'alignment_override',
            [
                'label' => 'Override Timeline Alignment?',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'return_value' => 'yes',
                'separator' => 'before',
            ]
        );

        $repeater->add_control(
            'item_alignment',
            [
                'label' => 'Item Position on Timeline',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => 'Content Left, Image Right',
                    'right' => 'Content Right, Image Left',
                ],
                'condition' => [
                    'alignment_override' => 'yes',
                ],
            ]
        );

        // Per-item style overrides
        $repeater->add_control(
            'override_box_styles',
            [
                'label' => 'Override Style Settings?',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'return_value' => 'yes',
                'separator' => 'before',
            ]
        );

        $repeater->add_control(
            'box_bg',
            [
                'label' => 'Box Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-card' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'override_box_styles' => 'yes',
                ],
            ]
        );

        $repeater->add_responsive_control(
            'box_padding',
            [
                'label' => 'Box Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'override_box_styles' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'box_border_radius',
            [
                'label' => 'Box Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'override_box_styles' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'title_color_override',
            [
                'label' => 'Title Color Override',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-title, {{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-title a, {{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-title *' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'override_box_styles' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'desc_color_override',
            [
                'label' => 'Description Color Override',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-desc, {{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-desc *, {{WRAPPER}} {{CURRENT_ITEM}} .aeo-core-timeline-desc p' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'override_box_styles' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'timeline_items',
            [
                'label' => 'Timeline Items',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => 'Project Launch',
                        'badge_text' => 'PHASE 1',
                        'node_number' => '01',
                    ],
                    [
                        'title' => 'Enterprise Growth',
                        'badge_text' => 'PHASE 2',
                        'node_number' => '02',
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - READ MORE BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'read_more_section',
            [
                'label' => 'Read More Button',
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label' => 'Show Read More Button',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label' => 'Button Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Read More',
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - GLOBAL CONTAINER BACKGROUND
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_global',
            [
                'label' => 'Global Container Styles',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_bg_type',
            [
                'label' => 'Background Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient Color',
                ],
            ]
        );

        $this->add_control(
            'container_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-container' => 'background: {{VALUE}};',
                ],
                'condition' => [
                    'container_bg_type' => 'solid',
                ],
            ]
        );

        $this->add_control(
            'container_grad_start',
            [
                'label' => 'Gradient Start Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-container' => '--grad-start: {{VALUE}};',
                ],
                'condition' => [
                    'container_bg_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'container_grad_end',
            [
                'label' => 'Gradient End Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-container' => '--grad-end: {{VALUE}};',
                ],
                'condition' => [
                    'container_bg_type' => 'gradient',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label' => 'Container Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - TIMELINE LINE & NODES
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_timeline',
            [
                'label' => 'Timeline Line & Nodes',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'line_style',
            [
                'label' => 'Line Style',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid',
                    'dashed' => 'Dashed',
                    'dotted' => 'Dotted',
                ],
            ]
        );

        $this->add_control(
            'line_width',
            [
                'label' => 'Line Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-line-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-core-timeline-line-bg' => 'border-left-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-core-timeline-line-progress' => 'border-left-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'line_color',
            [
                'label' => 'Line Base Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e0e0e0',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-line-bg' => 'border-left-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'line_progress_color',
            [
                'label' => 'Line Progress Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0073aa',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-line-progress' => 'border-left-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'line_glow_color',
            [
                'label' => 'Line Glow Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0,115,170,0.3)',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-line-progress' => 'filter: drop-shadow(0 0 8px {{VALUE}});',
                ],
            ]
        );

        $this->add_control(
            'node_bg_color',
            [
                'label' => 'Node Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_border_color',
            [
                'label' => 'Node Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_text_color',
            [
                'label' => 'Node Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_active_bg_color',
            [
                'label' => 'Node Active Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-item.is-active .aeo-core-timeline-node-inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_active_border_color',
            [
                'label' => 'Node Active Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-item.is-active .aeo-core-timeline-node-inner' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_active_text_color',
            [
                'label' => 'Node Active Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-item.is-active .aeo-core-timeline-node-inner' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'node_size',
            [
                'label' => 'Node Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 120,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'node_padding',
            [
                'label' => 'Node Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'node_border_radius',
            [
                'label' => 'Node Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => '50',
                    'right' => '50',
                    'bottom' => '50',
                    'left' => '50',
                    'unit' => '%',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-node-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'node_border',
                'label' => 'Node Border',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-node-inner',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'node_box_shadow',
                'label' => 'Node Box Shadow',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-node-inner',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'node_active_box_shadow',
                'label' => 'Node Active Box Shadow',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-item.is-active .aeo-core-timeline-node-inner',
            ]
        );
        
        $this->add_control(
            'node_animation',
            [
                'label' => 'Node Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'grow',
                'options' => [
                    'none' => 'None',
                    'grow' => 'Grow',
                    'pulse' => 'Pulse',
                    'spin' => 'Spin',
                    'bounce' => 'Bounce',
                    'shake' => 'Shake',
                    'glow-pulse' => 'Glow Pulse',
                    'pop' => 'Pop',
                    'flip' => 'Flip',
                    'heartbeat' => 'Heartbeat',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - GLOBAL CARD STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_card',
            [
                'label' => 'Card Styles',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label' => 'Card Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_max_width',
            [
                'label' => 'Card Max Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-card' => 'max-width: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => 'Card Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '25',
                    'right' => '25',
                    'bottom' => '25',
                    'left' => '25',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'label' => 'Card Border',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-card',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => '8',
                    'right' => '8',
                    'bottom' => '8',
                    'left' => '8',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'label' => 'Card Box Shadow',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-card',
            ]
        );

        $this->add_control(
            'card_hover_animation',
            [
                'label' => 'Card Hover Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'lift',
                'options' => [
                    'none' => 'None',
                    'lift' => 'Lift Up',
                    'scale' => 'Scale Up',
                    'glow' => 'Glow Border',
                ],
            ]
        );

        // Typography settings
        $this->add_control(
            'title_color',
            [
                'label' => 'Title Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#222222',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-title, {{WRAPPER}} .aeo-core-timeline-title a, {{WRAPPER}} .aeo-core-timeline-title *' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => 'Title Typography',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-title',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => 'Description Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#555555',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-desc, {{WRAPPER}} .aeo-core-timeline-desc *, {{WRAPPER}} .aeo-core-timeline-desc p' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => 'Description Typography',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-desc',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - BADGE STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_badge',
            [
                'label' => 'Badge Styles',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'badge_global_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_global_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'badge_typography',
                'label' => 'Typography',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-badge',
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'badge_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'badge_margin_bottom',
            [
                'label' => 'Bottom Margin',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-badge' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - READ MORE BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'style_read_more',
            [
                'label' => 'Read More Button Styles',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => 'Button Typography',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-readmore',
            ]
        );

        $this->start_controls_tabs('button_tabs');

        $this->start_controls_tab(
            'button_normal',
            [
                'label' => 'Normal',
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0073aa',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => 'Button Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '10',
                    'right' => '20',
                    'bottom' => '10',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => '4',
                    'right' => '4',
                    'bottom' => '4',
                    'left' => '4',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'label' => 'Border',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-readmore',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_hover',
            [
                'label' => 'Hover',
            ]
        );

        $this->add_control(
            'button_hover_text_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#005177',
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-readmore:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB - SPLIT IMAGES (LEFT VS RIGHT ITEMS)
        |--------------------------------------------------------------------------
        */
        // Left Column Images
        $this->start_controls_section(
            'section_style_image_left',
            [
                'label' => 'Left-Aligned Item Images',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'left_image_width',
            [
                'label' => 'Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 800],
                    '%'  => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-left .aeo-core-timeline-img-card' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'left_image_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 600],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-left .aeo-core-timeline-img-card' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'left_image_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-left .aeo-core-timeline-img-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'left_image_border',
                'label' => 'Border',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-layout-left .aeo-core-timeline-img-card',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'left_image_box_shadow',
                'label' => 'Box Shadow',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-layout-left .aeo-core-timeline-img-card',
            ]
        );

        $this->end_controls_section();

        // Right Column Images
        $this->start_controls_section(
            'section_style_image_right',
            [
                'label' => 'Right-Aligned Item Images',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'right_image_width',
            [
                'label' => 'Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 800],
                    '%'  => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-right .aeo-core-timeline-img-card' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'right_image_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 600],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-right .aeo-core-timeline-img-card' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'right_image_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-core-timeline-layout-right .aeo-core-timeline-img-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'right_image_border',
                'label' => 'Border',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-layout-right .aeo-core-timeline-img-card',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'right_image_box_shadow',
                'label' => 'Box Shadow',
                'selector' => '{{WRAPPER}} .aeo-core-timeline-layout-right .aeo-core-timeline-img-card',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $align = $settings['timeline_alignment'];
        $node_anim = $settings['node_animation'];
        $card_hover = $settings['card_hover_animation'];
        $line_style = $settings['line_style'];
        $show_read_more = $settings['show_read_more'];
        $read_more_text = $settings['read_more_text'];
        
        $title_tag = \Elementor\Utils::validate_html_tag($settings['title_html_tag']);
        $desc_tag = \Elementor\Utils::validate_html_tag($settings['desc_html_tag']);

        // Collect Timeline Items
        $items = [];
        
        if (!empty($settings['timeline_items'])) {
            foreach ($settings['timeline_items'] as $index => $item) {
                $link_url = !empty($item['item_link']['url']) ? $item['item_link']['url'] : '';
                $is_external = !empty($item['item_link']['is_external']) ? '_blank' : '';
                $nofollow = !empty($item['item_link']['nofollow']) ? 'nofollow' : '';

                $items[] = [
                    'id' => $item['_id'],
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'image' => !empty($item['image']['url']) ? $item['image']['url'] : '',
                    'badge_text' => $item['badge_text'],
                    'badge_class' => $item['badge_color_type'] === 'preset' ? 'aeo-core-timeline-badge-' . esc_attr($item['badge_color']) : 'aeo-core-timeline-badge-custom',
                    'node_number' => $item['node_number'],
                    'animation' => !empty($item['item_animation']) ? $item['item_animation'] : $settings['global_item_animation'],
                    'link' => $link_url,
                    'target' => $is_external,
                    'rel' => $nofollow,
                    // layout overrides
                    'alignment_override' => !empty($item['alignment_override']) ? $item['alignment_override'] : 'no',
                    'item_alignment' => !empty($item['item_alignment']) ? $item['item_alignment'] : 'left',
                ];
            }
        }

        if (empty($items)) {
            return;
        }

        $container_classes = 'aeo-core-timeline-container';
        $container_classes .= ' aeo-core-timeline-align-' . esc_attr($align);
        $container_classes .= ' aeo-core-timeline-style-split';
        
        if ($settings['container_bg_type'] === 'gradient') {
            $container_classes .= ' aeo-core-timeline-container-gradient';
        }
        ?>
        <div class="<?php echo esc_attr($container_classes); ?>" data-node-anim="<?php echo esc_attr($node_anim); ?>" data-card-hover="<?php echo esc_attr($card_hover); ?>">
            <div class="aeo-core-timeline-wrapper">
                
                <div class="aeo-core-timeline-line-wrapper">
                    <div class="aeo-core-timeline-line-bg" style="border-left-style: <?php echo esc_attr($line_style); ?>;"></div>
                    <div class="aeo-core-timeline-line-progress" style="border-left-style: <?php echo esc_attr($line_style); ?>;"></div>
                </div>

                <?php foreach ($items as $index => $item) : 
                    // Calculate layout alignment for alternation or use overrides
                    $layout_align = $align;
                    if ($align === 'alternate') {
                        $layout_align = ($index % 2 === 0) ? 'left' : 'right';
                    }
                    if ($item['alignment_override'] === 'yes') {
                        $layout_align = $item['item_alignment'];
                    }
                    
                    $item_classes = 'aeo-core-timeline-item';
                    $item_classes .= ' aeo-core-timeline-layout-' . esc_attr($layout_align);
                    
                    if (!empty($item['animation']) && $item['animation'] !== 'none') {
                        $item_classes .= ' anim-' . esc_attr($item['animation']);
                    }
                    
                    $item_classes .= ' elementor-repeater-item-' . esc_attr($item['id']);
                    
                    $has_link = !empty($item['link']);
                    $btn_url = $has_link ? $item['link'] : '#';
                ?>
                    <div class="<?php echo esc_attr($item_classes); ?>">
                        <div class="aeo-core-timeline-node">
                            <div class="aeo-core-timeline-node-inner"><?php echo esc_html($item['node_number']); ?></div>
                        </div>

                        <!-- SPLIT LAYOUT -->
                        <?php if (!empty($item['image'])) : ?>
                            <div class="aeo-core-timeline-img-col">
                                <div class="aeo-core-timeline-img-card">
                                    <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="aeo-core-timeline-img">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="aeo-core-timeline-text-col">
                            <div class="aeo-core-timeline-card">
                                <?php if (!empty($item['badge_text'])) : ?>
                                    <div class="aeo-core-timeline-badge <?php echo esc_attr($item['badge_class']); ?>">
                                        <?php echo esc_html($item['badge_text']); ?>
                                    </div>
                                <?php endif; ?>

                                <<?php echo $title_tag; ?> class="aeo-core-timeline-title">
                                    <?php if ($has_link && $show_read_more !== 'yes') : ?>
                                        <a href="<?php echo esc_url($item['link']); ?>" target="<?php echo esc_attr($item['target']); ?>" rel="<?php echo esc_attr($item['rel']); ?>">
                                            <?php echo esc_html($item['title']); ?>
                                        </a>
                                    <?php else : ?>
                                        <?php echo esc_html($item['title']); ?>
                                    <?php endif; ?>
                                </<?php echo $title_tag; ?>>

                                <<?php echo $desc_tag; ?> class="aeo-core-timeline-desc">
                                    <?php echo wp_kses_post($item['description']); ?>
                                </<?php echo $desc_tag; ?>>

                                <?php if ($show_read_more === 'yes') : ?>
                                    <div class="aeo-core-timeline-readmore-wrapper">
                                        <a href="<?php echo esc_url($btn_url); ?>" class="aeo-core-timeline-readmore" target="<?php echo esc_attr($item['target']); ?>" rel="<?php echo esc_attr($item['rel']); ?>">
                                            <?php echo esc_html($read_more_text); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var align = settings.timeline_alignment;
        var nodeAnim = settings.node_animation;
        var cardHover = settings.card_hover_animation;
        var lineStyle = settings.line_style;
        var showReadMore = settings.show_read_more;
        var readMoreText = settings.read_more_text;
        
        var titleTag = settings.title_html_tag;
        var descTag = settings.desc_html_tag;
        
        var items = [];
        if (settings.timeline_items) {
            _.each(settings.timeline_items, function(item) {
                var linkUrl = item.item_link && item.item_link.url ? item.item_link.url : '';
                var isExternal = item.item_link && item.item_link.is_external ? '_blank' : '';
                var nofollow = item.item_link && item.item_link.nofollow ? 'nofollow' : '';

                items.push({
                    id: item._id,
                    title: item.title,
                    description: item.description,
                    image: item.image && item.image.url ? item.image.url : '',
                    badge_text: item.badge_text,
                    badge_class: item.badge_color_type === 'preset' ? 'aeo-core-timeline-badge-' + item.badge_color : 'aeo-core-timeline-badge-custom',
                    node_number: item.node_number,
                    animation: item.item_animation ? item.item_animation : settings.global_item_animation,
                    link: linkUrl,
                    target: isExternal,
                    rel: nofollow,
                    // overrides
                    alignment_override: item.alignment_override ? item.alignment_override : 'no',
                    item_alignment: item.item_alignment ? item.item_alignment : 'left'
                });
            });
        }
        
        var containerClasses = 'aeo-core-timeline-container';
        containerClasses += ' aeo-core-timeline-align-' + align;
        containerClasses += ' aeo-core-timeline-style-split';
        if (settings.container_bg_type === 'gradient') {
            containerClasses += ' aeo-core-timeline-container-gradient';
        }
        #>
        <div class="{{ containerClasses }}" data-node-anim="{{ nodeAnim }}" data-card-hover="{{ cardHover }}">
            <div class="aeo-core-timeline-wrapper">
                
                <div class="aeo-core-timeline-line-wrapper">
                    <div class="aeo-core-timeline-line-bg" style="border-left-style: {{ lineStyle }};"></div>
                    <div class="aeo-core-timeline-line-progress" style="border-left-style: {{ lineStyle }};"></div>
                </div>

                <# _.each(items, function(item, index) { 
                    var layoutAlign = align;
                    if (align === 'alternate') {
                        layoutAlign = (index % 2 === 0) ? 'left' : 'right';
                    }
                    if (item.alignment_override === 'yes') {
                        layoutAlign = item.item_alignment;
                    }
                    
                    var itemClasses = 'aeo-core-timeline-item';
                    itemClasses += ' aeo-core-timeline-layout-' + layoutAlign;
                    itemClasses += ' is-visible is-active';
                    
                    if (item.animation && item.animation !== 'none') {
                        itemClasses += ' anim-' + item.animation;
                    }
                    
                    itemClasses += ' elementor-repeater-item-' + item.id;
                    
                    var hasLink = item.link && item.link !== '';
                    var btnUrl = hasLink ? item.link : '#';
                #>
                    <div class="{{ itemClasses }}">
                        <div class="aeo-core-timeline-node">
                            <div class="aeo-core-timeline-node-inner">{{ item.node_number }}</div>
                        </div>

                        <!-- SPLIT LAYOUT -->
                        <# if (item.image) { #>
                            <div class="aeo-core-timeline-img-col">
                                <div class="aeo-core-timeline-img-card">
                                    <img src="{{ item.image }}" alt="{{ item.title }}" class="aeo-core-timeline-img">
                                </div>
                            </div>
                        <# } #>

                        <div class="aeo-core-timeline-text-col">
                            <div class="aeo-core-timeline-card">
                                <# if (item.badge_text) { #>
                                    <div class="aeo-core-timeline-badge {{ item.badge_class }}">
                                        {{ item.badge_text }}
                                    </div>
                                <# } #>

                                <{{ titleTag }} class="aeo-core-timeline-title">
                                    <# if (hasLink && showReadMore !== 'yes') { #>
                                        <a href="{{ item.link }}" target="{{ item.target }}" rel="{{ item.rel }}">
                                            {{ item.title }}
                                        </a>
                                    <# } else { #>
                                        {{ item.title }}
                                    <# } #>
                                </{{ titleTag }}>

                                <{{ descTag }} class="aeo-core-timeline-desc">
                                    {{{ item.description }}}
                                </{{ descTag }}>

                                <# if (showReadMore === 'yes') { #>
                                    <div class="aeo-core-timeline-readmore-wrapper">
                                        <a href="{{ btnUrl }}" class="aeo-core-timeline-readmore" target="{{ item.target }}" rel="{{ item.rel }}">
                                            {{ readMoreText }}
                                        </a>
                                    </div>
                                <# } #>
                            </div>
                        </div>
                    </div>
                <# }); #>

            </div>
        </div>
        <?php
    }
}
