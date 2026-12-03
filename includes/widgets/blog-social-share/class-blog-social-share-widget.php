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

class Blog_Social_Share_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_social_share';
    }

    public function get_title() {
        return esc_html__('Social Share', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-share';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-social-share'];
    }

    public function get_script_depends() {
        return ['aeo-blog-social-share'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT - PLATFORMS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_platforms',
            [
                'label' => esc_html__('Social Platforms', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'share_label',
            [
                'label'       => esc_html__('Share Label', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Share:', 'advanced-elementor-addon'),
                'placeholder' => esc_html__('Share:', 'advanced-elementor-addon'),
            ]
        );

        $platforms = [
            'facebook'  => ['label' => esc_html__('Facebook', 'advanced-elementor-addon'), 'default' => 'yes'],
            'twitter'   => ['label' => esc_html__('X / Twitter', 'advanced-elementor-addon'), 'default' => 'yes'],
            'linkedin'  => ['label' => esc_html__('LinkedIn', 'advanced-elementor-addon'), 'default' => 'yes'],
            'whatsapp'  => ['label' => esc_html__('WhatsApp', 'advanced-elementor-addon'), 'default' => 'yes'],
            'pinterest' => ['label' => esc_html__('Pinterest', 'advanced-elementor-addon'), 'default' => 'no'],
            'telegram'  => ['label' => esc_html__('Telegram', 'advanced-elementor-addon'), 'default' => 'no'],
            'reddit'    => ['label' => esc_html__('Reddit', 'advanced-elementor-addon'), 'default' => 'no'],
            'email'     => ['label' => esc_html__('Email', 'advanced-elementor-addon'), 'default' => 'yes'],
            'copy_link' => ['label' => esc_html__('Copy Link', 'advanced-elementor-addon'), 'default' => 'yes'],
        ];

        foreach ($platforms as $key => $meta) {
            $this->add_control(
                'enable_' . $key,
                [
                    'label'        => $meta['label'],
                    'type'         => Controls_Manager::SWITCHER,
                    'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                    'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                    'return_value' => 'yes',
                    'default'      => $meta['default'],
                ]
            );
        }

        $this->add_control(
            'copied_text',
            [
                'label'     => esc_html__('Copied Feedback Text', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Copied!', 'advanced-elementor-addon'),
                'condition' => [
                    'enable_copy_link' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT - LAYOUT & APPEARANCE
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_appearance',
            [
                'label' => esc_html__('Layout & Appearance', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'view_mode',
            [
                'label'   => esc_html__('View', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'icon_text',
                'options' => [
                    'icon_text' => esc_html__('Icon & Text', 'advanced-elementor-addon'),
                    'icon'      => esc_html__('Icon Only', 'advanced-elementor-addon'),
                    'text'      => esc_html__('Text Only', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'shape',
            [
                'label'   => esc_html__('Shape', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'rounded',
                'options' => [
                    'square'  => esc_html__('Square', 'advanced-elementor-addon'),
                    'rounded' => esc_html__('Rounded', 'advanced-elementor-addon'),
                    'circle'  => esc_html__('Circle', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'color_mode',
            [
                'label'   => esc_html__('Color Scheme', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'official',
                'options' => [
                    'official' => esc_html__('Official Brand Colors', 'advanced-elementor-addon'),
                    'custom'   => esc_html__('Custom Colors', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'open_popup',
            [
                'label'        => esc_html__('Open Share in Popup Window', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_responsive_control(
            'direction',
            [
                'label'     => esc_html__('Direction', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'row',
                'options'   => [
                    'row'    => [
                        'title' => esc_html__('Horizontal', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-stretch',
                    ],
                    'column' => [
                        'title' => esc_html__('Vertical', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-stretch',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-list' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'     => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'flex-start',
                'options'   => [
                    'flex-start'    => ['title' => esc_html__('Left', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-left'],
                    'center'        => ['title' => esc_html__('Center', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-center'],
                    'flex-end'      => ['title' => esc_html__('Right', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-right'],
                    'space-between' => ['title' => esc_html__('Justified', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-justify'],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-wrapper' => 'justify-content: {{VALUE}};',
                    '{{WRAPPER}} .aeo-social-share-list'    => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - LABEL
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_label',
            [
                'label'     => esc_html__('Share Label', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'share_label!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'label_typography',
                'selector' => '{{WRAPPER}} .aeo-social-share-label',
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label'     => esc_html__('Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_spacing',
            [
                'label'      => esc_html__('Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => ['px' => ['min' => 0, 'max' => 50]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - BUTTONS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_buttons',
            [
                'label' => esc_html__('Buttons', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'buttons_gap',
            [
                'label'      => esc_html__('Gap Between Buttons', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => ['px' => ['min' => 0, 'max' => 40]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => ['px' => ['min' => 10, 'max' => 40]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'view_mode!' => 'text',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_size',
            [
                'label'      => esc_html__('Icon-Only Button Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => ['px' => ['min' => 24, 'max' => 80]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-view-icon .aeo-social-share-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'view_mode' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'button_typography',
                'selector'  => '{{WRAPPER}} .aeo-social-share-text',
                'condition' => [
                    'view_mode!' => 'icon',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'button_border',
                'selector' => '{{WRAPPER}} .aeo-social-share-btn',
            ]
        );

        $this->add_responsive_control(
            'button_radius',
            [
                'label'      => esc_html__('Custom Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-social-share-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_button_colors');

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label'     => esc_html__('Text / Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-custom .aeo-social-share-btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'color_mode' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-custom .aeo-social-share-btn' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'color_mode' => 'custom',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_shadow',
                'selector' => '{{WRAPPER}} .aeo-social-share-btn',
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
            'button_hover_color',
            [
                'label'     => esc_html__('Text / Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-custom .aeo-social-share-btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'color_mode' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-custom .aeo-social-share-btn:hover' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'color_mode' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_hover_shadow',
                'selector' => '{{WRAPPER}} .aeo-social-share-btn:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'copied_bg_color',
            [
                'label'     => esc_html__('Copied State Background', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-btn.is-copied' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'enable_copy_link' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'copied_text_color',
            [
                'label'     => esc_html__('Copied State Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-social-share-btn.is-copied' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'enable_copy_link' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Inline crisp SVG icons for each platform.
     */
    protected function get_platform_svg(string $key): string {
        $icons = [
            'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.5-1.5h1.7V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.5v3h2.8v8h3.2z"/></svg>',
            'twitter'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
            'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg>',
            'whatsapp'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.77 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.91-1.26-4.81-4.18-4.96-4.37-.15-.19-1.19-1.58-1.19-3.02 0-1.44.75-2.15 1.02-2.44.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.59.82 2.02.89 2.17.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.29.76 1.25 1.63 2.02 1.12 1 2.07 1.31 2.36 1.46.29.15.46.12.63-.07.17-.19.74-.86.94-1.16.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>',
            'pinterest' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.18-5.01 1.18-5.01s-.3-.6-.3-1.49c0-1.4.81-2.44 1.82-2.44.86 0 1.27.64 1.27 1.41 0 .86-.55 2.15-.83 3.34-.24 1 .5 1.81 1.48 1.81 1.78 0 3.14-1.88 3.14-4.59 0-2.4-1.72-4.08-4.18-4.08-2.85 0-4.52 2.14-4.52 4.35 0 .86.33 1.78.75 2.28.08.1.09.19.07.29-.08.31-.25 1-.28 1.14-.04.18-.15.22-.34.13-1.25-.58-2.03-2.41-2.03-3.88 0-3.16 2.3-6.06 6.62-6.06 3.47 0 6.18 2.48 6.18 5.79 0 3.45-2.18 6.23-5.2 6.23-1.01 0-1.97-.53-2.3-1.15l-.62 2.38c-.23.87-.84 1.96-1.25 2.63.94.29 1.94.45 2.98.45 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>',
            'telegram'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>',
            'reddit'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5.79 11.44c.03.21.05.43.05.65 0 2.69-2.61 4.87-5.84 4.87s-5.84-2.18-5.84-4.87c0-.22.02-.44.05-.65a1.46 1.46 0 0 1-.66-1.22c0-.81.66-1.46 1.46-1.46.39 0 .74.15 1 .4 1-.71 2.36-1.16 3.86-1.21l.73-3.44a.37.37 0 0 1 .44-.28l2.42.51a1.09 1.09 0 1 1-.16.73l-2.13-.45-.64 3.01c1.46.07 2.78.52 3.76 1.21.26-.24.61-.39.99-.39.81 0 1.46.65 1.46 1.46 0 .51-.27.96-.65 1.21zM9.5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm5 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-4.78 3.22c.65.65 1.54.98 2.28.98s1.63-.33 2.28-.98a.38.38 0 0 0-.54-.54c-.5.5-1.2.77-1.74.77-.54 0-1.24-.27-1.74-.77a.38.38 0 0 0-.54.54z"/></svg>',
            'email'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>',
            'copy_link' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
        ];

        return $icons[$key] ?? '';
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post = Loop_Post_Helper::get_current_post();

        $url = ($post && $post->ID > 0) ? get_permalink($post) : home_url('/');
        $title = $post ? get_the_title($post) : get_bloginfo('name');
        $image = ($post && $post->ID > 0 && has_post_thumbnail($post->ID))
            ? get_the_post_thumbnail_url($post->ID, 'large')
            : '';

        $encoded_url = rawurlencode((string) $url);
        $encoded_title = rawurlencode((string) $title);
        $encoded_img = rawurlencode((string) $image);

        $platforms = [
            'facebook'  => [
                'label' => esc_html__('Facebook', 'advanced-elementor-addon'),
                'href'  => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url,
                'popup' => true,
            ],
            'twitter'   => [
                'label' => esc_html__('X', 'advanced-elementor-addon'),
                'href'  => 'https://twitter.com/intent/tweet?url=' . $encoded_url . '&text=' . $encoded_title,
                'popup' => true,
            ],
            'linkedin'  => [
                'label' => esc_html__('LinkedIn', 'advanced-elementor-addon'),
                'href'  => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded_url,
                'popup' => true,
            ],
            'whatsapp'  => [
                'label' => esc_html__('WhatsApp', 'advanced-elementor-addon'),
                'href'  => 'https://api.whatsapp.com/send?text=' . $encoded_title . '%20' . $encoded_url,
                'popup' => true,
            ],
            'pinterest' => [
                'label' => esc_html__('Pinterest', 'advanced-elementor-addon'),
                'href'  => 'https://pinterest.com/pin/create/button/?url=' . $encoded_url . '&description=' . $encoded_title . ($encoded_img ? '&media=' . $encoded_img : ''),
                'popup' => true,
            ],
            'telegram'  => [
                'label' => esc_html__('Telegram', 'advanced-elementor-addon'),
                'href'  => 'https://t.me/share/url?url=' . $encoded_url . '&text=' . $encoded_title,
                'popup' => true,
            ],
            'reddit'    => [
                'label' => esc_html__('Reddit', 'advanced-elementor-addon'),
                'href'  => 'https://www.reddit.com/submit?url=' . $encoded_url . '&title=' . $encoded_title,
                'popup' => true,
            ],
            'email'     => [
                'label' => esc_html__('Email', 'advanced-elementor-addon'),
                'href'  => 'mailto:?subject=' . $encoded_title . '&body=' . $encoded_url,
                'popup' => false,
            ],
            'copy_link' => [
                'label' => esc_html__('Copy Link', 'advanced-elementor-addon'),
                'href'  => '#',
                'popup' => false,
            ],
        ];

        $view_mode = in_array($settings['view_mode'] ?? 'icon_text', ['icon_text', 'icon', 'text'], true)
            ? $settings['view_mode']
            : 'icon_text';
        $shape = in_array($settings['shape'] ?? 'rounded', ['square', 'rounded', 'circle'], true)
            ? $settings['shape']
            : 'rounded';
        $color_mode = ($settings['color_mode'] ?? 'official') === 'custom' ? 'custom' : 'official';
        $open_popup = ($settings['open_popup'] ?? 'yes') === 'yes';
        $copied_text = !empty($settings['copied_text']) ? $settings['copied_text'] : esc_html__('Copied!', 'advanced-elementor-addon');

        $wrapper_classes = [
            'aeo-social-share-wrapper',
            'aeo-social-share-view-' . $view_mode,
            'aeo-social-share-shape-' . $shape,
            'aeo-social-share-' . $color_mode,
        ];
        ?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>">
            <?php if (!empty($settings['share_label'])) : ?>
                <span class="aeo-social-share-label"><?php echo esc_html($settings['share_label']); ?></span>
            <?php endif; ?>

            <div class="aeo-social-share-list">
                <?php
                foreach ($platforms as $key => $data) :
                    if (($settings['enable_' . $key] ?? '') !== 'yes') {
                        continue;
                    }
                    $is_copy = ($key === 'copy_link');
                    $btn_classes = 'aeo-social-share-btn aeo-social-platform-' . $key;
                    if ($is_copy) :
                        ?>
                        <button type="button"
                                class="<?php echo esc_attr($btn_classes); ?>"
                                data-copy-url="<?php echo esc_url($url); ?>"
                                data-copied-text="<?php echo esc_attr($copied_text); ?>"
                                data-original-text="<?php echo esc_attr($data['label']); ?>"
                                aria-label="<?php echo esc_attr($data['label']); ?>">
                            <?php if ($view_mode !== 'text') : ?>
                                <span class="aeo-social-share-icon"><?php echo $this->get_platform_svg($key); ?></span>
                            <?php endif; ?>
                            <?php if ($view_mode !== 'icon') : ?>
                                <span class="aeo-social-share-text"><?php echo esc_html($data['label']); ?></span>
                            <?php endif; ?>
                        </button>
                    <?php else : ?>
                        <a class="<?php echo esc_attr($btn_classes); ?>"
                           href="<?php echo esc_url($data['href']); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           data-popup="<?php echo ($open_popup && $data['popup']) ? 'yes' : 'no'; ?>"
                           aria-label="<?php echo esc_attr($data['label']); ?>">
                            <?php if ($view_mode !== 'text') : ?>
                                <span class="aeo-social-share-icon"><?php echo $this->get_platform_svg($key); ?></span>
                            <?php endif; ?>
                            <?php if ($view_mode !== 'icon') : ?>
                                <span class="aeo-social-share-text"><?php echo esc_html($data['label']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php
                    endif;
                endforeach;
                ?>
            </div>
        </div>
        <?php
    }
}
