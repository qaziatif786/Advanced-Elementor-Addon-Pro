<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Post_Category_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_blog_post_category';
    }

    public function get_title() {
        return esc_html__('Post Category', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_keywords() {
        return ['category', 'taxonomy', 'terms', 'tags', 'badge', 'post', 'blog', 'cpt'];
    }

    public function get_style_depends() {
        return ['aeo-blog-post-category'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT: TAXONOMY / CATEGORY
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_taxonomy',
            [
                'label' => esc_html__('Category / Taxonomy', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'taxonomy_source',
            [
                'label'   => esc_html__('Taxonomy Source', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'auto',
                'options' => [
                    'auto'   => esc_html__('Auto-Detect (Post / Page / CPT)', 'advanced-elementor-addon'),
                    'custom' => esc_html__('Select Specific Taxonomy', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'taxonomy_slug',
            [
                'label'     => esc_html__('Taxonomy', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'default'   => 'category',
                'options'   => $this->get_all_public_taxonomies(),
                'condition' => [
                    'taxonomy_source' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'taxonomy_max_count',
            [
                'label'       => esc_html__('Max Terms Count', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'min'         => 0,
                'max'         => 20,
                'default'     => 3,
                'description' => esc_html__('0 = show all terms.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'taxonomy_separator',
            [
                'label'   => esc_html__('Terms Separator', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $this->add_control(
            'taxonomy_link',
            [
                'label'        => esc_html__('Link to Term Archive', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'taxonomy_prefix',
            [
                'label'       => esc_html__('Prefix Text', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__('e.g. In ', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'taxonomy_icon',
            [
                'label'   => esc_html__('Icon', 'advanced-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'far fa-folder-open',
                    'library' => 'fa-regular',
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
                ],
                'default'   => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-category' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: PREFIX & SEPARATOR
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_text',
            [
                'label' => esc_html__('Prefix & Separator', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'prefix_typography',
                'selector' => '{{WRAPPER}} .aeo-bpc-prefix, {{WRAPPER}} .aeo-bpc-term-sep',
            ]
        );

        $this->add_control(
            'prefix_color',
            [
                'label'     => esc_html__('Prefix Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#475569',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpc-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'separator_color',
            [
                'label'     => esc_html__('Separator Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#94a3b8',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpc-term-sep' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: ICON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_icon',
            [
                'label'     => esc_html__('Icon', 'advanced-elementor-addon'),
                'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'taxonomy_icon[value]!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Icon Size', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 8, 'max' => 48],
                ],
                'default'    => ['size' => 14, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpc-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bpc-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    'px' => ['min' => 0, 'max' => 24],
                ],
                'default'    => ['size' => 6, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-category' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Icon Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#64748b',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpc-icon'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .aeo-bpc-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: BADGES / PILLS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_badges',
            [
                'label' => esc_html__('Category Badges', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'badge_typography',
                'selector' => '{{WRAPPER}} .aeo-bpc-term',
            ]
        );

        $this->add_responsive_control(
            'badge_gap',
            [
                'label'      => esc_html__('Badges Gap', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'default'    => ['size' => 6, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpc-terms' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_badge_style');

        $this->start_controls_tab(
            'tab_badge_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'badge_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#1e40af',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpc-term' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#eff6ff',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bpc-term' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_badge_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'badge_hover_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} a.aeo-bpc-term:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} a.aeo-bpc-term:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'      => 'badge_border',
                'selector'  => '{{WRAPPER}} .aeo-bpc-term',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'badge_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default'    => [
                    'top'    => 999,
                    'right'  => 999,
                    'bottom' => 999,
                    'left'   => 999,
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpc-term' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'default'    => [
                    'top'    => 3,
                    'right'  => 10,
                    'bottom' => 3,
                    'left'   => 10,
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bpc-term' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE: CONTAINER
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_container',
            [
                'label' => esc_html__('Container', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_bg',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-blog-post-category' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'selector' => '{{WRAPPER}} .aeo-blog-post-category',
            ]
        );

        $this->add_responsive_control(
            'container_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-category' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-blog-post-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_all_public_taxonomies(): array {
        $taxonomies = get_taxonomies(['public' => true], 'objects');
        $options    = [];

        if (!empty($taxonomies)) {
            foreach ($taxonomies as $tax) {
                $options[$tax->name] = sprintf('%s (%s)', $tax->labels->singular_name ?: $tax->label, $tax->name);
            }
        }

        if (empty($options)) {
            $options['category'] = 'Category (category)';
        }

        return $options;
    }

    private function resolve_terms(\WP_Post $post, array $settings): array {
        if ($post->ID <= 0) {
            return [
                (object) ['name' => esc_html__('Insights', 'advanced-elementor-addon'), 'url' => '#'],
                (object) ['name' => esc_html__('Design', 'advanced-elementor-addon'), 'url' => '#'],
            ];
        }

        if (($settings['taxonomy_source'] ?? 'auto') === 'custom' && !empty($settings['taxonomy_slug'])) {
            $taxonomy = sanitize_key($settings['taxonomy_slug']);
            if (taxonomy_exists($taxonomy)) {
                $fetched = get_the_terms($post->ID, $taxonomy);
                return (!is_wp_error($fetched) && !empty($fetched)) ? $fetched : [];
            }
            return [];
        }

        // Auto-detect: try Loop_Post_Helper taxonomies first, then all object taxonomies
        $candidates = [];
        if (class_exists(__NAMESPACE__ . '\Loop_Post_Helper') && method_exists(Loop_Post_Helper::class, 'get_post_taxonomies')) {
            $candidates = array_keys(Loop_Post_Helper::get_post_taxonomies($post));
        }
        if (empty($candidates)) {
            $candidates = get_object_taxonomies($post->post_type, 'names');
        }

        foreach ($candidates as $tax_name) {
            if ($tax_name === 'post_format' || !taxonomy_exists($tax_name)) {
                continue;
            }
            $fetched = get_the_terms($post->ID, $tax_name);
            if (!is_wp_error($fetched) && !empty($fetched)) {
                return $fetched;
            }
        }

        return [];
    }

    protected function render() {
        $post = class_exists(__NAMESPACE__ . '\Loop_Post_Helper')
            ? Loop_Post_Helper::get_current_post()
            : get_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $settings = $this->get_settings_for_display();
        $terms    = $this->resolve_terms($post, $settings);

        if (empty($terms)) {
            return;
        }

        $max = isset($settings['taxonomy_max_count']) ? (int) $settings['taxonomy_max_count'] : 0;
        if ($max > 0) {
            $terms = array_slice($terms, 0, $max);
        }

        $link_terms = ($settings['taxonomy_link'] ?? '') === 'yes';
        $term_sep   = isset($settings['taxonomy_separator']) ? (string) $settings['taxonomy_separator'] : '';
        $term_parts = [];

        foreach ($terms as $term) {
            $name = esc_html($term->name);
            if ($link_terms) {
                $url = isset($term->url) ? $term->url : get_term_link($term);
                if (!is_wp_error($url)) {
                    $term_parts[] = '<a class="aeo-bpc-term" href="' . esc_url($url) . '">' . $name . '</a>';
                    continue;
                }
            }
            $term_parts[] = '<span class="aeo-bpc-term">' . $name . '</span>';
        }

        $icon_html = '';
        if (!empty($settings['taxonomy_icon']['value'])) {
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['taxonomy_icon'], ['aria-hidden' => 'true']);
            $rendered = ob_get_clean();
            if ($rendered !== '') {
                $icon_html = '<span class="aeo-bpc-icon">' . $rendered . '</span>';
            }
        }

        $prefix_html = !empty($settings['taxonomy_prefix'])
            ? '<span class="aeo-bpc-prefix">' . esc_html($settings['taxonomy_prefix']) . '</span>'
            : '';

        $sep_markup = $term_sep !== '' ? '<span class="aeo-bpc-term-sep">' . esc_html($term_sep) . '</span>' : '';

        echo '<div class="aeo-blog-post-category">';
        echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $prefix_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '<span class="aeo-bpc-terms">' . implode($sep_markup, $term_parts) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '</div>';
    }
}
