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

        // Instantiate Elementor widget instance with settings
        $widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance([
            'elType' => 'widget',
            'widgetType' => $widget_type,
            'id' => 'temp-id',
            'settings' => $settings,
        ]);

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
}
