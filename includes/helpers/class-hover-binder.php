<?php

if (!defined('ABSPATH')) {
    exit;
}

class Amna_Core_Hover_Binder {

    public function __construct() {
        // Register container controls in "Layout > Additional Options"
        add_action(
            'elementor/element/container/section_layout_additional_options/before_section_end',
            [$this, 'register_container_controls'],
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

        // Inject classes at render time
        add_action(
            'elementor/frontend/container/before_render',
            [$this, 'before_container_render']
        );
        add_action(
            'elementor/frontend/widget/before_render',
            [$this, 'before_widget_render']
        );

        // Intercept CSS compilation to rewrite hover selectors
        add_filter(
            'elementor/css-file/parse',
            [$this, 'rewrite_hover_css'],
            10,
            2
        );
    }

    /**
     * Add control to container (Additional Options section)
     */
    public function register_container_controls($element, $args) {
        $this->add_container_hover_control($element);
    }

    private function add_container_hover_control($element) {
        if ($element->get_controls('amna_container_hover_id')) {
            return;
        }

        $element->add_control(
            'amna_container_hover_id',
            [
                'label' => esc_html__('Hover Bind ID', 'amna-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => esc_html__('e.g. my-box', 'amna-core'),
                'description' => esc_html__('Enter a unique ID to bind child element hovers to this container.', 'amna-core'),
                'frontend_available' => true,
            ]
        );
    }

    /**
     * Add control to widgets (Advanced tab)
     */
    public function register_widget_hover_controls($element, $args) {
        $element->start_controls_section(
            'section_amna_hover_bind',
            [
                'label' => esc_html__('Hover Bind', 'amna-core'),
                'tab' => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'amna_element_hover_bind_to',
            [
                'label' => esc_html__('Bind Hover to Container ID', 'amna-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => esc_html__('e.g. my-box', 'amna-core'),
                'description' => esc_html__('Enter the Hover Bind ID of the parent container to trigger this widget\'s hover styles.', 'amna-core'),
                'frontend_available' => true,
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Add hover parent class to container wrapper
     */
    public function before_container_render($element) {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['amna_container_hover_id'])) {
            $hover_id = sanitize_html_class($settings['amna_container_hover_id']);
            $element->add_render_attribute('_wrapper', 'class', 'amna-hover-parent-' . $hover_id);
        }
    }

    /**
     * Add hover child class to widget wrapper
     */
    public function before_widget_render($element) {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['amna_element_hover_bind_to'])) {
            $element->add_render_attribute('_wrapper', 'class', 'amna-hover-child');
        }
    }

    /**
     * Intercept and rewrite CSS selectors for hover-bound widgets
     */
    public function rewrite_hover_css($css_content, $css_file) {
        // Elementor passes the CSS string as the first argument, and the CSS file object as the second
        if (!$css_file instanceof \Elementor\Core\Files\CSS\Post) {
            return $css_content;
        }

        $post_id = $css_file->get_post_id();
        $document = \Elementor\Plugin::$instance->documents->get($post_id);

        if (!$document) {
            return $css_content;
        }

        $elements_data = $document->get_elements_data();
        if (empty($elements_data)) {
            return $css_content;
        }

        // Build parent-child mapping of bound hover elements
        $map = [];
        $this->traverse_elements($elements_data, $map);

        if (empty($map)) {
            return $css_content;
        }

        // Perform regex replacement for each mapped widget
        foreach ($map as $child_id => $parent_bind_id) {
            $parent_class = 'amna-hover-parent-' . $parent_bind_id;
            
            // Match the widget's class and any hover selector. 
            // We search for: .elementor-element-{child_id} (optional child sub-selectors) :hover (optional modifiers)
            $pattern = '/(\.elementor-element-' . preg_quote($child_id, '/') . ')([^,{}]+)?(?<!:not\()):hover([^,{}]*)/';
            $replacement = '.' . $parent_class . ':hover $1$2$3';

            $css_content = preg_replace($pattern, $replacement, $css_content);
        }

        return $css_content;
    }

    /**
     * Recursively traverse elements to find hover bindings
     */
    private function traverse_elements($elements, &$map) {
        foreach ($elements as $element) {
            if (empty($element['elType'])) {
                continue;
            }

            // Check if widget has hover bind target
            if ('widget' === $element['elType'] || 'container' === $element['elType']) {
                $settings = isset($element['settings']) ? $element['settings'] : [];
                if (!empty($settings['amna_element_hover_bind_to'])) {
                    $bind_to = sanitize_html_class($settings['amna_element_hover_bind_to']);
                    $map[$element['id']] = $bind_to;
                }
            }

            // Check nested containers/elements
            if (!empty($element['elements'])) {
                $this->traverse_elements($element['elements'], $map);
            }
        }
    }
}
