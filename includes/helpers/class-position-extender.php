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

        // Prevent double replacement
        if ( isset( $element->__amna_position_replaced ) ) {
            return;
        }

        $existing = $controls[ $position_control_id ];

        // If it is already responsive, skip
        if ( ! empty( $existing['responsive'] ) ) {
            return;
        }

        // Define our updated options and prefix class
        $new_options = [
            '' => esc_html__( 'Default', 'elementor' ),
            'static' => esc_html__( 'Static', 'amna-core' ),
            'relative' => esc_html__( 'Relative', 'amna-core' ),
            'absolute' => esc_html__( 'Absolute', 'elementor' ),
            'fixed'    => esc_html__( 'Fixed', 'elementor' ),
            'sticky'   => esc_html__( 'Sticky', 'amna-core' ),
        ];

        // Call native remove_control to clear standard control
        $element->remove_control( $position_control_id );

        // Call native add_responsive_control to register them correctly with Elementor's responsive framework
        $element->add_responsive_control(
            $position_control_id,
            [
                'label' => isset( $existing['label'] ) ? $existing['label'] : esc_html__( 'Position', 'elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => isset( $existing['default'] ) ? $existing['default'] : '',
                'options' => $new_options,
                'prefix_class' => 'elementor%s-',
                'frontend_available' => true,
            ]
        );

        // Modify the controls array using Closure binding to insert the new controls exactly where the original control was!
        $stack_id = $element->get_unique_name();
        $reorder_controls = \Closure::bind(
            function() use ( $stack_id, $position_control_id, $controls ) {
                if ( isset( $this->stacks[ $stack_id ]['controls'] ) ) {
                    $current_controls = $this->stacks[ $stack_id ]['controls'];
                    $new_controls = [];

                    // We iterate over the ORIGINAL controls list to keep the exact original order
                    foreach ( $controls as $key => $val ) {
                        if ( $key === $position_control_id ) {
                            // Grab the newly registered responsive controls from $current_controls
                            foreach ( [ $position_control_id, $position_control_id . '_tablet', $position_control_id . '_mobile' ] as $pk ) {
                                if ( isset( $current_controls[ $pk ] ) ) {
                                    $new_controls[ $pk ] = $current_controls[ $pk ];
                                }
                            }
                            continue;
                        }
                        
                        // Skip the new responsive keys if they are encountered elsewhere in the loop
                        if ( $key === $position_control_id . '_tablet' || $key === $position_control_id . '_mobile' ) {
                            continue;
                        }

                        // If the key is in current_controls, copy it
                        if ( isset( $current_controls[ $key ] ) ) {
                            $new_controls[ $key ] = $current_controls[ $key ];
                        }
                    }

                    // Also copy any controls that were added after $controls was captured
                    foreach ( $current_controls as $key => $val ) {
                        if ( ! isset( $new_controls[ $key ] ) ) {
                            $new_controls[ $key ] = $val;
                        }
                    }

                    $this->stacks[ $stack_id ]['controls'] = $new_controls;
                }
            },
            \Elementor\Plugin::$instance->controls_manager,
            'Elementor\Controls_Manager'
        );

        $reorder_controls();

        $element->__amna_position_replaced = true;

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

