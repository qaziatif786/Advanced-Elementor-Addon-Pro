<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Updated_Date_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_updated_date';
    }

    public function get_title() {
        return esc_html__('Updated Date', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-history';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['updated', 'modified', 'date', 'time', 'post', 'blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-updated-date'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT: UPDATED DATE & TIME
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_updated_date',
            [
                'label' => esc_html__('Updated Date & Time', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'only_if_modified',
            [
                'label'        => esc_html__('Show Only If Modified', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => esc_html__('Hide when the modified time matches the publish time.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'date_format',
            [
                'label'   => esc_html__('Date / Time Format', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'M j, Y',
                'options' => [
                    'default'      => esc_html__('WordPress Default', 'advanced-elementor-addon'),
                    'F j, Y'       => esc_html__('F j, Y (December 3, 2026)', 'advanced-elementor-addon'),
                    'M j, Y'       => esc_html__('M j, Y (Dec 3, 2026)', 'advanced-elementor-addon'),
                    'Y-m-d'        => esc_html__('Y-m-d (2026-12-03)', 'advanced-elementor-addon'),
                    'd/m/Y'        => esc_html__('d/m/Y (03/12/2026)', 'advanced-elementor-addon'),
                    'F j, Y g:i a' => esc_html__('F j, Y g:i a (Date & Time)', 'advanced-elementor-addon'),
                    'relative'     => esc_html__('Relative (e.g. 2 days ago)', 'advanced-elementor-addon'),
                    'custom'       => esc_html__('Custom PHP Format', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'custom_format',
            [
                'label'       => esc_html__('Custom PHP Date Format', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'F j, Y',
                'description' => esc_html__('Standard PHP date() format, e.g. F j, Y g:i A', 'advanced-elementor-addon'),
                'condition'   => [
                    'date_format' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'prefix_text',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Updated: ', 'advanced-elementor-addon'),
                'placeholder' => esc_html__('e.g. Updated: ', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'suffix_text',
            [
                'label'       => esc_html__('Suffix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. UTC', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label'   => esc_html__('Icon', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-history',
                    'library' => 'fa-solid',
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
                    '{{WRAPPER}} .aeo-blog-updated-date-wrap' => 'justify-content: {{VALUE}};',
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
                'selector' => '{{WRAPPER}} .aeo-blog-updated-date',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#475569',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-updated-date' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'prefix_suffix_color',
            [
                'label'     => esc_html__('Prefix / Suffix Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bud-prefix, {{WRAPPER}} .aeo-bud-suffix' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .aeo-bud-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bud-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .aeo-blog-updated-date' => 'gap: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .aeo-bud-icon'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bud-icon svg' => 'fill: {{VALUE}};',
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
            'section_style_box',
            [
                'label' => esc_html__('Box & Container', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-updated-date' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'box_border',
                'selector' => '{{WRAPPER}} .aeo-blog-updated-date',
            ]
        );

        $this->add_responsive_control(
            'box_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-updated-date' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-updated-date' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function format_date(int $timestamp, string $preset, string $custom_format): string {
        if ($preset === 'relative') {
            return sprintf(
                /* translators: %s: human-readable time difference */
                esc_html__('%s ago', 'advanced-elementor-addon'),
                human_time_diff($timestamp, current_time('timestamp'))
            );
        }

        if ($preset === 'custom' && $custom_format !== '') {
            return date_i18n($custom_format, $timestamp);
        }

        if ($preset === 'default' || $preset === '') {
            return date_i18n(get_option('date_format'), $timestamp);
        }

        return date_i18n($preset, $timestamp);
    }

    protected function render() {
        $post = class_exists(__NAMESPACE__ . '\Loop_Post_Helper')
            ? Loop_Post_Helper::get_current_post()
            : get_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $settings = $this->get_settings_for_display();
        $pub_ts   = strtotime($post->post_date) ?: 0;
        $upd_ts   = strtotime($post->post_modified) ?: ($pub_ts ?: current_time('timestamp'));

        if (($settings['only_if_modified'] ?? 'no') === 'yes' && $upd_ts <= $pub_ts) {
            return;
        }

        $formatted = $this->format_date(
            $upd_ts,
            (string) ($settings['date_format'] ?? 'M j, Y'),
            (string) ($settings['custom_format'] ?? 'F j, Y')
        );

        $icon_html = '';
        if (!empty($settings['selected_icon']['value'])) {
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']);
            $rendered = ob_get_clean();
            if ($rendered !== '') {
                $icon_html = '<span class="aeo-bud-icon">' . $rendered . '</span>';
            }
        }

        $prefix_html = !empty($settings['prefix_text'])
            ? '<span class="aeo-bud-prefix">' . esc_html($settings['prefix_text']) . '</span>'
            : '';
        $suffix_html = !empty($settings['suffix_text'])
            ? '<span class="aeo-bud-suffix">' . esc_html($settings['suffix_text']) . '</span>'
            : '';

        $time_tag = '<time datetime="' . esc_attr(date('c', $upd_ts)) . '">' . esc_html($formatted) . '</time>';

        echo '<div class="aeo-blog-updated-date-wrap">';
        echo '<span class="aeo-blog-updated-date">';
        echo $icon_html . $prefix_html . $time_tag . $suffix_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '</span>';
        echo '</div>';
    }
}
