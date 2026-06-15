<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Dynamic_Post_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'amna_dynamic_post_grid';
    }

    public function get_title() {
        return 'Dynamic Post Grid';
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return ['amna-core'];
    }

    public function get_style_depends() {
        return ['amna-core-dynamic-posts'];
    }

    public function get_script_depends() {
        return ['amna-core-widget'];
    }

    protected function register_controls() {

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECTION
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
                'condition' => [
                    'layout_type' => 'carousel',
                ],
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
                    'layout_type' => 'carousel',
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
                    'layout_type' => 'carousel',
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
                'condition' => [
                    'layout_type' => 'carousel',
                ],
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
                'condition' => [
                    'layout_type' => 'carousel',
                ],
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
                'condition' => [
                    'layout_type' => 'carousel',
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
                'condition' => [
                    'layout_type' => 'carousel',
                ],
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
                    'layout_type' => 'carousel',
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
                'default' => 6,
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

        /*
        |--------------------------------------------------------------------------
        | LAYOUT
        |--------------------------------------------------------------------------
        */

        $this->add_control(
            'layout_type',
            [
                'label' => 'Layout',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid' => 'Grid',
                ],
            ]
        );
		
		$this->add_control(
			'enable_pagination',
			[
				'label' => 'Enable Pagination',
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition' => [
					'layout_type' => 'grid',
				],
			]
		);

		$this->add_control(
			'link_whole_card',
			[
				'label' => 'Link Whole Card',
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default' => 'no',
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
					'category' => 'Category',
                    'custom_field' => 'Custom Field',
                    'rating' => 'Rating',
                    'button' => 'Button',
                    'custom_text' => 'Custom Text',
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
                'title_field' => '{{{ item_type }}}',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE CONTROLS
        |--------------------------------------------------------------------------
        */

        Amna_Core_Style_Controls::register_card_controls($this);

        Amna_Core_Style_Controls::register_image_controls($this);

        Amna_Core_Style_Controls::register_title_controls($this);

        Amna_Core_Style_Controls::register_excerpt_controls($this);

        Amna_Core_Style_Controls::register_content_controls($this);
		
		Amna_Core_Style_Controls::register_date_controls($this);
		
		Amna_Core_Style_Controls::register_category_controls($this);

        Amna_Core_Style_Controls::register_meta_controls($this);

        Amna_Core_Style_Controls::register_button_controls($this);
		
		Amna_Core_Style_Controls::register_arrow_controls($this);
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    protected function render() {

		$settings = $this->get_settings_for_display();

		$paged = isset($_GET['amna_page'])
		? absint($_GET['amna_page'])
		: 1;

		$query = new WP_Query([
			'post_type' => $settings['post_type'],
			'posts_per_page' => $settings['posts_per_page'],
			'paged' => $paged,
		]);

		if (!$query->have_posts()) {
			return;
		}

		/*
		|--------------------------------------------------------------------------
		| CAROUSEL
		|--------------------------------------------------------------------------
		*/

		if ($settings['layout_type'] === 'carousel') {

			echo '<div 
            class="swiper amna-core-swiper 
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

			echo '<div class="amna-core-grid columns-' . esc_attr($settings['columns']) . '">';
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
			$card_classes = ['amna-core-card'];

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

			$card_use_bg_val = isset($settings['card_use_featured_image_bg']) ? $settings['card_use_featured_image_bg'] : 'not_set';
			$has_thumb_val = has_post_thumbnail() ? 'yes' : 'no';
			$thumb_url_val = get_the_post_thumbnail_url(get_the_ID(), 'full');

			$is_linked = !empty($settings['link_whole_card']) && 'yes' === $settings['link_whole_card'];
			if ($is_linked) {
				echo '<div class="amna-core-card-link-wrapper" data-link="' . esc_url(get_permalink()) . '">';
			}

			echo '<div class="' . esc_attr(implode(' ', $card_classes)) . '"' . $card_style . ' data-debug-use-bg="' . esc_attr(var_export($card_use_bg_val, true)) . '" data-debug-has-thumb="' . esc_attr($has_thumb_val) . '" data-debug-thumb-url="' . esc_attr($thumb_url_val) . '">';
			echo '<div class="amna-core-card-overlay"></div>';

			$content_open = false;

			foreach ($settings['content_items'] as $item) {

				$custom_class = !empty($item['custom_class'])
					? $item['custom_class']
					: '';
				
				/*
				|--------------------------------------------------------------------------
				| CONTENT WRAPPER
				|--------------------------------------------------------------------------
				*/

				if (
					$item['item_type'] !== 'image' &&
					!$content_open
				) {

					echo '<div class="amna-core-content">';

					$content_open = true;
				}

				$link_start = '';
				$link_end = '';

				if (!empty($item['enable_link'])) {

					$link_start = '<a href="' . get_permalink() . '">';
					$link_end = '</a>';
				}

				switch ($item['item_type']) {

					/*
					|--------------------------------------------------------------------------
					| TITLE
					|--------------------------------------------------------------------------
					*/

					case 'title':

						echo $link_start;

						echo '<h3 class="amna-core-title ' . esc_attr($custom_class) . '">';

						the_title();

						echo '</h3>';

						echo $link_end;

					break;

					/*
					|--------------------------------------------------------------------------
					| IMAGE
					|--------------------------------------------------------------------------
					*/

					case 'image':

						if (has_post_thumbnail()) {

							echo $link_start;

							echo '<div class="amna-core-image ' . esc_attr($custom_class) . '">';

							the_post_thumbnail($settings['image_size']);

							echo '</div>';

							echo $link_end;
						}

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

						echo '<div class="amna-core-excerpt ' . esc_attr($custom_class) . '">';

						echo esc_html($excerpt);

						if (!empty($item['excerpt_more_text'])) {
							$more_text = esc_html($item['excerpt_more_text']);
							if (!empty($item['excerpt_more_link']) && 'yes' === $item['excerpt_more_link']) {
								echo ' <a href="' . esc_url(get_permalink()) . '" class="amna-core-excerpt-more">' . $more_text . '</a>';
							} else {
								echo ' <span class="amna-core-excerpt-more">' . $more_text . '</span>';
							}
						}

						echo '</div>';

					break;

					case 'content':

						echo '<div class="amna-core-post-content ' . esc_attr($custom_class) . '">';

						the_content();

						echo '</div>';

					break;

					/*
					|--------------------------------------------------------------------------
					| DATE
					|--------------------------------------------------------------------------
					*/

					case 'date':

						echo '<div class="amna-core-date ' . esc_attr($custom_class) . '">';

						echo get_the_date($item['date_format']);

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

							echo '<div class="amna-core-category ' . esc_attr($custom_class) . '">';

							foreach ($terms as $index => $term) {

								echo '<span class="amna-core-category-item">';

								if (!empty($item['enable_link'])) {

									echo '<a href="' . esc_url(get_term_link($term)) . '">';
								}

								echo esc_html($term->name);

								if (!empty($item['enable_link'])) {

									echo '</a>';
								}

								echo '</span>';

								if ($index !== array_key_last($terms)) {

									echo ', ';
								}
							}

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

							echo '<div class="amna-core-meta-item ' . esc_attr($custom_class) . '">';

							echo esc_html($value);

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

							echo '<div class="amna-core-rating ' . esc_attr($custom_class) . '">';

							for ($i = 1; $i <= 5; $i++) {

								if ($i <= $rating) {

									echo '<span class="amna-core-star filled">★</span>';

								} else {

									echo '<span class="amna-core-star empty">★</span>';
								}
							}

							echo '</div>';
						}

					break;

					/*
					|--------------------------------------------------------------------------
					| BUTTON
					|--------------------------------------------------------------------------
					*/

					case 'button':

						echo '<a href="' . get_permalink() . '" class="amna-core-button ' . esc_attr($custom_class) . '">';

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

						echo '<span class="amna-core-button-text">';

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

					break;

					/*
					|--------------------------------------------------------------------------
					| CUSTOM TEXT
					|--------------------------------------------------------------------------
					*/

					case 'custom_text':

						echo '<div class="amna-core-custom-text ' . esc_attr($custom_class) . '">';

						echo wp_kses_post($item['custom_text']);

						echo '</div>';

					break;
				}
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

			echo '<div class="amna-core-pagination">';

			echo paginate_links([

				'base' => add_query_arg(
					'amna_page',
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