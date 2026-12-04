<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Loop_Grid_Widget extends Widget_Nested_Base {

    public function get_name() {
        return 'aeo_blog_loop_grid';
    }

    public function get_title() {
        return esc_html__('Loop Grid', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-loop-grid'];
    }

    public function get_script_depends() {
        return ['aeo-blog-loop-grid'];
    }

    protected function is_dynamic_content(): bool {
        return true;
    }

    public function show_in_panel(): bool {
        return \Elementor\Plugin::$instance->experiments->is_feature_active('container');
    }

    protected function get_default_children_elements() {
        return [
            [
                'elType'   => 'container',
                'settings' => [
                    '_title'        => esc_html__('Loop Item', 'advanced-elementor-addon'),
                    'content_width' => 'full',
                ],
            ],
        ];
    }

    protected function get_default_repeater_title_setting_key() {
        return '_title';
    }

    protected function get_default_children_title() {
        return esc_html__('Loop Item #%d', 'advanced-elementor-addon');
    }

    protected function get_default_children_placeholder_selector() {
        return '.aeo-lg-item-editor-primary';
    }

    protected function content_template() {
        ?>
        <#
        var cols = parseInt( settings.columns, 10 ) || 3;
        var equalClass = 'yes' === settings.equal_height ? ' aeo-lg-equal-height' : '';
        #>
        <div class="aeo-lg-wrapper{{ equalClass }}">
            <div class="aeo-lg-grid" style="--aeo-lg-cols-desktop: {{ cols }};">
                <article class="aeo-lg-item aeo-lg-item-editor-primary"></article>
                <# for ( var i = 1; i < cols; i++ ) { #>
                <div class="aeo-lg-placeholder-col" aria-hidden="true"></div>
                <# } #>
            </div>
        </div>
        <?php
    }

    /**
     * Get public post types excluding internal/system types.
     */
    protected function get_post_type_options(): array {
        $options = [
            'current_query' => esc_html__('Current Query (Archive / Auto)', 'advanced-elementor-addon'),
        ];

        $excluded = [
            'attachment',
            'e-floating-buttons',
            'e-landing-page',
            'elementor_library',
            'elementor-hf',
            'amna_template',
            'wpcf7_contact_form',
            'wp_template',
            'wp_template_part',
            'wp_navigation',
            'wp_global_styles',
            'nav_menu_item',
            'revision',
        ];

        $post_types = get_post_types(['public' => true], 'objects');
        if (!empty($post_types)) {
            foreach ($post_types as $slug => $obj) {
                if (
                    in_array($slug, $excluded, true)
                    || strpos($slug, 'amna_') === 0
                    || strpos($slug, 'acf-') === 0
                    || strpos($slug, 'wp_') === 0
                    || strpos($slug, 'e-') === 0
                ) {
                    continue;
                }
                $options[$slug] = $obj->labels->singular_name ?: $obj->label;
            }
        }

        return $options;
    }

    /**
     * Get public taxonomies for filtering.
     */
    protected function get_taxonomy_options(): array {
        $options = [
            'all' => esc_html__('All Taxonomies', 'advanced-elementor-addon'),
        ];

        $taxonomies = get_taxonomies(['public' => true], 'objects');
        if (!empty($taxonomies)) {
            foreach ($taxonomies as $slug => $obj) {
                $options[$slug] = sprintf('%s (%s)', $obj->labels->singular_name ?: $obj->label, $slug);
            }
        }

        return $options;
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT - LAYOUT
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_layout',
            [
                'label' => esc_html__('Layout', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'          => esc_html__('Columns', 'advanced-elementor-addon'),
                'type'           => Controls_Manager::SELECT,
                'default'        => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options'        => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors'      => [
                    '{{WRAPPER}} .aeo-lg-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ],
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label'   => esc_html__('Items Per Page', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
                'max'     => 50,
            ]
        );

        $this->add_control(
            'equal_height',
            [
                'label'        => esc_html__('Equal Height', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'link_whole_item',
            [
                'label'        => esc_html__('Link Whole Card', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'description'  => esc_html__('Wraps/links the entire loop card to the post. Disable links on inner widgets (Featured Image, Post Title, Read More, etc.) to avoid nested link conflicts.', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'link_whole_item_new_tab',
            [
                'label'        => esc_html__('Open in New Tab', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'link_whole_item' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT - QUERY
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_query',
            [
                'label' => esc_html__('Query', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'source_post_type',
            [
                'label'   => esc_html__('Source', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'post',
                'options' => $this->get_post_type_options(),
            ]
        );

        $this->add_control(
            'taxonomy',
            [
                'label'   => esc_html__('Taxonomy', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'all',
                'options' => $this->get_taxonomy_options(),
            ]
        );

        $this->add_control(
            'terms',
            [
                'label'       => esc_html__('Terms (Slugs or IDs)', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => 'news, tutorials, 12',
                'description' => esc_html__('Comma-separated term slugs or IDs.', 'advanced-elementor-addon'),
                'condition'   => [
                    'taxonomy!' => 'all',
                ],
            ]
        );

        $this->add_control(
            'terms_operator',
            [
                'label'     => esc_html__('Terms Operator', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'IN',
                'options'   => [
                    'IN'     => esc_html__('Include (IN)', 'advanced-elementor-addon'),
                    'NOT IN' => esc_html__('Exclude (NOT IN)', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'taxonomy!' => 'all',
                ],
            ]
        );

        $this->add_control(
            'include_posts',
            [
                'label'       => esc_html__('Include Post IDs', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => '12, 45, 78',
            ]
        );

        $this->add_control(
            'exclude_posts',
            [
                'label'       => esc_html__('Exclude Post IDs', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => '10, 22',
            ]
        );

        $this->add_control(
            'exclude_current',
            [
                'label'        => esc_html__('Exclude Current Post', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'offset',
            [
                'label'   => esc_html__('Offset', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 0,
                'min'     => 0,
                'max'     => 100,
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label'   => esc_html__('Order By', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date'          => esc_html__('Date', 'advanced-elementor-addon'),
                    'title'         => esc_html__('Title', 'advanced-elementor-addon'),
                    'modified'      => esc_html__('Modified Date', 'advanced-elementor-addon'),
                    'rand'          => esc_html__('Random', 'advanced-elementor-addon'),
                    'comment_count' => esc_html__('Comment Count', 'advanced-elementor-addon'),
                    'menu_order'    => esc_html__('Menu Order', 'advanced-elementor-addon'),
                    'post__in'      => esc_html__('Include Order (post__in)', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label'   => esc_html__('Order', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC' => esc_html__('Descending', 'advanced-elementor-addon'),
                    'ASC'  => esc_html__('Ascending', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'ignore_sticky_posts',
            [
                'label'        => esc_html__('Ignore Sticky Posts', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | CONTENT - PAGINATION
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_pagination',
            [
                'label' => esc_html__('Pagination', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'pagination_type',
            [
                'label'   => esc_html__('Pagination', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'              => esc_html__('None', 'advanced-elementor-addon'),
                    'numbers'           => esc_html__('Numbers', 'advanced-elementor-addon'),
                    'prev_next'         => esc_html__('Previous / Next', 'advanced-elementor-addon'),
                    'numbers_prev_next' => esc_html__('Numbers + Previous / Next', 'advanced-elementor-addon'),
                    'load_more'         => esc_html__('Load More Button (AJAX)', 'advanced-elementor-addon'),
                    'infinite_scroll'   => esc_html__('Infinite Scroll (AJAX)', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'prev_text',
            [
                'label'     => esc_html__('Previous Label', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('← Previous', 'advanced-elementor-addon'),
                'condition' => [
                    'pagination_type' => ['prev_next', 'numbers_prev_next'],
                ],
            ]
        );

        $this->add_control(
            'next_text',
            [
                'label'     => esc_html__('Next Label', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Next →', 'advanced-elementor-addon'),
                'condition' => [
                    'pagination_type' => ['prev_next', 'numbers_prev_next'],
                ],
            ]
        );

        $this->add_control(
            'load_more_text',
            [
                'label'     => esc_html__('Load More Text', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Load More', 'advanced-elementor-addon'),
                'condition' => [
                    'pagination_type' => ['load_more', 'infinite_scroll'],
                ],
            ]
        );

        $this->add_control(
            'loading_text',
            [
                'label'     => esc_html__('Loading Text', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Loading...', 'advanced-elementor-addon'),
                'condition' => [
                    'pagination_type' => ['load_more', 'infinite_scroll'],
                ],
            ]
        );

        $this->add_control(
            'no_more_text',
            [
                'label'     => esc_html__('No More Posts Text', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('No more posts', 'advanced-elementor-addon'),
                'condition' => [
                    'pagination_type' => ['load_more', 'infinite_scroll'],
                ],
            ]
        );

        $this->add_control(
            'load_more_icon',
            [
                'label'     => esc_html__('Load More Icon', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::ICONS,
                'condition' => [
                    'pagination_type' => 'load_more',
                ],
            ]
        );

        $this->add_control(
            'no_posts_message',
            [
                'label'     => esc_html__('No Posts Message', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('No posts found.', 'advanced-elementor-addon'),
                'separator' => 'before',
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - GRID LAYOUT
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_grid',
            [
                'label' => esc_html__('Grid Layout', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label'      => esc_html__('Gap between columns', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => ['px' => ['min' => 0, 'max' => 80]],
                'default'    => ['size' => 24, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label'      => esc_html__('Gap between rows', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => ['px' => ['min' => 0, 'max' => 80]],
                'default'    => ['size' => 24, 'unit' => 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - PAGINATION
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_pagination',
            [
                'label'     => esc_html__('Pagination', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'pagination_type' => ['numbers', 'prev_next', 'numbers_prev_next'],
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_align',
            [
                'label'     => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'center',
                'options'   => [
                    'flex-start' => ['title' => esc_html__('Left', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-left'],
                    'center'     => ['title' => esc_html__('Center', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-center'],
                    'flex-end'   => ['title' => esc_html__('Right', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-right'],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_gap',
            [
                'label'      => esc_html__('Gap', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => ['px' => ['min' => 0, 'max' => 30]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-pagination' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_top_spacing',
            [
                'label'      => esc_html__('Top Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => ['px' => ['min' => 0, 'max' => 80]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-pagination' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'pagination_typography',
                'selector' => '{{WRAPPER}} .aeo-lg-pagination .page-numbers',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'pagination_border',
                'selector' => '{{WRAPPER}} .aeo-lg-pagination .page-numbers',
            ]
        );

        $this->add_responsive_control(
            'pagination_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_pagination_colors');

        $this->start_controls_tab(
            'tab_pagination_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'pagination_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_pagination_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'pagination_hover_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination a.page-numbers:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination a.page-numbers:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination a.page-numbers:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_pagination_active',
            [
                'label' => esc_html__('Active', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'pagination_active_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers.current' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers.current' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-pagination .page-numbers.current' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE - LOAD MORE BUTTON
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_load_more',
            [
                'label'     => esc_html__('Load More Button', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'pagination_type' => ['load_more', 'infinite_scroll'],
                ],
            ]
        );

        $this->add_responsive_control(
            'load_more_align',
            [
                'label'     => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'center',
                'options'   => [
                    'flex-start' => ['title' => esc_html__('Left', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-left'],
                    'center'     => ['title' => esc_html__('Center', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-center'],
                    'flex-end'   => ['title' => esc_html__('Right', 'advanced-elementor-addon'), 'icon' => 'eicon-text-align-right'],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-wrap' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'load_more_top_spacing',
            [
                'label'      => esc_html__('Top Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => ['px' => ['min' => 0, 'max' => 80]],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-load-more-wrap' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'load_more_typography',
                'selector' => '{{WRAPPER}} .aeo-lg-load-more-btn',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'load_more_border',
                'selector' => '{{WRAPPER}} .aeo-lg-load-more-btn',
            ]
        );

        $this->add_responsive_control(
            'load_more_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'load_more_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_load_more_colors');

        $this->start_controls_tab(
            'tab_load_more_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'load_more_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'load_more_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'load_more_shadow',
                'selector' => '{{WRAPPER}} .aeo-lg-load-more-btn',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_load_more_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'load_more_hover_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'load_more_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'load_more_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-lg-load-more-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'load_more_hover_shadow',
                'selector' => '{{WRAPPER}} .aeo-lg-load-more-btn:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    /**
     * Parse comma-separated integer IDs.
     */
    protected function parse_id_list(string $raw): array {
        if (trim($raw) === '') {
            return [];
        }
        $parts = array_map('trim', explode(',', $raw));
        $ids = array_filter(array_map('intval', $parts), static function ($id) {
            return $id > 0;
        });
        return array_values(array_unique($ids));
    }

    /**
     * Build WP_Query for the given settings and page number.
     */
    protected function build_query(array $settings, int $paged): \WP_Query {
        $source = $settings['source_post_type'] ?? 'post';
        $posts_per_page = max(1, (int) ($settings['posts_per_page'] ?? 3));
        $offset = max(0, (int) ($settings['offset'] ?? 0));

        if ($source === 'current_query' && !is_admin() && !wp_doing_ajax()) {
            $queried = get_queried_object();
            if ($queried instanceof \WP_Post_Type) {
                $post_type = $queried->name;
            } elseif ($queried instanceof \WP_Term) {
                $tax_obj = get_taxonomy($queried->taxonomy);
                $post_type = (!empty($tax_obj->object_type)) ? $tax_obj->object_type : 'post';
            } else {
                $post_type = 'post';
            }
        } else {
            $post_type = ($source === 'current_query' || $source === '') ? 'post' : $source;
        }

        $args = [
            'post_type'           => $post_type,
            'post_status'         => 'publish',
            'posts_per_page'      => $posts_per_page,
            'paged'               => max(1, $paged),
            'orderby'             => $settings['orderby'] ?? 'date',
            'order'               => ($settings['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC',
            'ignore_sticky_posts' => ($settings['ignore_sticky_posts'] ?? 'yes') === 'yes',
        ];

        if ($offset > 0) {
            $args['offset'] = $offset + (($args['paged'] - 1) * $posts_per_page);
        }

        $include_ids = $this->parse_id_list((string) ($settings['include_posts'] ?? ''));
        $exclude_ids = $this->parse_id_list((string) ($settings['exclude_posts'] ?? ''));
        if (($settings['exclude_current'] ?? 'yes') === 'yes') {
            $current_id = !empty($settings['_ajax_current_post_id'])
                ? (int) $settings['_ajax_current_post_id']
                : get_queried_object_id();
            if ($current_id > 0) {
                $exclude_ids[] = $current_id;
            }
        }
        $exclude_ids = array_values(array_unique($exclude_ids));

        if (!empty($include_ids)) {
            if (!empty($exclude_ids)) {
                $include_ids = array_values(array_diff($include_ids, $exclude_ids));
            }
            $args['post__in'] = !empty($include_ids) ? $include_ids : [0];
        } elseif (!empty($exclude_ids)) {
            $args['post__not_in'] = $exclude_ids;
        }

        $taxonomy = $settings['taxonomy'] ?? 'all';
        $raw_terms = trim((string) ($settings['terms'] ?? ''));
        if ($taxonomy !== 'all' && $raw_terms !== '') {
            $parts = array_values(array_filter(array_map('trim', explode(',', $raw_terms))));
            if (!empty($parts)) {
                $all_numeric = count($parts) === count(array_filter($parts, 'ctype_digit'));
                $args['tax_query'] = [
                    [
                        'taxonomy' => sanitize_key($taxonomy),
                        'field'    => $all_numeric ? 'term_id' : 'slug',
                        'terms'    => $all_numeric ? array_map('intval', $parts) : $parts,
                        'operator' => ($settings['terms_operator'] ?? 'IN') === 'NOT IN' ? 'NOT IN' : 'IN',
                    ],
                ];
            }
        } elseif ($source === 'current_query' && (is_tax() || is_category() || is_tag())) {
            $queried_term = get_queried_object();
            if ($queried_term instanceof \WP_Term) {
                $args['tax_query'] = [
                    [
                        'taxonomy' => $queried_term->taxonomy,
                        'field'    => 'term_id',
                        'terms'    => [$queried_term->term_id],
                    ],
                ];
            }
        }

        return new \WP_Query($args);
    }

    /**
     * Render a fresh element instance from raw item data so Elementor _render_attributes never accumulate across loop iterations.
     */
    protected function print_fresh_loop_item(array $raw_item_data): void {
        $fresh_item = \Elementor\Plugin::$instance->elements_manager->create_element_instance($raw_item_data);
        if ($fresh_item) {
            $fresh_item->print_element();
        }
    }

    /**
     * Render a frontend loop card with optional whole-card link overlay.
     */
    protected function render_frontend_loop_item(\WP_Post $item_post, array $raw_item_data, array $settings): void {
        $link_whole = ($settings['link_whole_item'] ?? '') === 'yes' && $item_post->ID > 0;
        $new_tab = ($settings['link_whole_item_new_tab'] ?? '') === 'yes';
        $classes = $link_whole ? 'aeo-lg-item aeo-lg-item-linked' : 'aeo-lg-item';
        ?>
        <article class="<?php echo esc_attr($classes); ?>">
            <?php $this->print_fresh_loop_item($raw_item_data); ?>
            <?php if ($link_whole) : ?>
                <a class="aeo-lg-card-link"
                   href="<?php echo esc_url(get_permalink($item_post)); ?>"
                   <?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                   aria-label="<?php echo esc_attr(get_the_title($item_post)); ?>"></a>
            <?php endif; ?>
        </article>
        <?php
    }

    /**
     * Public AJAX endpoint renderer invoked by Ajax::load_more_handler().
     */
    public function render_ajax_cards(int $paged): void {
        $settings = $this->get_settings_for_display();
        $children = $this->get_children();
        $item_container = !empty($children) ? $children[0] : null;
        if (!$item_container) {
            return;
        }

        $raw_item_data = $item_container->get_raw_data();
        $query = $this->build_query($settings, max(1, $paged));
        if ($query->have_posts()) {
            $orig_post = $GLOBALS['post'] ?? null;
            foreach ($query->posts as $item_post) {
                $GLOBALS['post'] = $item_post;
                setup_postdata($item_post);
                $this->render_frontend_loop_item($item_post, $raw_item_data, $settings);
            }
            wp_reset_postdata();
            if ($orig_post instanceof \WP_Post) {
                $GLOBALS['post'] = $orig_post;
                setup_postdata($orig_post);
            }
        }
    }

    /**
     * Render numbered / prev-next pagination links.
     */
    protected function render_standard_pagination(\WP_Query $query, array $settings, int $paged): void {
        $total_pages = (int) $query->max_num_pages;
        if ($total_pages <= 1) {
            return;
        }

        $type = $settings['pagination_type'] ?? 'none';
        $prev_text = !empty($settings['prev_text']) ? $settings['prev_text'] : esc_html__('← Previous', 'advanced-elementor-addon');
        $next_text = !empty($settings['next_text']) ? $settings['next_text'] : esc_html__('Next →', 'advanced-elementor-addon');

        $paginate_args = [
            'total'     => $total_pages,
            'current'   => max(1, $paged),
            'prev_next' => in_array($type, ['prev_next', 'numbers_prev_next'], true),
            'prev_text' => $prev_text,
            'next_text' => $next_text,
            'type'      => 'array',
        ];

        if (wp_doing_ajax()) {
            $context_id = get_queried_object_id();
            if (!$context_id && !empty($_POST['editor_post_id'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
                $context_id = absint($_POST['editor_post_id']); // phpcs:ignore WordPress.Security.NonceVerification.Missing
            }
            $base_url = $context_id ? get_permalink($context_id) : home_url('/');
            if (!$base_url) {
                $base_url = home_url('/');
            }
            $paginate_args['base'] = trailingslashit($base_url) . '%_%';
            $paginate_args['format'] = get_option('permalink_structure') ? 'page/%#%/' : '?paged=%#%';
        }

        $links = paginate_links($paginate_args);
        if (empty($links)) {
            return;
        }
        ?>
        <nav class="aeo-lg-pagination" aria-label="<?php esc_attr_e('Loop Pagination', 'advanced-elementor-addon'); ?>">
            <?php
            foreach ($links as $link) {
                if ($type === 'prev_next' && strpos($link, 'prev') === false && strpos($link, 'next') === false) {
                    continue;
                }
                echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
            ?>
        </nav>
        <?php
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $is_edit = \Elementor\Plugin::$instance->editor->is_edit_mode();
        $children = $this->get_children();
        $item_container = !empty($children) ? $children[0] : null;
        $has_child_widgets = $item_container && !empty($item_container->get_children());

        $paged = max(1, get_query_var('paged') ?: (get_query_var('page') ?: 1));
        $query = $this->build_query($settings, $paged);
        $posts = $query->posts;

        $has_explicit_filter = trim((string) ($settings['include_posts'] ?? '')) !== ''
            || (($settings['taxonomy'] ?? 'all') !== 'all' && trim((string) ($settings['terms'] ?? '')) !== '');

        if (empty($posts) && $is_edit && !$has_explicit_filter) {
            $mock = Loop_Post_Helper::get_current_post();
            if ($mock) {
                $posts = [$mock, clone $mock, clone $mock];
            }
        }

        if (empty($posts)) {
            if (!empty($settings['no_posts_message'])) {
                echo '<div class="aeo-lg-empty">' . esc_html($settings['no_posts_message']) . '</div>';
            }
            return;
        }

        $equal_height = ($settings['equal_height'] ?? 'yes') === 'yes';
        $pagination_type = $settings['pagination_type'] ?? 'none';
        $is_ajax_pagination = in_array($pagination_type, ['load_more', 'infinite_scroll'], true);

        $wrapper_classes = ['aeo-lg-wrapper'];
        if ($equal_height) {
            $wrapper_classes[] = 'aeo-lg-equal-height';
        }

        $current_doc = \Elementor\Plugin::$instance->documents->get_current();
        $document_id = $current_doc ? $current_doc->get_main_id() : get_queried_object_id();

        $ajax_settings = [
            'source_post_type'      => $settings['source_post_type'] ?? 'post',
            'taxonomy'              => $settings['taxonomy'] ?? 'all',
            'terms'                 => $settings['terms'] ?? '',
            'terms_operator'        => $settings['terms_operator'] ?? 'IN',
            'include_posts'         => $settings['include_posts'] ?? '',
            'exclude_posts'         => $settings['exclude_posts'] ?? '',
            'exclude_current'       => $settings['exclude_current'] ?? 'yes',
            '_ajax_current_post_id' => get_queried_object_id(),
            'posts_per_page'        => (int) ($settings['posts_per_page'] ?? 3),
            'offset'                => (int) ($settings['offset'] ?? 0),
            'orderby'               => $settings['orderby'] ?? 'date',
            'order'                 => $settings['order'] ?? 'DESC',
            'ignore_sticky_posts'   => $settings['ignore_sticky_posts'] ?? 'yes',
            'link_whole_item'       => $settings['link_whole_item'] ?? '',
            'link_whole_item_new_tab' => $settings['link_whole_item_new_tab'] ?? '',
        ];

        $config = [
            'paginationType' => $pagination_type,
            'currentPage'    => $paged,
            'maxPages'       => max(1, (int) $query->max_num_pages),
            'loadingText'    => (string) ($settings['loading_text'] ?? esc_html__('Loading...', 'advanced-elementor-addon')),
            'noMoreText'     => (string) ($settings['no_more_text'] ?? esc_html__('No more posts', 'advanced-elementor-addon')),
            'settings'       => $ajax_settings,
        ];

        $orig_post = $GLOBALS['post'] ?? null;
        $raw_item_data = $item_container ? $item_container->get_raw_data() : null;
        ?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>"
             data-post-id="<?php echo esc_attr((string) $document_id); ?>"
             data-element-id="<?php echo esc_attr($this->get_id()); ?>"
             data-lg-config="<?php echo esc_attr(wp_json_encode($config)); ?>">
            <div class="aeo-lg-grid">
                <?php if ($is_edit) : ?>
                    <?php
                    // Column 1: empty placeholder container; Elementor NestedView mounts children[0] here.
                    $first_post = $posts[0];
                    $GLOBALS['post'] = $first_post;
                    setup_postdata($first_post);
                    ?>
                    <article class="aeo-lg-item aeo-lg-item-editor-primary"></article>

                    <?php if ($has_child_widgets && $raw_item_data) : ?>
                        <?php
                        $count = count($posts);
                        for ($idx = 1; $idx < $count; $idx++) :
                            $GLOBALS['post'] = $posts[$idx];
                            setup_postdata($posts[$idx]);
                            ?>
                            <article class="aeo-lg-item aeo-lg-item-disabled">
                                <?php $this->print_fresh_loop_item($raw_item_data); ?>
                            </article>
                        <?php endfor; ?>
                    <?php else : ?>
                        <div class="aeo-lg-placeholder-col" aria-hidden="true"></div>
                        <div class="aeo-lg-placeholder-col" aria-hidden="true"></div>
                    <?php endif; ?>
                <?php else : ?>
                    <?php if ($raw_item_data) : ?>
                        <?php foreach ($posts as $item_post) : ?>
                            <?php
                            $GLOBALS['post'] = $item_post;
                            setup_postdata($item_post);
                            $this->render_frontend_loop_item($item_post, $raw_item_data, $settings);
                            ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <?php
            wp_reset_postdata();
            if ($orig_post instanceof \WP_Post) {
                $GLOBALS['post'] = $orig_post;
                setup_postdata($orig_post);
            }
            ?>

            <?php if (in_array($pagination_type, ['numbers', 'prev_next', 'numbers_prev_next'], true)) : ?>
                <?php $this->render_standard_pagination($query, $settings, $paged); ?>
            <?php elseif ($is_ajax_pagination && $query->max_num_pages > $paged) : ?>
                <div class="aeo-lg-load-more-wrap">
                    <button type="button" class="aeo-lg-load-more-btn">
                        <?php if ($pagination_type === 'load_more' && !empty($settings['load_more_icon']['value'])) : ?>
                            <span class="aeo-lg-load-more-icon" aria-hidden="true">
                                <?php Icons_Manager::render_icon($settings['load_more_icon'], ['aria-hidden' => 'true']); ?>
                            </span>
                        <?php endif; ?>
                        <span class="aeo-lg-load-more-label">
                            <?php echo esc_html($settings['load_more_text'] ?: __('Load More', 'advanced-elementor-addon')); ?>
                        </span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
