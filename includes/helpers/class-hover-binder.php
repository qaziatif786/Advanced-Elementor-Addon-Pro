<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Hover_Binder
 * Handles linking hover effects from parents (containers) to child widgets.
 * PHP 8.2+ compatible.
 */
class Hover_Binder {

    /**
     * Hover_Binder constructor.
     */
    public function __construct() {
        // Add "Hover Bind" section in container's Advanced tab (after Layout section)
        add_action(
            'elementor/element/container/section_layout/after_section_end',
            [$this, 'register_container_hover_section'],
            10,
            2
        );

        // Register widget controls in "Advanced > Hover Bind"
        add_action(
            'elementor/element/common/_section_style/after_section_end',
            [$this, 'register_widget_hover_controls'],
            10,
            2
        );

        // Inject child class at render time (frontend)
        add_action(
            'elementor/frontend/widget/before_render',
            [$this, 'before_widget_render'],
            10,
            1
        );

        // Inject hover CSS rules into the stylesheet at parse time
        add_action(
            'elementor/css-file/post/parse',
            [$this, 'inject_hover_css'],
            10,
            1
        );

        add_action(
            'elementor/css-file/preview/parse',
            [$this, 'inject_hover_css'],
            10,
            1
        );

        add_action(
            'elementor/css-file/document/parse',
            [$this, 'inject_hover_css'],
            10,
            1
        );
    }

    /**
     * Add "Hover Bind" section to the container's Advanced tab.
     *
     * @param \Elementor\Element_Base $element
     * @param array $args
     * @return void
     */
    public function register_container_hover_section($element, $args): void {
        $element->start_controls_section(
            'section_aeo_hover_bind',
            [
                'label' => esc_html__('Hover Interaction', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        // ON/OFF toggle
        $element->add_control(
            'aeo_hover_bind_enabled',
            [
                'label'        => esc_html__('Enable Hover Interaction', 'advanced-elementor-addon'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('On', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Off', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'description'  => esc_html__('Enable this to coordinate animations and sync hover effects between this container and any child widget. When enabled, copying this container\'s Interaction ID and choosing it from the widget\'s Hover Interaction dropdown will link their hover states.', 'advanced-elementor-addon'),
                'frontend_available' => true,
            ]
        );

        // Info box shown when enabled — JS fills in the element ID
        $element->add_control(
            'aeo_hover_bind_info',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '
                    <div class="aeo-hover-bind-info">
                        <div class="aeo-hover-id-box">
                            <span class="aeo-hover-id-label">' . esc_html__('Container Interaction ID', 'advanced-elementor-addon') . '</span>
                            <code class="aeo-container-element-id">—</code>
                        </div>
                        <p class="aeo-hover-id-desc">' .
                            esc_html__('Copy this unique Interaction ID. You can link any other widgets (like buttons, headings, info boxes, or custom widgets) to this container by going to their Advanced → Hover Interaction tab and choosing this ID from the dropdown. When a user hovers over this container, all linked widgets will simultaneously trigger their hover effects!', 'advanced-elementor-addon') .
                        '</p>
                    </div>',
                'condition' => [
                    'aeo_hover_bind_enabled' => 'yes',
                ],
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Add "Hover Bind" section to widget Advanced tab.
     *
     * @param \Elementor\Element_Base $element
     * @param array $args
     * @return void
     */
    public function register_widget_hover_controls($element, $args): void {
        $saved_ids = $this->get_saved_hover_container_ids();

        $options = ['' => esc_html__('Select Container...', 'advanced-elementor-addon')];
        foreach ($saved_ids as $entry) {
            $options[$entry['element_id']] = $entry['label'];
        }

        $element->start_controls_section(
            'section_aeo_hover_bind',
            [
                'label' => esc_html__('Hover Interaction', 'advanced-elementor-addon'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'aeo_element_hover_bind_to',
            [
                'label'       => esc_html__('Bind Hover to Container ID', 'advanced-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => $options,
                'description' => esc_html__('Select the parent container whose hover will trigger this widget\'s hover styles. This lets you coordinate animations and sync hover effects between any widget and container.', 'advanced-elementor-addon'),
                'frontend_available' => true,
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Add hover child class to widget wrapper (frontend only).
     *
     * @param \Elementor\Element_Base $element
     * @return void
     */
    public function before_widget_render($element): void {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['aeo_element_hover_bind_to'])) {
            $element->add_render_attribute('_wrapper', 'class', 'aeo-hover-child');
        }
    }

    /**
     * Inject hover CSS rules into the post stylesheet.
     *
     * @param \Elementor\Core\Files\CSS\Post $css_file
     * @return void
     */
    public function inject_hover_css($css_file): void {
        $post_id  = $css_file->get_post_id();
        $document = \Elementor\Plugin::$instance->documents->get($post_id);

        if (!$document) return;

        $elements_data = $document->get_elements_data();
        if (empty($elements_data)) return;

        $child_to_parent = [];
        $enabled_containers = [];
        $this->traverse_elements($elements_data, $child_to_parent, $enabled_containers);

        if (empty($child_to_parent)) return;

        $existing_css = $css_file->get_stylesheet()->__toString();
        $raw_css      = '';

        foreach ($child_to_parent as $child_id => $parent_element_id) {
            // Skip if the chosen parent doesn't have hover bind enabled
            if (!in_array($parent_element_id, $enabled_containers, true)) {
                continue;
            }

            $parent_selector = '.elementor-element-' . $parent_element_id;
            $child_selector  = '.elementor-element-' . $child_id;
            $escaped_child   = preg_quote($child_selector, '/');

            // Match full CSS rule blocks
            $pattern = '/(' . $escaped_child . '[^{]*?:hover[^{]*?)\{([^}]*)\}/s';

            if (preg_match_all($pattern, $existing_css, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $original_selector = trim($match[1]);
                    $properties        = trim($match[2]);

                    if (empty($properties)) continue;

                    $selectors = explode(',', $original_selector);
                    $new_selectors = [];
                    foreach ($selectors as $sel) {
                        $sel = trim($sel);
                        if (strpos($sel, $child_selector) !== false && strpos($sel, ':hover') !== false) {
                            $new_selectors[] = preg_replace(
                                '/' . $escaped_child . '(.*?):hover(.*)/i',
                                $parent_selector . ':hover ' . $child_selector . '$1$2, ' . $parent_selector . '.aeo-hovered ' . $child_selector . '$1$2',
                                $sel
                            );
                        } else {
                            $new_selectors[] = $sel;
                        }
                    }
                    $new_selector = implode(', ', $new_selectors);

                    $raw_css .= "\n{$new_selector} {{$properties}}";
                }
            }
        }

        if (!empty($raw_css)) {
            $css_file->get_stylesheet()->add_raw_css($raw_css);
        }
    }

    /**
     * Recursively traverse elements tree.
     */
    private function traverse_elements(array $elements, array &$child_to_parent, array &$enabled_containers): void {
        foreach ($elements as $element) {
            if (empty($element['elType'])) continue;

            $settings = isset($element['settings']) ? $element['settings'] : [];

            // Track enabled containers
            if ('container' === $element['elType'] && !empty($settings['aeo_hover_bind_enabled']) && 'yes' === $settings['aeo_hover_bind_enabled']) {
                $enabled_containers[] = $element['id'];
            }

            // Track child widgets bound to a container
            if (!empty($settings['aeo_element_hover_bind_to'])) {
                $child_to_parent[$element['id']] = $settings['aeo_element_hover_bind_to'];
            }

            if (!empty($element['elements'])) {
                $this->traverse_elements($element['elements'], $child_to_parent, $enabled_containers);
            }
        }
    }

    /**
     * Get all containers with hover bind enabled from the current page's saved data.
     */
    private function get_saved_hover_container_ids(): array {
        $post_id = $this->get_current_post_id();
        if (!$post_id) return [];

        try {
            $document = \Elementor\Plugin::$instance->documents->get($post_id);
            if (!$document) return [];

            $elements_data = $document->get_elements_data();
            if (empty($elements_data)) return [];

            $results = [];
            $this->extract_enabled_containers($elements_data, $results);
            return $results;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function extract_enabled_containers(array $elements, array &$results): void {
        foreach ($elements as $element) {
            if (empty($element['elType'])) continue;

            if ('container' === $element['elType']) {
                $settings = isset($element['settings']) ? $element['settings'] : [];
                if (!empty($settings['aeo_hover_bind_enabled']) && 'yes' === $settings['aeo_hover_bind_enabled']) {
                    $results[] = [
                        'element_id' => $element['id'],
                        'label'      => $element['id'],
                    ];
                }
            }

            if (!empty($element['elements'])) {
                $this->extract_enabled_containers($element['elements'], $results);
            }
        }
    }

    private function get_current_post_id(): int {
        $post_id = get_the_ID();
        if (!$post_id) $post_id = get_queried_object_id();
        if (!$post_id && isset($_GET['post'])) $post_id = intval($_GET['post']);
        return $post_id ?: 0;
    }
}
