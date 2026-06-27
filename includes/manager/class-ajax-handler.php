<?php

if (!defined('ABSPATH')) exit;

class Amna_Core_Ajax {

	public function __construct() {
		add_action('wp_ajax_amna_core_load_more', [$this, 'load_more_handler']);
		add_action('wp_ajax_nopriv_amna_core_load_more', [$this, 'load_more_handler']);
	}

	public function load_more_handler() {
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
