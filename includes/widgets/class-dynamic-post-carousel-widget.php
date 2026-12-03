<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Dynamic_Post_Carousel_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_dynamic_post_carousel';
    }

    public function get_title() {
        return 'Post Slider & Carousel';
    }

    public function get_description() {
        return 'Display your latest blog posts, case studies, or custom post types in a touch-friendly responsive carousel with custom design and navigation controls.';
    }

    public function get_icon() {
        return 'eicon-post-slider';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_style_depends() {
        return ['aeo-core-dynamic-posts'];
    }

    public function get_script_depends() {
        return ['aeo-core-widget'];
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'settings_section',
            [
                'label' => 'Settings',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | POST TYPES
        |--------------------------------------------------------------------------
        */

        $post_types = get_post_types(
			[
				'public' => true,
			],
			'objects'
		);

		$options = [];

		/*
		|--------------------------------------------------------------------------
		| EXCLUDED POST TYPES
		|--------------------------------------------------------------------------
		*/

		$excluded = [

			'attachment',

			'elementor_library',

			'e-floating-buttons',

			'product_variation',

			'nav_menu_item',

			'wp_navigation',

			'wp_template',

			'wp_template_part',

			'custom_css',

			'customize_changeset',

			'oembed_cache',

			'user_request',

			'wp_font_family',

			'wp_font_face',

			'anonymous_post',

			'anonymous-post',

			'anonymous_posts',

			'anonymous',

			'elementor-hf',

			'elementor_hf',
		];

		/*
		|--------------------------------------------------------------------------
		| BUILD OPTIONS
		|--------------------------------------------------------------------------
		*/

		foreach ($post_types as $post_type) {

			if (in_array($post_type->name, $excluded)) {
				continue;
			}

			$options[$post_type->name] = $post_type->label;
		}

        $this->add_control(
            'post_type',
            [
                'label' => 'Post Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $options,
                'default' => 'post',
            ]
        );

		// Fetch all terms across all public taxonomies (Categories, Tags, CPT taxonomies)
		$taxonomies = get_taxonomies(['public' => true], 'objects');
		$category_options = [];
		foreach ($taxonomies as $taxonomy) {
			$terms = get_terms([
				'taxonomy' => $taxonomy->name,
				'hide_empty' => false,
			]);
			if (!is_wp_error($terms) && !empty($terms)) {
				foreach ($terms as $term) {
					$category_options[$term->slug] = $term->name . ' (' . $taxonomy->label . ')';
				}
			}
		}

		$this->add_control(
			'categories',
			[
				'label' => 'Filter by Categories',
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $category_options,
				'multiple' => true,
				'label_block' => true,
			]
		);

		$this->add_control(
			'exclude_categories',
			[
				'label' => 'Exclude Categories',
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $category_options,
				'multiple' => true,
				'label_block' => true,
			]
		);

		$this->add_control(
			'include_post_ids',
			[
				'label' => 'Include Post IDs',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 12, 34, 56',
				'label_block' => true,
				'description' => 'Enter a comma-separated list of post IDs to include.',
			]
		);

		$this->add_control(
			'exclude_post_ids',
			[
				'label' => 'Exclude Post IDs',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 12, 34, 56',
				'label_block' => true,
				'description' => 'Enter a comma-separated list of post IDs to exclude.',
			]
		);

		$this->add_control(
			'search_term',
			[
				'label' => 'Search Query',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'Search posts...',
				'label_block' => true,
				'description' => 'Retrieve posts matching the search query.',
			]
		);

		$this->add_control(
			'orderby',
			[
				'label' => 'Order By',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date' => 'Date',
					'title' => 'Title',
					'ID' => 'ID',
					'menu_order' => 'Menu Order',
					'rand' => 'Random',
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label' => 'Order',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'ASC' => 'Ascending (ASC)',
					'DESC' => 'Descending (DESC)',
				],
			]
		);

		$this->add_control(
			'query_offset',
			[
				'label' => 'Offset',
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 0,
				'min' => 0,
				'description' => 'Number of post to displace or pass over.',
			]
		);


        /*
        
        |--------------------------------------------------------------------------
        | AUTOPLAY
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'carousel_autoplay',
            [
                'label' => 'Autoplay',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'return_value' => 'yes',
                            ]
        );

        /*
        |--------------------------------------------------------------------------
        | PAUSE ON HOVER
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'pause_on_hover',
            [
                'label' => 'Pause On Hover',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                                        'carousel_autoplay' => 'yes',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | AUTOPLAY SPEED
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'autoplay_speed',
            [
                'label' => 'Autoplay Speed',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'condition' => [
                                        'carousel_autoplay' => 'yes',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | INFINITE LOOP
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'infinite_loop',
            [
                'label' => 'Infinite Loop',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'return_value' => 'yes',
                            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ANIMATION SPEED
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'animation_speed',
            [
                'label' => 'Animation Speed',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
                            ]
        );

        /*
        |--------------------------------------------------------------------------
        | DIRECTION
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'carousel_direction',
            [
                'label' => 'Direction',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => 'Horizontal',
                    'vertical' => 'Vertical',
                ],
                            ]
        );
        
        /*
        |--------------------------------------------------------------------------
        | SHOW ARROWS
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'show_arrows',
            [
                'label' => 'Show Arrows',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
                            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ARROW POSITION
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'arrow_position',
            [
                'label' => 'Arrow Position',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'outside',
                'options' => [

                    'outside' => 'Left / Right Outside',

                    'top-left' => 'Top Left',

                    'top-center' => 'Top Center',

                    'top-right' => 'Top Right',

                    'bottom-left' => 'Bottom Left',

                    'bottom-center' => 'Bottom Center',

                    'bottom-right' => 'Bottom Right',
                ],
                'condition' => [
                                        'show_arrows' => 'yes',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | POSTS COUNT
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'posts_per_page',
            [
                'label' => 'Posts Count',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 18,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | COLUMNS
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'columns',
            [
                'label' => 'Columns',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
            ]
        );

        /* Slide Number Navigation Group */
        $this->add_control(
            'show_slide_numbers',
            [
                'label' => 'Show Slide Numbers',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]
        );

        $this->add_control(
            'number_format',
            [
                'label' => 'Number Format',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'fraction',
                'options' => [
                    'fraction' => '1 / 10',
                    'padded' => '01 / 10',
                    'dash' => '1 - 10',
                    'current' => 'Current Slide Only',
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'number_position_preset',
            [
                'label' => 'Number Position Preset',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'top-right',
                'options' => [
                    'top-left' => 'Top Left',
                    'top-center' => 'Top Center',
                    'top-right' => 'Top Right',
                    'bottom-left' => 'Bottom Left',
                    'bottom-center' => 'Bottom Center',
                    'bottom-right' => 'Bottom Right',
                    'custom' => 'Custom Positioning',
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'number_pos_top',
            [
                'label' => 'Number Top Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'number_position_preset' => 'custom',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'top: {{SIZE}}{{UNIT}}; bottom: auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'number_pos_left',
            [
                'label' => 'Number Left Offset',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'condition' => [
                    'show_slide_numbers' => 'yes',
                    'number_position_preset' => 'custom',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-carousel-numbers' => 'left: {{SIZE}}{{UNIT}}; right: auto;',
                ],
            ]
        );

		$this->add_control(
			'link_whole_card',
			[
				'label' => 'Link Whole Card',
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION (REPEATER)
        |--------------------------------------------------------------------------
        */

        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Content',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | REPEATER
        |--------------------------------------------------------------------------
        */

        $repeater = new \Elementor\Repeater();

        /*
        |--------------------------------------------------------------------------
        | ITEM TYPE
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'item_type',
            [
                'label' => 'Item Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'title',
                'options' => [
                    'title' => 'Title',
                    'excerpt' => 'Excerpt',
                    'content' => 'Content',
                    'image' => 'Featured Image',
                    'date' => 'Date',
                    'reading_time' => 'Reading Time',
					'category' => 'Category',
                    'custom_field' => 'Custom Field',
                    'rating' => 'Rating',
                    'button' => 'Button',
                    'custom_text' => 'Custom Text',
                    'container_start' => 'Container Start',
                    'container_end' => 'Container End',
                ],
            ]
        );

		$repeater->add_control(
			'container_direction',
			[
				'label' => 'Direction',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'column',
				'options' => [
					'row' => 'Horizontal (Row)',
					'column' => 'Vertical (Column)',
				],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_align',
			[
				'label' => 'Align Items',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'stretch',
				'options' => [
					'flex-start' => 'Start (Top/Left)',
					'center' => 'Center',
					'flex-end' => 'End (Bottom/Right)',
					'stretch' => 'Stretch',
				],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_justify',
			[
				'label' => 'Justify Content',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'flex-start',
				'options' => [
					'flex-start' => 'Start',
					'center' => 'Center',
					'flex-end' => 'End',
					'space-between' => 'Space Between',
					'space-around' => 'Space Around',
				],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_gap',
			[
				'label' => 'Gap (px)',
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 10,
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_width',
			[
				'label' => 'Width (e.g. 50%, 300px)',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => '100%',
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_padding',
			[
				'label' => 'Padding',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem', 'auto'],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_bg',
			[
				'label' => 'Background Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_border_style',
			[
				'label' => 'Border Style',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none' => 'None',
					'solid' => 'Solid',
					'double' => 'Double',
					'dotted' => 'Dotted',
					'dashed' => 'Dashed',
				],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_border_width',
			[
				'label' => 'Border Width',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'condition' => [
					'item_type' => 'container_start',
					'container_border_style!' => 'none',
				],
			]
		);

		$repeater->add_control(
			'container_border_color',
			[
				'label' => 'Border Color',
				'type' => \Elementor\Controls_Manager::COLOR,
				'condition' => [
					'item_type' => 'container_start',
					'container_border_style!' => 'none',
				],
			]
		);

		$repeater->add_control(
			'container_border_radius',
			[
				'label' => 'Border Radius',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'container_margin',
			[
				'label' => 'Margin',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem', 'auto'],
				'condition' => [
					'item_type' => 'container_start',
				],
			]
		);

		$repeater->add_control(
			'position',
			[
				'label' => 'Position',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'static',
				'options' => [
					'static' => 'Default (Static)',
					'relative' => 'Relative',
					'absolute' => 'Absolute',
				],
				'condition' => [
					'item_type!' => 'container_end',
				],
			]
		);

		$repeater->add_control(
			'pos_top',
			[
				'label' => 'Top Offset',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 20px, 10%, auto',
				'condition' => [
					'position' => 'absolute',
				],
			]
		);

		$repeater->add_control(
			'pos_bottom',
			[
				'label' => 'Bottom Offset',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 20px, auto',
				'condition' => [
					'position' => 'absolute',
				],
			]
		);

		$repeater->add_control(
			'pos_left',
			[
				'label' => 'Left Offset',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 20px, auto',
				'condition' => [
					'position' => 'absolute',
				],
			]
		);

		$repeater->add_control(
			'pos_right',
			[
				'label' => 'Right Offset',
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'e.g. 20px, auto',
				'condition' => [
					'position' => 'absolute',
				],
			]
		);

        /*
        |--------------------------------------------------------------------------
        | CUSTOM CSS CLASS
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'custom_class',
            [
                'label' => 'Custom CSS Class',
                'type' => \Elementor\Controls_Manager::TEXT,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ENABLE LINK
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'enable_link',
            [
                'label' => 'Enable Link',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | META KEY
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'meta_key',
            [
                'label' => 'Meta Key',
                'type' => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'item_type' => ['custom_field', 'rating'],
                ],
            ]
        );

		$repeater->add_control(
			'reading_time_prefix',
			[
				'label' => 'Prefix',
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => 'e.g. Reading Time: ',
				'condition' => [
					'item_type' => 'reading_time',
				],
			]
		);

		$repeater->add_control(
			'reading_time_suffix',
			[
				'label' => 'Suffix',
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => ' min read',
				'placeholder' => 'e.g. min read',
				'condition' => [
					'item_type' => 'reading_time',
				],
			]
		);

		$repeater->add_control(
			'reading_time_icon',
			[
				'label' => 'Reading Time Icon',
				'type' => \Elementor\Controls_Manager::ICONS,
				'condition' => [
					'item_type' => 'reading_time',
				],
			]
		);

		$repeater->add_control(
			'reading_time_icon_position',
			[
				'label' => 'Icon Position',
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left' => 'Before',
					'right' => 'After',
				],
				'condition' => [
					'item_type' => 'reading_time',
				],
			]
		);

        /*
        |--------------------------------------------------------------------------
        | EXCERPT LENGTH
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'excerpt_length',
            [
                'label' => 'Excerpt Length',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 20,
                'condition' => [
                    'item_type' => 'excerpt',
                ],
            ]
        );

        $repeater->add_control(
            'excerpt_more_text',
            [
                'label' => 'More Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => 'Read More',
                'condition' => [
                    'item_type' => 'excerpt',
                ],
            ]
        );

        $repeater->add_control(
            'excerpt_more_link',
            [
                'label' => 'Link More Text',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'item_type' => 'excerpt',
                    'excerpt_more_text!' => '',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | DATE FORMAT
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'date_format',
            [
                'label' => 'Date Format',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'F j, Y',
                'options' => [
                    'F j, Y' => 'January 1, 2025',
                    'F Y' => 'January 2025',
                    'F' => 'January',
                    'Y' => '2025',
                    'd/m/Y' => '01/01/2025',
                    'm/d/Y' => '01/01/2025',
                ],
                'condition' => [
                    'item_type' => 'date',
                ],
            ]
        );

        $repeater->add_control(
            'date_icon',
            [
                'label' => 'Date Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'item_type' => 'date',
                ],
            ]
        );

        $repeater->add_control(
            'date_icon_position',
            [
                'label' => 'Icon Position',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => 'Before',
                    'right' => 'After',
				],
                'condition' => [
                    'item_type' => 'date',
                ],
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| CATEGORY TAXONOMY
		|--------------------------------------------------------------------------
		*/

		$all_taxonomies = get_taxonomies(
			[
				'public' => true,
			],
			'objects'
		);

		$taxonomy_options = [];

		foreach ($all_taxonomies as $taxonomy) {

			$taxonomy_options[$taxonomy->name] = $taxonomy->label;
		}

		$repeater->add_control(
			'category_taxonomy',
			[
				'label' => 'Taxonomy',
				'type' => \Elementor\Controls_Manager::SELECT,

				'default' => 'category',

				'options' => $taxonomy_options,

				'condition' => [
					'item_type' => 'category',
				],
			]
		);

        /*
        |--------------------------------------------------------------------------
        | BUTTON TEXT
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'button_text',
            [
                'label' => 'Button Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Read More',
                'condition' => [
                    'item_type' => 'button',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | BUTTON ICON
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'button_icon',
            [
                'label' => 'Button Icon',
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [
                    'item_type' => 'button',
                ],
            ]
        );
		
		/*
		|--------------------------------------------------------------------------
		| BUTTON ICON POSITION
		|--------------------------------------------------------------------------
		*/

		$repeater->add_control(
			'button_icon_position',
			[
				'label' => 'Icon Position',
				'type' => \Elementor\Controls_Manager::SELECT,

				'default' => 'left',

				'options' => [
					'left' => 'Left',
					'right' => 'Right',
				],

				'condition' => [
					'item_type' => 'button',
				],
			]
		);

        /*
        |--------------------------------------------------------------------------
        | CUSTOM TEXT
        |--------------------------------------------------------------------------
        */

        $repeater->add_control(
            'custom_text',
            [
                'label' => 'Custom Text',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'condition' => [
                    'item_type' => 'custom_text',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | CONTENT ITEMS
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'content_items',
            [
                'label' => 'Content Items',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '<span class="aeo-repeater-title-{{{ item_type }}}">{{{ item_type }}}</span>',
				'default' => [
					[
						'item_type' => 'container_start',
						'container_direction' => 'column',
						'container_align' => 'stretch',
						'container_justify' => 'flex-start',
						'container_gap' => 10,
						'position' => 'static',
					],
					[
						'item_type' => 'image',
						'position' => 'static',
					],
					[
						'item_type' => 'container_end',
					],
					[
						'item_type' => 'container_start',
						'container_padding' => [
							'top' => '20',
							'right' => '20',
							'bottom' => '20',
							'left' => '20',
							'isLinked' => true,
						],
						'position' => 'static',
					],
					[
						'item_type' => 'title',
						'position' => 'static',
					],
					[
						'item_type' => 'excerpt',
						'excerpt_length' => 15,
						'position' => 'static',
					],
					[
						'item_type' => 'container_end',
					],
					[
						'item_type' => 'container_start',
						'container_direction' => 'row',
						'container_justify' => 'space-between',
						'container_padding' => [
							'top' => '20',
							'right' => '20',
							'bottom' => '20',
							'left' => '20',
							'isLinked' => false,
						],
						'container_border_style' => 'solid',
						'container_border_width' => [
							'top' => '1',
							'right' => '0',
							'bottom' => '0',
							'left' => '0',
							'isLinked' => false,
						],
						'container_border_color' => '#EDEDED',
						'position' => 'static',
					],
					[
						'item_type' => 'date',
						'date_icon' => [
							'value' => 'far fa-calendar-alt',
							'library' => 'fa-regular',
							'isLinked' => true,
						],
						'position' => 'static',
					],
					[
						'item_type' => 'reading_time',
						'reading_time_suffix' => ' min read',
						'reading_time_icon' => [
							'value' => 'far fa-clock',
							'library' => 'fa-regular',
							'isLinked' => true,
						],
						'position' => 'static',
					],
					[
						'item_type' => 'container_end',
					],
				],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE CONTROLS
        |--------------------------------------------------------------------------
        */

        Style_Controls::register_card_controls($this);

        Style_Controls::register_image_controls($this);

        Style_Controls::register_title_controls($this);

        Style_Controls::register_excerpt_controls($this);

        Style_Controls::register_content_controls($this);
		
		Style_Controls::register_date_controls($this);

		Style_Controls::register_reading_time_controls($this);
		
		Style_Controls::register_category_controls($this);

        Style_Controls::register_meta_controls($this);

        Style_Controls::register_button_controls($this);
		
		Style_Controls::register_arrow_controls($this);

		Style_Controls::register_rating_controls($this);

		Style_Controls::register_custom_text_controls($this);

		Style_Controls::register_slide_number_style_controls($this);
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    protected function render() {

		$settings = $this->get_settings_for_display();
		$settings['layout_type'] = 'carousel';



		$paged = isset($_GET['aeo_page'])
		? absint($_GET['aeo_page'])
		: 1;

		$query_args = [
			'post_type' => $settings['post_type'],
			'posts_per_page' => $settings['posts_per_page'],
			'paged' => $paged,
			'no_found_rows' => true, // Performance optimization: Skip total count calculations
		];

		if (!empty($settings['query_offset'])) {
			$offset = intval($settings['query_offset']);
			if ($paged > 1) {
				$query_args['offset'] = $offset + ( ($paged - 1) * intval($settings['posts_per_page']) );
			} else {
				$query_args['offset'] = $offset;
			}
		}

		if (!empty($settings['orderby'])) {
			$query_args['orderby'] = $settings['orderby'];
		}

		if (!empty($settings['order'])) {
			$query_args['order'] = $settings['order'];
		}

		// Build taxonomy query dynamically for categories filter
		if (!empty($settings['categories'])) {
			if (!isset($query_args['tax_query'])) {
				$query_args['tax_query'] = [];
			}
			$tax_grouped = [];
			foreach ($settings['categories'] as $slug) {
				$term = get_term_by('slug', $slug, 'category');
				if ($term) {
					$tax_grouped['category'][] = $slug;
				} else {
					$taxonomies = get_taxonomies(['public' => true]);
					foreach ($taxonomies as $tax) {
						if ($tax === 'category') continue;
						$term = get_term_by('slug', $slug, $tax);
						if ($term) {
							$tax_grouped[$tax][] = $slug;
							break;
						}
					}
				}
			}
			foreach ($tax_grouped as $tax_name => $slugs) {
				$query_args['tax_query'][] = [
					'taxonomy' => $tax_name,
					'field'    => 'slug',
					'terms'    => $slugs,
				];
			}
		}

		// Build taxonomy query dynamically for categories exclusion
		if (!empty($settings['exclude_categories'])) {
			if (!isset($query_args['tax_query'])) {
				$query_args['tax_query'] = [];
			}
			$tax_grouped = [];
			foreach ($settings['exclude_categories'] as $slug) {
				$term = get_term_by('slug', $slug, 'category');
				if ($term) {
					$tax_grouped['category'][] = $slug;
				} else {
					$taxonomies = get_taxonomies(['public' => true]);
					foreach ($taxonomies as $tax) {
						if ($tax === 'category') continue;
						$term = get_term_by('slug', $slug, $tax);
						if ($term) {
							$tax_grouped[$tax][] = $slug;
							break;
						}
					}
				}
			}
			foreach ($tax_grouped as $tax_name => $slugs) {
				$query_args['tax_query'][] = [
					'taxonomy' => $tax_name,
					'field'    => 'slug',
					'terms'    => $slugs,
					'operator' => 'NOT IN',
				];
			}
		}

		if (!empty($settings['exclude_post_ids'])) {
			$exclude_ids = array_filter(array_map('intval', explode(',', $settings['exclude_post_ids'])));
			if (!empty($exclude_ids)) {
				$query_args['post__not_in'] = $exclude_ids;
			}
		}

		if (!empty($settings['search_term'])) {
			$query_args['s'] = $settings['search_term'];
		}

		$query = new \WP_Query($query_args);

		if (!$query->have_posts()) {
			if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
				$dummy_posts = [];
				for ($i = 1; $i <= 3; $i++) {
					$dummy_post = new \stdClass();
					$dummy_post->ID = -100 - $i;
					$dummy_post->post_author = 1;
					$dummy_post->post_date = current_time('mysql');
					$dummy_post->post_date_gmt = current_time('mysql', 1);
					$dummy_post->post_content = 'This is dummy content for previewing the Dynamic Post Carousel layout in Elementor editor mode when no posts are available.';
					$dummy_post->post_title = 'Sample Post Preview #' . $i;
					$dummy_post->post_excerpt = 'This is a sample post excerpt for previewing the Dynamic Post Carousel layout in Elementor editor mode.';
					$dummy_post->post_status = 'publish';
					$dummy_post->comment_status = 'closed';
					$dummy_post->ping_status = 'closed';
					$dummy_post->post_name = 'sample-post-preview-' . $i;
					$dummy_post->post_type = 'post';
					$dummy_post->filter = 'raw';
					$dummy_posts[] = new \WP_Post($dummy_post);
				}
				$query->posts = $dummy_posts;
				$query->post_count = count($dummy_posts);
			} else {
				return;
			}
		}

		/*
		|--------------------------------------------------------------------------
		| CAROUSEL
		|--------------------------------------------------------------------------
		*/

		if ($settings['layout_type'] === 'carousel') {

			echo '<div 
            class="swiper aeo-core-swiper 
			arrow-position-' . esc_attr($settings['arrow_position']) . '
			arrow-' . esc_attr($settings['arrow_inside_outside']) . '"

            data-columns="' . esc_attr($settings['columns']) . '"

            data-autoplay="' . esc_attr($settings['carousel_autoplay']) . '"

            data-pause-hover="' . esc_attr($settings['pause_on_hover']) . '"

            data-autoplay-speed="' . esc_attr($settings['autoplay_speed']) . '"

            data-loop="' . esc_attr($settings['infinite_loop']) . '"

            data-speed="' . esc_attr($settings['animation_speed']) . '"

            data-direction="' . esc_attr($settings['carousel_direction']) . '"
            >';

				echo '<div class="swiper-wrapper">';

		} else {

			echo '<div class="aeo-core-grid columns-' . esc_attr($settings['columns']) . '">';
		}

		while ($query->have_posts()) {

			$query->the_post();

			/*
			|--------------------------------------------------------------------------
			| SWIPER SLIDE
			|--------------------------------------------------------------------------
			*/

			if ($settings['layout_type'] === 'carousel') {

				echo '<div class="swiper-slide">';
			}

			/*
			|--------------------------------------------------------------------------
			| CARD
			|--------------------------------------------------------------------------
			*/

			$card_style = '';
			$card_classes = ['aeo-core-card'];

			$use_featured_bg = !empty($settings['card_use_featured_image_bg']) && ('yes' === $settings['card_use_featured_image_bg'] || true === $settings['card_use_featured_image_bg'] || '1' === $settings['card_use_featured_image_bg']);

			if ($use_featured_bg) {
				if (has_post_thumbnail()) {
					$bg_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
					if ($bg_url) {
						$card_style = ' style="background-image: url(\'' . esc_url($bg_url) . '\');"';
						$card_classes[] = 'has-bg-image';
					}
				}
			} elseif (!empty($settings['card_bg_image']['url'])) {
				$card_classes[] = 'has-bg-image';
			}

			$is_linked = !empty($settings['link_whole_card']) && 'yes' === $settings['link_whole_card'];
			if ($is_linked) {
				echo '<div class="aeo-core-card-link-wrapper" data-link="' . esc_url(get_permalink()) . '">';
			}

			echo '<div class="' . esc_attr(implode(' ', $card_classes)) . '"' . $card_style . '>';
			echo '<div class="aeo-core-card-overlay"></div>';

			$content_open = false;
			$open_containers_count = 0;

			foreach ($settings['content_items'] as $item) {

				$custom_class = !empty($item['custom_class'])
					? $item['custom_class']
					: '';

				$item_style = '';
				if (!empty($item['position']) && $item['position'] !== 'static') {
					$item_style .= 'position: ' . esc_attr($item['position']) . ';';
					if ($item['position'] === 'absolute') {
						$item_style .= 'z-index: 10;';
						if (isset($item['pos_top']) && $item['pos_top'] !== '') {
							$item_style .= 'top: ' . esc_attr($item['pos_top']) . ';';
						}
						if (isset($item['pos_bottom']) && $item['pos_bottom'] !== '') {
							$item_style .= 'bottom: ' . esc_attr($item['pos_bottom']) . ';';
						}
						if (isset($item['pos_left']) && $item['pos_left'] !== '') {
							$item_style .= 'left: ' . esc_attr($item['pos_left']) . ';';
						}
						if (isset($item['pos_right']) && $item['pos_right'] !== '') {
							$item_style .= 'right: ' . esc_attr($item['pos_right']) . ';';
						}
					}
				}
				$style_attr = !empty($item_style) ? ' style="' . $item_style . '"' : '';
				
				/*
				|--------------------------------------------------------------------------
				| CONTENT WRAPPER
				|--------------------------------------------------------------------------
				*/

				if (
					$item['item_type'] !== 'image' &&
					!$content_open
				) {

					echo '<div class="aeo-core-content">';

					$content_open = true;
				}

				$link_start = '';
				$link_end = '';

				if (!empty($item['enable_link'])) {

					$link_start = '<a href="' . esc_url(get_permalink()) . '">';
					$link_end = '</a>';
				}

				switch ($item['item_type']) {

					case 'container_start':
						$dir = !empty($item['container_direction']) ? $item['container_direction'] : 'column';
						$align = !empty($item['container_align']) ? $item['container_align'] : 'stretch';
						$justify = !empty($item['container_justify']) ? $item['container_justify'] : 'flex-start';
						$gap = isset($item['container_gap']) ? intval($item['container_gap']) : 10;
						$width = !empty($item['container_width']) ? $item['container_width'] : '';
						$padding = !empty($item['container_padding']) ? $item['container_padding'] : [];
						$bg = !empty($item['container_bg']) ? $item['container_bg'] : '';
						$border_style = !empty($item['container_border_style']) ? $item['container_border_style'] : 'none';
						$border_width = !empty($item['container_border_width']) ? $item['container_border_width'] : [];
						$border_color = !empty($item['container_border_color']) ? $item['container_border_color'] : '';
						$border_radius = !empty($item['container_border_radius']) ? $item['container_border_radius'] : [];
						$margin = !empty($item['container_margin']) ? $item['container_margin'] : [];

						$container_style = 'display: flex; box-sizing: border-box; max-width: 100%;';
						$container_style .= 'flex-direction: ' . esc_attr($dir) . ';';
						$container_style .= 'align-items: ' . esc_attr($align) . ';';
						$container_style .= 'justify-content: ' . esc_attr($justify) . ';';
						$container_style .= 'gap: ' . esc_attr($gap) . 'px;';
						
						if ($width) {
							$container_style .= 'width: ' . esc_attr($width) . ';';
							if ($width !== 'auto' && strpos($width, '%') === false) {
								$container_style .= 'flex: 0 0 ' . esc_attr($width) . ';';
							}
						}
						if (!empty($padding) && is_array($padding)) {
							if (isset($padding['top']) && $padding['top'] !== '') {
								$container_style .= 'padding-top: ' . esc_attr($padding['top'] . $padding['unit']) . ';';
							}
							if (isset($padding['right']) && $padding['right'] !== '') {
								$container_style .= 'padding-right: ' . esc_attr($padding['right'] . $padding['unit']) . ';';
							}
							if (isset($padding['bottom']) && $padding['bottom'] !== '') {
								$container_style .= 'padding-bottom: ' . esc_attr($padding['bottom'] . $padding['unit']) . ';';
							}
							if (isset($padding['left']) && $padding['left'] !== '') {
								$container_style .= 'padding-left: ' . esc_attr($padding['left'] . $padding['unit']) . ';';
							}
						}
						if ($bg) {
							$container_style .= 'background-color: ' . esc_attr($bg) . ';';
						}
						if ($border_style !== 'none') {
							$container_style .= 'border-style: ' . esc_attr($border_style) . ';';
							if (!empty($border_width) && is_array($border_width)) {
								if (isset($border_width['top']) && $border_width['top'] !== '') {
									$container_style .= 'border-top-width: ' . esc_attr($border_width['top'] . $border_width['unit']) . ';';
								}
								if (isset($border_width['right']) && $border_width['right'] !== '') {
									$container_style .= 'border-right-width: ' . esc_attr($border_width['right'] . $border_width['unit']) . ';';
								}
								if (isset($border_width['bottom']) && $border_width['bottom'] !== '') {
									$container_style .= 'border-bottom-width: ' . esc_attr($border_width['bottom'] . $border_width['unit']) . ';';
								}
								if (isset($border_width['left']) && $border_width['left'] !== '') {
									$container_style .= 'border-left-width: ' . esc_attr($border_width['left'] . $border_width['unit']) . ';';
								}
							}
							if ($border_color) {
								$container_style .= 'border-color: ' . esc_attr($border_color) . ';';
							}
						}
						if (!empty($border_radius) && is_array($border_radius)) {
							if (isset($border_radius['top']) && $border_radius['top'] !== '') {
								$container_style .= 'border-top-left-radius: ' . esc_attr($border_radius['top'] . $border_radius['unit']) . ';';
							}
							if (isset($border_radius['right']) && $border_radius['right'] !== '') {
								$container_style .= 'border-top-right-radius: ' . esc_attr($border_radius['right'] . $border_radius['unit']) . ';';
							}
							if (isset($border_radius['bottom']) && $border_radius['bottom'] !== '') {
								$container_style .= 'border-bottom-right-radius: ' . esc_attr($border_radius['bottom'] . $border_radius['unit']) . ';';
							}
							if (isset($border_radius['left']) && $border_radius['left'] !== '') {
								$container_style .= 'border-bottom-left-radius: ' . esc_attr($border_radius['left'] . $border_radius['unit']) . ';';
							}
						}
						if (!empty($margin) && is_array($margin)) {
							if (isset($margin['top']) && $margin['top'] !== '') {
								$container_style .= 'margin-top: ' . esc_attr($margin['top'] . $margin['unit']) . ';';
							}
							if (isset($margin['right']) && $margin['right'] !== '') {
								$container_style .= 'margin-right: ' . esc_attr($margin['right'] . $margin['unit']) . ';';
							}
							if (isset($margin['bottom']) && $margin['bottom'] !== '') {
								$container_style .= 'margin-bottom: ' . esc_attr($margin['bottom'] . $margin['unit']) . ';';
							}
							if (isset($margin['left']) && $margin['left'] !== '') {
								$container_style .= 'margin-left: ' . esc_attr($margin['left'] . $margin['unit']) . ';';
							}
						}

						if (!empty($item_style)) {
							$container_style .= $item_style;
						}

						echo '<div class="aeo-core-container ' . esc_attr($custom_class) . '" style="' . esc_attr($container_style) . '">';
						$open_containers_count++;
					break;

					case 'container_end':
						if ($open_containers_count > 0) {
							echo '</div>';
							$open_containers_count--;
						}
					break;

					/*
					|--------------------------------------------------------------------------
					| TITLE
					|--------------------------------------------------------------------------
					*/

					case 'title':

						echo '<div class="aeo-core-title-wrap"' . $style_attr . '>';

						echo $link_start;

						echo '<h3 class="aeo-core-title ' . esc_attr($custom_class) . '">';

						the_title();

						echo '</h3>';

						echo $link_end;

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| IMAGE
					|--------------------------------------------------------------------------
					*/

					case 'image':

						echo '<div class="aeo-core-image-wrap"' . $style_attr . '>';

						echo $link_start;

						echo '<div class="aeo-core-image ' . esc_attr($custom_class) . '">';

						if (has_post_thumbnail()) {
							the_post_thumbnail($settings['image_size']);
						} else {
							$placeholder_url = \Elementor\Utils::get_placeholder_image_src();
							echo '<img src="' . esc_url($placeholder_url) . '" alt="' . esc_attr(get_the_title()) . '" class="aeo-core-image-placeholder" />';
						}

						echo '</div>';

						echo $link_end;

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| EXCERPT
					|--------------------------------------------------------------------------
					*/

					case 'excerpt':

						$excerpt = wp_trim_words(
							get_the_excerpt(),
							$item['excerpt_length'],
							''
						);

						echo '<div class="aeo-core-excerpt-wrap"' . $style_attr . '>';

						echo '<div class="aeo-core-excerpt ' . esc_attr($custom_class) . '">';

						echo esc_html($excerpt);

						if (!empty($item['excerpt_more_text'])) {
							$more_text = esc_html($item['excerpt_more_text']);
							if (!empty($item['excerpt_more_link']) && 'yes' === $item['excerpt_more_link']) {
								echo ' <a href="' . esc_url(get_permalink()) . '" class="aeo-core-excerpt-more">' . $more_text . '</a>';
							} else {
								echo ' <span class="aeo-core-excerpt-more">' . $more_text . '</span>';
							}
						}

						echo '</div>';

						echo '</div>';

					break;

					case 'content':

						echo '<div class="aeo-core-post-content-wrap"' . $style_attr . '>';

						echo '<div class="aeo-core-post-content ' . esc_attr($custom_class) . '">';

						the_content();

						echo '</div>';

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| DATE
					|--------------------------------------------------------------------------
					*/

					case 'date':

						echo '<div class="aeo-core-date-wrap"' . $style_attr . '>';

						echo '<div class="aeo-core-date ' . esc_attr($custom_class) . '">';

						if (!empty($item['date_icon']['value']) && (empty($item['date_icon_position']) || $item['date_icon_position'] === 'left')) {
							\Elementor\Icons_Manager::render_icon($item['date_icon'], [ 'aria-hidden' => 'true', 'class' => 'aeo-date-icon-left' ]);
							echo ' ';
						}

						echo get_the_date($item['date_format']);

						if (!empty($item['date_icon']['value']) && !empty($item['date_icon_position']) && $item['date_icon_position'] === 'right') {
							echo ' ';
							\Elementor\Icons_Manager::render_icon($item['date_icon'], [ 'aria-hidden' => 'true', 'class' => 'aeo-date-icon-right' ]);
						}

						echo '</div>';

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| READING TIME
					|--------------------------------------------------------------------------
					*/

					case 'reading_time':

						echo '<div class="aeo-core-reading-time-wrap"' . $style_attr . '>';

						echo '<div class="aeo-core-reading-time ' . esc_attr($custom_class) . '">';

						if (!empty($item['reading_time_icon']['value']) && (empty($item['reading_time_icon_position']) || $item['reading_time_icon_position'] === 'left')) {
							\Elementor\Icons_Manager::render_icon($item['reading_time_icon'], [ 'aria-hidden' => 'true', 'class' => 'aeo-reading-time-icon-left' ]);
							echo ' ';
						}

						$content = get_post_field('post_content', get_the_ID());
						$clean_content = strip_tags(strip_shortcodes($content));
						$word_count = str_word_count($clean_content);
						$reading_time = ceil($word_count / 200);

						$prefix = isset($item['reading_time_prefix']) ? $item['reading_time_prefix'] : '';
						$suffix = isset($item['reading_time_suffix']) ? $item['reading_time_suffix'] : ' min read';

						echo esc_html($prefix . $reading_time . $suffix);

						if (!empty($item['reading_time_icon']['value']) && !empty($item['reading_time_icon_position']) && $item['reading_time_icon_position'] === 'right') {
							echo ' ';
							\Elementor\Icons_Manager::render_icon($item['reading_time_icon'], [ 'aria-hidden' => 'true', 'class' => 'aeo-reading-time-icon-right' ]);
						}

						echo '</div>';

						echo '</div>';

					break;
					
					/*
					|--------------------------------------------------------------------------
					| CATEGORY
					|--------------------------------------------------------------------------
					*/

					case 'category':

						$taxonomy = !empty($item['category_taxonomy'])
							? $item['category_taxonomy']
							: 'category';

						$terms = get_the_terms(get_the_ID(), $taxonomy);

						if ($terms && !is_wp_error($terms)) {

							echo '<div class="aeo-core-category-wrap"' . $style_attr . '>';

							echo '<div class="aeo-core-category ' . esc_attr($custom_class) . '">';

							foreach ($terms as $index => $term) {

								echo '<span class="aeo-core-category-item">';

								if (!empty($item['enable_link'])) {

									echo '<a href="' . esc_url(get_term_link($term)) . '">';
								}

								echo esc_html($term->name);

								if (!empty($item['enable_link'])) {

									echo '</a>';
								}

								echo '</span>';

								if ($index !== array_key_last($terms)) {

									echo '<span class="aeo-core-category-separator">, </span>';
								}
							}

							echo '</div>';

							echo '</div>';
						}

					break;

					/*
					|--------------------------------------------------------------------------
					| CUSTOM FIELD
					|--------------------------------------------------------------------------
					*/

					case 'custom_field':

						$value = get_post_meta(
							get_the_ID(),
							$item['meta_key'],
							true
						);

						if ($value) {

							echo '<div class="aeo-core-meta-item-wrap"' . $style_attr . '>';

							echo '<div class="aeo-core-meta-item ' . esc_attr($custom_class) . '">';

							echo esc_html($value);

							echo '</div>';

							echo '</div>';
						}

					break;

					/*
					|--------------------------------------------------------------------------
					| RATING
					|--------------------------------------------------------------------------
					*/

					case 'rating':

						$rating = get_post_meta(
							get_the_ID(),
							$item['meta_key'],
							true
						);

						if ($rating) {

							echo '<div class="aeo-core-rating-wrap"' . $style_attr . '>';

							echo '<div class="aeo-core-rating ' . esc_attr($custom_class) . '">';

							for ($i = 1; $i <= 5; $i++) {

								if ($i <= $rating) {

									echo '<span class="aeo-core-star filled">★</span>';

								} else {

									echo '<span class="aeo-core-star empty">★</span>';
								}
							}

							echo '</div>';

							echo '</div>';
						}

					break;

					/*
					|--------------------------------------------------------------------------
					| BUTTON
					|--------------------------------------------------------------------------
					*/

					case 'button':

						echo '<div class="aeo-core-button-wrap"' . $style_attr . '>';

						echo '<a href="' . get_permalink() . '" class="aeo-core-button ' . esc_attr($custom_class) . '">';

						/*
						|--------------------------------------------------------------------------
						| ICON LEFT
						|--------------------------------------------------------------------------
						*/

						if (
							!empty($item['button_icon']['value']) &&
							$item['button_icon_position'] === 'left'
						) {

							\Elementor\Icons_Manager::render_icon(
								$item['button_icon'],
								['aria-hidden' => 'true']
							);
						}

						echo '<span class="aeo-core-button-text">';

						echo esc_html($item['button_text']);

						echo '</span>';

						/*
						|--------------------------------------------------------------------------
						| ICON RIGHT
						|--------------------------------------------------------------------------
						*/

						if (
							!empty($item['button_icon']['value']) &&
							$item['button_icon_position'] === 'right'
						) {

							\Elementor\Icons_Manager::render_icon(
								$item['button_icon'],
								['aria-hidden' => 'true']
							);
						}

						echo '</a>';

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| CUSTOM TEXT
					|--------------------------------------------------------------------------
					*/

					case 'custom_text':

						echo '<div class="aeo-core-custom-text-wrap"' . $style_attr . '>';

						echo '<div class="aeo-core-custom-text ' . esc_attr($custom_class) . '">';

						echo wp_kses_post($item['custom_text']);

						echo '</div>';

						echo '</div>';

					break;
				}
			}

			while ($open_containers_count > 0) {
				echo '</div>';
				$open_containers_count--;
			}
			
			if ($content_open) {

				echo '</div>';
			}

			echo '</div>';

			if ($is_linked) {
				echo '</div>';
			}

			/*
			|--------------------------------------------------------------------------
			| END SWIPER SLIDE
			|--------------------------------------------------------------------------
			*/

			if ($settings['layout_type'] === 'carousel') {

				echo '</div>';
			}
		}

		/*
		|--------------------------------------------------------------------------
		| END CAROUSEL
		|--------------------------------------------------------------------------
		*/

		if ($settings['layout_type'] === 'carousel') {

				echo '</div>';

				if (!empty($settings['show_slide_numbers']) && $settings['show_slide_numbers'] === 'yes') {
					$number_format = !empty($settings['number_format']) ? $settings['number_format'] : 'fraction';
					$position_preset = !empty($settings['number_position_preset']) ? $settings['number_position_preset'] : 'top-right';
					
					echo '<div class="aeo-carousel-numbers position-' . esc_attr($position_preset) . '" data-format="' . esc_attr($number_format) . '">';
					echo '<span class="aeo-carousel-number-current">1</span>';
					if ($number_format !== 'current') {
						echo '<span class="aeo-carousel-number-separator">';
						echo ($number_format === 'dash') ? '-' : '/';
						echo '</span>';
						echo '<span class="aeo-carousel-number-total">' . str_pad($query->post_count, ($number_format === 'padded' ? 2 : 1), '0', STR_PAD_LEFT) . '</span>';
					}
					echo '</div>';
				}

				if (!empty($settings['show_swiper_pagination'])) {

					echo '<div class="swiper-pagination"></div>';
				}

				echo '<div class="swiper-button-prev"></div>';
				echo '<div class="swiper-button-next"></div>';

			echo '</div>';

		} else {

			echo '</div>';
		}
		
		if (
			$settings['layout_type'] === 'grid' &&
			!empty($settings['enable_pagination'])
		) {

			echo '<div class="aeo-core-pagination">';

			echo paginate_links([

				'base' => add_query_arg(
					'aeo_page',
					'%#%'
				),

				'format' => '',

				'current' => $paged,

				'total' => $query->max_num_pages,

				'prev_text' => '«',

				'next_text' => '»',
			]);

			echo '</div>';
		}

		wp_reset_postdata();
	}
}