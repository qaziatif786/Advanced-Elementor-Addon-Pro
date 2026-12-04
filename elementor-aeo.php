<?php
/**
 * Plugin Name: Advanced Elementor Addon Pro
 * Description: Advanced Elementor Addons for WordPress.
 * Version: 2.3.1
 * Author: Atif Aqeel
 * Text Domain: advanced-elementor-addon
 */

namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

define('AEO_CORE_PATH', plugin_dir_path(__FILE__));
define('AEO_CORE_URL', plugin_dir_url(__FILE__));
define('AEO_CORE_VERSION', '2.3.1');

/**
 * Class Core
 * Main bootstrap class for the Advanced Elementor Addon.
 * PHP 8.2+ compatible.
 */
final class Core {

    /**
     * Core constructor.
     */
    public function __construct() {
        add_action('plugins_loaded', [$this, 'init']);
        
        // Register activation hook to trigger migration when activated manually
        register_activation_hook(__FILE__, [$this, 'activate_migration']);
    }

    /**
     * Trigger database migration upon plugin activation.
     *
     * @return void
     */
    public function activate_migration(): void {
        if (did_action('elementor/loaded')) {
            require_once AEO_CORE_PATH . 'includes/manager/class-migration.php';
            Migration::run();
        }
    }

    /**
     * Initialize the plugin components.
     *
     * @return void
     */
    public function init(): void {
        if (!did_action('elementor/loaded')) {
            return;
        }

        // Run auto-migration in admin if it wasn't triggered by activation
        if (is_admin()) {
            require_once AEO_CORE_PATH . 'includes/manager/class-migration.php';
            Migration::run();
        }

        // Require manager files
        require_once AEO_CORE_PATH . 'includes/manager/class-assets.php';
        require_once AEO_CORE_PATH . 'includes/manager/class-category.php';
        require_once AEO_CORE_PATH . 'includes/manager/class-widget-loader.php';
        require_once AEO_CORE_PATH . 'includes/manager/class-ajax-handler.php';
        require_once AEO_CORE_PATH . 'includes/manager/class-custom-css.php';
        require_once AEO_CORE_PATH . 'includes/helpers/class-position-extender.php';

        // Instantiate components
        new Assets();
        new Category();
        new Widget_Loader();
        new Ajax();
        new Custom_CSS();
        new Position_Extender();
    }
}

// Start the plugin
new Core();
