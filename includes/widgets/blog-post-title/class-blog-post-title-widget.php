<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Post_Title_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_post_title';
    }

    public function get_title() {
        return esc_html__('Post Title', 'advanced-elementor-addon');
    }

    public function get_description() {
        return esc_html__('Display the current post title dynamically with custom HTML tag, prefix/suffix text, and full typography styling.', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-post-title';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-post-title'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: TITLE SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__('Post Title', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'html_tag',
            [
                'label'   => esc_html__('HTML Tag', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'h2',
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
            'link_to_post',
            [
                'label'        => esc_html__('Link to Post', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'open_new_tab',
            [
                'label'        => esc_html__('Open in New Tab', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'link_to_post' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'prefix_text',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. Featured: ', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'suffix_text',
            [
                'label'       => esc_html__('Suffix Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. [Guide]', 'advanced-elementor-addon'),
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__('Justified', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: TITLE
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__('Title', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .aeo-bpt-title',
            ]
        );

        $this->start_controls_tabs('tabs_title_colors');

        $this->start_controls_tab(
            'tab_title_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-title'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpt-title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-title' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'     => 'title_text_shadow',
                'selector' => '{{WRAPPER}} .aeo-bpt-title',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_title_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-title:hover'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpt-title:hover a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-title:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'     => 'title_hover_text_shadow',
                'selector' => '{{WRAPPER}} .aeo-bpt-title:hover',
            ]
        );

        $this->add_control(
            'hover_transition',
            [
                'label'     => esc_html__('Transition Duration (ms)', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => ['min' => 0, 'max' => 1500, 'step' => 50],
                ],
                'default'   => [
                    'size' => 250,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-title, {{WRAPPER}} .aeo-bpt-title a' => 'transition-duration: {{SIZE}}ms;',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'title_border',
                'selector'  => '{{WRAPPER}} .aeo-bpt-title',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'title_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpt-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpt-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpt-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: PREFIX & SUFFIX
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_affixes',
            [
                'label' => esc_html__('Prefix & Suffix', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'prefix_color',
            [
                'label'     => esc_html__('Prefix Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'prefix_typography',
                'label'    => esc_html__('Prefix Typography', 'advanced-elementor-addon'),
                'selector' => '{{WRAPPER}} .aeo-bpt-prefix',
            ]
        );

        $this->add_responsive_control(
            'prefix_spacing',
            [
                'label'      => esc_html__('Prefix Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 40],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpt-prefix' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'suffix_color',
            [
                'label'     => esc_html__('Suffix Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpt-suffix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'suffix_typography',
                'label'    => esc_html__('Suffix Typography', 'advanced-elementor-addon'),
                'selector' => '{{WRAPPER}} .aeo-bpt-suffix',
            ]
        );

        $this->add_responsive_control(
            'suffix_spacing',
            [
                'label'      => esc_html__('Suffix Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 40],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpt-suffix' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post     = Loop_Post_Helper::get_current_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p'];
        $tag          = in_array($settings['html_tag'] ?? 'h2', $allowed_tags, true) ? $settings['html_tag'] : 'h2';

        $title_text = ($post->ID > 0) ? get_the_title($post) : $post->post_title;
        $prefix     = $settings['prefix_text'] ?? '';
        $suffix     = $settings['suffix_text'] ?? '';

        $content_html = '';
        if ('' !== $prefix) {
            $content_html .= '<span class="aeo-bpt-prefix">' . esc_html($prefix) . '</span>';
        }
        $content_html .= '<span class="aeo-bpt-text">' . esc_html($title_text) . '</span>';
        if ('' !== $suffix) {
            $content_html .= '<span class="aeo-bpt-suffix">' . esc_html($suffix) . '</span>';
        }

        if ('yes' === ($settings['link_to_post'] ?? 'yes')) {
            $permalink   = ($post->ID > 0) ? get_permalink($post) : home_url('/');
            $target_attr = ('yes' === ($settings['open_new_tab'] ?? '')) ? ' target="_blank" rel="noopener noreferrer"' : '';
            $content_html = '<a class="aeo-bpt-link" href="' . esc_url($permalink) . '"' . $target_attr . '>' . $content_html . '</a>';
        }

        echo '<div class="aeo-bpt-wrapper">';
        echo '<' . $tag . ' class="aeo-bpt-title">' . $content_html . '</' . $tag . '>';
        echo '</div>';
    }
}
