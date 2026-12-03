<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Reading_Time_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_reading_time';
    }

    public function get_title() {
        return esc_html__('Reading Time', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-clock-o';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['reading time', 'read time', 'duration', 'wpm', 'post', 'blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-reading-time'];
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
                'label' => esc_html__('Reading Time', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'wpm',
            [
                'label'       => esc_html__('Words Per Minute', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'min'         => 50,
                'max'         => 1000,
                'step'        => 10,
                'default'     => 200,
                'description' => esc_html__('Average reading speed used to calculate reading time.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'prefix_text',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. Est. ', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'singular_label',
            [
                'label'   => esc_html__('Singular Label', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('min read', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'plural_label',
            [
                'label'   => esc_html__('Plural Label', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('mins read', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'suffix_text',
            [
                'label'       => esc_html__('Suffix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g.  reading time', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label'   => esc_html__('Icon', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'far fa-clock',
                    'library' => 'fa-regular',
                ],
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label'     => esc_html__('Icon Position', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => [
                    'before' => [
                        'title' => esc_html__('Before', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'after' => [
                        'title' => esc_html__('After', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default'   => 'before',
                'condition' => [
                    'selected_icon[value]!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'   => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-reading-time-wrap' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: TEXT & TYPOGRAPHY
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_text',
            [
                'label' => esc_html__('Text & Typography', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'selector' => '{{WRAPPER}} .aeo-blog-reading-time',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#475569',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-reading-time' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'prefix_suffix_color',
            [
                'label'     => esc_html__('Prefix / Suffix Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-brt-prefix, {{WRAPPER}} .aeo-brt-suffix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: ICON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_icon',
            [
                'label'     => esc_html__('Icon', 'advanced-elementor-addon'),
                'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'selected_icon[value]!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 8, 'max' => 48],
                ],
                'default'    => ['size' => 14, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-brt-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-brt-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
            [
                'label'      => esc_html__('Icon Spacing', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 24],
                ],
                'default'    => ['size' => 6, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-reading-time' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#64748b',
                'selectors' => [
                    '{{WRAPPER}} .aeo-brt-icon'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-brt-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: BADGE / BOX
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_badge',
            [
                'label' => esc_html__('Badge & Container', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'badge_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-reading-time' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'badge_border',
                'selector' => '{{WRAPPER}} .aeo-blog-reading-time',
            ]
        );

        $this->add_responsive_control(
            'badge_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-reading-time' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-reading-time' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'badge_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-blog-reading-time',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $post = class_exists(__NAMESPACE__ . '\Loop_Post_Helper')
            ? Loop_Post_Helper::get_current_post()
            : get_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $settings   = $this->get_settings_for_display();
        $wpm        = max(1, (int) ($settings['wpm'] ?? 200));
        $plain_text = wp_strip_all_tags(strip_shortcodes((string) $post->post_content));
        $word_count = str_word_count($plain_text);
        $minutes    = max(1, (int) ceil($word_count / $wpm));

        $singular = !empty($settings['singular_label']) ? (string) $settings['singular_label'] : esc_html__('min read', 'advanced-elementor-addon');
        $plural   = !empty($settings['plural_label']) ? (string) $settings['plural_label'] : esc_html__('mins read', 'advanced-elementor-addon');
        $label    = $minutes === 1 ? $singular : $plural;

        $icon_html = '';
        if (!empty($settings['selected_icon']['value'])) {
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']);
            $rendered = ob_get_clean();
            if ($rendered !== '') {
                $icon_html = '<span class="aeo-brt-icon">' . $rendered . '</span>';
            }
        }

        $icon_pos    = ($settings['icon_position'] ?? 'before') === 'after' ? 'after' : 'before';
        $prefix_html = !empty($settings['prefix_text']) ? '<span class="aeo-brt-prefix">' . esc_html($settings['prefix_text']) . '</span>' : '';
        $suffix_html = !empty($settings['suffix_text']) ? '<span class="aeo-brt-suffix">' . esc_html($settings['suffix_text']) . '</span>' : '';
        $time_html   = '<span class="aeo-brt-text">' . esc_html($minutes . ' ' . $label) . '</span>';

        echo '<div class="aeo-blog-reading-time-wrap">';
        echo '<span class="aeo-blog-reading-time">';
        if ($icon_pos === 'before') {
            echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        echo $prefix_html . $time_html . $suffix_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        if ($icon_pos === 'after') {
            echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        echo '</span>';
        echo '</div>';
    }
}
