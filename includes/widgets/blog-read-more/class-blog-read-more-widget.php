<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Read_More_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_read_more';
    }

    public function get_title() {
        return esc_html__('Read More', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['read more', 'button', 'link', 'cta', 'post', 'blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-read-more'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT: BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_button',
            [
                'label' => esc_html__('Button', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'   => esc_html__('Button Text', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Read More', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'open_in_new_tab',
            [
                'label'        => esc_html__('Open in New Tab', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'nofollow',
            [
                'label'        => esc_html__('Add rel="nofollow"', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label'   => esc_html__('Icon', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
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
                'default'   => 'after',
                'condition' => [
                    'selected_icon[value]!' => '',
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
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'default'    => ['size' => 8, 'unit' => 'px'],
                'condition'  => [
                    'selected_icon[value]!' => '',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn' => 'gap: {{SIZE}}{{UNIT}};',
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
                    'stretch' => [
                        'title' => esc_html__('Full Width', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'default'              => 'flex-start',
                'prefix_class'         => 'aeo-brm-align%s-',
                'selectors'            => [
                    '{{WRAPPER}} .aeo-blog-read-more-wrap' => 'justify-content: {{VALUE}};',
                ],
                'selectors_dictionary' => [
                    'stretch' => 'stretch',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => esc_html__('Button', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .aeo-blog-read-more-btn',
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 8, 'max' => 40],
                ],
                'default'    => ['size' => 14, 'unit' => 'px'],
                'condition'  => [
                    'selected_icon[value]!' => '',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-brm-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-brm-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_button_style');

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-brm-icon svg'           => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name'     => 'button_background',
                'types'    => ['classic', 'gradient'],
                'exclude'  => ['image'],
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'color' => [
                        'default' => '#2563eb',
                    ],
                ],
                'selector' => '{{WRAPPER}} .aeo-blog-read-more-btn',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-blog-read-more-btn',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'hover_text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn:hover'             => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-blog-read-more-btn:hover .aeo-brm-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name'     => 'button_hover_background',
                'types'    => ['classic', 'gradient'],
                'exclude'  => ['image'],
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'color' => [
                        'default' => '#1d4ed8',
                    ],
                ],
                'selector' => '{{WRAPPER}} .aeo-blog-read-more-btn:hover',
            ]
        );

        $this->add_control(
            'hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_hover_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-blog-read-more-btn:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'      => 'button_border',
                'selector'  => '{{WRAPPER}} .aeo-blog-read-more-btn',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default'    => [
                    'top'    => 6,
                    'right'  => 6,
                    'bottom' => 6,
                    'left'   => 6,
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'default'    => [
                    'top'    => 10,
                    'right'  => 20,
                    'bottom' => 10,
                    'left'   => 20,
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-read-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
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

        $settings = $this->get_settings_for_display();
        $text     = isset($settings['button_text']) && $settings['button_text'] !== ''
            ? (string) $settings['button_text']
            : esc_html__('Read More', 'advanced-elementor-addon');

        $url = $post->ID > 0 ? get_permalink($post->ID) : '#';
        if (!$url) {
            $url = '#';
        }

        $this->add_render_attribute('btn', 'class', 'aeo-blog-read-more-btn');
        $this->add_render_attribute('btn', 'href', esc_url($url));

        $rel_parts = [];
        if (($settings['open_in_new_tab'] ?? '') === 'yes') {
            $this->add_render_attribute('btn', 'target', '_blank');
            $rel_parts[] = 'noopener';
            $rel_parts[] = 'noreferrer';
        }
        if (($settings['nofollow'] ?? '') === 'yes') {
            $rel_parts[] = 'nofollow';
        }
        if (!empty($rel_parts)) {
            $this->add_render_attribute('btn', 'rel', implode(' ', array_unique($rel_parts)));
        }

        $icon_html = '';
        if (!empty($settings['selected_icon']['value'])) {
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']);
            $rendered = ob_get_clean();
            if ($rendered !== '') {
                $icon_html = '<span class="aeo-brm-icon">' . $rendered . '</span>';
            }
        }

        $icon_pos = ($settings['icon_position'] ?? 'after') === 'before' ? 'before' : 'after';

        echo '<div class="aeo-blog-read-more-wrap">';
        echo '<a ' . $this->get_render_attribute_string('btn') . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        if ($icon_pos === 'before') {
            echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        echo '<span class="aeo-brm-text">' . esc_html($text) . '</span>';
        if ($icon_pos === 'after') {
            echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        echo '</a>';
        echo '</div>';
    }
}
