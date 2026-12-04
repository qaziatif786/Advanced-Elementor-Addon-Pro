<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Template_Widget
 * Simple drag-and-drop widget to display an Elementor template or Amna theme template.
 */
class Template_Widget extends Widget_Base {

    /**
     * Track currently rendering template IDs to prevent infinite recursion.
     *
     * @var array<int, bool>
     */
    private static array $rendering_ids = [];

    public function get_name() {
        return 'aeo_template';
    }

    public function get_title() {
        return esc_html__('AEO Template', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-document-file';
    }

    public function get_categories() {
        return ['aeo-core'];
    }

    public function get_keywords() {
        return ['template', 'elementor', 'amna', 'library', 'section'];
    }

    protected function is_dynamic_content(): bool {
        return true;
    }

    /**
     * Fetch published templates for a given post type as select options.
     *
     * @param string $post_type
     * @return array<string, string>
     */
    private function get_template_options(string $post_type): array {
        $options = [
            '' => esc_html__('— Select Template —', 'advanced-elementor-addon'),
        ];

        if (!post_type_exists($post_type)) {
            return $options;
        }

        $posts = get_posts([
            'post_type'      => $post_type,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ]);

        if (empty($posts)) {
            return $options;
        }

        foreach ($posts as $post) {
            if ($post_type === 'elementor_library') {
                $tpl_type = get_post_meta($post->ID, '_elementor_template_type', true);
                if ($tpl_type === 'kit') {
                    continue;
                }
            }

            $title = $post->post_title !== ''
                ? $post->post_title
                : sprintf(esc_html__('Template #%d', 'advanced-elementor-addon'), $post->ID);

            $options[(string) $post->ID] = $title;
        }

        return $options;
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_template_selection',
            [
                'label' => esc_html__('Template Selection', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'template_source',
            [
                'label'   => esc_html__('Template Source', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'elementor_library',
                'options' => [
                    'elementor_library' => esc_html__('Elementor Template', 'advanced-elementor-addon'),
                    'amna_template'     => esc_html__('Theme Amna Template', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'elementor_template_id',
            [
                'label'       => esc_html__('Select Template', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::SELECT2,
                'label_block' => true,
                'default'     => '',
                'options'     => $this->get_template_options('elementor_library'),
                'condition'   => [
                    'template_source' => 'elementor_library',
                ],
            ]
        );

        $this->add_control(
            'amna_template_id',
            [
                'label'       => esc_html__('Select Template', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::SELECT2,
                'label_block' => true,
                'default'     => '',
                'options'     => $this->get_template_options('amna_template'),
                'condition'   => [
                    'template_source' => 'amna_template',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $source   = isset($settings['template_source']) ? (string) $settings['template_source'] : 'elementor_library';

        if (!in_array($source, ['elementor_library', 'amna_template'], true)) {
            $source = 'elementor_library';
        }

        $template_id = $source === 'amna_template'
            ? absint($settings['amna_template_id'] ?? 0)
            : absint($settings['elementor_template_id'] ?? 0);

        $is_edit_mode = Plugin::$instance->editor->is_edit_mode();

        if (!$template_id) {
            if ($is_edit_mode) {
                echo '<div class="aeo-template-placeholder" style="padding:20px;border:1px dashed #c3c4c7;text-align:center;color:#646970;">'
                    . esc_html__('Select a template from the panel to display it here.', 'advanced-elementor-addon')
                    . '</div>';
            }
            return;
        }

        $post = get_post($template_id);
        if (!$post instanceof \WP_Post || $post->post_type !== $source || $post->post_status !== 'publish') {
            if ($is_edit_mode) {
                echo '<div class="aeo-template-placeholder" style="padding:20px;border:1px dashed #c3c4c7;text-align:center;color:#646970;">'
                    . esc_html__('Selected template is unavailable or not published.', 'advanced-elementor-addon')
                    . '</div>';
            }
            return;
        }

        // Prevent infinite recursion when a template embeds itself or forms a cycle.
        if ($template_id === (int) get_the_ID() || isset(self::$rendering_ids[$template_id])) {
            return;
        }

        self::$rendering_ids[$template_id] = true;

        try {
            $document = Plugin::$instance->documents->get($template_id);
            if ($document && $document->is_built_with_elementor()) {
                // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                echo Plugin::$instance->frontend->get_builder_content_for_display($template_id, true);
            } else {
                // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                echo apply_filters('the_content', $post->post_content);
            }
        } finally {
            unset(self::$rendering_ids[$template_id]);
        }
    }
}
