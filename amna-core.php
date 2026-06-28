<?php
/**
 * Plugin Name: Amna Core
 * Description: Advanced Elementor Addons for Amna Theme
 * Version: 1.0.0
 * Author: Atif Aqeel
 */

if (!defined('ABSPATH')) exit;

define('AMNA_CORE_PATH', plugin_dir_path(__FILE__));
define('AMNA_CORE_URL', plugin_dir_url(__FILE__));

final class Amna_Core {

    public function __construct() {

        add_action('plugins_loaded', [$this, 'init']);
    }

    public function init() {

        if (!did_action('elementor/loaded')) {
            return;
        }

        require_once AMNA_CORE_PATH . 'includes/manager/class-assets.php';
        require_once AMNA_CORE_PATH . 'includes/manager/class-category.php';
        require_once AMNA_CORE_PATH . 'includes/manager/class-widget-loader.php';
        require_once AMNA_CORE_PATH . 'includes/manager/class-ajax-handler.php';
        require_once AMNA_CORE_PATH . 'includes/manager/class-custom-css.php';
        require_once AMNA_CORE_PATH . 'includes/helpers/class-position-extender.php';

        new Amna_Core_Assets();
        new Amna_Core_Category();
        new Amna_Core_Widget_Loader();
        new Amna_Core_Ajax();
        new Amna_Core_Custom_CSS();
        new Amna_Core_Position_Extender();
    }
}

new Amna_Core();