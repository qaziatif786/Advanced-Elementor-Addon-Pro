(function ($) {
    'use strict';

    class AmnaTimelineHandler {
        constructor($scope) {
            this.$scope = $scope;
            this.$container = $scope.find('.amna-core-timeline-container');
            this.$wrapper = $scope.find('.amna-core-timeline-wrapper');
            this.$lineProgress = $scope.find('.amna-core-timeline-line-progress');
            this.$items = $scope.find('.amna-core-timeline-item');
            
            this.scrollTicking = false;
            
            this.init();
        }

        init() {
            if (!this.$container.length) return;

            // Viewport entrance animations using IntersectionObserver
            if (typeof IntersectionObserver !== 'undefined') {
                this.initObserver();
            } else {
                this.$items.addClass('is-visible');
            }

            // Scroll progress line calculations
            $(window).on('scroll.amnaTimeline', this.onScroll.bind(this));
            
            // Initial execution on mount
            setTimeout(() => this.onScroll(), 100);
        }

        initObserver() {
            const options = {
                root: null,
                rootMargin: '0px 0px -20% 0px',
                threshold: 0.1
            };

            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        $(entry.target).addClass('is-visible');
                    }
                });
            }, options);

            this.$items.each((index, el) => {
                this.observer.observe(el);
            });
        }

        onScroll() {
            if (!this.scrollTicking) {
                window.requestAnimationFrame(() => {
                    this.calculateProgress();
                    this.scrollTicking = false;
                });
                this.scrollTicking = true;
            }
        }

        calculateProgress() {
            if (!this.$wrapper.length || !this.$lineProgress.length) return;

            const wrapper = this.$wrapper[0];
            const rect = wrapper.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            
            const wrapperTop = rect.top;
            const wrapperHeight = rect.height;
            
            // Starts drawing when the top of the wrapper enters the middle of the screen
            const startOffset = windowHeight / 2;
            let progress = ((startOffset - wrapperTop) / wrapperHeight) * 100;
            
            progress = Math.max(0, Math.min(100, progress));
            this.$lineProgress[0].style.height = progress + '%';

            // Dynamically manage active state of nodes based on progress line crossing node center
            this.$items.each((index, el) => {
                const $item = $(el);
                const $node = $item.find('.amna-core-timeline-node');
                if ($node.length) {
                    const nodeRect = $node[0].getBoundingClientRect();
                    const nodeCenterY = nodeRect.top + nodeRect.height / 2;
                    
                    if (nodeCenterY <= startOffset) {
                        $item.addClass('is-active');
                    } else {
                        $item.removeClass('is-active');
                    }
                }
            });
        }
        
        destroy() {
            $(window).off('scroll.amnaTimeline');
            if (this.observer) {
                this.observer.disconnect();
            }
        }
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/amna_timeline.default',
            function ($scope) {
                new AmnaTimelineHandler($scope);
            }
        );
    });

})(jQuery);
