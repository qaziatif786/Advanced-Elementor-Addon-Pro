<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Advanced_CF7_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_advanced_cf7';
    }

    public function get_title() {
        return 'Contact Form 7 Customizer';
    }

    public function get_description() {
        return 'Design and style any Contact Form 7 form directly inside Elementor with full layout, typography, and button customization.';
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-cf7-widget'];
    }

    public function get_script_depends() {
        return ['aeo-core-cf7-widget'];
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: FORM SELECTION
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_form_selection',
            [
                'label' => 'Form Selection',
            ]
        );

        $forms_options = [];
        if (class_exists('WPCF7_ContactForm')) {
            $forms = \WPCF7_ContactForm::find();
            foreach ($forms as $form) {
                $forms_options[$form->id()] = $form->title() . ' (ID: ' . $form->id() . ')';
            }
        } else {
            // Fallback: Query direct CPT posts of wpcf7_contact_form
            $posts = get_posts([
                'post_type' => 'wpcf7_contact_form',
                'posts_per_page' => -1,
            ]);
            if (!empty($posts)) {
                foreach ($posts as $post) {
                    $forms_options[$post->ID] = $post->post_title . ' (ID: ' . $post->ID . ')';
                }
            }
        }

        if (empty($forms_options)) {
            $forms_options[''] = 'No Contact Forms Found';
        }

        $this->add_control(
            'cf7_form_id',
            [
                'label' => 'Select Contact Form',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $forms_options,
                'default' => !empty($forms_options) ? key($forms_options) : '',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: ADDITIONAL SETTINGS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_additional_settings',
            [
                'label' => 'Additional Settings',
            ]
        );

        $this->add_control(
            'enable_floating_labels',
            [
                'label' => 'Floating Labels',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'enable_input_icons',
            [
                'label' => 'Input Icons',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label' => 'Icon Position',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => 'Left',
                    'right' => 'Right',
                ],
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'default_icon',
            [
                'label' => 'Default Field Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'email_icon',
            [
                'label' => 'Email Field Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'tel_icon',
            [
                'label' => 'Tel Field Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'password_icon',
            [
                'label' => 'Password Field Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'date_icon',
            [
                'label' => 'Date Field Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'enable_glassmorphism',
            [
                'label' => 'Glassmorphism Mode',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'glass_blur',
            [
                'label' => 'Blur Amount',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'default' => [
                    'size' => 8,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => '--aeo-glass-blur: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_glassmorphism' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'glass_transparency',
            [
                'label' => 'Transparency Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'size' => 0.2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => '--aeo-glass-opacity: {{SIZE}};',
                ],
                'condition' => [
                    'enable_glassmorphism' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'enable_dark_mode',
            [
                'label' => 'Dark Mode Styling',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
                'separator' => 'before',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: LOADING STATE & SPINNER
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_loading_state',
            [
                'label' => 'Loading State',
            ]
        );

        $this->add_control(
            'show_spinner',
            [
                'label' => 'Show Loading Spinner',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'spinner_type',
            [
                'label' => 'Spinner Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'circle',
                'options' => [
                    'circle' => 'Circle',
                    'dots' => 'Dots',
                    'pulse' => 'Pulse',
                ],
                'condition' => [
                    'show_spinner' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'spinner_size',
            [
                'label' => 'Spinner Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-spinner' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-cf7-spinner-dots span' => 'width: calc({{SIZE}}{{UNIT}} / 3); height: calc({{SIZE}}{{UNIT}} / 3);',
                ],
                'condition' => [
                    'show_spinner' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'spinner_color',
            [
                'label' => 'Spinner Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-spinner' => 'color: {{VALUE}}; border-top-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-spinner-dots span' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-cf7-spinner-pulse' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_spinner' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'submit_loading_text',
            [
                'label' => 'Submit Button Loading Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Sending...',
                'placeholder' => 'Sending...',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: GENERAL FORM SETTINGS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_general',
            [
                'label' => 'General Settings',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'form_width',
            [
                'label' => 'Form Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => ['min' => 100, 'max' => 1200],
                    '%' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_max_width',
            [
                'label' => 'Form Max Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'range' => [
                    'px' => ['min' => 100, 'max' => 2000],
                    '%' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_alignment',
            [
                'label' => 'Form Alignment',
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => 'Left',
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => 'Center',
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => 'Right',
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7' => 'display: inline-block; width: 100%; text-align: left;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'form_background',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-cf7-container',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'form_border',
                'selector' => '{{WRAPPER}} .aeo-cf7-container',
            ]
        );

        $this->add_responsive_control(
            'form_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_margin',
            [
                'label' => 'Margin',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'form_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-cf7-container',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: LABELS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_labels',
            [
                'label' => 'Label Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'show_labels',
            [
                'label' => 'Show Labels',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'global' => [
                    'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'selector' => '{{WRAPPER}} .aeo-cf7-container label, {{WRAPPER}} .aeo-cf7-container .aeo-cf7-floating-label-active',
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => 'Label Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'global' => [
                    'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-cf7-container .aeo-cf7-floating-label-active' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_margin_bottom',
            [
                'label' => 'Label Margin Bottom',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container label .aeo-cf7-label-text' => 'margin-bottom: {{SIZE}}{{UNIT}} !important; display: block;',
                    '{{WRAPPER}} .aeo-cf7-container .aeo-cf7-floating-label-active' => 'margin-bottom: {{SIZE}}{{UNIT}} !important; display: block;',
                    '{{WRAPPER}} .aeo-cf7-container label' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-cf7-container label span.wpcf7-form-control-wrap' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_spacing',
            [
                'label' => 'Label Letter Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => ['min' => -5, 'max' => 20],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container label' => 'letter-spacing: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'required_asterisk_color',
            [
                'label' => 'Required Asterisk Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff0000',
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container label span.required' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container label abbr' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container label span.wpcf7-floating-label-active::after' => 'content: "*"; color: {{VALUE}} !important; margin-left: 3px;',
                ],
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: INPUT FIELDS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_inputs',
            [
                'label' => 'Input Field Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'input_typography',
                'global' => [
                    'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'selector' => '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]',
            ]
        );

        $this->start_controls_tabs('input_states_tabs');

        // NORMAL
        $this->start_controls_tab('input_normal_tab', ['label' => 'Normal']);

        $this->add_control(
            'input_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'global' => [
                    'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_placeholder_color',
            [
                'label' => 'Placeholder Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container input::-webkit-input-placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container input::-moz-placeholder' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'input_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'input_border',
                'selector' => '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'input_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]',
            ]
        );

        $this->end_controls_tab();

        // HOVER
        $this->start_controls_tab('input_hover_tab', ['label' => 'Hover']);

        $this->add_control(
            'input_color_hover',
            [
                'label' => 'Text Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="email"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="number"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="url"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="date"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="password"]:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_bg_color_hover',
            [
                'label' => 'Background Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="email"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="number"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="url"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="date"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="password"]:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_border_color_hover',
            [
                'label' => 'Border Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="email"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="number"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="url"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="date"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="password"]:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'input_box_shadow_hover',
                'selector' => '{{WRAPPER}} .aeo-cf7-container input[type="text"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="email"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="number"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="url"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="date"]:hover, {{WRAPPER}} .aeo-cf7-container input[type="password"]:hover',
            ]
        );

        $this->end_controls_tab();

        // FOCUS
        $this->start_controls_tab('input_focus_tab', ['label' => 'Focus']);

        $this->add_control(
            'input_color_focus',
            [
                'label' => 'Text Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="email"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="number"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="url"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="date"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="password"]:focus' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_bg_color_focus',
            [
                'label' => 'Background Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="email"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="number"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="url"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="date"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="password"]:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_border_color_focus',
            [
                'label' => 'Border Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="email"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="number"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="url"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="date"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="password"]:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'input_box_shadow_focus',
                'selector' => '{{WRAPPER}} .aeo-cf7-container input[type="text"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="email"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="tel"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="number"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="url"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="date"]:focus, {{WRAPPER}} .aeo-cf7-container input[type="password"]:focus',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'input_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'input_height',
            [
                'label' => 'Field Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'input_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container input[type="text"], {{WRAPPER}} .aeo-cf7-container input[type="email"], {{WRAPPER}} .aeo-cf7-container input[type="tel"], {{WRAPPER}} .aeo-cf7-container input[type="number"], {{WRAPPER}} .aeo-cf7-container input[type="url"], {{WRAPPER}} .aeo-cf7-container input[type="date"], {{WRAPPER}} .aeo-cf7-container input[type="password"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'input_margin_bottom',
            [
                'label' => 'Margin Bottom',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-form-control-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}}; display: block;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: TEXTAREA
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_textarea',
            [
                'label' => 'Textarea Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'textarea_typography',
                'selector' => '{{WRAPPER}} .aeo-cf7-container textarea',
            ]
        );

        $this->start_controls_tabs('textarea_states_tabs');

        // NORMAL
        $this->start_controls_tab('textarea_normal_tab', ['label' => 'Normal']);

        $this->add_control(
            'textarea_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'textarea_placeholder_color',
            [
                'label' => 'Placeholder Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container textarea::-webkit-input-placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container textarea::-moz-placeholder' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'textarea_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'textarea_border',
                'selector' => '{{WRAPPER}} .aeo-cf7-container textarea',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'textarea_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-cf7-container textarea',
            ]
        );

        $this->end_controls_tab();

        // HOVER
        $this->start_controls_tab('textarea_hover_tab', ['label' => 'Hover']);

        $this->add_control(
            'textarea_color_hover',
            [
                'label' => 'Text Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'textarea_bg_hover',
            [
                'label' => 'Background Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'textarea_border_color_hover',
            [
                'label' => 'Border Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // FOCUS
        $this->start_controls_tab('textarea_focus_tab', ['label' => 'Focus']);

        $this->add_control(
            'textarea_color_focus',
            [
                'label' => 'Text Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:focus' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'textarea_bg_focus',
            [
                'label' => 'Background Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'textarea_border_color_focus',
            [
                'label' => 'Border Color (Focus)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'textarea_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 500],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'textarea_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'textarea_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: SELECT DROPDOWN
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_select',
            [
                'label' => 'Select Dropdown Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'select_typography',
                'selector' => '{{WRAPPER}} .aeo-cf7-container select',
            ]
        );

        $this->add_control(
            'select_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container select' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'select_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container select' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'select_border',
                'selector' => '{{WRAPPER}} .aeo-cf7-container select',
            ]
        );

        $this->add_responsive_control(
            'select_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'select_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container select' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'select_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'enable_custom_arrow',
            [
                'label' => 'Custom Dropdown Arrow',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'custom_arrow_icon',
            [
                'label' => 'Custom Arrow Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'enable_custom_arrow' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'custom_arrow_color',
            [
                'label' => 'Arrow Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-arrow select' => 'background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' width=\'24\' height=\'24\' fill=\'none\' stroke=\'{{VALUE}}\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpolyline points=\'6 9 12 15 18 9\'%3E%3C/polyline%3E%3C/svg%3E") !important;',
                ],
                'condition' => [
                    'enable_custom_arrow' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_arrow_size',
            [
                'label' => 'Arrow Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-arrow select' => 'background-size: {{SIZE}}{{UNIT}} !important;',
                ],
                'condition' => [
                    'enable_custom_arrow' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: CHECKBOX STYLING
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_checkbox',
            [
                'label' => 'Checkbox Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'custom_checkbox_enable',
            [
                'label' => 'Custom Checkbox Enable',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_responsive_control(
            'checkbox_size',
            [
                'label' => 'Checkbox Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_border_width',
            [
                'label' => 'Border Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 10],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]' => 'border-color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_bg_color',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]' => 'background-color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_checked_bg',
            [
                'label' => 'Checked Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]:checked' => 'background-color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_checked_color',
            [
                'label' => 'Checked Color (Checkmark)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]:checked' => 'color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-checkbox input[type="checkbox"]' => 'border-radius: {{SIZE}}{{UNIT}} !important;',
                ],
                'condition' => [
                    'custom_checkbox_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'checkbox_label_gap',
            [
                'label' => 'Gap Between Checkbox & Label',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-list-item-label' => 'margin-left: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: RADIO BUTTONS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_radio',
            [
                'label' => 'Radio Button Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'custom_radio_enable',
            [
                'label' => 'Custom Radio Enable',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_responsive_control(
            'radio_size',
            [
                'label' => 'Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-radio input[type="radio"]' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ],
                'condition' => [
                    'custom_radio_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'radio_border_width',
            [
                'label' => 'Border Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 10],
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-radio input[type="radio"]' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                ],
                'condition' => [
                    'custom_radio_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'radio_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-radio input[type="radio"]' => 'border-color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_radio_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'radio_selected_bg',
            [
                'label' => 'Selected Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-radio input[type="radio"]:checked' => 'background-color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_radio_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'radio_selected_color',
            [
                'label' => 'Selected Color (Dot)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-custom-radio input[type="radio"]:checked' => 'color: {{VALUE}} !important;',
                ],
                'condition' => [
                    'custom_radio_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'radio_gap',
            [
                'label' => 'Gap Between Radio & Label',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-list-item-label' => 'margin-left: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: ACCEPTANCE FIELD STYLING
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_acceptance',
            [
                'label' => 'Acceptance Field Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_acceptance_checkbox',
            [
                'label' => 'Acceptance Checkbox',
                'type' => \Elementor\Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'acceptance_checkbox_color',
            [
                'label' => 'Checkbox Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="checkbox"].wpcf7-acceptance' => 'color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'heading_acceptance_label',
            [
                'label' => 'Acceptance Label',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'acceptance_label_typography',
                'selector' => '{{WRAPPER}} .wpcf7-acceptance span.wpcf7-list-item-label',
            ]
        );

        $this->add_control(
            'acceptance_label_color',
            [
                'label' => 'Label Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-acceptance span.wpcf7-list-item-label' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'acceptance_spacing',
            [
                'label' => 'Acceptance Field Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-acceptance' => 'margin-bottom: {{SIZE}}{{UNIT}} !important; display: block;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: FILE UPLOAD STYLING
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_fileupload',
            [
                'label' => 'File Upload Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'upload_button_typography',
                'selector' => '{{WRAPPER}} input[type="file"]::file-selector-button, {{WRAPPER}} input[type="file"]::-webkit-file-upload-button',
            ]
        );

        $this->start_controls_tabs('upload_button_tabs');

        // NORMAL
        $this->start_controls_tab('upload_button_normal', ['label' => 'Normal']);

        $this->add_control(
            'upload_button_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'upload_button_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'upload_button_border',
                'selector' => '{{WRAPPER}} input[type="file"]::file-selector-button, {{WRAPPER}} input[type="file"]::-webkit-file-upload-button',
            ]
        );

        $this->end_controls_tab();

        // HOVER
        $this->start_controls_tab('upload_button_hover', ['label' => 'Hover']);

        $this->add_control(
            'upload_button_color_hover',
            [
                'label' => 'Text Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'upload_button_bg_hover',
            [
                'label' => 'Background (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'upload_button_border_hover',
            [
                'label' => 'Border Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button:hover' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'upload_button_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'upload_button_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} input[type="file"]::file-selector-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} input[type="file"]::-webkit-file-upload-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: SUBMIT BUTTON
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_submit',
            [
                'label' => 'Submit Button Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'submit_type',
            [
                'label' => 'Submit Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'button',
                'options' => [
                    'button' => 'Default Button',
                    'image' => 'Image Button',
                ],
            ]
        );

        $this->add_control(
            'submit_image',
            [
                'label' => 'Choose Image',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'condition' => [
                    'submit_type' => 'image',
                ],
            ]
        );

        $this->add_responsive_control(
            'submit_image_width',
            [
                'label' => 'Image Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 1000],
                    '%' => ['min' => 1, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'submit_type' => 'image',
                ],
            ]
        );

        $this->add_control(
            'submit_width_type',
            [
                'label' => 'Width',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'auto',
                'options' => [
                    'auto' => 'Auto',
                    'full' => 'Full Width',
                    'custom' => 'Custom',
                ],
            ]
        );

        $this->add_responsive_control(
            'submit_custom_width',
            [
                'label' => 'Width Control',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 1000],
                    '%' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit' => 'width: {{SIZE}}{{UNIT}} !important;',
                ],
                'condition' => [
                    'submit_width_type' => 'custom',
                ],
            ]
        );

        $this->add_responsive_control(
            'submit_alignment',
            [
                'label' => 'Alignment',
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => 'Left',
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => 'Center',
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => 'Right',
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit-wrapper' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'submit_width_type!' => 'full',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'submit_typography',
                'global' => [
                    'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Typography::TYPOGRAPHY_ACCENT,
                ],
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit',
                'condition' => [
                    'submit_type' => 'button',
                ],
            ]
        );

        $this->start_controls_tabs('submit_button_states');

        // NORMAL STATE
        $this->start_controls_tab('submit_normal', ['label' => 'Normal']);

        $this->add_control(
            'submit_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'submit_bg',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'submit_border',
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'submit_shadow',
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit',
            ]
        );

        $this->end_controls_tab();

        // HOVER STATE
        $this->start_controls_tab('submit_hover', ['label' => 'Hover']);

        $this->add_control(
            'submit_color_hover',
            [
                'label' => 'Text Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'submit_bg_hover',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover',
            ]
        );

        $this->add_control(
            'submit_border_color_hover',
            [
                'label' => 'Border Color (Hover)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'submit_shadow_hover',
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover',
            ]
        );

        $this->add_control(
            'submit_hover_translate',
            [
                'label' => 'Translate Y',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => -50, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover' => 'transform: translateY({{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->add_control(
            'submit_hover_scale',
            [
                'label' => 'Scale',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0.5, 'max' => 2, 'step' => 0.05],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:hover' => 'transform: translateY(var(--submit_hover_translate, 0)) scale({{SIZE}});',
                ],
            ]
        );

        $this->end_controls_tab();

        // ACTIVE STATE
        $this->start_controls_tab('submit_active', ['label' => 'Active']);

        $this->add_control(
            'submit_color_active',
            [
                'label' => 'Text Color (Active)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'submit_bg_active',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:active',
            ]
        );

        $this->add_control(
            'submit_border_color_active',
            [
                'label' => 'Border Color (Active)',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit:active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'submit_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'submit_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'submit_height',
            [
                'label' => 'Height Control',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 150],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-submit' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; padding-top: 0 !important; padding-bottom: 0 !important;',
                ],
            ]
        );

        $this->add_control(
            'submit_icon',
            [
                'label' => esc_html__( 'Icon', 'aeo-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'separator' => 'before',
                'condition' => [
                    'submit_type' => 'button',
                ],
            ]
        );

        $this->add_control(
            'submit_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'aeo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => esc_html__( 'Before', 'aeo-core' ),
                    'right' => esc_html__( 'After', 'aeo-core' ),
                ],
                'condition' => [
                    'submit_type' => 'button',
                    'submit_icon[value]!' => '',
                ],
            ]
        );

        $this->add_control(
            'submit_icon_spacing',
            [
                'label' => esc_html__( 'Icon Spacing', 'aeo-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-submit-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-submit-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'submit_type' => 'button',
                    'submit_icon[value]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: FORM MESSAGES
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_messages',
            [
                'label' => 'Form Messages Styling',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // SUCCESS MESSAGE
        $this->add_control(
            'heading_success_message',
            [
                'label' => 'Success Message',
                'type' => \Elementor\Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'success_message_typography',
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok, {{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent',
            ]
        );

        $this->add_control(
            'success_message_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'success_message_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'success_message_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'success_message_border_width',
            [
                'label' => 'Border Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 10],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'success_message_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'success_message_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-mail-sent-ok' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.sent' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        // ERROR MESSAGE
        $this->add_control(
            'heading_error_message',
            [
                'label' => 'Error Message',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'error_message_typography',
                'selector' => '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors, {{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed, {{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid, {{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam',
            ]
        );

        $this->add_control(
            'error_message_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'error_message_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'error_message_border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'error_message_border_width',
            [
                'label' => 'Border Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 10],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'border-width: {{SIZE}}{{UNIT}} !important; border-style: solid !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'error_message_border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'error_message_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.wpcf7-validation-errors' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.failed' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.invalid' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-response-output.spam' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        // VALIDATION MESSAGE (INLINE FIELD ERRORS)
        $this->add_control(
            'heading_validation_message',
            [
                'label' => 'Validation Message (Field Tooltips)',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'validation_message_typography',
                'selector' => '{{WRAPPER}} .aeo-cf7-container span.wpcf7-not-valid-tip',
            ]
        );

        $this->add_control(
            'validation_message_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container span.wpcf7-not-valid-tip' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'validation_message_bg',
            [
                'label' => 'Background Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container span.wpcf7-not-valid-tip' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: MULTI COLUMN LAYOUT CONTROLS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_columns',
            [
                'label' => 'Multi Column Layout Controls',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label' => 'Column Gap',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'size' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-form' => '--aeo-cf7-col-gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-cf7-container .row, {{WRAPPER}} .aeo-cf7-container .form-row, {{WRAPPER}} .aeo-cf7-container [style*="display: flex"], {{WRAPPER}} .aeo-cf7-container [style*="display: grid"]' => 'column-gap: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label' => 'Row Gap',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'size' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-container .wpcf7-form' => '--aeo-cf7-row-gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-cf7-container .row, {{WRAPPER}} .aeo-cf7-container .form-row, {{WRAPPER}} .aeo-cf7-container [style*="display: flex"], {{WRAPPER}} .aeo-cf7-container [style*="display: grid"]' => 'row-gap: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_control(
            'mobile_stack_breakpoint',
            [
                'label' => 'Mobile Stack Breakpoint',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'mobile',
                'options' => [
                    'desktop' => 'Desktop',
                    'tablet' => 'Tablet',
                    'mobile' => 'Mobile',
                ],
            ]
        );

        $this->add_control(
            'enable_grid_layout',
            [
                'label' => 'Enable Auto Grid Layout',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'grid_columns',
            [
                'label' => 'Grid Columns',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '2',
                'options' => [
                    '1' => '1 Column',
                    '2' => '2 Columns',
                    '3' => '3 Columns',
                    '4' => '4 Columns',
                ],
                'selectors' => [
                    '{{WRAPPER}}.aeo-cf7-grid-layout .wpcf7-form' => 'grid-template-columns: repeat({{VALUE}}, 1fr) !important;',
                ],
                'condition' => [
                    'enable_grid_layout' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'textarea_full_width',
            [
                'label' => 'Textareas Full Width',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_grid_layout' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'submit_full_width',
            [
                'label' => 'Submit Button Full Width',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_grid_layout' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: ADVANCED CONTROLS
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'section_style_advanced',
            [
                'label' => 'Advanced Controls',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'form_animation',
            [
                'label' => 'Form Animation',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => 'None',
                    'fade-in' => 'Fade In',
                    'slide-up' => 'Slide Up',
                    'slide-down' => 'Slide Down',
                    'zoom-in' => 'Zoom In',
                ],
            ]
        );

        $this->add_control(
            'animation_duration',
            [
                'label' => 'Animation Duration (ms)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 500,
                'min' => 100,
                'max' => 5000,
                'condition' => [
                    'form_animation!' => 'none',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-anim' => 'animation-duration: {{VALUE}}ms !important;',
                ],
            ]
        );

        $this->add_control(
            'animation_delay',
            [
                'label' => 'Animation Delay (ms)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'max' => 5000,
                'condition' => [
                    'form_animation!' => 'none',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-anim' => 'animation-delay: {{VALUE}}ms !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => 'Icon Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-input-icon i, {{WRAPPER}} .aeo-cf7-input-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => 'Icon Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-cf7-input-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
            [
                'label' => 'Icon Padding/Gap inside Input',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 100],
                ],
                'default' => [
                    'size' => 40,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--aeo-icon-padding: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_input_icons' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['cf7_form_id'])) {
            echo '<div class="elementor-alert elementor-alert-warning">' . esc_html__('Please select a Contact Form 7 form in the widget options.', 'aeo-core') . '</div>';
            return;
        }

        $container_classes = ['aeo-cf7-container'];

        // Animation Class
        if (!empty($settings['form_animation']) && $settings['form_animation'] !== 'none') {
            $container_classes[] = 'aeo-cf7-anim';
            $container_classes[] = 'aeo-cf7-anim-' . esc_attr($settings['form_animation']);
        }

        // Show/Hide labels class
        if (empty($settings['show_labels']) || $settings['show_labels'] !== 'yes') {
            $container_classes[] = 'aeo-cf7-hide-labels';
        }

        // Custom Checkbox
        if (!empty($settings['custom_checkbox_enable']) && $settings['custom_checkbox_enable'] === 'yes') {
            $container_classes[] = 'aeo-cf7-custom-checkbox';
        }

        // Custom Radio
        if (!empty($settings['custom_radio_enable']) && $settings['custom_radio_enable'] === 'yes') {
            $container_classes[] = 'aeo-cf7-custom-radio';
        }

        // Custom Select Arrow
        if (!empty($settings['enable_custom_arrow']) && $settings['enable_custom_arrow'] === 'yes') {
            $container_classes[] = 'aeo-cf7-custom-arrow';
        }

        // Floating Labels
        if (!empty($settings['enable_floating_labels']) && $settings['enable_floating_labels'] === 'yes') {
            $container_classes[] = 'aeo-cf7-floating-labels';
        }

        // Glassmorphism Mode
        if (!empty($settings['enable_glassmorphism']) && $settings['enable_glassmorphism'] === 'yes') {
            $container_classes[] = 'aeo-cf7-glassmorphism';
        }

        // Dark Mode
        if (!empty($settings['enable_dark_mode']) && $settings['enable_dark_mode'] === 'yes') {
            $container_classes[] = 'aeo-cf7-dark';
        }

        // Input Icons
        if (!empty($settings['enable_input_icons']) && $settings['enable_input_icons'] === 'yes') {
            $container_classes[] = 'aeo-cf7-has-icons';
            $container_classes[] = 'aeo-cf7-icon-position-' . esc_attr($settings['icon_position']);
        }

        // Multi Column Layout Mobile Stack Breakpoint
        if (!empty($settings['mobile_stack_breakpoint'])) {
            $container_classes[] = 'aeo-cf7-stack-' . esc_attr($settings['mobile_stack_breakpoint']);
        }

        // Submit Button Width Class
        if (!empty($settings['submit_width_type'])) {
            $container_classes[] = 'aeo-cf7-submit-width-' . esc_attr($settings['submit_width_type']);
        }

        // Submit Button Type
        if (!empty($settings['submit_type'])) {
            $container_classes[] = 'aeo-cf7-submit-type-' . esc_attr($settings['submit_type']);
            if ($settings['submit_type'] === 'image' && !empty($settings['submit_image']['url'])) {
                $container_classes[] = 'aeo-cf7-submit-image';
            }
        }

        // Prepare Icon settings data
        $icon_settings = [];
        if (!empty($settings['enable_input_icons']) && $settings['enable_input_icons'] === 'yes') {
            $icon_settings = [
                'default_icon'  => $this->get_render_icon_html($settings['default_icon']),
                'email_icon'     => $this->get_render_icon_html($settings['email_icon']),
                'tel_icon'       => $this->get_render_icon_html($settings['tel_icon']),
                'password_icon'  => $this->get_render_icon_html($settings['password_icon']),
                'date_icon'      => $this->get_render_icon_html($settings['date_icon']),
            ];
        }

        $submit_image_url = '';
        if (!empty($settings['submit_type']) && $settings['submit_type'] === 'image' && !empty($settings['submit_image']['url'])) {
            $submit_image_url = $settings['submit_image']['url'];
        }

        $submit_icon_html = '';
        $submit_icon_position = 'left';
        if (!empty($settings['submit_type']) && $settings['submit_type'] === 'button') {
            if (!empty($settings['submit_icon']['value'])) {
                $submit_icon_html = $this->get_render_icon_html($settings['submit_icon']);
                $submit_icon_position = !empty($settings['submit_icon_position']) ? $settings['submit_icon_position'] : 'left';
            }
        }

        // Outputs Form Wrapper
        echo '<div 
            class="' . esc_attr(implode(' ', $container_classes)) . '" 
            data-show-spinner="' . esc_attr($settings['show_spinner']) . '"
            data-spinner-type="' . esc_attr($settings['spinner_type']) . '"
            data-loading-text="' . esc_attr($settings['submit_loading_text']) . '"';

        if (!empty($submit_image_url)) {
            echo ' data-submit-image-url="' . esc_url($submit_image_url) . '"';
        }

        if (!empty($submit_icon_html)) {
            echo ' data-submit-icon="' . esc_attr($submit_icon_html) . '"';
            echo ' data-submit-icon-position="' . esc_attr($submit_icon_position) . '"';
        }

        if (!empty($icon_settings)) {
            echo ' data-icon-settings="' . esc_attr(wp_json_encode($icon_settings)) . '"';
        }

        echo '>';

        // Disable Contact Form 7 autop filter to prevent auto-generated p/br tags
        add_filter('wpcf7_autop_or_not', '__return_false');

        // Render the contact form
        $cf7_shortcode = '[contact-form-7 id="' . esc_attr($settings['cf7_form_id']) . '"]';
        $form_html = do_shortcode($cf7_shortcode);

        // Restore default autop behavior
        remove_filter('wpcf7_autop_or_not', '__return_false');

        // Transform input submit button to button element in PHP
        $form_html = $this->transform_submit_button($form_html);

        echo $form_html;

        echo '</div>';
    }

    /**
     * Convert the input[type="submit"] generated by CF7 to a button element.
     * This prevents DOM replacement in JS, preserving event listeners.
     */
    private function transform_submit_button($html) {
        return preg_replace_callback(
            '/<input([^>]*class="[^"]*wpcf7-submit[^"]*"[^>]*|[^>]*type="submit"[^>]*class="[^"]*wpcf7-submit[^"]*"[^>]*|[^>]*class="[^"]*wpcf7-submit[^"]*"[^>]*type="submit"[^>]*)[^>]*>/i',
            function($matches) {
                $attrs_str = $matches[1];
                
                // Parse attributes
                preg_match_all('/(\b[a-z0-9\-]+)\s*=\s*["\']([^"\']*)["\']/i', $attrs_str, $attr_matches, PREG_SET_ORDER);
                
                $attrs = [];
                foreach ($attr_matches as $match) {
                    $attrs[strtolower($match[1])] = $match[2];
                }
                
                // If type is not submit, skip
                if (isset($attrs['type']) && strtolower($attrs['type']) !== 'submit') {
                    return $matches[0];
                }
                
                // Build button attributes
                $button_attrs = [];
                $button_text = 'Send';
                
                foreach ($attrs as $name => $value) {
                    if ($name === 'type') {
                        continue;
                    }
                    if ($name === 'value') {
                        $button_text = $value;
                        continue;
                    }
                    $button_attrs[] = esc_attr($name) . '="' . esc_attr($value) . '"';
                }
                
                return '<button type="submit" ' . implode(' ', $button_attrs) . '>' . esc_html($button_text) . '</button>';
            },
            $html
        );
    }

    private function get_render_icon_html($icon_setting) {
        if (empty($icon_setting['value'])) {
            return '';
        }
        
        ob_start();
        \Elementor\Icons_Manager::render_icon($icon_setting, ['aria-hidden' => 'true']);
        return ob_get_clean();
    }
}
