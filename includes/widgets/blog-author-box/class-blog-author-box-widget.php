<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Author_Box_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_author_box';
    }

    public function get_title() {
        return esc_html__('Author Box', 'advanced-elementor-addon');
    }

    public function get_description() {
        return esc_html__('Display a rich author box card with avatar or initials, custom Written By label, author name, bio, and View All Posts button.', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-user-circle-o';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-author-box'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: LAYOUT & AVATAR
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_layout_avatar',
            [
                'label' => esc_html__('Layout & Avatar', 'advanced-elementor-addon'),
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
                        'title' => esc_html__('Row (Side by Side)', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'column' => [
                        'title' => esc_html__('Column (Stacked)', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-card' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'vertical_align',
            [
                'label'     => esc_html__('Vertical Alignment', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'flex-start',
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
                    '{{WRAPPER}} .aeo-bab-card' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'column_align',
            [
                'label'     => esc_html__('Horizontal Alignment', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'flex-start',
                'options'   => [
                    'flex-start' => [
                        'title' => esc_html__('Start', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('End', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'condition' => [
                    'layout' => 'column',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-card' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'text_align',
            [
                'label'   => esc_html__('Text Alignment', 'advanced-elementor-addon'),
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
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-content' => 'text-align: {{VALUE}};',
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
                'label'     => esc_html__('Display Mode', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'auto',
                'options'   => [
                    'auto'       => esc_html__('Auto (Avatar with Initials Fallback)', 'advanced-elementor-addon'),
                    'avatar'     => esc_html__('Avatar Only', 'advanced-elementor-addon'),
                    'initials_2' => esc_html__('Initials Only (First 2 Chars)', 'advanced-elementor-addon'),
                    'initials_1' => esc_html__('Initials Only (First 1 Char)', 'advanced-elementor-addon'),
                    'icon'       => esc_html__('Icon', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_avatar' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'avatar_icon',
            [
                'label'     => esc_html__('Avatar Icon', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::ICONS,
                'default'   => [
                    'value'   => 'fas fa-user',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_avatar' => 'yes',
                    'avatar_mode' => 'icon',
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
                    'px' => ['min' => 32, 'max' => 220],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 80,
                ],
                'condition'  => [
                    'show_avatar' => 'yes',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-avatar-wrap' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bab-initials'    => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: AUTHOR DETAILS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_author_details',
            [
                'label' => esc_html__('Author Details', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_written_by',
            [
                'label'        => esc_html__('Show "Written By" Label', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'written_by_text',
            [
                'label'       => esc_html__('Label Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'WRITTEN BY',
                'placeholder' => esc_html__('WRITTEN BY', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_written_by' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'written_by_tag',
            [
                'label'     => esc_html__('Label HTML Tag', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'div',
                'options'   => [
                    'div'  => 'div',
                    'span' => 'span',
                    'p'    => 'p',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                ],
                'condition' => [
                    'show_written_by' => 'yes',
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
                    'full_name'    => esc_html__('Full Name (First + Last)', 'advanced-elementor-addon'),
                    'display_name' => esc_html__('Display Name', 'advanced-elementor-addon'),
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
                'default'   => 'h3',
                'options'   => [
                    'h2'   => 'H2',
                    'h3'   => 'H3',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                    'div'  => 'div',
                    'span' => 'span',
                    'p'    => 'p',
                ],
                'condition' => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'link_name',
            [
                'label'        => esc_html__('Link Name to Author Archive', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition'    => [
                    'show_name' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'open_new_tab',
            [
                'label'        => esc_html__('Open Name Link in New Tab', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'show_name' => 'yes',
                    'link_name' => 'yes',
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
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'bio_source',
            [
                'label'     => esc_html__('Bio Source', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'wp_bio',
                'options'   => [
                    'wp_bio' => esc_html__('WordPress Author Bio', 'advanced-elementor-addon'),
                    'custom' => esc_html__('Custom Bio', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_bio' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'bio_fallback',
            [
                'label'       => esc_html__('Fallback Bio (if WP Bio is empty)', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => '',
                'placeholder' => esc_html__('Optional fallback bio text...', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_bio'   => 'yes',
                    'bio_source' => 'wp_bio',
                ],
            ]
        );

        $this->add_control(
            'custom_bio',
            [
                'label'       => esc_html__('Custom Bio Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => '',
                'placeholder' => esc_html__('Enter custom author bio...', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_bio'   => 'yes',
                    'bio_source' => 'custom',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: VIEW ALL POSTS BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_button',
            [
                'label' => esc_html__('View All Posts Button', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_button',
            [
                'label'        => esc_html__('Show Button', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__('Button Text', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'View All Posts',
                'placeholder' => esc_html__('View All Posts', 'advanced-elementor-addon'),
                'condition'   => [
                    'show_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'button_icon',
            [
                'label'     => esc_html__('Button Icon', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::ICONS,
                'default'   => [
                    'value'   => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'button_icon_position',
            [
                'label'     => esc_html__('Icon Position', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'after',
                'options'   => [
                    'before' => esc_html__('Before Text', 'advanced-elementor-addon'),
                    'after'  => esc_html__('After Text', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_button' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_icon_spacing',
            [
                'label'      => esc_html__('Icon Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 6,
                ],
                'condition'  => [
                    'show_button' => 'yes',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-btn' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_open_new_tab',
            [
                'label'        => esc_html__('Open in New Tab', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'show_button' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: BOX CONTAINER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_box',
            [
                'label' => esc_html__('Box Container', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'box_gap',
            [
                'label'      => esc_html__('Gap Between Avatar & Content', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 80],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-card' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'box_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-bab-card',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'box_border',
                'selector' => '{{WRAPPER}} .aeo-bab-card',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'box_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-bab-card',
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: AVATAR & INITIALS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_avatar',
            [
                'label'     => esc_html__('Avatar & Initials', 'advanced-elementor-addon'),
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
                    '{{WRAPPER}} .aeo-bab-avatar-img, {{WRAPPER}} .aeo-bab-initials' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'avatar_border',
                'selector' => '{{WRAPPER}} .aeo-bab-avatar-img, {{WRAPPER}} .aeo-bab-initials',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'avatar_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-bab-avatar-img, {{WRAPPER}} .aeo-bab-initials',
            ]
        );

        $this->add_control(
            'heading_initials_style',
            [
                'label'     => esc_html__('Initials / Icon Badge', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'initials_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-bab-initials',
            ]
        );

        $this->add_control(
            'initials_color',
            [
                'label'     => esc_html__('Initials / Icon Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-initials'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bab-initials svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'initials_typography',
                'selector' => '{{WRAPPER}} .aeo-bab-initials',
            ]
        );

        $this->add_responsive_control(
            'avatar_icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 14, 'max' => 80],
                ],
                'condition'  => [
                    'avatar_mode' => 'icon',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-initials-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bab-initials-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: WRITTEN BY LABEL
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_written_by',
            [
                'label'     => esc_html__('"Written By" Label', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_written_by' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'written_by_typography',
                'selector' => '{{WRAPPER}} .aeo-bab-label',
            ]
        );

        $this->add_control(
            'written_by_color',
            [
                'label'     => esc_html__('Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'written_by_letter_spacing',
            [
                'label'      => esc_html__('Letter Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 10, 'step' => 0.2],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-label' => 'letter-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'written_by_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: AUTHOR NAME
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_name',
            [
                'label'     => esc_html__('Author Name', 'advanced-elementor-addon'),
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
                'selector' => '{{WRAPPER}} .aeo-bab-name',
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
                'label'     => esc_html__('Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-name'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bab-name a' => 'color: {{VALUE}};',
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
                'label'     => esc_html__('Hover Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-name:hover'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bab-name a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'name_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'separator'  => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: AUTHOR BIO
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
                'selector' => '{{WRAPPER}} .aeo-bab-bio',
            ]
        );

        $this->add_control(
            'bio_color',
            [
                'label'     => esc_html__('Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-bio' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bio_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-bio' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: VIEW ALL POSTS BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_button',
            [
                'label'     => esc_html__('View All Posts Button', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_button' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .aeo-bab-btn',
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
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-btn'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bab-btn svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-btn' => 'background-color: {{VALUE}};',
                ],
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
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-btn:hover'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bab-btn:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bab-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'button_border',
                'selector'  => '{{WRAPPER}} .aeo-bab-btn',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .aeo-bab-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bab-btn-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
        $wp_bio       = '';
        $archive_url  = home_url('/');

        if ($user instanceof \WP_User) {
            $name_display = $settings['name_display'] ?? 'full_name';
            $first_name   = trim((string) ($user->first_name ?: get_the_author_meta('first_name', $author_id)));
            $last_name    = trim((string) ($user->last_name ?: get_the_author_meta('last_name', $author_id)));
            $full_name    = trim($first_name . ' ' . $last_name);
            $nickname     = trim((string) ($user->nickname ?: get_the_author_meta('nickname', $author_id)));
            $disp_name    = trim((string) ($user->display_name ?: get_the_author_meta('display_name', $author_id)));
            $username     = trim((string) $user->user_login);

            switch ($name_display) {
                case 'display_name':
                    $display_name = $disp_name;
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
                case 'full_name':
                default:
                    $display_name = $full_name;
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

            $wp_bio      = (string) get_the_author_meta('description', $author_id);
            $archive_url = get_author_posts_url($author_id);
        }

        if ('' === $display_name) {
            $display_name = esc_html__('Alex Morgan', 'advanced-elementor-addon');
        }

        $initials_2 = Loop_Post_Helper::get_author_initials($display_name);
        $initials_1 = function_exists('mb_substr')
            ? mb_strtoupper(mb_substr(trim($display_name), 0, 1))
            : strtoupper(substr(trim($display_name), 0, 1));

        $show_avatar     = ('yes' === ($settings['show_avatar'] ?? 'yes'));
        $avatar_mode     = $settings['avatar_mode'] ?? 'auto';
        $avatar_size     = !empty($settings['avatar_size']['size']) ? (int) $settings['avatar_size']['size'] : 80;
        $show_written_by = ('yes' === ($settings['show_written_by'] ?? 'yes'));
        $written_by_text = (string) ($settings['written_by_text'] ?? 'WRITTEN BY');
        $show_name       = ('yes' === ($settings['show_name'] ?? 'yes'));
        $show_bio        = ('yes' === ($settings['show_bio'] ?? 'yes'));
        $bio_source      = $settings['bio_source'] ?? 'wp_bio';
        $show_button     = ('yes' === ($settings['show_button'] ?? 'yes'));
        $button_text     = (string) ($settings['button_text'] ?? 'View All Posts');

        $bio_text = '';
        if ($show_bio) {
            if ('custom' === $bio_source) {
                $bio_text = trim((string) ($settings['custom_bio'] ?? ''));
            } else {
                $bio_text = trim($wp_bio);
                if ('' === $bio_text) {
                    $bio_text = trim((string) ($settings['bio_fallback'] ?? ''));
                }
                if ('' === $bio_text && !$user) {
                    $bio_text = esc_html__('Senior Editor & Content Strategist sharing practical insights and guides.', 'advanced-elementor-addon');
                }
            }
        }

        $allowed_label_tags = ['div', 'span', 'p', 'h4', 'h5', 'h6'];
        $label_tag          = in_array($settings['written_by_tag'] ?? 'div', $allowed_label_tags, true) ? $settings['written_by_tag'] : 'div';

        $allowed_name_tags  = ['h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p'];
        $name_tag           = in_array($settings['name_tag'] ?? 'h3', $allowed_name_tags, true) ? $settings['name_tag'] : 'h3';

        $name_target = ('yes' === ($settings['open_new_tab'] ?? '')) ? ' target="_blank" rel="noopener noreferrer"' : '';
        $btn_target  = ('yes' === ($settings['button_open_new_tab'] ?? '')) ? ' target="_blank" rel="noopener noreferrer"' : '';

        echo '<div class="aeo-bab-card">';

        if ($show_avatar) {
            echo '<div class="aeo-bab-avatar-wrap">';
            if ('icon' === $avatar_mode) {
                echo '<span class="aeo-bab-initials aeo-bab-initials-icon" aria-hidden="true">';
                if (!empty($settings['avatar_icon']['value'])) {
                    Icons_Manager::render_icon($settings['avatar_icon'], ['aria-hidden' => 'true']);
                }
                echo '</span>';
            } elseif ('initials_1' === $avatar_mode) {
                echo '<span class="aeo-bab-initials">' . esc_html($initials_1) . '</span>';
            } elseif ('initials_2' === $avatar_mode) {
                echo '<span class="aeo-bab-initials">' . esc_html($initials_2) . '</span>';
            } else {
                $avatar_args = ['size' => max(96, $avatar_size * 2)];
                if ('auto' === $avatar_mode) {
                    $avatar_args['default'] = '404';
                }
                $avatar_url = $user ? get_avatar_url($author_id, $avatar_args) : '';
                if (!empty($avatar_url)) {
                    printf(
                        '<img class="aeo-bab-avatar-img" src="%s" alt="%s" loading="lazy" onerror="this.style.display=\'none\';if(this.nextElementSibling){this.nextElementSibling.style.display=\'inline-flex\';}" />',
                        esc_url($avatar_url),
                        esc_attr($display_name)
                    );
                    echo '<span class="aeo-bab-initials" style="display:none;" aria-hidden="true">' . esc_html($initials_2) . '</span>';
                } else {
                    echo '<span class="aeo-bab-initials">' . esc_html($initials_2) . '</span>';
                }
            }
            echo '</div>';
        }

        echo '<div class="aeo-bab-content">';

        if ($show_written_by && '' !== trim($written_by_text)) {
            echo '<' . $label_tag . ' class="aeo-bab-label">' . esc_html($written_by_text) . '</' . $label_tag . '>';
        }

        if ($show_name) {
            $name_inner = esc_html($display_name);
            if ('yes' === ($settings['link_name'] ?? 'yes')) {
                $name_inner = '<a class="aeo-bab-name-link" href="' . esc_url($archive_url) . '"' . $name_target . '>' . $name_inner . '</a>';
            }
            echo '<' . $name_tag . ' class="aeo-bab-name">' . $name_inner . '</' . $name_tag . '>';
        }

        if ($show_bio && '' !== $bio_text) {
            echo '<div class="aeo-bab-bio">' . wp_kses_post(wpautop($bio_text)) . '</div>';
        }

        if ($show_button && '' !== trim($button_text)) {
            $btn_icon_pos = $settings['button_icon_position'] ?? 'after';
            $has_btn_icon = !empty($settings['button_icon']['value']);
            echo '<div class="aeo-bab-btn-wrap">';
            echo '<a class="aeo-bab-btn" href="' . esc_url($archive_url) . '"' . $btn_target . '>';
            if ($has_btn_icon && 'before' === $btn_icon_pos) {
                echo '<span class="aeo-bab-btn-icon" aria-hidden="true">';
                Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']);
                echo '</span>';
            }
            echo '<span class="aeo-bab-btn-text">' . esc_html($button_text) . '</span>';
            if ($has_btn_icon && 'after' === $btn_icon_pos) {
                echo '<span class="aeo-bab-btn-icon" aria-hidden="true">';
                Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']);
                echo '</span>';
            }
            echo '</a>';
            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    }
}
