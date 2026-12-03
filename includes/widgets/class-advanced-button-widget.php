<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Advanced_Button_Widget
 * Replicates Elementor's native Button widget but adds advanced animations & background blur settings.
 */
class Advanced_Button_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_advanced_button';
    }

    public function get_title() {
        return esc_html__('Button', 'advanced-elementor-addon');
    }

    public function get_description() {
        return esc_html__('An advanced button widget with creative hover animations and background blur settings.', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-button'];
    }

    public function get_script_depends() {
        return ['aeo-core-button'];
    }

    public function get_html_wrapper_class() {
        return 'elementor-widget elementor-widget-' . $this->get_name();
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: BUTTON SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_button',
            [
                'label' => esc_html__('Button', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'button_style',
            [
                'label' => esc_html__('Button Animation', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => esc_html__('Default (Simple)', 'advanced-elementor-addon'),
                    'buzz' => esc_html__('Buzz (Shake)', 'advanced-elementor-addon'),
                    'jelly' => esc_html__('Jelly', 'advanced-elementor-addon'),
                    'shutter' => esc_html__('Shutter', 'advanced-elementor-addon'),
                    'split_reveal' => esc_html__('Split Reveal', 'advanced-elementor-addon'),
                    'border_draw' => esc_html__('Border Draw', 'advanced-elementor-addon'),
                    'neon_pulse' => esc_html__('Neon Pulse', 'advanced-elementor-addon'),
                    'liquid_fill' => esc_html__('Liquid Fill', 'advanced-elementor-addon'),
                    'flip_3d' => esc_html__('3D Flip', 'advanced-elementor-addon'),
                    'glitch' => esc_html__('Glitch', 'advanced-elementor-addon'),
                    'particle_burst' => esc_html__('Particle Burst', 'advanced-elementor-addon'),
                ],
                'prefix_class' => 'aeo-btn-style-',
                'render_type' => 'template',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | CONDITIONAL CONTROLS FOR EACH STYLE
        |--------------------------------------------------------------------------
        */

        // BUZZ
        $this->add_control(
            'buzz_speed',
            [
                'label' => esc_html__('Buzz Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.3,
                ],
                'condition' => [
                    'button_style' => 'buzz',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-buzz-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'buzz_direction',
            [
                'label' => esc_html__('Buzz Direction', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__('Horizontal', 'advanced-elementor-addon'),
                    'vertical' => esc_html__('Vertical', 'advanced-elementor-addon'),
                    'tilt' => esc_html__('Tilt', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'button_style' => 'buzz',
                ],
            ]
        );

        // JELLY
        $this->add_control(
            'jelly_speed',
            [
                'label' => esc_html__('Jelly Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.6,
                ],
                'condition' => [
                    'button_style' => 'jelly',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-jelly-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'jelly_intensity',
            [
                'label' => esc_html__('Jelly Scale Intensity', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.5,
                        'max' => 2,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 1.2,
                ],
                'condition' => [
                    'button_style' => 'jelly',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-jelly-intensity: {{SIZE}};',
                ],
            ]
        );

        // SHUTTER
        $this->add_control(
            'shutter_color',
            [
                'label' => esc_html__('Shutter Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff007f',
                'condition' => [
                    'button_style' => 'shutter',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-shutter-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'shutter_direction',
            [
                'label' => esc_html__('Shutter Direction', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left-to-right',
                'options' => [
                    'left-to-right' => esc_html__('Left to Right', 'advanced-elementor-addon'),
                    'right-to-left' => esc_html__('Right to Left', 'advanced-elementor-addon'),
                    'top-to-bottom' => esc_html__('Top to Bottom', 'advanced-elementor-addon'),
                    'bottom-to-top' => esc_html__('Bottom to Top', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'button_style' => 'shutter',
                ],
            ]
        );

        $this->add_control(
            'shutter_duration',
            [
                'label' => esc_html__('Shutter Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.4,
                ],
                'condition' => [
                    'button_style' => 'shutter',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-shutter-duration: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // SPLIT REVEAL
        $this->add_control(
            'reveal_text',
            [
                'label' => esc_html__('Reveal Text', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('GO!', 'advanced-elementor-addon'),
                'condition' => [
                    'button_style' => 'split_reveal',
                ],
            ]
        );

        $this->add_control(
            'reveal_text_color',
            [
                'label' => esc_html__('Reveal Text Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'condition' => [
                    'button_style' => 'split_reveal',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-reveal-text-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'reveal_bg_color',
            [
                'label' => esc_html__('Reveal Background Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'condition' => [
                    'button_style' => 'split_reveal',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-reveal-bg-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'reveal_direction',
            [
                'label' => esc_html__('Split Direction', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__('Horizontal (Splits Mid-Left/Right)', 'advanced-elementor-addon'),
                    'vertical' => esc_html__('Vertical (Splits Mid-Top/Bottom)', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'button_style' => 'split_reveal',
                ],
            ]
        );

        $this->add_control(
            'reveal_duration',
            [
                'label' => esc_html__('Split Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.4,
                ],
                'condition' => [
                    'button_style' => 'split_reveal',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-reveal-duration: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // BORDER DRAW
        $this->add_control(
            'draw_color',
            [
                'label' => esc_html__('Border Draw Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6c5ce7',
                'condition' => [
                    'button_style' => 'border_draw',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-draw-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'draw_thickness',
            [
                'label' => esc_html__('Border Draw Thickness', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'size' => 2,
                ],
                'condition' => [
                    'button_style' => 'border_draw',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-draw-thickness: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'draw_speed',
            [
                'label' => esc_html__('Draw Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.4,
                ],
                'condition' => [
                    'button_style' => 'border_draw',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-draw-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // NEON PULSE
        $this->add_control(
            'neon_color',
            [
                'label' => esc_html__('Neon Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00ffd5',
                'condition' => [
                    'button_style' => 'neon_pulse',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-neon-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'neon_spread',
            [
                'label' => esc_html__('Neon Glow Spread', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 20,
                ],
                'condition' => [
                    'button_style' => 'neon_pulse',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-neon-spread: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'pulse_speed',
            [
                'label' => esc_html__('Pulse Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.5,
                        'max' => 3,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 1.5,
                ],
                'condition' => [
                    'button_style' => 'neon_pulse',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-neon-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // LIQUID FILL
        $this->add_control(
            'liquid_color',
            [
                'label' => esc_html__('Liquid Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2980b9',
                'condition' => [
                    'button_style' => 'liquid_fill',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-liquid-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'liquid_speed',
            [
                'label' => esc_html__('Liquid Wave Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.5,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 2,
                ],
                'condition' => [
                    'button_style' => 'liquid_fill',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-liquid-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // 3D FLIP
        $this->add_control(
            'back_text',
            [
                'label' => esc_html__('Back Side Text', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('THANK YOU!', 'advanced-elementor-addon'),
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
            ]
        );

        $this->add_control(
            'back_text_color',
            [
                'label' => esc_html__('Back Text Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-btn-3d-back' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'back_bg_color',
            [
                'label' => esc_html__('Back Background Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e74c3c',
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-btn-3d-back' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'back_typography',
                'selector' => '{{WRAPPER}} .aeo-btn-3d-back',
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
            ]
        );

        $this->add_control(
            'flip_direction',
            [
                'label' => esc_html__('Flip Direction', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__('Horizontal (Y-Axis)', 'advanced-elementor-addon'),
                    'vertical' => esc_html__('Vertical (X-Axis)', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
            ]
        );

        $this->add_control(
            'flip_duration',
            [
                'label' => esc_html__('Flip Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 2,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.6,
                ],
                'condition' => [
                    'button_style' => 'flip_3d',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-flip-duration: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // GLITCH
        $this->add_control(
            'glitch_color1',
            [
                'label' => esc_html__('Glitch Color 1', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00ffff',
                'condition' => [
                    'button_style' => 'glitch',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-glitch-color-1: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'glitch_color2',
            [
                'label' => esc_html__('Glitch Color 2', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff00ff',
                'condition' => [
                    'button_style' => 'glitch',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-glitch-color-2: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'glitch_speed',
            [
                'label' => esc_html__('Glitch Speed', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['s', 'ms'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.3,
                ],
                'condition' => [
                    'button_style' => 'glitch',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-glitch-speed: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // PARTICLE BURST
        $this->add_control(
            'particle_color',
            [
                'label' => esc_html__('Particle Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff007f',
                'condition' => [
                    'button_style' => 'particle_burst',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => '--aeo-particle-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'particle_count',
            [
                'label' => esc_html__('Particle Count', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 25,
                ],
                'condition' => [
                    'button_style' => 'particle_burst',
                ],
            ]
        );

        $this->add_control(
            'particle_spread',
            [
                'label' => esc_html__('Confetti Spread', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 150,
                    ],
                ],
                'default' => [
                    'size' => 80,
                ],
                'condition' => [
                    'button_style' => 'particle_burst',
                ],
            ]
        );

        // END STYLE CONFIGS
        $this->add_control(
            'hr_button_sep',
            [
                'type' => \Elementor\Controls_Manager::DIVIDER,
            ]
        );

        $this->add_control(
            'text',
            [
                'label' => esc_html__('Text', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Click Here', 'advanced-elementor-addon'),
                'placeholder' => esc_html__('Click Here', 'advanced-elementor-addon'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'advanced-elementor-addon'),
                'default' => [
                    'url' => '#',
                    'is_external' => '',
                    'nofollow' => '',
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'advanced-elementor-addon'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'advanced-elementor-addon'),
                        'icon' => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__('Justified', 'advanced-elementor-addon'),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'left',
                'prefix_class' => 'aeo-align-',
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'size',
            [
                'label' => esc_html__('Size', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'md',
                'options' => [
                    'xs' => esc_html__('Extra Small', 'advanced-elementor-addon'),
                    'sm' => esc_html__('Small', 'advanced-elementor-addon'),
                    'md' => esc_html__('Medium', 'advanced-elementor-addon'),
                    'lg' => esc_html__('Large', 'advanced-elementor-addon'),
                    'xl' => esc_html__('Extra Large', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label' => esc_html__('Icon', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
            ]
        );

        $this->add_control(
            'icon_align',
            [
                'label' => esc_html__('Icon Position', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => esc_html__('Before', 'advanced-elementor-addon'),
                    'right' => esc_html__('After', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'selected_icon[value]!' => '',
                ],
            ]
        );



        $this->add_control(
            'button_css_id',
            [
                'label' => esc_html__('Button ID', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'title' => esc_html__('Add an ID attribute to the button element.', 'advanced-elementor-addon'),
                'description' => esc_html__('Enter custom ID without the # symbol.', 'advanced-elementor-addon'),
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: BUTTON STYLING
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Button Style', 'advanced-elementor-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .aeo-button-link',
                'fields_options' => [
                    'font_size' => [
                        'default' => [
                            'size' => 14,
                            'unit' => 'px',
                        ],
                    ],
                    'font_weight' => [
                        'default' => '500',
                    ],
                    'text_transform' => [
                        'default' => 'uppercase',
                    ],
                    'letter_spacing' => [
                        'default' => [
                            'size' => 1,
                            'unit' => 'px',
                        ],
                    ],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'text_shadow',
                'selector' => '{{WRAPPER}} .aeo-button-link',
            ]
        );

        $this->start_controls_tabs('tabs_button_style');

        // NORMAL STATE
        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-link svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => esc_html__('Background', 'advanced-elementor-addon'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-button-link, {{WRAPPER}} .aeo-btn-3d-front',
            ]
        );

        $this->add_control(
            'background_blur',
            [
                'label' => esc_html__('Background Blur (Glass)', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => 'backdrop-filter: blur({{SIZE}}px); -webkit-backdrop-filter: blur({{SIZE}}px);',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'border',
                'selector' => '{{WRAPPER}} .aeo-button-link',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '0',
                    'left' => '0',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link, {{WRAPPER}} .aeo-btn-split-top, {{WRAPPER}} .aeo-btn-split-bottom, {{WRAPPER}} .aeo-btn-shutter-bg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_width',
            [
                'label' => esc_html__('Width', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw', 'em'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-3d-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_height',
            [
                'label' => esc_html__('Height', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh', 'em'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 500,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-3d-wrapper' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-button-link',
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => esc_html__('Padding', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-btn-3d-front' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // HOVER STATE
        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label' => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-link:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'hover_background',
                'label' => esc_html__('Background', 'advanced-elementor-addon'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .aeo-button-link:hover, {{WRAPPER}} .aeo-btn-flip_3d:hover .aeo-btn-3d-front',
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'color' => [
                        'default' => '#0382CF',
                    ],
                ],
            ]
        );

        $this->add_control(
            'background_blur_hover',
            [
                'label' => esc_html__('Background Blur (Glass)', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover' => 'backdrop-filter: blur({{SIZE}}px); -webkit-backdrop-filter: blur({{SIZE}}px);',
                ],
            ]
        );

        $this->add_control(
            'hover_border_color',
            [
                'label' => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_hover_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-button-link:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_icon',
            [
                'label' => esc_html__('Icon', 'advanced-elementor-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'selected_icon[value]!' => '',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_icon_style');

        $this->start_controls_tab(
            'tab_icon_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-icon svg' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-icon i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_background_color',
            [
                'label' => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_box_size',
            [
                'label' => esc_html__('Box Size', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important; min-width: {{SIZE}}{{UNIT}} !important; min-height: {{SIZE}}{{UNIT}} !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_rotate',
            [
                'label' => esc_html__('Rotate (deg)', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'unit' => 'deg',
                    'size' => 0,
                ],
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => -360,
                        'max' => 360,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'transform: rotate({{SIZE}}deg);',
                    '{{WRAPPER}} .aeo-button-icon svg' => 'transform: rotate({{SIZE}}deg);',
                    '{{WRAPPER}} .aeo-button-icon img' => 'transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-icon img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_spacing',
            [
                'label' => esc_html__('Spacing', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-button-icon.aeo-align-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .elementor-button-icon.aeo-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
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
            'icon_color_hover',
            [
                'label' => esc_html__('Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon svg' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_background_color_hover',
            [
                'label' => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_rotate_hover',
            [
                'label' => esc_html__('Rotate (deg)', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'unit' => 'deg',
                    'size' => 0,
                ],
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => -360,
                        'max' => 360,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon' => 'transform: rotate({{SIZE}}deg);',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon svg' => 'transform: rotate({{SIZE}}deg);',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon img' => 'transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size_hover',
            [
                'label' => esc_html__('Size', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-link:hover .aeo-button-icon img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_spacing_hover',
            [
                'label' => esc_html__('Spacing', 'advanced-elementor-addon'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-button-link:hover .elementor-button-icon.aeo-align-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-button-link:hover .elementor-button-icon.aeo-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $this->add_render_attribute('wrapper', 'class', 'aeo-button-wrapper');

        // Button link attributes
        if (!empty($settings['link']['url'])) {
            $this->add_link_attributes('button', $settings['link']);
        }

        $this->add_render_attribute('button', 'class', [
            'aeo-button-link',
            'aeo-size-' . esc_attr($settings['size']),
        ]);

        if (!empty($settings['button_style'])) {
            $this->add_render_attribute('button', 'class', 'aeo-btn-' . esc_attr($settings['button_style']));
        }

        if ($settings['button_style'] === 'buzz' && !empty($settings['buzz_direction'])) {
            $this->add_render_attribute('button', 'class', 'aeo-buzz-dir-' . esc_attr($settings['buzz_direction']));
        }

        if ($settings['button_style'] === 'shutter' && !empty($settings['shutter_direction'])) {
            $this->add_render_attribute('button', 'class', 'aeo-shutter-dir-' . esc_attr($settings['shutter_direction']));
        }

        if ($settings['button_style'] === 'split_reveal' && !empty($settings['reveal_direction'])) {
            $this->add_render_attribute('button', 'class', 'aeo-split-dir-' . esc_attr($settings['reveal_direction']));
        }

        if ($settings['button_style'] === 'flip_3d' && !empty($settings['flip_direction'])) {
            $this->add_render_attribute('button', 'class', 'aeo-flip-dir-' . esc_attr($settings['flip_direction']));
        }

        if (!empty($settings['button_css_id'])) {
            $this->add_render_attribute('button', 'id', esc_attr($settings['button_css_id']));
        }

        // Render Icon
        $icon_html = '';
        if (!empty($settings['selected_icon']['value'])) {
            $icon_html = '<span class="elementor-button-icon aeo-button-icon aeo-align-icon-' . esc_attr($settings['icon_align']) . '">';
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']);
            $icon_html .= ob_get_clean();
            $icon_html .= '</span>';
        }

        $text_html = '<span class="aeo-button-text-content">' . esc_html($settings['text']) . '</span>';
        
        // Combine text + icon based on align
        $content_inner = '';
        if ($settings['icon_align'] === 'left') {
            $content_inner = $icon_html . $text_html;
        } else {
            $content_inner = $text_html . $icon_html;
        }

        ?>
        <div <?php $this->print_render_attribute_string('wrapper'); ?>>
            <?php if ($settings['button_style'] === 'flip_3d') : ?>
                <div class="aeo-button-3d-wrapper">
            <?php endif; ?>

            <a <?php $this->print_render_attribute_string('button'); ?>>
                <?php if ($settings['button_style'] === 'shutter') : ?>
                    <span class="aeo-btn-shutter-bg"></span>
                    <span class="aeo-button-text">
                        <?php echo $content_inner; ?>
                    </span>
                <?php elseif ($settings['button_style'] === 'split_reveal') : ?>
                    <!-- The split cover elements (top/bottom or left/right depending on direction) -->
                    <span class="aeo-btn-split-top">
                        <span class="aeo-btn-split-inner">
                            <?php echo $content_inner; ?>
                        </span>
                    </span>
                    <span class="aeo-btn-split-bottom">
                        <span class="aeo-btn-split-inner">
                            <?php echo $content_inner; ?>
                        </span>
                    </span>
                    <!-- Underlayer text which gets revealed -->
                    <span class="aeo-button-text aeo-btn-reveal-underlayer">
                        <?php echo esc_html($settings['reveal_text'] ?? ''); ?>
                    </span>
                <?php elseif ($settings['button_style'] === 'border_draw') : ?>
                    <span class="aeo-border-line aeo-border-line-top"></span>
                    <span class="aeo-border-line aeo-border-line-right"></span>
                    <span class="aeo-border-line aeo-border-line-bottom"></span>
                    <span class="aeo-border-line aeo-border-line-left"></span>
                    <span class="aeo-button-text">
                        <?php echo $content_inner; ?>
                    </span>
                <?php elseif ($settings['button_style'] === 'liquid_fill') : ?>
                    <span class="aeo-liquid-bg">
                        <span class="aeo-liquid-wave aeo-liquid-wave-1"></span>
                        <span class="aeo-liquid-wave aeo-liquid-wave-2"></span>
                    </span>
                    <span class="aeo-button-text">
                        <?php echo $content_inner; ?>
                    </span>
                <?php elseif ($settings['button_style'] === 'flip_3d') : ?>
                    <span class="aeo-btn-3d-front">
                        <span class="aeo-button-text">
                            <?php echo $content_inner; ?>
                        </span>
                    </span>
                    <span class="aeo-btn-3d-back">
                        <span class="aeo-button-text-back">
                            <?php echo esc_html($settings['back_text'] ?? ''); ?>
                        </span>
                    </span>
                <?php elseif ($settings['button_style'] === 'glitch') : ?>
                    <!-- Core text content and two duplicate glitch layers -->
                    <span class="aeo-button-text" data-text="<?php echo esc_attr($settings['text'] ?? ''); ?>">
                        <?php echo $content_inner; ?>
                    </span>
                    <span class="aeo-btn-glitch-layer aeo-btn-glitch-layer-1" data-text="<?php echo esc_attr($settings['text'] ?? ''); ?>"></span>
                    <span class="aeo-btn-glitch-layer aeo-btn-glitch-layer-2" data-text="<?php echo esc_attr($settings['text'] ?? ''); ?>"></span>
                <?php elseif ($settings['button_style'] === 'particle_burst') : ?>
                    <span class="aeo-button-text" 
                          data-particle-color="<?php echo esc_attr($settings['particle_color'] ?? ''); ?>" 
                          data-particle-count="<?php echo esc_attr($settings['particle_count']['size'] ?? 25); ?>" 
                          data-particle-spread="<?php echo esc_attr($settings['particle_spread']['size'] ?? 80); ?>">
                        <?php echo $content_inner; ?>
                    </span>
                <?php else : ?>
                    <span class="aeo-button-text">
                        <?php echo $content_inner; ?>
                    </span>
                <?php endif; ?>
            </a>

            <?php if ($settings['button_style'] === 'flip_3d') : ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var buttonClasses = 'aeo-button-link aeo-size-' + settings.size;
        buttonClasses += ' aeo-btn-' + settings.button_style;

        if (settings.button_style === 'buzz' && settings.buzz_direction) {
            buttonClasses += ' aeo-buzz-dir-' + settings.buzz_direction;
        }
        if (settings.button_style === 'shutter' && settings.shutter_direction) {
            buttonClasses += ' aeo-shutter-dir-' + settings.shutter_direction;
        }
        if (settings.button_style === 'split_reveal' && settings.reveal_direction) {
            buttonClasses += ' aeo-split-dir-' + settings.reveal_direction;
        }
        if (settings.button_style === 'flip_3d' && settings.flip_direction) {
            buttonClasses += ' aeo-flip-dir-' + settings.flip_direction;
        }

        var buttonId = settings.button_css_id ? ' id="' + settings.button_css_id + '"' : '';

        // Render Icon
        var iconHtml = '';
        if (settings.selected_icon && settings.selected_icon.value) {
            var iconClass = 'elementor-button-icon aeo-button-icon aeo-align-icon-' + settings.icon_align;
            iconHtml = '<span class="' + iconClass + '">';
            if (settings.selected_icon.library === 'svg') {
                var svgUrl = settings.selected_icon.value.url ? settings.selected_icon.value.url : '';
                iconHtml += '<img src="' + svgUrl + '" class="e-font-icon-svg" aria-hidden="true" style="width: 1em; height: 1em; fill: currentColor; vertical-align: middle;" />';
            } else {
                var iconVal = typeof settings.selected_icon.value === 'string' ? settings.selected_icon.value : '';
                iconHtml += '<span class="' + iconVal + '" aria-hidden="true"></span>';
            }
            iconHtml += '</span>';
        }

        var textHtml = '<span class="aeo-button-text-content">' + settings.text + '</span>';

        var contentInner = '';
        if (settings.icon_align === 'left') {
            contentInner = iconHtml + textHtml;
        } else {
            contentInner = textHtml + iconHtml;
        }
        #>
        <div class="aeo-button-wrapper">
            <# if (settings.button_style === 'flip_3d') { #>
                <div class="aeo-button-3d-wrapper">
            <# } #>

            <a class="{{ buttonClasses }}"{{{ buttonId }}}<# if (settings.link && settings.link.url) { #> href="{{ settings.link.url }}"<# } #>>
                <# if (settings.button_style === 'shutter') { #>
                    <span class="aeo-btn-shutter-bg"></span>
                    <span class="aeo-button-text">
                        {{{ contentInner }}}
                    </span>
                <# } else if (settings.button_style === 'split_reveal') { #>
                    <span class="aeo-btn-split-top">
                        <span class="aeo-btn-split-inner">
                            {{{ contentInner }}}
                        </span>
                    </span>
                    <span class="aeo-btn-split-bottom">
                        <span class="aeo-btn-split-inner">
                            {{{ contentInner }}}
                        </span>
                    </span>
                    <span class="aeo-button-text aeo-btn-reveal-underlayer">
                        {{ settings.reveal_text }}
                    </span>
                <# } else if (settings.button_style === 'border_draw') { #>
                    <span class="aeo-border-line aeo-border-line-top"></span>
                    <span class="aeo-border-line aeo-border-line-right"></span>
                    <span class="aeo-border-line aeo-border-line-bottom"></span>
                    <span class="aeo-border-line aeo-border-line-left"></span>
                    <span class="aeo-button-text">
                        {{{ contentInner }}}
                    </span>
                <# } else if (settings.button_style === 'liquid_fill') { #>
                    <span class="aeo-liquid-bg">
                        <span class="aeo-liquid-wave aeo-liquid-wave-1"></span>
                        <span class="aeo-liquid-wave aeo-liquid-wave-2"></span>
                    </span>
                    <span class="aeo-button-text">
                        {{{ contentInner }}}
                    </span>
                <# } else if (settings.button_style === 'flip_3d') { #>
                    <span class="aeo-btn-3d-front">
                        <span class="aeo-button-text">
                            {{{ contentInner }}}
                        </span>
                    </span>
                    <span class="aeo-btn-3d-back">
                        <span class="aeo-button-text-back">
                            {{ settings.back_text }}
                        </span>
                    </span>
                <# } else if (settings.button_style === 'glitch') { #>
                    <span class="aeo-button-text" data-text="{{ settings.text }}">
                        {{{ contentInner }}}
                    </span>
                    <span class="aeo-btn-glitch-layer aeo-btn-glitch-layer-1" data-text="{{ settings.text }}"></span>
                    <span class="aeo-btn-glitch-layer aeo-btn-glitch-layer-2" data-text="{{ settings.text }}"></span>
                <# } else if (settings.button_style === 'particle_burst') { #>
                    <span class="aeo-button-text" 
                          data-particle-color="{{ settings.particle_color }}" 
                          data-particle-count="{{ (settings.particle_count && settings.particle_count.size) || 25 }}" 
                          data-particle-spread="{{ (settings.particle_spread && settings.particle_spread.size) || 80 }}">
                        {{{ contentInner }}}
                    </span>
                <# } else { #>
                    <span class="aeo-button-text">
                        {{{ contentInner }}}
                    </span>
                <# } #>
            </a>

            <# if (settings.button_style === 'flip_3d') { #>
                </div>
            <# } #>
        </div>
        <?php
    }
}
