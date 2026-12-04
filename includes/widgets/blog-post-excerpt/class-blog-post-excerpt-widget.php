<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Post_Excerpt_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_post_excerpt';
    }

    public function get_title() {
        return esc_html__('Post Excerpt', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-post-excerpt';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['excerpt', 'summary', 'description', 'post', 'blog', 'loop'];
    }

    public function get_style_depends() {
        return ['aeo-blog-post-excerpt'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT: EXCERPT SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_excerpt',
            [
                'label' => esc_html__('Excerpt', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'trim_type',
            [
                'label'   => esc_html__('Trim By', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'words',
                'options' => [
                    'words' => esc_html__('Words', 'advanced-elementor-addon'),
                    'chars' => esc_html__('Characters', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label'   => esc_html__('Length', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 1000,
                'default' => 25,
            ]
        );

        $this->add_control(
            'more_text',
            [
                'label'   => esc_html__('Ellipsis / More Text', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '...',
            ]
        );

        $this->add_control(
            'trim_manual_excerpt',
            [
                'label'        => esc_html__('Trim Manual Excerpt', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => esc_html__('Apply length limit even when the post has a custom manual excerpt.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'html_tag',
            [
                'label'   => esc_html__('HTML Tag', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'p',
                'options' => [
                    'p'    => 'p',
                    'div'  => 'div',
                    'span' => 'span',
                ],
            ]
        );

        $this->add_control(
            'prefix_text',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. Summary: ', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'suffix_text',
            [
                'label'       => esc_html__('Suffix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
            ]
        );

        $this->add_control(
            'link_to_post',
            [
                'label'        => esc_html__('Link to Post', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: TYPOGRAPHY & COLORS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_excerpt',
            [
                'label' => esc_html__('Excerpt', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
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
                    '{{WRAPPER}} .aeo-blog-post-excerpt' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'selector' => '{{WRAPPER}} .aeo-blog-post-excerpt, {{WRAPPER}} .aeo-blog-post-excerpt a',
            ]
        );

        $this->start_controls_tabs('tabs_text_colors');

        $this->start_controls_tab(
            'tab_text_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#475569',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-excerpt, {{WRAPPER}} .aeo-blog-post-excerpt a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_text_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'text_hover_color',
            [
                'label'     => esc_html__('Text Hover Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-excerpt:hover, {{WRAPPER}} .aeo-blog-post-excerpt a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'prefix_suffix_color',
            [
                'label'     => esc_html__('Prefix / Suffix Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpe-prefix, {{WRAPPER}} .aeo-bpe-suffix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: CONTAINER / BOX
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
                'selector' => '{{WRAPPER}} .aeo-blog-post-excerpt',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'selector' => '{{WRAPPER}} .aeo-blog-post-excerpt',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-excerpt' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .aeo-blog-post-excerpt' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .aeo-blog-post-excerpt' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Trim plain text by words or characters.
     */
    private function trim_text(string $text, string $trim_type, int $length, string $more): string {
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($text === '') {
            return '';
        }

        if ($trim_type === 'chars') {
            if (function_exists('mb_strlen') && function_exists('mb_substr')) {
                if (mb_strlen($text, 'UTF-8') <= $length) {
                    return $text;
                }
                return rtrim(mb_substr($text, 0, $length, 'UTF-8')) . $more;
            }
            if (strlen($text) <= $length) {
                return $text;
            }
            return rtrim(substr($text, 0, $length)) . $more;
        }

        return wp_trim_words($text, $length, $more);
    }

    protected function render() {
        $post = class_exists(__NAMESPACE__ . '\Loop_Post_Helper')
            ? Loop_Post_Helper::get_current_post()
            : get_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $settings          = $this->get_settings_for_display();
        $has_manual        = trim((string) $post->post_excerpt) !== '';
        $raw_source        = $has_manual ? (string) $post->post_excerpt : (string) $post->post_content;
        $clean_text        = wp_strip_all_tags(strip_shortcodes($raw_source));
        $trim_type         = ($settings['trim_type'] ?? 'words') === 'chars' ? 'chars' : 'words';
        $length            = max(1, (int) ($settings['excerpt_length'] ?? 25));
        $more_text         = isset($settings['more_text']) ? (string) $settings['more_text'] : '...';
        $should_trim       = !$has_manual || (($settings['trim_manual_excerpt'] ?? 'yes') === 'yes');

        $excerpt = $should_trim
            ? $this->trim_text($clean_text, $trim_type, $length, $more_text)
            : trim(preg_replace('/\s+/u', ' ', $clean_text));

        if ($excerpt === '') {
            return;
        }

        $allowed_tags = ['p', 'div', 'span'];
        $tag          = in_array($settings['html_tag'] ?? 'p', $allowed_tags, true) ? $settings['html_tag'] : 'p';

        $prefix_html = !empty($settings['prefix_text'])
            ? '<span class="aeo-bpe-prefix">' . esc_html($settings['prefix_text']) . '</span>'
            : '';
        $suffix_html = !empty($settings['suffix_text'])
            ? '<span class="aeo-bpe-suffix">' . esc_html($settings['suffix_text']) . '</span>'
            : '';

        $body_html = $prefix_html . esc_html($excerpt) . $suffix_html;

        if (($settings['link_to_post'] ?? '') === 'yes') {
            $url = $post->ID > 0 ? get_permalink($post->ID) : '#';
            if (!$url) {
                $url = '#';
            }
            $body_html = '<a href="' . esc_url($url) . '">' . $body_html . '</a>';
        }

        printf(
            '<%1$s class="aeo-blog-post-excerpt">%2$s</%1$s>',
            esc_attr($tag),
            $body_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        );
    }
}
