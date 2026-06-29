<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Style_Controls {

    /*
    |--------------------------------------------------------------------------
    | CARD
    |--------------------------------------------------------------------------
    */

    public static function register_card_controls($widget) {

        $widget->start_controls_section(
            'card_style_section',
            [
                'label' => 'Card',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

		$widget->add_control(
			'card_layout_direction',
			[
				'label' => 'Card Orientation',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'vertical',
				'options' => [
					'vertical' => 'Vertical (Stacked)',
					'horizontal' => 'Horizontal (Side-by-Side)',
				],
				'prefix_class' => 'amna-card-dir-',
			]
		);

		$widget->add_responsive_control(
			'card_horizontal_image_width',
			[
				'label' => 'Image Width (%)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 45,
					'unit' => '%',
				],
				'range' => [
					'%' => [
						'min' => 10,
						'max' => 90,
					],
				],
				'condition' => [
					'card_layout_direction' => 'horizontal',
				],
				'selectors' => [
					'{{WRAPPER}}.amna-card-dir-horizontal .amna-core-image-wrap' => 'flex: 0 0 {{SIZE}}% !important; width: {{SIZE}}% !important;',
				],
			]
		);
		
		/*
		|--------------------------------------------------------------------------
		| COLUMN GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'card_column_gap',
			[
				'label' => 'Column Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-grid' => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .swiper-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
        /*
        |--------------------------------------------------------------------------
        | ALIGNMENT
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'card_alignment',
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
                    '{{WRAPPER}} .amna-core-card' =>
                        'text-align: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ITEMS SPACING
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'card_item_spacing',
            [
                'label' => 'Items Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card > *' =>
                        'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BACKGROUND
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_background',
            [
                'label' => 'Background',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BACKGROUND
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_hover_background',
            [
                'label' => 'Hover Background',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | FEATURED IMAGE AS BACKGROUND
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_use_featured_image_bg',
            [
                'label' => 'Featured Image as Background',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | STATIC BACKGROUND IMAGE
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_bg_image',
            [
                'label' => 'Background Image',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'condition' => [
                    'card_use_featured_image_bg' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' => 'background-image: url("{{URL}}");',
                ],
            ]
        );

        $widget->add_control(
            'card_bg_position',
            [
                'label' => 'Background Position',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => [
                    'left top' => 'Left Top',
                    'left center' => 'Left Center',
                    'left bottom' => 'Left Bottom',
                    'right top' => 'Right Top',
                    'right center' => 'Right Center',
                    'right bottom' => 'Right Bottom',
                    'center top' => 'Center Top',
                    'center center' => 'Center Center',
                    'center bottom' => 'Center Bottom',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' => 'background-position: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'card_bg_repeat',
            [
                'label' => 'Background Repeat',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'no-repeat',
                'options' => [
                    'no-repeat' => 'No-repeat',
                    'repeat' => 'Repeat',
                    'repeat-x' => 'Repeat-x',
                    'repeat-y' => 'Repeat-y',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' => 'background-repeat: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'card_bg_size',
            [
                'label' => 'Background Size',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'auto' => 'Auto',
                    'cover' => 'Cover',
                    'contain' => 'Contain',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' => 'background-size: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BACKGROUND OVERLAY
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_overlay_heading',
            [
                'label' => 'Background Overlay',
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $widget->add_control(
            'card_overlay_color',
            [
                'label' => 'Overlay Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card-overlay' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'card_overlay_hover_color',
            [
                'label' => 'Hover Overlay Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover .amna-core-card-overlay' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'card_overlay_opacity',
            [
                'label' => 'Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card-overlay' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $widget->add_control(
            'card_overlay_hover_opacity',
            [
                'label' => 'Hover Opacity',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover .amna-core-card-overlay' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BORDER
        |--------------------------------------------------------------------------
        */

        $widget->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .amna-core-card',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BORDER COLOR
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_hover_border_color',
            [
                'label' => 'Hover Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover' =>
                        'border-color: {{VALUE}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | PADDING
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'card_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-content' =>
                        'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BORDER RADIUS
        |--------------------------------------------------------------------------
        */

        $widget->add_responsive_control(
            'card_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' =>
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BOX SHADOW
        |--------------------------------------------------------------------------
        */

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_shadow',
                'selector' => '{{WRAPPER}} .amna-core-card',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER BOX SHADOW
        |--------------------------------------------------------------------------
        */

        $widget->start_controls_tabs('card_hover_shadow_tabs');

        $widget->start_controls_tab(
            'card_hover_shadow_tab',
            [
                'label' => 'Hover Box Shadow',
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_hover_shadow',
                'selector' => '{{WRAPPER}} .amna-core-card:hover',
            ]
        );

        $widget->end_controls_tab();

        $widget->end_controls_tabs();

        /*
        |--------------------------------------------------------------------------
        | HOVER TRANSLATE
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_hover_translate',
            [
                'label' => 'Hover Translate Y',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover' =>
                        'transform: translateY({{SIZE}}px);',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | TRANSITION DURATION
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'card_transition_duration',
            [
                'label' => 'Hover Animation Duration',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 5000,
                    ],
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card' =>
                        'transition-duration: {{SIZE}}ms;',
                ],
            ]
        );

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE
    |--------------------------------------------------------------------------
    */

    public static function register_image_controls($widget) {

        $widget->start_controls_section(
            'image_style_section',
            [
                'label' => 'Image',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_responsive_control(
            'image_alignment',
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
                    '{{WRAPPER}} .amna-core-image' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .amna-core-image img' => 'display: inline-block;',
                ],
            ]
        );

        $widget->add_responsive_control(
            'image_width',
            [
                'label' => 'Width',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'size_units' => ['px', '%'],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image img' =>
                        'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'image_height',
            [
                'label' => 'Height',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'size_units' => ['px'],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image img' =>
                        'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_control(
            'image_object_fit',
            [
                'label' => 'Object Fit',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',

                'options' => [
                    'cover' => 'Cover',
                    'contain' => 'Contain',
                    'fill' => 'Fill',
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image img' =>
                        'object-fit: {{VALUE}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'image_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image' =>
                        'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'image_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image img' =>
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_shadow',
                'selector' => '{{WRAPPER}} .amna-core-image img',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER SCALE
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'image_hover_scale',
            [
                'label' => 'Hover Scale',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 2,
                        'step' => 0.1,
                    ],
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-card:hover .amna-core-image img' =>
                        'transform: scale({{SIZE}});',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | TRANSITION DURATION
        |--------------------------------------------------------------------------
        */

        $widget->add_control(
            'image_transition_duration',
            [
                'label' => 'Hover Animation Duration',
                'type' => \Elementor\Controls_Manager::SLIDER,

                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 5000,
                    ],
                ],

                'selectors' => [
                    '{{WRAPPER}} .amna-core-image img' =>
                        'transition-duration: {{SIZE}}ms;',
                ],
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| IMAGE GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'image_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-image' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| IMAGE SIZE
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'image_size',
			[
				'label' => 'Image Size',
				'type' => \Elementor\Controls_Manager::SELECT,

				'default' => 'large',

				'options' => [
					'thumbnail' => 'Thumbnail',
					'medium' => 'Medium',
					'large' => 'Large',
					'full' => 'Full',
				],
			]
		);

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | TITLE
    |--------------------------------------------------------------------------
    */

    public static function register_title_controls($widget) {

        $widget->start_controls_section(
            'title_style_section',
            [
                'label' => 'Title',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'title_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-title' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'title_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-title:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .amna-core-title',
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| TITLE GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'title_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | EXCERPT
    |--------------------------------------------------------------------------
    */

    public static function register_excerpt_controls($widget) {

        $widget->start_controls_section(
            'excerpt_style_section',
            [
                'label' => 'Excerpt',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'excerpt_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-excerpt' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'excerpt_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-excerpt:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'selector' => '{{WRAPPER}} .amna-core-excerpt',
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'excerpt_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				
				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .amna-core-excerpt' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | CONTENT
    |--------------------------------------------------------------------------
    |
    */

    public static function register_content_controls($widget) {

        $widget->start_controls_section(
            'content_style_section',
            [
                'label' => 'Content',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'content_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-post-content' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'content_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-post-content:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'content_typography',
                'selector' => '{{WRAPPER}} .amna-core-post-content',
            ]
        );
		
		$widget->add_responsive_control(
			'content_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .amna-core-post-content' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | META
    |--------------------------------------------------------------------------
    */

    public static function register_meta_controls($widget) {

        $widget->start_controls_section(
            'meta_style_section',
            [
                'label' => 'Custom Fields',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'meta_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-meta-item' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'meta_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-meta-item:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'selector' => '{{WRAPPER}} .amna-core-meta-item',
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'meta_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-meta-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $widget->end_controls_section();
    }
	

    /*
	|--------------------------------------------------------------------------
	| DATE CONTROLS
	|--------------------------------------------------------------------------
	*/

	public static function register_date_controls($widget) {

		$widget->start_controls_section(
			'date_style_section',
			[
				'label' => 'Date',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'date_typography',
				'selector' => '{{WRAPPER}} .amna-core-date',
			]
		);

		$widget->add_control(
			'date_color',
			[
				'label' => 'Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-date' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'date_hover_color',
			[
				'label' => 'Hover Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-date:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_responsive_control(
			'date_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-date' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$widget->end_controls_section();
	}

	public static function register_reading_time_controls($widget) {

		$widget->start_controls_section(
			'reading_time_style_section',
			[
				'label' => 'Reading Time',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'reading_time_typography',
				'selector' => '{{WRAPPER}} .amna-core-reading-time',
			]
		);

		$widget->add_control(
			'reading_time_color',
			[
				'label' => 'Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-reading-time' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'reading_time_hover_color',
			[
				'label' => 'Hover Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-reading-time:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_responsive_control(
			'reading_time_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-reading-time' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$widget->end_controls_section();
	}
	
	/*
|--------------------------------------------------------------------------
| CATEGORY
|--------------------------------------------------------------------------
*/

public static function register_category_controls($widget) {

		$widget->start_controls_section(
			'category_style_section',
			[
				'label' => 'Category',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		/*
		|--------------------------------------------------------------------------
		| STYLE PRESET
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_style_preset',
			[
				'label' => 'Style Preset',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => [
					'inline' => 'Inline (Text)',
					'badge' => 'Badge (Pill)',
				],
				'prefix_class' => 'amna-category-style-',
			]
		);

		/*
		|--------------------------------------------------------------------------
		| COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_color',
			[
				'label' => 'Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item' => 'color: {{VALUE}};',
					'{{WRAPPER}} .amna-core-category-item a' => 'color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| HOVER COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_hover_color',
			[
				'label' => 'Hover Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .amna-core-category-item:hover a' => 'color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| BACKGROUND COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_bg_color',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item' => 'background-color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| HOVER BACKGROUND COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_hover_bg_color',
			[
				'label' => 'Hover Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| TYPOGRAPHY
		|--------------------------------------------------------------------------
		*/

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography',
				'selector' => '{{WRAPPER}} .amna-core-category-item',
			]
		);

		/*
		|--------------------------------------------------------------------------
		| BORDER
		|--------------------------------------------------------------------------
		*/

		$widget->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'category_border',
				'selector' => '{{WRAPPER}} .amna-core-category-item',
			]
		);

		/*
		|--------------------------------------------------------------------------
		| HOVER BORDER COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'category_hover_border_color',
			[
				'label' => 'Hover Border Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| PADDING
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'category_padding',
			[
				'label' => 'Padding',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| BORDER RADIUS
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'category_border_radius',
			[
				'label' => 'Border Radius',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,

				'selectors' => [
					'{{WRAPPER}} .amna-core-category-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| GAP
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'category_gap',
			[
				'label' => 'Bottom Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],

				'selectors' => [
					'{{WRAPPER}} .amna-core-category' =>
						'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$widget->end_controls_section();
	}

    /*
    |--------------------------------------------------------------------------
    | CUSTOM TEXT
    |--------------------------------------------------------------------------
    */

    public static function register_custom_text_controls($widget) {

        $widget->start_controls_section(
            'custom_text_style_section',
            [
                'label' => 'Custom Text',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'custom_text_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-custom-text' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'custom_text_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-custom-text:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'custom_text_typography',
                'selector' => '{{WRAPPER}} .amna-core-custom-text',
            ]
        );

        $widget->end_controls_section();
    }

    /*
    |--------------------------------------------------------------------------
    | BUTTON
    |--------------------------------------------------------------------------
    */

    public static function register_button_controls($widget) {

        $widget->start_controls_section(
            'button_style_section',
            [
                'label' => 'Button',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->add_control(
            'button_color',
            [
                'label' => 'Text Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button' =>
                        'color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'button_hover_color',
            [
                'label' => 'Hover Color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button:hover' =>
                        'color: {{VALUE}};',
                ],
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| ICON COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
            'button_icon_color',
            [
                'label' => 'Icon color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button svg, {{WRAPPER}} .amna-core-button svg' =>
                        'color: {{VALUE}};
						fill: {{VALUE}};',
                ],
            ]
        );

		/*
		|--------------------------------------------------------------------------
		| ICON HOVER COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
            'button_icon_hove_color',
            [
                'label' => 'Icon Hover color',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button:hover svg, {{WRAPPER}} .amna-core-button:hover svg' =>
                        'color: {{VALUE}};
						fill: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'button_background',
            [
                'label' => 'Background',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'button_hover_background',
            [
                'label' => 'Hover Background',
                'type' => \Elementor\Controls_Manager::COLOR,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button:hover' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'button_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button' =>
                        'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'button_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,

                'selectors' => [
                    '{{WRAPPER}} .amna-core-button' =>
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .amna-core-button',
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .amna-core-button',
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_shadow',
                'selector' => '{{WRAPPER}} .amna-core-button',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | HOVER SHADOW
        |--------------------------------------------------------------------------
        */

        $widget->start_controls_tabs('button_hover_shadow_tabs');

        $widget->start_controls_tab(
            'button_hover_shadow_tab',
            [
                'label' => 'Hover Box Shadow',
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_hover_shadow',
                'selector' => '{{WRAPPER}} .amna-core-button:hover',
            ]
        );

        $widget->end_controls_tab();

        $widget->end_controls_tabs();

        $widget->end_controls_section();
    }
	
	/*
	|--------------------------------------------------------------------------
	| ARROW CONTROLS
	|--------------------------------------------------------------------------
	*/

	public static function register_arrow_controls($widget, $with_pagination = true) {

		$widget->start_controls_section(
			'arrow_style_section',
			[
				'label' => 'Carousel Arrows',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		/*
		|--------------------------------------------------------------------------
		| SIZE
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'arrow_size',
			[
				'label' => 'Arrow Size',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 20,
						'max' => 100,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .amna-core-swiper' => '
						--amna-arrow-size: {{SIZE}}{{UNIT}};
					',

					'{{WRAPPER}} .swiper-button-prev:after,
					{{WRAPPER}} .swiper-button-next:after' => '
						font-size: calc({{SIZE}}{{UNIT}} / 2);
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'arrow_color',
			[
				'label' => 'Arrow Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev,
					{{WRAPPER}} .swiper-button-next' => 'color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| BACKGROUND
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'arrow_bg_color',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev,
					{{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| BORDER RADIUS
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'arrow_border_radius',
			[
				'label' => 'Border Radius',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,

				'size_units' => ['px', '%'],

				'selectors' => [
					'{{WRAPPER}} .amna-core-swiper' => '
						--amna-arrow-radius:
						{{TOP}}{{UNIT}}
						{{RIGHT}}{{UNIT}}
						{{BOTTOM}}{{UNIT}}
						{{LEFT}}{{UNIT}};
					',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'arrow_border',
				'selector' => '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next',
			]
		);

		/*
		|--------------------------------------------------------------------------
		| HORIZONTAL OFFSET
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'arrow_horizontal_offset',
			[
				'label' => 'Horizontal Offset',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .amna-core-swiper' => '
						--amna-arrow-horizontal: {{SIZE}}{{UNIT}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| VERTICAL OFFSET
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'arrow_vertical_offset',
			[
				'label' => 'Vertical Offset',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => -200,
						'max' => 200,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .amna-core-swiper' => '
						--amna-arrow-vertical: {{SIZE}}{{UNIT}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| INSIDE / OUTSIDE
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'arrow_inside_outside',
			[
				'label' => 'Arrow Position',
				'type' => \Elementor\Controls_Manager::SELECT,

				'default' => 'inside',

				'options' => [
					'inside' => 'Inside',
					'outside' => 'Outside',
				],
			]
		);

		$widget->add_control(
			'arrow_inside_notice',
			[
				'type' => \Elementor\Controls_Manager::RAW_HTML,

				'raw' => 'Use Horizontal Offset to fine tune arrow spacing.',
			]
		);
		
		if ($with_pagination) {
			/*
			|--------------------------------------------------------------------------
			| PAGINATION HEADING
			|--------------------------------------------------------------------------
			*/

			$widget->add_control(
				'swiper_pagination_heading',
				[
					'label' => 'Pagination Dots',
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);

			/*
			|--------------------------------------------------------------------------
			| ENABLE PAGINATION
			|--------------------------------------------------------------------------
			*/

			$widget->add_control(
				'show_swiper_pagination',
				[
					'label' => 'Show Pagination',
					'type' => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default' => 'yes',
				]
			);

			/*
			|--------------------------------------------------------------------------
			| DOT SIZE
			|--------------------------------------------------------------------------
			*/

			$widget->add_responsive_control(
				'swiper_dot_size',
				[
					'label' => 'Dot Size',
					'type' => \Elementor\Controls_Manager::SLIDER,

					'size_units' => ['px'],

					'range' => [
						'px' => [
							'min' => 4,
							'max' => 30,
						],
					],

					'selectors' => [

						'{{WRAPPER}} .swiper-pagination-bullet' => '
							width: {{SIZE}}{{UNIT}};
							height: {{SIZE}}{{UNIT}};
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| ACTIVE WIDTH
			|--------------------------------------------------------------------------
			*/

			$widget->add_responsive_control(
				'swiper_active_dot_width',
				[
					'label' => 'Active Dot Width',
					'type' => \Elementor\Controls_Manager::SLIDER,

					'size_units' => ['px'],

					'range' => [
						'px' => [
							'min' => 6,
							'max' => 80,
						],
					],

					'selectors' => [

						'{{WRAPPER}} .swiper-pagination-bullet-active' => '
							width: {{SIZE}}{{UNIT}};
							border-radius: 100px;
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| SPACING
			|--------------------------------------------------------------------------
			*/

			$widget->add_responsive_control(
				'swiper_dot_spacing',
				[
					'label' => 'Dots Spacing',
					'type' => \Elementor\Controls_Manager::SLIDER,

					'size_units' => ['px'],

					'range' => [
						'px' => [
							'min' => 0,
							'max' => 30,
						],
					],

					'selectors' => [

						'{{WRAPPER}} .swiper-pagination-bullet' => '
							margin: 0 {{SIZE}}{{UNIT}};
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| COLOR
			|--------------------------------------------------------------------------
			*/

			$widget->add_control(
				'swiper_dot_color',
				[
					'label' => 'Dot Color',
					'type' => \Elementor\Controls_Manager::COLOR,

					'selectors' => [
						'{{WRAPPER}} .swiper-pagination-bullet' => '
							background: {{VALUE}};
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| ACTIVE COLOR
			|--------------------------------------------------------------------------
			*/

			$widget->add_control(
				'swiper_dot_active_color',
				[
					'label' => 'Active Dot Color',
					'type' => \Elementor\Controls_Manager::COLOR,

					'selectors' => [
						'{{WRAPPER}} .swiper-pagination-bullet-active' => '
							background: {{VALUE}};
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| HOVER COLOR
			|--------------------------------------------------------------------------
			*/

			$widget->add_control(
				'swiper_dot_hover_color',
				[
					'label' => 'Hover Color',
					'type' => \Elementor\Controls_Manager::COLOR,

					'selectors' => [
						'{{WRAPPER}} .swiper-pagination-bullet:hover' => '
							background: {{VALUE}};
						',
					],
				]
			);

			/*
			|--------------------------------------------------------------------------
			| POSITION
			|--------------------------------------------------------------------------
			*/

			$widget->add_responsive_control(
				'swiper_pagination_position',
				[
					'label' => 'Vertical Position',
					'type' => \Elementor\Controls_Manager::SLIDER,

					'size_units' => ['px'],

					'range' => [
						'px' => [
							'min' => -100,
							'max' => 100,
						],
					],

					'selectors' => [

						'{{WRAPPER}} .swiper-pagination' => '
							bottom: {{SIZE}}{{UNIT}};
						',
					],
				]
			);
		}

		$widget->end_controls_section();
	}

	public static function register_pagination_style_controls($widget) {

		$widget->start_controls_section(
			'pagination_style_section',
			[
				'label' => 'Carousel Pagination',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_swiper_pagination' => 'yes',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| DOT SIZE
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'swiper_dot_size',
			[
				'label' => 'Dot Size',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 4,
						'max' => 30,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .swiper-pagination-bullet' => '
						width: {{SIZE}}{{UNIT}};
						height: {{SIZE}}{{UNIT}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| ACTIVE WIDTH
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'swiper_active_dot_width',
			[
				'label' => 'Active Dot Width',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 6,
						'max' => 80,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .swiper-pagination-bullet-active' => '
						width: {{SIZE}}{{UNIT}};
						border-radius: 100px;
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| SPACING
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'swiper_dot_spacing',
			[
				'label' => 'Dots Spacing',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .swiper-pagination-bullet' => '
						margin: 0 {{SIZE}}{{UNIT}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'swiper_dot_color',
			[
				'label' => 'Dot Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => '
						background: {{VALUE}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| ACTIVE COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'swiper_dot_active_color',
			[
				'label' => 'Active Dot Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet-active' => '
						background: {{VALUE}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| HOVER COLOR
		|--------------------------------------------------------------------------
		*/

		$widget->add_control(
			'swiper_dot_hover_color',
			[
				'label' => 'Hover Color',
				'type' => \Elementor\Controls_Manager::COLOR,

				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet:hover' => '
						background: {{VALUE}};
					',
				],
			]
		);

		/*
		|--------------------------------------------------------------------------
		| POSITION
		|--------------------------------------------------------------------------
		*/

		$widget->add_responsive_control(
			'swiper_pagination_position',
			[
				'label' => 'Vertical Position',
				'type' => \Elementor\Controls_Manager::SLIDER,

				'size_units' => ['px'],

				'range' => [
					'px' => [
						'min' => -100,
						'max' => 100,
					],
				],

				'selectors' => [

					'{{WRAPPER}} .swiper-pagination' => '
						bottom: {{SIZE}}{{UNIT}};
					',
				],
			]
		);

		$widget->end_controls_section();
	}

	public static function register_load_more_controls($widget) {

		$widget->start_controls_section(
			'load_more_style_section',
			[
				'label' => 'Load More Button',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'enable_pagination' => 'yes',
					'pagination_type' => 'load_more',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'load_more_typography',
				'selector' => '{{WRAPPER}} .amna-core-load-more-btn',
			]
		);

		$widget->start_controls_tabs('load_more_tabs');

		$widget->start_controls_tab(
			'load_more_normal_tab',
			[
				'label' => 'Normal',
			]
		);

		$widget->add_control(
			'load_more_text_color',
			[
				'label' => 'Text Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'load_more_bg_color',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$widget->end_controls_tab();

		$widget->start_controls_tab(
			'load_more_hover_tab',
			[
				'label' => 'Hover',
			]
		);

		$widget->add_control(
			'load_more_hover_text_color',
			[
				'label' => 'Text Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'load_more_hover_bg_color',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'load_more_hover_border_color',
			[
				'label' => 'Border Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$widget->end_controls_tab();

		$widget->end_controls_tabs();

		$widget->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'load_more_border',
				'selector' => '{{WRAPPER}} .amna-core-load-more-btn',
				'separator' => 'before',
			]
		);

		$widget->add_responsive_control(
			'load_more_border_radius',
			[
				'label' => 'Border Radius',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->add_responsive_control(
			'load_more_padding',
			[
				'label' => 'Padding',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->add_responsive_control(
			'load_more_margin',
			[
				'label' => 'Margin',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-core-load-more-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'load_more_shadow',
				'selector' => '{{WRAPPER}} .amna-core-load-more-btn',
			]
		);

		$widget->end_controls_section();
	}

	public static function register_rating_controls($widget) {

		$widget->start_controls_section(
			'rating_style_section',
			[
				'label' => 'Rating',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$widget->add_responsive_control(
			'rating_align',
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
					'{{WRAPPER}} .amna-core-rating-wrap' => 'text-align: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'rating_filled_color',
			[
				'label' => 'Filled Star Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffcc00',
				'selectors' => [
					'{{WRAPPER}} .amna-core-rating .star-filled, {{WRAPPER}} .amna-core-rating .filled' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$widget->add_control(
			'rating_empty_color',
			[
				'label' => 'Empty Star Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#cccccc',
				'selectors' => [
					'{{WRAPPER}} .amna-core-rating .star-empty, {{WRAPPER}} .amna-core-rating .empty' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$widget->add_responsive_control(
			'rating_size',
			[
				'label' => 'Star Size',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 50,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .amna-core-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$widget->add_responsive_control(
			'rating_gap',
			[
				'label' => 'Gap',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .amna-core-rating' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$widget->add_responsive_control(
			'rating_margin',
			[
				'label' => 'Margin',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-core-rating-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->end_controls_section();
	}

	public static function register_slide_number_style_controls($widget) {

		$widget->start_controls_section(
			'section_style_slide_numbers',
			[
				'label' => 'Slide Numbers Style',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_slide_numbers' => 'yes',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'numbers_typography',
				'selector' => '{{WRAPPER}} .amna-carousel-numbers',
			]
		);

		$widget->add_control(
			'numbers_color',
			[
				'label' => 'Text Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'color: {{VALUE}};',
				],
			]
		);

		$widget->add_control(
			'numbers_bg_color',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'background-color: {{VALUE}};',
				],
			]
		);

		$widget->add_responsive_control(
			'numbers_padding',
			[
				'label' => 'Padding',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'numbers_border',
				'selector' => '{{WRAPPER}} .amna-carousel-numbers',
			]
		);

		$widget->add_control(
			'numbers_border_radius',
			[
				'label' => 'Border Radius',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$widget->add_responsive_control(
			'numbers_box_width',
			[
				'label' => 'Fixed Width (px)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 20,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'width: {{SIZE}}px; text-align: center; justify-content: center;',
				],
			]
		);

		$widget->add_responsive_control(
			'numbers_box_height',
			[
				'label' => 'Fixed Height (px)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 20,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .amna-carousel-numbers' => 'height: {{SIZE}}px; line-height: {{SIZE}}px; display: inline-flex; align-items: center;',
				],
			]
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'numbers_box_shadow',
				'selector' => '{{WRAPPER}} .amna-carousel-numbers',
			]
		);

		$widget->end_controls_section();
	}
}