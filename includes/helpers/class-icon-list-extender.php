<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Icon_List_Extender {

    public function __construct() {

        // Inject controls after the last built-in style section of the Icon List widget
        add_action(
            'elementor/element/icon-list/section_icon_style/after_section_end',
            [$this, 'register_list_item_style_controls'],
            10,
            2
        );
    }

    /**
     * Register the "List Item Style" controls section in the Icon List widget's Style tab.
     *
     * @param \Elementor\Widget_Base $widget
     * @param array                  $args
     */
    public function register_list_item_style_controls($widget, $args) {

        $widget->start_controls_section(
            'amna_icon_list_item_style_section',
            [
                'label' => esc_html__('List Style', 'amna-core'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | NORMAL / HOVER TABS
        |--------------------------------------------------------------------------
        */

        $widget->start_controls_tabs('amna_icon_list_item_tabs');

        /* ── NORMAL TAB ─────────────────────────────────────────────────────── */

        $widget->start_controls_tab(
            'amna_icon_list_item_tab_normal',
            ['label' => esc_html__('Normal', 'amna-core')]
        );

        /*
        |--------------------------------------------------------------------------
        | PADDING
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'amna_icon_list_item_padding',
            [
                'label'      => esc_html__('Padding', 'amna-core'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-icon-list-item' =>
                        'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BACKGROUND COLOR
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'amna_icon_list_item_bg_color',
            [
                'label'     => esc_html__('Background Color', 'amna-core'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon-list-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BORDER
        |--------------------------------------------------------------------------
        */

        $widget->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'amna_icon_list_item_border',
                'label'    => esc_html__('Border', 'amna-core'),
                'selector' => '{{WRAPPER}} .elementor-icon-list-item',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BORDER RADIUS
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'amna_icon_list_item_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'amna-core'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-icon-list-item' =>
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BOX SHADOW
        |--------------------------------------------------------------------------
        */

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'amna_icon_list_item_box_shadow',
                'label'    => esc_html__('Box Shadow', 'amna-core'),
                'selector' => '{{WRAPPER}} .elementor-icon-list-item',
            ]
        );

        $widget->end_controls_tab();

        /* ── HOVER TAB ──────────────────────────────────────────────────────── */

        $widget->start_controls_tab(
            'amna_icon_list_item_tab_hover',
            ['label' => esc_html__('Hover', 'amna-core')]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BACKGROUND COLOR
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'amna_icon_list_item_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'amna-core'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon-list-item:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BORDER COLOR
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'amna_icon_list_item_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'amna-core'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon-list-item:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BOX SHADOW
        |--------------------------------------------------------------------------
        */

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'amna_icon_list_item_hover_box_shadow',
                'label'    => esc_html__('Box Shadow', 'amna-core'),
                'selector' => '{{WRAPPER}} .elementor-icon-list-item:hover',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER TRANSITION
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'amna_icon_list_item_transition',
            [
                'label'      => esc_html__('Transition Duration (ms)', 'amna-core'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'default'    => ['size' => 300],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 50,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-icon-list-item' =>
                        'transition: background-color {{SIZE}}ms ease, border-color {{SIZE}}ms ease, box-shadow {{SIZE}}ms ease;',
                ],
            ]
        );

        $widget->end_controls_tab();

        $widget->end_controls_tabs();

        $widget->end_controls_section();
    }
}
