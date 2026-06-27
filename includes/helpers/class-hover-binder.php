<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Hover_Binder {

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
            [$this, 'before_widget_render']
        );

        // Inject hover CSS rules into the post stylesheet at parse time
        add_action(
            'elementor/css-file/post/parse',
            [$this, 'inject_hover_css'],
            10,
            1
        );
    }

    /**
     * Add "Hover Bind" section to the container's Advanced tab
     */
    public function register_container_hover_section($element, $args) {

        $element->start_controls_section(
            'section_amna_hover_bind',
            [
                'label' => esc_html__('Hover Bind', 'amna-core'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        // ON/OFF toggle
        $element->add_control(
            'amna_hover_bind_enabled',
            [
                'label'        => esc_html__('Enable Hover Bind', 'amna-core'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('On', 'amna-core'),
                'label_off'    => esc_html__('Off', 'amna-core'),
                'return_value' => 'yes',
                'default'      => '',
                'frontend_available' => true,
            ]
        );

        // Info box shown when enabled — JS fills in the element ID
        $element->add_control(
            'amna_hover_bind_info',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '
                    <div class="amna-hover-bind-info">
                        <div class="amna-hover-id-box">
                            <span class="amna-hover-id-label">' . esc_html__('Container Bind ID', 'amna-core') . '</span>
                            <code class="amna-container-element-id">—</code>
                        </div>
                        <p class="amna-hover-id-desc">' .
                            esc_html__('Copy the ID above. Then select each child element, go to its Advanced → Hover Bind tab, and choose this ID from the "Bind Hover to Container ID" dropdown to link its hover effects to this container.', 'amna-core') .
                        '</p>
                    </div>',
                'condition' => [
                    'amna_hover_bind_enabled' => 'yes',
                ],
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Add "Hover Bind" section to widget Advanced tab
     */
    public function register_widget_hover_controls($element, $args) {

        $saved_ids = $this->get_saved_hover_container_ids();

        $options = ['' => esc_html__('Select Container...', 'amna-core')];
        foreach ($saved_ids as $entry) {
            $options[$entry['element_id']] = $entry['label'];
        }

        $element->start_controls_section(
            'section_amna_hover_bind',
            [
                'label' => esc_html__('Hover Bind', 'amna-core'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'amna_element_hover_bind_to',
            [
                'label'       => esc_html__('Bind Hover to Container ID', 'amna-core'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => $options,
                'description' => esc_html__('Select the parent container whose hover will trigger this element\'s hover styles.', 'amna-core'),
                'frontend_available' => true,
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Add hover child class to widget wrapper (frontend only)
     */
    public function before_widget_render($element) {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['amna_element_hover_bind_to'])) {
            $element->add_render_attribute('_wrapper', 'class', 'amna-hover-child');
        }
    }

    /**
     * Inject hover CSS rules into the post stylesheet.
     * Hook: elementor/css-file/post/parse (fires AFTER all element CSS is generated)
     *
     * @param \Elementor\Core\Files\CSS\Post $css_file
     */
    public function inject_hover_css($css_file) {
        $post_id  = $css_file->get_post_id();
        $document = \Elementor\Plugin::$instance->documents->get($post_id);

        if (!$document) return;

        $elements_data = $document->get_elements_data();
        if (empty($elements_data)) return;

        // child_element_id => container_element_id
        $child_to_parent = [];
        // enabled container element_ids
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

            // Match full CSS rule blocks: selector { properties }
            // that include our child selector AND :hover
            $pattern = '/(' . $escaped_child . '[^{]*?:hover[^{]*?)\{([^}]*)\}/s';

            if (preg_match_all($pattern, $existing_css, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $original_selector = trim($match[1]);
                    $properties        = trim($match[2]);

                    if (empty($properties)) continue;

                    // Replace child self-hover with parent container hover
                    // ".elementor-element-abc:hover img" →
                    // ".elementor-element-parent:hover .elementor-element-abc img"
                    $new_selector = str_replace(
                        $child_selector . ':hover',
                        $parent_selector . ':hover ' . $child_selector,
                        $original_selector
                    );

                    $raw_css .= "\n{$new_selector} {{$properties}}";
                }
            }
        }

        if (!empty($raw_css)) {
            $css_file->get_stylesheet()->add_raw_css($raw_css);
        }
    }

    /**
     * Recursively traverse elements tree
     */
    private function traverse_elements($elements, &$child_to_parent, &$enabled_containers) {
        foreach ($elements as $element) {
            if (empty($element['elType'])) continue;

            $settings = isset($element['settings']) ? $element['settings'] : [];

            // Track enabled containers
            if ('container' === $element['elType'] && !empty($settings['amna_hover_bind_enabled']) && 'yes' === $settings['amna_hover_bind_enabled']) {
                $enabled_containers[] = $element['id'];
            }

            // Track child widgets bound to a container
            if (!empty($settings['amna_element_hover_bind_to'])) {
                $child_to_parent[$element['id']] = $settings['amna_element_hover_bind_to'];
            }

            if (!empty($element['elements'])) {
                $this->traverse_elements($element['elements'], $child_to_parent, $enabled_containers);
            }
        }
    }

    /**
     * Get all containers with hover bind enabled from the current page's saved data.
     * Returns array of ['element_id' => ..., 'label' => ...]
     */
    private function get_saved_hover_container_ids() {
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

    private function extract_enabled_containers($elements, &$results) {
        foreach ($elements as $element) {
            if (empty($element['elType'])) continue;

            if ('container' === $element['elType']) {
                $settings = isset($element['settings']) ? $element['settings'] : [];
                if (!empty($settings['amna_hover_bind_enabled']) && 'yes' === $settings['amna_hover_bind_enabled']) {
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

    private function get_current_post_id() {
        $post_id = get_the_ID();
        if (!$post_id) $post_id = get_queried_object_id();
        if (!$post_id && isset($_GET['post'])) $post_id = intval($_GET['post']);
        return $post_id ?: 0;
    }
}
