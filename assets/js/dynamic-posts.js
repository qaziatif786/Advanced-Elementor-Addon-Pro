jQuery(window).on('elementor/frontend/init', function () {

    const initSwiper = function ($scope) {

        const slider = $scope.find('.amna-core-swiper');

        if (!slider.length) {
            return;
        }

        slider.each(function () {

            const $this = jQuery(this);

            if ($this.hasClass('swiper-initialized')) {
                return;
            }

            let columns = $this.data('columns');

            new Swiper(this, {

                slidesPerView: parseInt(columns),
                spaceBetween: 30,
                loop: true,

                pagination: {
                    el: $this.find('.amna-core-swiper-pagination')[0],
                    clickable: true,
                },

                navigation: {
                    nextEl: $this.find('.amna-core-swiper-next')[0],
                    prevEl: $this.find('.amna-core-swiper-prev')[0],
                },

                breakpoints: {

                    0: {
                        slidesPerView: 1
                    },

                    768: {
                        slidesPerView: 2
                    },

                    1024: {
                        slidesPerView: parseInt(columns)
                    }
                }

            });

        });

    };

    elementorFrontend.hooks.addAction(
        'frontend/element_ready/amna_core_dynamic_posts.default',
        initSwiper
    );

});