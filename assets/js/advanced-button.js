(function ($) {
    'use strict';

    class AEOButtonHandler {
        constructor($scope) {
            this.$scope = $scope;
            this.$button = $scope.find('.aeo-button-link');
            this.init();
        }

        init() {
            if (!this.$button.length) return;

            // Only attach particle burst events if the button is styled as particle_burst
            if (this.$button.hasClass('aeo-btn-particle_burst')) {
                this.$button.on('click.aeoParticle', this.triggerParticleBurst.bind(this));
            }
        }

        triggerParticleBurst(e) {
            const $btn = this.$button;
            const $textSpan = $btn.find('.aeo-button-text');
            
            let particleColor = $btn.css('--aeo-particle-color');
            if (!particleColor || particleColor.trim() === '') {
                particleColor = $textSpan.attr('data-particle-color') || '#ff007f';
            }
            particleColor = particleColor.trim();
            const particleCount = parseInt($textSpan.attr('data-particle-count'), 10) || 25;
            const particleSpread = parseInt($textSpan.attr('data-particle-spread'), 10) || 80;

            const rect = $btn[0].getBoundingClientRect();
            
            // Determine click coordinates relative to the button container
            let clickX = e.clientX - rect.left;
            let clickY = e.clientY - rect.top;

            // Fallback for keyboard/programmatic activation
            if (e.clientX === undefined || e.clientX === 0) {
                clickX = rect.width / 2;
                clickY = rect.height / 2;
            }

            for (let i = 0; i < particleCount; i++) {
                createParticle(clickX, clickY, particleColor, particleSpread, $btn);
            }
        }

        destroy() {
            if (this.$button.length) {
                this.$button.off('.aeoParticle');
            }
        }
    }

    /**
     * Create individual floating particle and trigger transition.
     */
    function createParticle(x, y, color, spread, $container) {
        const $particle = $('<span class="aeo-particle"></span>');
        
        // Random angle (0 to 360 deg)
        const angle = Math.random() * Math.PI * 2;
        // Random spread distance
        const r = Math.random() * spread + 15;
        
        // Target coordinates
        const targetX = x + Math.cos(angle) * r;
        const targetY = y + Math.sin(angle) * r;
        
        // Random particle dimensions (3px to 8px)
        const size = Math.floor(Math.random() * 6) + 3;

        // Apply initial styles
        $particle.css({
            position: 'absolute',
            width: size + 'px',
            height: size + 'px',
            borderRadius: '50%',
            backgroundColor: color,
            pointerEvents: 'none',
            left: x + 'px',
            top: y + 'px',
            transform: 'translate(-50%, -50%) scale(1)',
            opacity: 1,
            zIndex: 9999,
            transition: 'all 0.8s cubic-bezier(0.1, 0.8, 0.3, 1)'
        });

        $container.append($particle);

        // Tiny delay to trigger the CSS transition
        setTimeout(() => {
            $particle.css({
                left: targetX + 'px',
                top: targetY + 'px',
                opacity: 0,
                transform: 'translate(-50%, -50%) scale(0.2)'
            });
        }, 10);

        // Remove element from DOM after transition finishes
        setTimeout(() => {
            $particle.remove();
        }, 850);
    }

    // Register inside Elementor editor/frontend
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/aeo_advanced_button.default',
            function ($scope) {
                new AEOButtonHandler($scope);
            }
        );
    });

})(jQuery);
