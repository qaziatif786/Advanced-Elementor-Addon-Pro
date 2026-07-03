<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Dynamic_Heading_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_dynamic_heading';
    }

    public function get_title() {
        return 'Fancy Multi-Color Headline';
    }

    public function get_description() {
        return 'Create eye-catching headings with dual/triple colors, custom text-gradients, text-stroke, outlines, and background-clip mask effects.';
    }

    public function get_icon() {
        return 'eicon-animated-headline';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-dynamic-heading'];
    }

    public function get_html_wrapper_class() {
        return 'elementor-widget elementor-widget-' . $this->get_name() . ' elementor-widget-heading';
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - GENERAL
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'general_section',
            [
                'label' => 'General',
            ]
        );

        $this->add_control(
            'html_tag',
            [
                'label' => 'HTML Tag',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'h2',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
            ]
        );

        $this->add_responsive_control(
            'alignment',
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
                    'justify' => [
                        'title' => 'Justified',
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => 'Link',
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => '',
                    'nofollow' => '',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION - HEADING TEXT
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'heading_text_section',
            [
                'label' => 'Heading Text',
            ]
        );

        $this->add_control(
            'text_part_1',
            [
                'label' => 'Part 1 Text',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Creative ',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'text_part_2',
            [
                'label' => 'Part 2 Text',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Dynamic ',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'text_part_3',
            [
                'label' => 'Part 3 Text',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Heading',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - GLOBAL STYLE
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'global_style_section',
            [
                'label' => 'Global Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'global_typography',
                'selector' => '{{WRAPPER}} .aeo-dynamic-heading',
            ]
        );

        $this->add_control(
            'global_color_type',
            [
                'label' => 'Color Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient',
                ],
            ]
        );

        $this->add_control(
            'global_solid_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading, {{WRAPPER}} .aeo-dynamic-heading a' => 'color: {{VALUE}}; -webkit-text-fill-color: initial; background-image: none;',
                ],
                'condition' => [
                    'global_color_type' => 'solid',
                ],
            ]
        );

        // Global Gradient Controls
        $this->add_control(
            'global_grad_color1',
            [
                'label' => 'Gradient Color 1',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6c5ce7',
                'condition' => [
                    'global_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'global_grad_color2',
            [
                'label' => 'Gradient Color 2',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#a29bfe',
                'condition' => [
                    'global_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'global_grad_location1',
            [
                'label' => 'Location 1',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => '%',
                ],
                'condition' => [
                    'global_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'global_grad_location2',
            [
                'label' => 'Location 2',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'condition' => [
                    'global_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'global_grad_angle',
            [
                'label' => 'Angle',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 360,
                    ],
                ],
                'default' => [
                    'size' => 135,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading' => 'background-image: linear-gradient({{SIZE}}deg, {{global_grad_color1.VALUE}} {{global_grad_location1.SIZE}}%, {{global_grad_color2.VALUE}} {{global_grad_location2.SIZE}}%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;',
                ],
                'condition' => [
                    'global_color_type' => 'gradient',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - PART 1
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'part_1_style_section',
            [
                'label' => 'Part 1',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'part_1_display',
            [
                'label' => 'Display',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => 'Default',
                    'inline' => 'Inline',
                    'inline-block' => 'Inline Block',
                    'block' => 'Block',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-1' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'part_1_typography',
                'selector' => '{{WRAPPER}} .aeo-dynamic-heading-part-1',
            ]
        );

        $this->add_control(
            'part_1_color_type',
            [
                'label' => 'Color Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient',
                ],
            ]
        );

        $this->add_control(
            'part_1_solid_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-1' => 'color: {{VALUE}}; -webkit-text-fill-color: initial; background-image: none;',
                ],
                'condition' => [
                    'part_1_color_type' => 'solid',
                ],
            ]
        );

        // Part 1 Gradient Controls
        $this->add_control(
            'part_1_grad_color1',
            [
                'label' => 'Gradient Color 1',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff007f',
                'condition' => [
                    'part_1_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_1_grad_color2',
            [
                'label' => 'Gradient Color 2',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#7f00ff',
                'condition' => [
                    'part_1_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_1_grad_location1',
            [
                'label' => 'Location 1',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_1_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_1_grad_location2',
            [
                'label' => 'Location 2',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_1_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_1_grad_angle',
            [
                'label' => 'Angle',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 360,
                    ],
                ],
                'default' => [
                    'size' => 135,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-1' => 'background-image: linear-gradient({{SIZE}}deg, {{part_1_grad_color1.VALUE}} {{part_1_grad_location1.SIZE}}%, {{part_1_grad_color2.VALUE}} {{part_1_grad_location2.SIZE}}%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;',
                ],
                'condition' => [
                    'part_1_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_responsive_control(
            'part_1_spacing',
            [
                'label' => 'Right Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-1' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - PART 2
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'part_2_style_section',
            [
                'label' => 'Part 2',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'part_2_display',
            [
                'label' => 'Display',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => 'Default',
                    'inline' => 'Inline',
                    'inline-block' => 'Inline Block',
                    'block' => 'Block',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-2' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'part_2_typography',
                'selector' => '{{WRAPPER}} .aeo-dynamic-heading-part-2',
            ]
        );

        $this->add_control(
            'part_2_color_type',
            [
                'label' => 'Color Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient',
                ],
            ]
        );

        $this->add_control(
            'part_2_solid_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-2' => 'color: {{VALUE}}; -webkit-text-fill-color: initial; background-image: none;',
                ],
                'condition' => [
                    'part_2_color_type' => 'solid',
                ],
            ]
        );

        // Part 2 Gradient Controls
        $this->add_control(
            'part_2_grad_color1',
            [
                'label' => 'Gradient Color 1',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffeaa7',
                'condition' => [
                    'part_2_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_2_grad_color2',
            [
                'label' => 'Gradient Color 2',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fdcb6e',
                'condition' => [
                    'part_2_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_2_grad_location1',
            [
                'label' => 'Location 1',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_2_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_2_grad_location2',
            [
                'label' => 'Location 2',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_2_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_2_grad_angle',
            [
                'label' => 'Angle',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 360,
                    ],
                ],
                'default' => [
                    'size' => 135,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-2' => 'background-image: linear-gradient({{SIZE}}deg, {{part_2_grad_color1.VALUE}} {{part_2_grad_location1.SIZE}}%, {{part_2_grad_color2.VALUE}} {{part_2_grad_location2.SIZE}}%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;',
                ],
                'condition' => [
                    'part_2_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_responsive_control(
            'part_2_spacing',
            [
                'label' => 'Right Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-2' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE SECTION - PART 3
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'part_3_style_section',
            [
                'label' => 'Part 3',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'part_3_display',
            [
                'label' => 'Display',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => 'Default',
                    'inline' => 'Inline',
                    'inline-block' => 'Inline Block',
                    'block' => 'Block',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-3' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'part_3_typography',
                'selector' => '{{WRAPPER}} .aeo-dynamic-heading-part-3',
            ]
        );

        $this->add_control(
            'part_3_color_type',
            [
                'label' => 'Color Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient',
                ],
            ]
        );

        $this->add_control(
            'part_3_solid_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-3' => 'color: {{VALUE}}; -webkit-text-fill-color: initial; background-image: none;',
                ],
                'condition' => [
                    'part_3_color_type' => 'solid',
                ],
            ]
        );

        // Part 3 Gradient Controls
        $this->add_control(
            'part_3_grad_color1',
            [
                'label' => 'Gradient Color 1',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#81ecec',
                'condition' => [
                    'part_3_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_3_grad_color2',
            [
                'label' => 'Gradient Color 2',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00cec9',
                'condition' => [
                    'part_3_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_3_grad_location1',
            [
                'label' => 'Location 1',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_3_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_3_grad_location2',
            [
                'label' => 'Location 2',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'condition' => [
                    'part_3_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'part_3_grad_angle',
            [
                'label' => 'Angle',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 360,
                    ],
                ],
                'default' => [
                    'size' => 135,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-3' => 'background-image: linear-gradient({{SIZE}}deg, {{part_3_grad_color1.VALUE}} {{part_3_grad_location1.SIZE}}%, {{part_3_grad_color2.VALUE}} {{part_3_grad_location2.SIZE}}%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;',
                ],
                'condition' => [
                    'part_3_color_type' => 'gradient',
                ],
            ]
        );

        $this->add_responsive_control(
            'part_3_spacing',
            [
                'label' => 'Right Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-dynamic-heading-part-3' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $html_tag = \Elementor\Utils::validate_html_tag($settings['html_tag']);

        // Link wrapping setup
        $link_start = '';
        $link_end = '';
        if (!empty($settings['link']['url'])) {
            $this->add_link_attributes('heading_link', $settings['link']);
            $link_start = '<a ' . $this->get_render_attribute_string('heading_link') . '>';
            $link_end = '</a>';
        }

        // Setup individual parts HTML
        $parts_html = '';

        for ($i = 1; $i <= 3; $i++) {
            $text_key = 'text_part_' . $i;
            if (!empty($settings[$text_key])) {
                $part_classes = [
                    'aeo-dynamic-heading-part',
                    'aeo-dynamic-heading-part-' . $i
                ];

                $color_type_key = 'part_' . $i . '_color_type';
                if ($settings[$color_type_key] === 'gradient') {
                    $part_classes[] = 'aeo-dynamic-heading-gradient-text';
                }

                $parts_html .= sprintf(
                    '<span class="%s">%s</span>',
                    esc_attr(implode(' ', $part_classes)),
                    wp_kses_post($settings[$text_key])
                );
            }
        }

        // If no parts are filled, output nothing
        if (empty($parts_html)) {
            return;
        }

        // Global classes
        $heading_classes = ['elementor-heading-title', 'aeo-dynamic-heading'];
        if ($settings['global_color_type'] === 'gradient') {
            $heading_classes[] = 'aeo-dynamic-heading-gradient-text';
        }

        // Print output
        echo '<div class="aeo-dynamic-heading-wrapper">';
        printf(
            '<%1$s class="%2$s">%3$s%4$s%5$s</%1$s>',
            $html_tag,
            esc_attr(implode(' ', $heading_classes)),
            $link_start,
            $parts_html,
            $link_end
        );
        echo '</div>';
    }

    protected function content_template() {
        ?>
        <#
        var html_tag = elementor.helpers.validateHTMLTag(settings.html_tag);
        
        var link_start = '';
        var link_end = '';
        if (settings.link.url) {
            link_start = '<a href="' + settings.link.url + '">';
            link_end = '</a>';
        }
        
        var parts_html = '';
        for (var i = 1; i <= 3; i++) {
            var text_key = 'text_part_' + i;
            var color_type_key = 'part_' + i + '_color_type';
            if (settings[text_key]) {
                var classes = 'aeo-dynamic-heading-part aeo-dynamic-heading-part-' + i;
                if (settings[color_type_key] === 'gradient') {
                    classes += ' aeo-dynamic-heading-gradient-text';
                }
                parts_html += '<span class="' + classes + '">' + settings[text_key] + '</span>';
            }
        }
        
        if (parts_html) {
            var heading_classes = 'elementor-heading-title aeo-dynamic-heading';
            if (settings.global_color_type === 'gradient') {
                heading_classes += ' aeo-dynamic-heading-gradient-text';
            }
            #>
            <div class="aeo-dynamic-heading-wrapper">
                <{{{ html_tag }}} class="{{ heading_classes }}">
                    {{{ link_start }}}
                    {{{ parts_html }}}
                    {{{ link_end }}}
                </{{{ html_tag }}}>
            </div>
            <#
        }
        #>
        <?php
    }
}
