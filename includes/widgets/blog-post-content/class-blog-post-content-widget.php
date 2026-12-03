<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Post_Content_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_post_content';
    }

    public function get_title() {
        return esc_html__('Post Content', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-post-content';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['content', 'excerpt', 'body', 'text', 'post', 'blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-post-content'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT: SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'content_mode',
            [
                'label'   => esc_html__('Display Mode', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'full',
                'options' => [
                    'full'    => esc_html__('Full Content', 'advanced-elementor-addon'),
                    'excerpt' => esc_html__('Excerpt / Trimmed', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'use_post_excerpt',
            [
                'label'        => esc_html__('Prefer Manual Excerpt', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => esc_html__('Use the post excerpt if set, otherwise trim the post content.', 'advanced-elementor-addon'),
                'condition'    => ['content_mode' => 'excerpt'],
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label'     => esc_html__('Word Count', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'min'       => 5,
                'max'       => 300,
                'default'   => 30,
                'condition' => ['content_mode' => 'excerpt'],
            ]
        );

        $this->add_control(
            'excerpt_ellipsis',
            [
                'label'     => esc_html__('Ellipsis', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => '...',
                'condition' => ['content_mode' => 'excerpt'],
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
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
                    '{{WRAPPER}} .aeo-blog-post-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: TYPOGRAPHY & COLORS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_typography',
            [
                'label' => esc_html__('Typography & Colors', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'content_typography',
                'selector' => '{{WRAPPER}} .aeo-blog-post-content, {{WRAPPER}} .aeo-blog-post-content p',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#334155',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-content, {{WRAPPER}} .aeo-blog-post-content p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_link_colors');

        $this->start_controls_tab(
            'tab_link_normal',
            [
                'label' => esc_html__('Link Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'link_color',
            [
                'label'     => esc_html__('Link Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-content a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_link_hover',
            [
                'label' => esc_html__('Link Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'link_hover_color',
            [
                'label'     => esc_html__('Link Hover Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#1d4ed8',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-content a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'paragraph_spacing',
            [
                'label'      => esc_html__('Paragraph Spacing', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'default'    => ['size' => 16, 'unit' => 'px'],
                'separator'  => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-content p'            => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-blog-post-content p:last-child' => 'margin-bottom: 0;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: CONTAINER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_container',
            [
                'label' => esc_html__('Container', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name'     => 'container_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-blog-post-content',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'selector' => '{{WRAPPER}} .aeo-blog-post-content',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        static $rendering_posts = [];

        $post = class_exists(__NAMESPACE__ . '\Loop_Post_Helper')
            ? Loop_Post_Helper::get_current_post()
            : get_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $settings = $this->get_settings_for_display();
        $mode     = $settings['content_mode'] ?? 'full';

        echo '<div class="aeo-blog-post-content aeo-bpc-mode-' . esc_attr($mode) . '">';

        if ($mode === 'excerpt') {
            $word_limit = max(1, (int) ($settings['excerpt_length'] ?? 30));
            $ellipsis   = isset($settings['excerpt_ellipsis']) ? (string) $settings['excerpt_ellipsis'] : '...';
            $raw_text   = '';

            if (($settings['use_post_excerpt'] ?? 'yes') === 'yes' && !empty($post->post_excerpt)) {
                $raw_text = $post->post_excerpt;
            } else {
                $raw_text = $post->post_content;
            }

            $raw_text = strip_shortcodes($raw_text);
            $trimmed  = wp_trim_words(wp_strip_all_tags($raw_text), $word_limit, $ellipsis);
            echo '<p>' . esc_html($trimmed) . '</p>';
        } else {
            // Prevent infinite recursion when rendering the active post's own content
            if ($post->ID > 0 && isset($rendering_posts[$post->ID])) {
                echo '</div>';
                return;
            }

            if ($post->ID > 0) {
                $rendering_posts[$post->ID] = true;
            }

            $content = apply_filters('the_content', $post->post_content);
            $content = str_replace(']]>', ']]&gt;', $content);

            if ($post->ID > 0) {
                unset($rendering_posts[$post->ID]);
            }

            echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }

        echo '</div>';
    }
}
