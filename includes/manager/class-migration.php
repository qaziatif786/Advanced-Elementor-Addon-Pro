<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Migration
 * Handles database migration from AMNA prefix to AEO prefix for Elementor layouts.
 * PHP 8.2+ compatible.
 */
class Migration {

    /**
     * Run the database migration.
     *
     * @return void
     */
    public static function run(): void {
        global $wpdb;

        // Check if migration has already run to prevent repeat execution
        if (get_option('aeo_migration_version') === '1.0.0') {
            return;
        }

        // 1. Migrate Elementor Widget IDs in _elementor_data post meta
        $meta_rows = $wpdb->get_results(
            "SELECT post_id, meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE '%amna_%'"
        );

        if (!empty($meta_rows)) {
            foreach ($meta_rows as $row) {
                $data = $row->meta_value;
                
                // Replace widgetType mappings from amna_ to aeo_
                $replacements = [
                    '"widgetType":"amna_advanced_cf7"'              => '"widgetType":"aeo_advanced_cf7"',
                    '"widgetType":"amna_advanced_dynamic_carousel"' => '"widgetType":"aeo_advanced_dynamic_carousel"',
                    '"widgetType":"amna_dynamic_heading"'           => '"widgetType":"aeo_dynamic_heading"',
                    '"widgetType":"amna_dynamic_post_carousel"'      => '"widgetType":"aeo_dynamic_post_carousel"',
                    '"widgetType":"amna_dynamic_post_grid"'          => '"widgetType":"aeo_dynamic_post_grid"',
                    '"widgetType":"amna_timeline"'                   => '"widgetType":"aeo_timeline"',
                    '"amna_custom_css":'                            => '"aeo_custom_css":',
                    '"amna_hover_bind_enabled":'                    => '"aeo_hover_bind_enabled":',
                    '"amna_element_hover_bind_to":'                  => '"aeo_element_hover_bind_to":',
                    '"amna_icon_list_item_'                          => '"aeo_icon_list_item_'
                ];

                $updated_data = str_replace(array_keys($replacements), array_values($replacements), $data);

                // Update database if changes were made
                if ($updated_data !== $data) {
                    $wpdb->update(
                        $wpdb->postmeta,
                        ['meta_value' => $updated_data],
                        ['meta_id' => $row->meta_id]
                    );
                }
            }
        }

        // 2. Clear Elementor CSS Cache so new styles generate on first render
        if (class_exists('\Elementor\Plugin')) {
            $elementor = \Elementor\Plugin::instance();
            if ($elementor && !empty($elementor->files_manager)) {
                $elementor->files_manager->clear_cache();
            } else {
                add_action('init', function() {
                    if (class_exists('\Elementor\Plugin')) {
                        $elementor = \Elementor\Plugin::instance();
                        if ($elementor && !empty($elementor->files_manager)) {
                            $elementor->files_manager->clear_cache();
                        }
                    }
                }, 999);
            }
        }

        // Mark migration as completed successfully
        update_option('aeo_migration_version', '1.0.0');
    }
}
