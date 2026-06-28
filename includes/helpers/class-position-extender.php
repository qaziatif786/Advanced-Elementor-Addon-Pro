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
        | EXTEND THE _position CONTROL ON ALL ELEMENTS
        |--------------------------------------------------------------------------
        | Hooking into the global after_section_end action allows us to intercept
        | the position layout section regardless of the element type (widget,
        | container, column, section).
        */

        add_action(
            'elementor/element/after_section_end',
            [ $this, 'extend_position_control' ],
            10,
            3
        );
    }

    /**
     * Add "Static" and "Sticky" to the native _position SELECT control,
     * and update the offset controls to also appear for "sticky".
     *
     * @param \Elementor\Element_Base $element     The widget/container instance.
     * @param string                  $section_id  The section ID.
     * @param array                   $args        Hook arguments.
     */
    public function extend_position_control( $element, $section_id, $args ) {

        // Find the active position control (could be '_position' or 'position')
        $position_control_id = '';
        if ( ! empty( $element->get_controls( '_position' ) ) ) {
            $position_control_id = '_position';
        } elseif ( ! empty( $element->get_controls( 'position' ) ) ) {
            $position_control_id = 'position';
        }

        if ( empty( $position_control_id ) ) {
            return;
        }

        $existing = $element->get_controls( $position_control_id );

        // Merge our new options into the existing ones, preserving order.
        $original_options = isset( $existing['options'] ) ? $existing['options'] : [];

        $new_options = array_merge(
            $original_options,
            [
                'static' => esc_html__( 'Static',  'amna-core' ),
                'sticky' => esc_html__( 'Sticky',  'amna-core' ),
            ]
        );

        $element->update_control(
            $position_control_id,
            [
                'options' => $new_options,
            ]
        );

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
            $ctrl = $element->get_controls( $control_id );
            if ( empty( $ctrl ) ) {
                continue;
            }

            // Get existing condition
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
