(function ($) {
    'use strict';

    var registered = false;

    function registerNestedType() {
        if (registered) {
            return;
        }
        if (
            !window.elementor ||
            !window.elementor.modules ||
            !window.elementor.modules.elements ||
            !window.elementor.modules.elements.types ||
            !window.elementor.modules.elements.types.NestedElementBase
        ) {
            return;
        }

        var NestedElementBase = window.elementor.modules.elements.types.NestedElementBase;

        class LoopGridNestedType extends NestedElementBase {
            getType() {
                return 'aeo_blog_loop_grid';
            }
        }

        window.elementor.elementsManager.registerElementType(new LoopGridNestedType());
        registered = true;
    }

    registerNestedType();
    window.addEventListener('elementor/nested-element-type-loaded', registerNestedType);
    $(window).on('elementor:init', registerNestedType);
})(jQuery);
