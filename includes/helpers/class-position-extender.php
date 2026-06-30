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

        // Define our updated options and prefix class
        $new_options = [
            '' => esc_html__( 'Default', 'elementor' ),
            'static' => esc_html__( 'Static', 'amna-core' ),
            'relative' => esc_html__( 'Relative', 'amna-core' ),
            'absolute' => esc_html__( 'Absolute', 'elementor' ),
            'fixed' => esc_html__( 'Fixed', 'elementor' ),
            'sticky' => esc_html__( 'Sticky', 'amna-core' ),
        ];

        // Prepare the new responsive control arguments
        $desktop_args = array_merge(
            $existing,
            [
                'responsive' => true,
                'options' => $new_options,
                'prefix_class' => 'elementor%s-position-',
            ]
        );

        $tablet_args = array_merge( $desktop_args, [ 'model_to_settings' => false ] );
        $mobile_args = array_merge( $desktop_args, [ 'model_to_settings' => false ] );

        // Modify the controls array using Closure binding to insert the new controls in-place!
        $inject_responsive_controls = function() use ( $position_control_id, $desktop_args, $tablet_args, $mobile_args ) {
            $controls = $this->_controls;
            $new_controls = [];

            foreach ( $controls as $key => $val ) {
                if ( $key === $position_control_id ) {
                    // Update desktop control and insert tablet and mobile controls right next to it
                    $new_controls[ $position_control_id ] = $desktop_args;
                    $new_controls[ $position_control_id . '_tablet' ] = $tablet_args;
                    $new_controls[ $position_control_id . '_mobile' ] = $mobile_args;
                    continue;
                }
                
                // Skip in case they were registered somewhere else
                if ( $key === $position_control_id . '_tablet' || $key === $position_control_id . '_mobile' ) {
                    continue;
                }

                $new_controls[ $key ] = $val;
            }

            $this->_controls = $new_controls;
        };

        $inject_responsive_controls->call( $element );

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
