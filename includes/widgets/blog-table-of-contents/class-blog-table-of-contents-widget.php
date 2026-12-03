<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Table_Of_Contents_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_table_of_contents';
    }

    public function get_title() {
        return esc_html__('Table of Contents', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-table-of-contents';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-table-of-contents'];
    }

    public function get_script_depends() {
        return ['aeo-blog-table-of-contents'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT - GENERAL
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_toc_content',
            [
                'label' => esc_html__('Table of Contents', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'toc_title',
            [
                'label'       => esc_html__('Title', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Table of Contents', 'advanced-elementor-addon'),
                'placeholder' => esc_html__('Table of Contents', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'   => esc_html__('Title HTML Tag', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1'   => 'H1',
                    'h2'   => 'H2',
                    'h3'   => 'H3',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                    'div'  => 'div',
                    'span' => 'span',
                    'p'    => 'p',
                ],
            ]
        );

        $this->add_control(
            'heading_levels',
            [
                'label'    => esc_html__('Include Headings', 'advanced-elementor-addon'),
                'type'     => Controls_Manager::SELECT2,
                'multiple' => true,
                'default'  => ['h2', 'h3', 'h4'],
                'options'  => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ],
            ]
        );

        $this->add_control(
            'container_selector',
            [
                'label'       => esc_html__('Container Selector', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => '.entry-content',
                'description' => esc_html__('Optional CSS selector to scope heading detection. Leave empty to auto-detect the post content container.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'exclude_selector',
            [
                'label'       => esc_html__('Exclude Selector', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => '.no-toc, .related-title',
                'description' => esc_html__('Optional CSS selector for headings to exclude from the TOC.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'min_headings',
            [
                'label'   => esc_html__('Minimum Headings', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 2,
                'min'     => 1,
                'max'     => 20,
                'description' => esc_html__('Hide the TOC on frontend if fewer headings are found.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'empty_message',
            [
                'label'   => esc_html__('Editor Empty Message', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__('No headings found in this post.', 'advanced-elementor-addon'),
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT - BEHAVIOUR & LIST
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_toc_behaviour',
            [
                'label' => esc_html__('List & Behaviour', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'list_style',
            [
                'label'   => esc_html__('List Style', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'numbers',
                'options' => [
                    'numbers' => esc_html__('Numbers', 'advanced-elementor-addon'),
                    'bullets' => esc_html__('Bullets', 'advanced-elementor-addon'),
                    'none'    => esc_html__('None', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'hierarchical',
            [
                'label'        => esc_html__('Hierarchical Indentation', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_close_button',
            [
                'label'        => esc_html__('Close / Collapse Button', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'close_action',
            [
                'label'     => esc_html__('Button Action', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'collapse',
                'options'   => [
                    'collapse' => esc_html__('Collapse / Expand Body', 'advanced-elementor-addon'),
                    'dismiss'  => esc_html__('Dismiss / Hide TOC Box', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'default_state',
            [
                'label'     => esc_html__('Default State', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'open',
                'options'   => [
                    'open'      => esc_html__('Open', 'advanced-elementor-addon'),
                    'collapsed' => esc_html__('Collapsed', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_close_button' => 'yes',
                    'close_action'      => 'collapse',
                ],
            ]
        );

        $this->add_control(
            'smooth_scroll',
            [
                'label'        => esc_html__('Smooth Scroll', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'scroll_offset',
            [
                'label'     => esc_html__('Sticky Header Offset (px)', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::NUMBER,
                'default'   => 80,
                'min'       => 0,
                'max'       => 400,
                'condition' => [
                    'smooth_scroll' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'active_highlight',
            [
                'label'        => esc_html__('Highlight Active Heading on Scroll', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - BOX
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_box',
            [
                'label' => esc_html__('Box', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'box_border',
                'selector' => '{{WRAPPER}} .aeo-toc-wrapper',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'box_shadow',
                'selector' => '{{WRAPPER}} .aeo-toc-wrapper',
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - HEADER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_header',
            [
                'label' => esc_html__('Header', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'header_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-header' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'header_title_color',
            [
                'label'     => esc_html__('Title Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'header_title_typography',
                'selector' => '{{WRAPPER}} .aeo-toc-title',
            ]
        );

        $this->add_control(
            'header_close_btn_heading',
            [
                'label'     => esc_html__('Close / Collapse Button', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'close_btn_size',
            [
                'label'      => esc_html__('Button Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => ['px' => ['min' => 20, 'max' => 60]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-close-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'header_icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 10, 'max' => 40],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-close-btn'   => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-toc-toggle-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'close_btn_border',
                'selector'  => '{{WRAPPER}} .aeo-toc-close-btn',
                'condition' => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'close_btn_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-close-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'  => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'      => 'close_btn_shadow',
                'selector'  => '{{WRAPPER}} .aeo-toc-close-btn',
                'condition' => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->start_controls_tabs(
            'tabs_close_btn_colors',
            [
                'condition' => [
                    'show_close_button' => 'yes',
                ],
            ]
        );

        $this->start_controls_tab(
            'tab_close_btn_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'header_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-close-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'close_btn_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-close-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_close_btn_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'close_btn_hover_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-close-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'close_btn_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-close-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'header_padding',
            [
                'label'      => esc_html__('Header Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'header_separator_width',
            [
                'label'      => esc_html__('Separator Width', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 10],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-header' => 'border-bottom-width: {{SIZE}}{{UNIT}}; border-bottom-style: solid;',
                ],
            ]
        );

        $this->add_control(
            'header_separator_color',
            [
                'label'     => esc_html__('Separator Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-header' => 'border-bottom-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'header_bottom_spacing',
            [
                'label'      => esc_html__('Space Below Header', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-body' => 'padding-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - LIST & ITEMS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_items',
            [
                'label' => esc_html__('List & Items', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'item_typography',
                'selector' => '{{WRAPPER}} .aeo-toc-link',
            ]
        );

        $this->add_responsive_control(
            'item_indent',
            [
                'label'      => esc_html__('Hierarchy Indent', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-wrapper.aeo-toc-hierarchical .aeo-toc-list .aeo-toc-list' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'hierarchical' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_spacing',
            [
                'label'      => esc_html__('Item Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'marker_color',
            [
                'label'     => esc_html__('Marker / Number Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-item::marker' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'list_style!' => 'none',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label'      => esc_html__('Item Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_border_radius',
            [
                'label'      => esc_html__('Item Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-toc-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_item_colors');

        $this->start_controls_tab(
            'tab_item_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'item_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_item_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'item_hover_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_item_active',
            [
                'label' => esc_html__('Active', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'item_active_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link.is-active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_active_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link.is-active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_active_border_color',
            [
                'label'     => esc_html__('Active Accent Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-toc-link.is-active' => 'border-left: 3px solid {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    /**
     * Extract fallback headings from post content for Elementor editor preview.
     *
     * @param \WP_Post|null $post
     * @param array         $levels
     * @return array
     */
    protected function extract_post_headings($post, array $levels): array {
        if (!$post || empty($post->post_content) || empty($levels)) {
            return [];
        }

        $allowed = array_map('strtolower', $levels);
        $headings = [];
        if (preg_match_all('/<(h[1-6])\b[^>]*>(.*?)<\/\1>/is', $post->post_content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $index => $match) {
                $tag = strtolower($match[1]);
                if (!in_array($tag, $allowed, true)) {
                    continue;
                }
                $text = wp_strip_all_tags($match[2]);
                if ($text === '') {
                    continue;
                }
                $headings[] = [
                    'level' => (int) substr($tag, 1),
                    'text'  => $text,
                    'id'    => sanitize_title($text) ?: 'section-' . ($index + 1),
                ];
            }
        }

        return $headings;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post = Loop_Post_Helper::get_current_post();
        $is_edit = \Elementor\Plugin::$instance->editor->is_edit_mode();

        $levels = !empty($settings['heading_levels']) && is_array($settings['heading_levels'])
            ? array_values(array_intersect(['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], array_map('strtolower', $settings['heading_levels'])))
            : ['h2', 'h3', 'h4'];

        $allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p'];
        $title_tag = in_array($settings['title_tag'] ?? 'h3', $allowed_tags, true) ? $settings['title_tag'] : 'h3';

        $list_style = in_array($settings['list_style'] ?? 'numbers', ['numbers', 'bullets', 'none'], true)
            ? $settings['list_style']
            : 'numbers';

        $collapsible = ($settings['show_close_button'] ?? $settings['collapse_toggle'] ?? 'yes') === 'yes';
        $close_action = in_array($settings['close_action'] ?? 'collapse', ['collapse', 'dismiss'], true)
            ? $settings['close_action']
            : 'collapse';
        $is_collapsed = $collapsible && $close_action === 'collapse' && (($settings['default_state'] ?? 'open') === 'collapsed');
        $hierarchical = ($settings['hierarchical'] ?? 'yes') === 'yes';
        $smooth_scroll = ($settings['smooth_scroll'] ?? 'yes') === 'yes';
        $active_highlight = ($settings['active_highlight'] ?? 'yes') === 'yes';
        $min_headings = max(1, (int) ($settings['min_headings'] ?? 2));
        $scroll_offset = max(0, (int) ($settings['scroll_offset'] ?? 80));

        $mock_headings = $is_edit ? $this->extract_post_headings($post, $levels) : [];
        $body_id = 'aeo-toc-body-' . $this->get_id();

        $config = [
            'levels'          => $levels,
            'container'       => trim((string) ($settings['container_selector'] ?? '')),
            'exclude'         => trim((string) ($settings['exclude_selector'] ?? '')),
            'minHeadings'     => $min_headings,
            'listStyle'       => $list_style,
            'hierarchical'    => $hierarchical,
            'smoothScroll'    => $smooth_scroll,
            'scrollOffset'    => $scroll_offset,
            'activeHighlight' => $active_highlight,
            'closeAction'     => $close_action,
            'isEditMode'      => $is_edit,
            'emptyMessage'    => (string) ($settings['empty_message'] ?? esc_html__('No headings found in this post.', 'advanced-elementor-addon')),
            'mockHeadings'    => $mock_headings,
        ];

        $wrapper_classes = [
            'aeo-toc-wrapper',
            'aeo-toc-list-' . $list_style,
        ];
        if ($hierarchical) {
            $wrapper_classes[] = 'aeo-toc-hierarchical';
        }
        if ($is_collapsed) {
            $wrapper_classes[] = 'is-collapsed';
        }
        ?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>"
             role="navigation"
             aria-label="<?php echo esc_attr($settings['toc_title'] ?: __('Table of Contents', 'advanced-elementor-addon')); ?>"
             data-toc-config="<?php echo esc_attr(wp_json_encode($config)); ?>">

            <?php if (!empty($settings['toc_title']) || $collapsible) : ?>
                <div class="aeo-toc-header<?php echo ($collapsible && $close_action === 'collapse') ? ' is-collapsible' : ''; ?>">
                    <?php if (!empty($settings['toc_title'])) : ?>
                        <<?php echo esc_html($title_tag); ?> class="aeo-toc-title">
                            <?php echo esc_html($settings['toc_title']); ?>
                        </<?php echo esc_html($title_tag); ?>>
                    <?php endif; ?>

                    <?php if ($collapsible) : ?>
                        <button type="button"
                                class="aeo-toc-close-btn aeo-toc-toggle"
                                aria-expanded="<?php echo $is_collapsed ? 'false' : 'true'; ?>"
                                aria-controls="<?php echo esc_attr($body_id); ?>"
                                aria-label="<?php esc_attr_e('Toggle Table of Contents', 'advanced-elementor-addon'); ?>">
                            <span class="aeo-toc-toggle-icon" aria-hidden="true"></span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div id="<?php echo esc_attr($body_id); ?>" class="aeo-toc-body"<?php echo $is_collapsed ? ' hidden' : ''; ?>></div>
        </div>
        <?php
    }
}
