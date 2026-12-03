<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Post_Author_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_post_author';
    }

    public function get_title() {
        return esc_html__('Post Author', 'advanced-elementor-addon');
    }

    public function get_description() {
        return esc_html__('Display post author avatar or 2-character initials badge, optional icon, name, prefix, bio, and archive link.', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-post-author'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: AUTHOR SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_author',
            [
                'label' => esc_html__('Author Settings', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'layout',
            [
                'label'   => esc_html__('Layout', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'row',
                'options' => [
                    'row' => [
                        'title' => esc_html__('Row (Inline)', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'column' => [
                        'title' => esc_html__('Column (Stacked)', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'flex-start',
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Start', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('End', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-wrapper' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'vertical_align',
            [
                'label'     => esc_html__('Vertical Align', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'center',
                'options'   => [
                    'flex-start' => [
                        'title' => esc_html__('Top', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__('Middle', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Bottom', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-bottom',
                    ],
                ],
                'condition' => [
                    'layout' => 'row',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'show_avatar',
            [
                'label'        => esc_html__('Show Avatar / Initials', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'avatar_mode',
            [
                'label'     => esc_html__('Avatar Mode', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'auto',
                'options'   => [
                    'auto'     => esc_html__('Avatar with 2-Char Initials Fallback', 'advanced-elementor-addon'),
                    'initials' => esc_html__('Always 2-Char Initials Badge', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_avatar' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_size',
            [
                'label'      => esc_html__('Avatar Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min' => 20, 'max' => 200],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 48,
                ],
                'condition'  => [
                    'show_avatar' => 'yes',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-avatar-wrap' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bpa-initials'    => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'show_icon',
            [
                'label'        => esc_html__('Show Icon', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'author_icon',
            [
                'label'     => esc_html__('Icon', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::ICONS,
                'default'   => [
                    'value'   => 'fas fa-user',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_icon' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label'     => esc_html__('Icon Position', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'before_name',
                'options'   => [
                    'before_name'  => esc_html__('Before Name', 'advanced-elementor-addon'),
                    'after_name'   => esc_html__('After Name', 'advanced-elementor-addon'),
                    'avatar_badge' => esc_html__('Badge on Avatar', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_icon' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_name',
            [
                'label'        => esc_html__('Show Author Name', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'name_display',
            [
                'label'     => esc_html__('Name Display', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'full_name',
                'options'   => [
                    'display_name' => esc_html__('Display Name', 'advanced-elementor-addon'),
                    'full_name'    => esc_html__('Full Name (First + Last)', 'advanced-elementor-addon'),
                    'first_name'   => esc_html__('First Name', 'advanced-elementor-addon'),
                    'last_name'    => esc_html__('Last Name', 'advanced-elementor-addon'),
                    'nickname'     => esc_html__('Nickname', 'advanced-elementor-addon'),
                    'username'     => esc_html__('Username', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'name_tag',
            [
                'label'     => esc_html__('Name HTML Tag', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'span',
                'options'   => [
                    'span' => 'span',
                    'div'  => 'div',
                    'p'    => 'p',
                    'h3'   => 'H3',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                ],
                'condition' => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'prefix_text',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'By ',
                'placeholder' => esc_html__('e.g. By ', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_bio',
            [
                'label'        => esc_html__('Show Author Bio', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'show_custom_text',
            [
                'label'        => esc_html__('Show Custom Text', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'custom_text',
            [
                'label'       => esc_html__('Custom Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => '',
                'placeholder' => esc_html__('e.g. Verified Contributor', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_custom_text' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'link_to',
            [
                'label'     => esc_html__('Link', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'archive',
                'options'   => [
                    'none'    => esc_html__('None', 'advanced-elementor-addon'),
                    'archive' => esc_html__('Author Archive', 'advanced-elementor-addon'),
                    'website' => esc_html__('Author Website', 'advanced-elementor-addon'),
                ],
                'separator' => 'before',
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
                    'link_to!' => 'none',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: CONTAINER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_container',
            [
                'label' => esc_html__('Container', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_gap',
            [
                'label'      => esc_html__('Gap Between Avatar & Text', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 12,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'selector' => '{{WRAPPER}} .aeo-bpa-container',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'container_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-bpa-container',
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: AVATAR & 2-CHAR INITIALS BADGE
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_avatar',
            [
                'label'     => esc_html__('Avatar & Initials Badge', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_avatar' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default'    => [
                    'top'      => 50,
                    'right'    => 50,
                    'bottom'   => 50,
                    'left'     => 50,
                    'unit'     => '%',
                    'isLinked' => true,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-avatar-img, {{WRAPPER}} .aeo-bpa-initials' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'avatar_border',
                'selector' => '{{WRAPPER}} .aeo-bpa-avatar-img, {{WRAPPER}} .aeo-bpa-initials',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'avatar_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-bpa-avatar-img, {{WRAPPER}} .aeo-bpa-initials',
            ]
        );

        $this->add_control(
            'heading_initials_style',
            [
                'label'     => esc_html__('2-Char Initials Badge', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'initials_bg_color',
            [
                'label'     => esc_html__('Badge Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#4f46e5',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-initials' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'initials_text_color',
            [
                'label'     => esc_html__('Badge Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-initials' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'initials_typography',
                'selector' => '{{WRAPPER}} .aeo-bpa-initials',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: ICON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_icon',
            [
                'label'     => esc_html__('Icon', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_icon' => 'yes',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_icon_colors');

        $this->start_controls_tab(
            'tab_icon_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-icon'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpa-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_icon_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-container:hover .aeo-bpa-icon'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpa-container:hover .aeo-bpa-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-container:hover .aeo-bpa-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 8, 'max' => 64],
                ],
                'separator'  => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bpa-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
            [
                'label'      => esc_html__('Icon Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-name-row' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'icon_border',
                'selector' => '{{WRAPPER}} .aeo-bpa-icon',
            ]
        );

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: NAME & PREFIX
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_name',
            [
                'label'     => esc_html__('Author Name & Prefix', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .aeo-bpa-name',
            ]
        );

        $this->start_controls_tabs('tabs_name_colors');

        $this->start_controls_tab(
            'tab_name_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label'     => esc_html__('Name Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-name'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpa-name a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_name_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'name_hover_color',
            [
                'label'     => esc_html__('Name Hover Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-name:hover'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpa-name a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
            'prefix_color',
            [
                'label'     => esc_html__('Prefix Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'prefix_typography',
                'label'    => esc_html__('Prefix Typography', 'advanced-elementor-addon'),
                'selector' => '{{WRAPPER}} .aeo-bpa-prefix',
            ]
        );

        $this->add_responsive_control(
            'name_bottom_spacing',
            [
                'label'      => esc_html__('Bottom Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 40],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-name-row' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: BIO
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_bio',
            [
                'label'     => esc_html__('Author Bio', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_bio' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'bio_typography',
                'selector' => '{{WRAPPER}} .aeo-bpa-bio',
            ]
        );

        $this->add_control(
            'bio_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-bio' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bio_max_width',
            [
                'label'      => esc_html__('Max Width', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range'      => [
                    'px' => ['min' => 100, 'max' => 1000],
                    '%'  => ['min' => 10, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-bio' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: CUSTOM TEXT
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_custom_text',
            [
                'label'     => esc_html__('Custom Text', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_custom_text' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'custom_text_typography',
                'selector' => '{{WRAPPER}} .aeo-bpa-custom-text',
            ]
        );

        $this->add_control(
            'custom_text_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-custom-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'custom_text_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpa-custom-text' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'custom_text_border',
                'selector' => '{{WRAPPER}} .aeo-bpa-custom-text',
            ]
        );

        $this->add_responsive_control(
            'custom_text_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-custom-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_text_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-custom-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_text_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpa-custom-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        $author_id = (int) $post->post_author;
        if ($author_id <= 0 && $post->ID > 0) {
            $author_id = (int) get_post_field('post_author', $post->ID);
        }

        $user         = ($author_id > 0) ? get_userdata($author_id) : false;
        $display_name = '';
        $bio          = '';
        $archive_url  = home_url('/');
        $website_url  = '';

        if ($user instanceof \WP_User) {
            $name_display = $settings['name_display'] ?? 'full_name';
            $first_name   = trim((string) ($user->first_name ?: get_the_author_meta('first_name', $author_id)));
            $last_name    = trim((string) ($user->last_name ?: get_the_author_meta('last_name', $author_id)));
            $full_name    = trim($first_name . ' ' . $last_name);
            $nickname     = trim((string) ($user->nickname ?: get_the_author_meta('nickname', $author_id)));
            $disp_name    = trim((string) ($user->display_name ?: get_the_author_meta('display_name', $author_id)));
            $username     = trim((string) $user->user_login);

            switch ($name_display) {
                case 'full_name':
                    $display_name = $full_name;
                    break;
                case 'first_name':
                    $display_name = $first_name;
                    break;
                case 'last_name':
                    $display_name = $last_name;
                    break;
                case 'nickname':
                    $display_name = $nickname;
                    break;
                case 'username':
                    $display_name = $username;
                    break;
                case 'display_name':
                default:
                    $display_name = $disp_name;
                    break;
            }

            if ('' === $display_name) {
                foreach ([$disp_name, $full_name, $nickname, (string) $user->user_nicename, $username] as $candidate) {
                    if ('' !== trim($candidate)) {
                        $display_name = trim($candidate);
                        break;
                    }
                }
            }

            $bio         = (string) get_the_author_meta('description', $author_id);
            $archive_url = get_author_posts_url($author_id);
            $website_url = (string) $user->user_url;
        }

        if ('' === $display_name) {
            $display_name = esc_html__('Alex Morgan', 'advanced-elementor-addon');
            if ('' === $bio) {
                $bio = esc_html__('Senior Editor & Content Strategist sharing practical insights and guides.', 'advanced-elementor-addon');
            }
        }

        $initials    = Loop_Post_Helper::get_author_initials($display_name);
        $link_to     = $settings['link_to'] ?? 'archive';
        $link_url    = '';
        if ('archive' === $link_to) {
            $link_url = $archive_url;
        } elseif ('website' === $link_to && !empty($website_url)) {
            $link_url = $website_url;
        }
        $target_attr = ('yes' === ($settings['open_new_tab'] ?? '')) ? ' target="_blank" rel="noopener noreferrer"' : '';

        $show_avatar   = ('yes' === ($settings['show_avatar'] ?? 'yes'));
        $avatar_mode   = $settings['avatar_mode'] ?? 'auto';
        $avatar_size   = !empty($settings['avatar_size']['size']) ? (int) $settings['avatar_size']['size'] : 48;
        $show_icon     = ('yes' === ($settings['show_icon'] ?? '')) && !empty($settings['author_icon']['value']);
        $icon_position = $settings['icon_position'] ?? 'before_name';
        $show_name        = ('yes' === ($settings['show_name'] ?? 'yes'));
        $show_bio         = ('yes' === ($settings['show_bio'] ?? '')) && '' !== trim((string) $bio);
        $custom_text      = (string) ($settings['custom_text'] ?? '');
        $show_custom_text = ('yes' === ($settings['show_custom_text'] ?? '')) && '' !== trim($custom_text);

        $allowed_tags = ['span', 'div', 'p', 'h3', 'h4', 'h5', 'h6'];
        $name_tag     = in_array($settings['name_tag'] ?? 'span', $allowed_tags, true) ? $settings['name_tag'] : 'span';

        $render_icon = function ($extra_class = '') use ($settings) {
            ob_start();
            echo '<span class="aeo-bpa-icon ' . esc_attr($extra_class) . '" aria-hidden="true">';
            Icons_Manager::render_icon($settings['author_icon'], ['aria-hidden' => 'true']);
            echo '</span>';
            return ob_get_clean();
        };

        echo '<div class="aeo-bpa-wrapper">';
        echo '<div class="aeo-bpa-container">';

        if ($show_avatar) {
            echo '<div class="aeo-bpa-avatar-wrap">';
            $avatar_inner = '';
            $avatar_url   = '';

            if ('auto' === $avatar_mode && $user) {
                $avatar_url = get_avatar_url($author_id, [
                    'size'    => max(64, $avatar_size * 2),
                    'default' => '404',
                ]);
            }

            if (!empty($avatar_url)) {
                $avatar_inner .= sprintf(
                    '<img class="aeo-bpa-avatar-img" src="%s" alt="%s" loading="lazy" onerror="this.style.display=\'none\';if(this.nextElementSibling){this.nextElementSibling.style.display=\'inline-flex\';}" />',
                    esc_url($avatar_url),
                    esc_attr($display_name)
                );
                $avatar_inner .= '<span class="aeo-bpa-initials" style="display:none;" aria-hidden="true">' . esc_html($initials) . '</span>';
            } else {
                $avatar_inner .= '<span class="aeo-bpa-initials">' . esc_html($initials) . '</span>';
            }

            if (!empty($link_url)) {
                echo '<a class="aeo-bpa-avatar-link" href="' . esc_url($link_url) . '"' . $target_attr . '>' . $avatar_inner . '</a>';
            } else {
                echo $avatar_inner;
            }

            if ($show_icon && 'avatar_badge' === $icon_position) {
                echo $render_icon('aeo-bpa-icon-badge');
            }
            echo '</div>';
        }

        if ($show_name || $show_bio || $show_custom_text || ($show_icon && 'avatar_badge' !== $icon_position)) {
            echo '<div class="aeo-bpa-info">';

            if ($show_name || ($show_icon && 'avatar_badge' !== $icon_position)) {
                echo '<div class="aeo-bpa-name-row">';

                if ($show_icon && 'before_name' === $icon_position) {
                    echo $render_icon('aeo-bpa-icon-inline');
                }

                if ($show_name) {
                    $prefix = $settings['prefix_text'] ?? '';
                    if ('' !== $prefix) {
                        echo '<span class="aeo-bpa-prefix">' . esc_html($prefix) . '</span>';
                    }

                    $name_inner = esc_html($display_name);
                    if (!empty($link_url)) {
                        $name_inner = '<a class="aeo-bpa-name-link" href="' . esc_url($link_url) . '"' . $target_attr . '>' . $name_inner . '</a>';
                    }
                    echo '<' . $name_tag . ' class="aeo-bpa-name">' . $name_inner . '</' . $name_tag . '>';
                }

                if ($show_icon && 'after_name' === $icon_position) {
                    echo $render_icon('aeo-bpa-icon-inline');
                }

                echo '</div>';
            }

            if ($show_bio) {
                echo '<div class="aeo-bpa-bio">' . wp_kses_post(wpautop($bio)) . '</div>';
            }

            if ($show_custom_text) {
                echo '<div class="aeo-bpa-custom-text">' . wp_kses_post($custom_text) . '</div>';
            }

            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    }
}
