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

        /*
        |--------------------------------------------------------------------------
        | RESOLVE RESPONSIVE PREFIX CLASSES (%s LITERAL BUG FIX)
        |--------------------------------------------------------------------------
        */
        add_action(
            'elementor/frontend/before_render',
            [ $this, 'resolve_responsive_prefix_classes' ]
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
            'fixed' => esc_html__( 'Fixed', 'elementor' ),
            'sticky' => esc_html__( 'Sticky', 'advanced-elementor-addon' ),
        ];

        // Prepare the new responsive control arguments
        $desktop_args = array_merge(
            $existing,
            [
                'options' => $new_options,
                'prefix_class' => 'elementor%s-position-',
            ]
        );

        $tablet_args = array_merge( $desktop_args, [ 'model_to_settings' => false ] );
        $mobile_args = array_merge( $desktop_args, [ 'model_to_settings' => false ] );

        // Check if the new responsive controls system is active (Additional Custom Breakpoints)
        $additional_breakpoints_active = \Elementor\Plugin::$instance->experiments->is_feature_active( 'additional_custom_breakpoints' );

        // Modify the controls array using Closure binding on Controls_Manager stacks array
        $controls_manager = \Elementor\Plugin::$instance->controls_manager;
        $stack_id = $element->get_unique_name();

        $inject_responsive_controls = function() use ( $stack_id, $position_control_id, $desktop_args, $tablet_args, $mobile_args, $additional_breakpoints_active ) {
            if ( ! isset( $this->stacks[ $stack_id ] ) ) {
                return;
            }

            $controls = $this->stacks[ $stack_id ]['controls'];
            $new_controls = [];

            if ( $additional_breakpoints_active ) {
                // New Responsive Mode: Only register _position with is_responsive => true
                $desktop_args['is_responsive'] = true;
                $desktop_args['responsive'] = [];

                foreach ( $controls as $key => $val ) {
                    if ( $key === $position_control_id ) {
                        $new_controls[ $position_control_id ] = $desktop_args;
                        continue;
                    }
                    if ( $key === $position_control_id . '_tablet' || $key === $position_control_id . '_mobile' ) {
                        continue;
                    }
                    $new_controls[ $key ] = $val;
                }
            } else {
                // Old Responsive Mode: Register all three with parent/inheritors properties
                $desktop_args['parent'] = null;
                $desktop_args['inheritors'] = [ $position_control_id . '_tablet' ];
                $desktop_args['responsive'] = [ 'max' => 'desktop' ];

                $tablet_args['parent'] = $position_control_id;
                $tablet_args['inheritors'] = [ $position_control_id . '_mobile' ];
                $tablet_args['responsive'] = [ 'max' => 'tablet' ];

                $mobile_args['parent'] = $position_control_id . '_tablet';
                $mobile_args['inheritors'] = [];
                $mobile_args['responsive'] = [ 'max' => 'mobile' ];

                foreach ( $controls as $key => $val ) {
                    if ( $key === $position_control_id ) {
                        $new_controls[ $position_control_id ] = $desktop_args;
                        $new_controls[ $position_control_id . '_tablet' ] = $tablet_args;
                        $new_controls[ $position_control_id . '_mobile' ] = $mobile_args;
                        continue;
                    }
                    if ( $key === $position_control_id . '_tablet' || $key === $position_control_id . '_mobile' ) {
                        continue;
                    }
                    $new_controls[ $key ] = $val;
                }
            }

            $this->stacks[ $stack_id ]['controls'] = $new_controls;
        };

        $inject_responsive_controls = \Closure::bind( $inject_responsive_controls, $controls_manager, 'Elementor\Controls_Manager' );
        $inject_responsive_controls();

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

    /**
     * Map a position value to its correct Elementor CSS class name.
     * Elementor core uses 'elementor-absolute' and 'elementor-fixed' for those values.
     * Static, relative and sticky are our custom additions and use the elementor-position-X pattern.
     *
     * @param string $value  The position value (e.g. 'absolute', 'fixed', 'relative', 'static', 'sticky').
     * @param string $prefix Responsive breakpoint prefix, empty for desktop, '-tablet', '-mobile'.
     * @return string The full CSS class name.
     */
    private function get_position_class( string $value, string $prefix = '' ): string {
        // Elementor's native classes for absolute and fixed (no -position- infix)
        $native_map = [
            'absolute' => 'elementor' . $prefix . '-absolute',
            'fixed'    => 'elementor' . $prefix . '-fixed',
        ];
        if ( isset( $native_map[ $value ] ) ) {
            return $native_map[ $value ];
        }
        // Custom positions: static, relative, sticky
        return 'elementor' . $prefix . '-position-' . $value;
    }

    /**
     * Resolve responsive prefix class names (resolving the %s literal placeholder).
     *
     * @param \Elementor\Element_Base $element The element instance.
     * @return void
     */
    public function resolve_responsive_prefix_classes( $element ): void {
        $settings = $element->get_settings_for_display();

        // Containers use 'position', widgets/others use '_position'
        $position_control_id = ( $element->get_type() === 'container' ) ? 'position' : '_position';

        $desktop_val = ! empty( $settings[ $position_control_id ] ) ? $settings[ $position_control_id ] : '';
        $tablet_val  = ! empty( $settings[ $position_control_id . '_tablet' ] ) ? $settings[ $position_control_id . '_tablet' ] : '';
        $mobile_val  = ! empty( $settings[ $position_control_id . '_mobile' ] ) ? $settings[ $position_control_id . '_mobile' ] : '';

        if ( ! $desktop_val && ! $tablet_val && ! $mobile_val ) {
            return;
        }

        // Remove any raw %s placeholder class that Elementor may have injected
        $wrapper_attributes = $element->get_render_attributes( '_wrapper' );
        if ( ! empty( $wrapper_attributes['class'] ) ) {
            $classes = $wrapper_attributes['class'];
            if ( is_string( $classes ) ) {
                $classes = explode( ' ', $classes );
            }
            // Also strip any stale elementor-*absolute / elementor-*fixed / elementor-*-position-* classes
            // that Elementor may have already generated via its own prefix_class mechanism
            $classes = array_filter( $classes, function ( $c ) {
                return strpos( $c, '%s' ) === false
                    && ! preg_match( '/^elementor(-tablet|-mobile)?-(absolute|fixed|position-)/', $c );
            } );
            $element->set_render_attribute( '_wrapper', 'class', array_values( $classes ) );
        }

        // Blank out the control prefix_class so Elementor won't re-add its own class
        try {
            $element->update_control( $position_control_id, [ 'prefix_class' => '' ] );
        } catch ( \Exception $e ) {
            // Ignore
        }

        // Inject the correctly-named classes
        if ( $desktop_val ) {
            $element->add_render_attribute( '_wrapper', 'class', $this->get_position_class( $desktop_val ) );
        }
        if ( $tablet_val ) {
            $element->add_render_attribute( '_wrapper', 'class', $this->get_position_class( $tablet_val, '-tablet' ) );
        }
        if ( $mobile_val ) {
            $element->add_render_attribute( '_wrapper', 'class', $this->get_position_class( $mobile_val, '-mobile' ) );
        }
    }
}
