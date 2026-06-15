<?php

if (!defined('ABSPATH')) exit;

class Amna_Core_Category {

    public function __construct() {

        add_action(
            'elementor/elements/categories_registered',
            [$this, 'register_category']
        );
    }

    public function register_category($manager) {

        $manager->add_category(
            'amna-core',
            [
                'title' => 'Amna',
                'icon' => 'fa fa-plug',
            ]
        );

        $reorder_cats = function() {
            $new_categories = [];
            
            // Identify target categories to move
            $targets = ['amna-core'];
            
            $atomic_element_key = '';
            $atomic_form_key = '';
            $custom_widget_key = '';
            
            foreach ($this->categories as $key => $value) {
                if ($key === 'amna-core') {
                    continue;
                }
                if (isset($value['title'])) {
                    $title = strtolower($value['title']);
                    if (strpos($title, 'atomic element') !== false) {
                        $atomic_element_key = $key;
                    } elseif (strpos($title, 'atomic form') !== false) {
                        $atomic_form_key = $key;
                    } elseif (strpos($title, 'custom widget') !== false) {
                        $custom_widget_key = $key;
                    }
                }
            }
            
            if ($atomic_element_key) {
                $targets[] = $atomic_element_key;
            }
            if ($atomic_form_key) {
                $targets[] = $atomic_form_key;
            }
            if ($custom_widget_key) {
                $targets[] = $custom_widget_key;
            }
            
            // Fallbacks in case titles didn't match
            $fallbacks = [
                'atomic-element', 'atomic-elements', 'atomic_element', 'atomic_elements',
                'atomic-form', 'atomic-forms', 'atomic_form', 'atomic_forms',
                'custom-widget', 'custom-widgets', 'custom_widget', 'custom_widgets'
            ];
            foreach ($fallbacks as $fallback) {
                if (isset($this->categories[$fallback]) && !in_array($fallback, $targets) && $fallback !== 'amna-core') {
                    $targets[] = $fallback;
                }
            }
            
            // Build the new categories array, inserting targets right after 'basic'
            foreach ($this->categories as $key => $value) {
                if (in_array($key, $targets)) {
                    continue; // Skip target categories for now
                }
                
                $new_categories[$key] = $value;
                
                if ($key === 'basic') {
                    // Insert all our target categories immediately after basic
                    foreach ($targets as $target_key) {
                        if (isset($this->categories[$target_key])) {
                            $new_categories[$target_key] = $this->categories[$target_key];
                        }
                    }
                }
            }
            
            // Fallback in case 'basic' category was not found
            foreach ($targets as $target_key) {
                if (!isset($new_categories[$target_key]) && isset($this->categories[$target_key])) {
                    $new_categories[$target_key] = $this->categories[$target_key];
                }
            }
            
            $this->categories = $new_categories;
        };

        $reorder_cats->call($manager);
    }
}