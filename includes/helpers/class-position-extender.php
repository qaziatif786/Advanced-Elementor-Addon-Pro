<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Amna_Core_Position_Extender
 *
 * Extends Elementor's native Position dropdown (Advanced tab → Position)
 * by adding "Static" and "Sticky" options to every widget and container.
 *
 * Elementor's built-in options: Default (""), Absolute ("absolute"), Fixed ("fixed").
 * We add: Static ("static") and Sticky ("sticky").
 */
class Amna_Core_Position_Extender {

    public function __construct() {

        /*
        |--------------------------------------------------------------------------
        | EXTEND THE _position CONTROL ON ALL ELEMENTS (RESPONSIVE)
        |--------------------------------------------------------------------------
        | Hooking into the global before_section_end action allows us to safely
        | replace the standard position control with a responsive one while the
        | container/layout section is still open.
        */

        add_action(
            'elementor/element/before_section_end',
            [ $this, 'extend_position_control' ],
            10,
            3
        );
    }

    /**
     * Replace the standard _position SELECT control with a responsive variant,
     * and update the offset controls to also appear for "sticky".
     *
     * @param \Elementor\Element_Base $element     The widget/container instance.
     * @param string                  $section_id  The section ID.
     * @param array                   $args        Hook arguments.
     */
    public function extend_position_control( $element, $section_id, $args ) {

        // Only run on the position/layout sections to be safe and inside the correct section
        if ( ! in_array( $section_id, [ '_section_position', 'section_position', 'layout', '_section_layout', 'section_layout' ], true ) ) {
            return;
        }

        // Prevent double replacement
        if ( isset( $element->__amna_position_replaced ) ) {
            return;
        }

        // Find the active position control (could be '_position' or 'position')
        $position_control_id = '';
        $controls = $element->get_controls();
        if ( isset( $controls['_position'] ) ) {
            $position_control_id = '_position';
        } elseif ( isset( $controls['position'] ) ) {
            $position_control_id = 'position';
        }

        if ( empty( $position_control_id ) ) {
            return;
        }

        $existing = $controls[ $position_control_id ];

        // Remove the standard control
        $element->remove_control( $position_control_id );

        // Add the responsive control in its place (appended to end of section by default)
        $element->add_responsive_control(
            $position_control_id,
            [
                'label' => isset( $existing['label'] ) ? $existing['label'] : esc_html__( 'Position', 'elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => isset( $existing['default'] ) ? $existing['default'] : '',
                'options' => [
                    '' => esc_html__( 'Default', 'elementor' ),
                    'static' => esc_html__( 'Static', 'amna-core' ),
                    'relative' => esc_html__( 'Relative', 'amna-core' ),
                    'absolute' => esc_html__( 'Absolute', 'elementor' ),
                    'fixed' => esc_html__( 'Fixed', 'elementor' ),
                    'sticky' => esc_html__( 'Sticky', 'amna-core' ),
                ],
                'prefix_class' => 'elementor%s-position-',
                'frontend_available' => true,
            ]
        );

        // Reorder controls array using Closure binding to place position back to its original order
        $reorder = function() use ( $position_control_id ) {
            $controls = $this->_controls;
            
            // Find a target control to insert before (offset or z-index controls)
            $target_key = '';
            foreach ( [ '_z_index', 'z_index', '_offset_x', 'offset_x', '_offset_y', 'offset_y', '_position_width', 'position_width' ] as $key ) {
                if ( isset( $controls[ $key ] ) ) {
                    $target_key = $key;
                    break;
                }
            }

            if ( $target_key && isset( $controls[ $target_key ] ) ) {
                $new_controls = [];
                foreach ( $controls as $key => $val ) {
                    if ( $key === $target_key ) {
                        // Insert our position controls (desktop, tablet, mobile) right before the target control
                        $pos_keys = [ $position_control_id, $position_control_id . '_tablet', $position_control_id . '_mobile' ];
                        foreach ( $pos_keys as $pk ) {
                            if ( isset( $controls[ $pk ] ) ) {
                                $new_controls[ $pk ] = $controls[ $pk ];
                            }
                        }
                    }

                    // Skip the position keys since we insert them at the target key location
                    if ( in_array( $key, [ $position_control_id, $position_control_id . '_tablet', $position_control_id . '_mobile' ], true ) ) {
                        continue;
                    }

                    $new_controls[ $key ] = $val;
                }
                $this->_controls = $new_controls;
            }
        };
        $reorder->call( $element );

        $element->__amna_position_replaced = true;

        /*
        |----------------------------------------------------------------------
        | Update offset controls to also show for "sticky"
        |----------------------------------------------------------------------
        | Elementor shows offset controls only when position is absolute or fixed.
        | We expand that to include sticky since sticky relies on "top" etc.
        */

        $offset_controls = [
            '_offset_x', '_offset_y', '_position_width', '_position_height',
            'offset_x', 'offset_y', 'position_width', 'position_height'
        ];

        foreach ( $offset_controls as $control_id ) {
            if ( isset( $controls[ $control_id ] ) ) {
                $ctrl = $controls[ $control_id ];
                $condition = isset( $ctrl['condition'] ) ? $ctrl['condition'] : [];

                if ( isset( $condition[ $position_control_id ] ) ) {
                    // Convert scalar to array and add sticky
                    $pos_condition = (array) $condition[ $position_control_id ];
                    if ( ! in_array( 'sticky', $pos_condition, true ) ) {
                        $pos_condition[] = 'sticky';
                    }
                    $condition[ $position_control_id ] = $pos_condition;
                    $element->update_control( $control_id, [ 'condition' => $condition ] );
                }
            }
        }
    }
}
