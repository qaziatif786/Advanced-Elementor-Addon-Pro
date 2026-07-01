<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Position_Extender
 * Extends Elementor's native Position dropdown (Advanced tab → Position)
 * by adding "Static" and "Sticky" options to every widget and container.
 * PHP 8.2+ compatible.
 */
class Position_Extender {

    /**
     * Position_Extender constructor.
     */
    public function __construct() {
        /*
        |--------------------------------------------------------------------------
        | EXTEND THE _position CONTROL ON ALL ELEMENTS (RESPONSIVE)
        |--------------------------------------------------------------------------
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
     * @return void
     */
    public function extend_position_control($element, $section_id, $args): void {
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

        // Check if this stack type has already been modified in the global Controls Manager
        $controls_manager = \Elementor\Plugin::$instance->controls_manager;
        $stack_id = $element->get_unique_name();
        $stack = $controls_manager->get_element_stack( $element );
        
        if ( is_array( $stack ) && isset( $stack['controls'][ $position_control_id . '_tablet' ] ) ) {
            return; // Already modified globally for this element type!
        }

        $existing = $controls[ $position_control_id ];

        // Define our updated options and prefix class
        $new_options = [
            '' => esc_html__( 'Default', 'elementor' ),
            'static' => esc_html__( 'Static', 'advanced-elementor-addon' ),
            'relative' => esc_html__( 'Relative', 'advanced-elementor-addon' ),
            'absolute' => esc_html__( 'Absolute', 'elementor' ),
            'fixed'    => esc_html__( 'Fixed', 'elementor' ),
            'sticky'   => esc_html__( 'Sticky', 'advanced-elementor-addon' ),
        ];

        // ONLY update the options — do NOT override prefix_class.
        // Elementor's own prefix_class already generates:
        //   absolute → elementor-absolute  (Elementor native CSS handles position:absolute)
        //   fixed    → elementor-fixed     (Elementor native CSS handles position:fixed)
        // Our CSS in class-assets.php handles the new options: static, relative, sticky.
        $element->update_control( $position_control_id, [
            'options' => $new_options,
        ] );


        $element->__aeo_position_replaced = true;

        /*
        |----------------------------------------------------------------------
        | Update offset controls to also show for "sticky"
        |----------------------------------------------------------------------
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

