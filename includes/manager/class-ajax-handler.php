<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Ajax
 * Handles AJAX load more functionality for Elementor widgets.
 * PHP 8.2+ compatible.
 */
class Ajax {

    /**
     * Ajax constructor.
     */
    public function __construct() {
        add_action('wp_ajax_aeo_core_load_more', [$this, 'load_more_handler']);
        add_action('wp_ajax_nopriv_aeo_core_load_more', [$this, 'load_more_handler']);
    }

    /**
     * Handle the AJAX request to load more posts.
     *
     * @return void
     */
    public function load_more_handler(): void {
        if (!check_ajax_referer('aeo-core-load-more-nonce', 'nonce', false)) {
            wp_send_json_error('Security check failed');
        }

        if (empty($_POST['widget_type']) || empty($_POST['settings'])) {
            wp_send_json_error('Invalid parameters');
        }

        $paged = isset($_POST['page']) ? intval($_POST['page']) : 2;
        $widget_type = sanitize_text_field($_POST['widget_type']);
        
        $settings = $_POST['settings'];
        if (is_string($settings)) {
            $settings = json_decode(stripslashes($settings), true);
        }

        if (empty($settings)) {
            wp_send_json_error('Invalid settings');
        }

        $element_data = [
            'elType'     => 'widget',
            'widgetType' => $widget_type,
            'id'         => !empty($_POST['element_id']) ? sanitize_text_field(wp_unslash($_POST['element_id'])) : 'temp-id',
            'settings'   => $settings,
        ];

        if ($widget_type === 'aeo_blog_loop_grid' && !empty($_POST['document_id']) && !empty($_POST['element_id'])) {
            $doc_id = absint($_POST['document_id']);
            $el_id  = sanitize_text_field(wp_unslash($_POST['element_id']));
            if ($doc_id > 0 && $el_id !== '') {
                $raw_data = get_post_meta($doc_id, '_elementor_data', true);
                $doc_data = is_string($raw_data) ? json_decode($raw_data, true) : $raw_data;
                if (is_array($doc_data)) {
                    $found_elements = $this->find_element_children($doc_data, $el_id);
                    if (!empty($found_elements)) {
                        $element_data['elements'] = $found_elements;
                    }
                }
            }
        }

        // Instantiate Elementor widget instance with settings
        $widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance($element_data);

        if (!$widget) {
            wp_send_json_error('Widget instance could not be created');
        }

        ob_start();
        $widget->render_ajax_cards($paged);
        $html = ob_get_clean();

        wp_send_json_success([
            'html' => $html,
        ]);
    }

    /**
     * Recursively find nested child elements for a given Elementor element ID.
     *
     * @param array<int, array<string, mixed>> $elements
     * @param string                           $target_id
     * @return array<int, array<string, mixed>>
     */
    private function find_element_children(array $elements, string $target_id): array {
        foreach ($elements as $el) {
            if (isset($el['id']) && $el['id'] === $target_id) {
                return (!empty($el['elements']) && is_array($el['elements'])) ? $el['elements'] : [];
            }

            if (!empty($el['elements']) && is_array($el['elements'])) {
                $found = $this->find_element_children($el['elements'], $target_id);
                if (!empty($found)) {
                    return $found;
                }
            }
        }

        return [];
    }
}
