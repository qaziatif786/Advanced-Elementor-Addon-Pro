(function ($) {

    'use strict';

    function initAmnaSwiper($scope) {

        let swiperContainers = $scope.find('.amna-core-swiper');

        if (!swiperContainers.length) {
            return;
        }

        swiperContainers.each(function () {

            /*
            |--------------------------------------------------------------------------
            | DESTROY OLD INSTANCE
            |--------------------------------------------------------------------------
            */

            if (this.swiper) {
                this.swiper.destroy(true, true);
            }

            /*
            |--------------------------------------------------------------------------
            | RESET INLINE STYLES
            |--------------------------------------------------------------------------
            */

            $(this).find('.swiper-wrapper').removeAttr('style');

            $(this).find('.swiper-slide').removeAttr('style');

            /*
            |--------------------------------------------------------------------------
            | SETTINGS
            |--------------------------------------------------------------------------
            */

            const columns = parseInt($(this).data('columns')) || 3;

            const autoplay = $(this).data('autoplay') === 'yes';

            const pauseHover = $(this).data('pause-hover') === 'yes';

            const autoplaySpeed = parseInt($(this).data('autoplay-speed')) || 3000;

            const loop = $(this).data('loop') === 'yes';

            const speed = parseInt($(this).data('speed')) || 600;

            const direction = $(this).data('direction') || 'horizontal';

            const $numbersContainer = $(this).find('.amna-carousel-numbers');
            const showNumbers = $numbersContainer.length > 0;
            const numberFormat = $numbersContainer.data('format') || 'fraction';

            const updateNumbers = function (swiper) {
                let totalSlides = swiper.slides ? $(swiper.slides).filter(':not(.swiper-slide-duplicate)').length : 0;
                if (totalSlides === 0) {
                    totalSlides = swiper.slides ? swiper.slides.length : 0;
                }
                let activeIndex = swiper.realIndex;
                let currentIdx = activeIndex + 1;
                let currentStr = currentIdx.toString();
                let totalStr = totalSlides.toString();

                if (numberFormat === 'padded') {
                    currentStr = currentStr.padStart(2, '0');
                    totalStr = totalStr.padStart(2, '0');
                }

                $numbersContainer.find('.amna-carousel-number-current').text(currentStr);
                $numbersContainer.find('.amna-carousel-number-total').text(totalStr);
            };

            /*
            |--------------------------------------------------------------------------
            | INIT SWIPER
            |--------------------------------------------------------------------------
            */

            const swiperInstance = new Swiper(this, {

                slidesPerView: columns,

                spaceBetween: 30,

                speed: speed,

                loop: loop,

                direction: direction,

                observer: true,

                observeParents: true,

                observeSlideChildren: true,

                watchOverflow: true,

                updateOnWindowResize: true,

                autoplay: autoplay ? {
                    delay: autoplaySpeed,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: pauseHover,
                } : false,

                pagination: {
                    el: $(this).find('.swiper-pagination')[0],
                    clickable: true,
                },

                navigation: {
                    nextEl: $(this).find('.swiper-button-next')[0],
                    prevEl: $(this).find('.swiper-button-prev')[0],
                },

                breakpoints: {

                    0: {
                        slidesPerView: 1,
                    },

                    768: {
                        slidesPerView: 2,
                    },

                    1024: {
                        slidesPerView: columns,
                    }
                },

                on: {

                    init: function () {
                        this.update();
                        if (showNumbers) {
                            updateNumbers(this);
                        }
                    },

                    resize: function () {
                        this.update();
                    },

                    slideChange: function () {
                        if (showNumbers) {
                            updateNumbers(this);
                        }
                    }
                }
            });

            /*
            |--------------------------------------------------------------------------
            | FORCE UPDATE
            |--------------------------------------------------------------------------
            */

            setTimeout(() => {
                swiperInstance.update();
            }, 100);

            setTimeout(() => {
                swiperInstance.update();
            }, 500);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CARD LINK HANDLER
    |--------------------------------------------------------------------------
    */

    $(document).on('click auxclick', '.amna-core-card-link-wrapper', function (e) {
        if ($(e.target).closest('a, button, .swiper-pagination, .swiper-button-prev, .swiper-button-next').length) {
            return;
        }

        const link = $(this).data('link');
        if (!link) {
            return;
        }

        if (e.type === 'click' && e.which === 1 && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey) {
            e.preventDefault();
            window.location.href = link;
        } else if ((e.type === 'click' && (e.ctrlKey || e.metaKey)) || (e.type === 'auxclick' && e.which === 2)) {
            e.preventDefault();
            window.open(link, '_blank');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | LOAD MORE AJAX HANDLER
    |--------------------------------------------------------------------------
    */
    $(document).on('click', '.amna-core-load-more-btn', function (e) {
        e.preventDefault();
        
        const $btn = $(this);
        if ($btn.hasClass('loading')) {
            return;
        }

        const widgetType = $btn.data('widget-type');
        const maxPages = parseInt($btn.data('max-pages')) || 1;
        let currentPage = parseInt($btn.data('current-page')) || 1;
        const settings = $btn.data('settings');

        const nextPage = currentPage + 1;
        const originalText = $btn.text();

        $btn.addClass('loading').text('Loading...');

        const ajaxUrl = (typeof elementorFrontendConfig !== 'undefined' && elementorFrontendConfig.urls && elementorFrontendConfig.urls.ajaxurl)
            ? elementorFrontendConfig.urls.ajaxurl
            : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php');

        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'amna_core_load_more',
                page: nextPage,
                widget_type: widgetType,
                settings: settings
            },
            success: function (response) {
                $btn.removeClass('loading');
                if (response.success && response.data && response.data.html) {
                    const $grid = $btn.closest('.elementor-widget-container').find('.amna-core-grid');
                    if ($grid.length) {
                        $grid.append(response.data.html);
                    }
                    
                    $btn.data('current-page', nextPage);
                    $btn.text(originalText);
                    
                    if (nextPage >= maxPages) {
                        $btn.parent('.amna-core-load-more-wrap').remove();
                    }
                } else {
                    $btn.text('No more posts');
                    setTimeout(() => {
                        $btn.parent('.amna-core-load-more-wrap').remove();
                    }, 2000);
                }
            },
            error: function () {
                $btn.removeClass('loading').text('Error loading posts');
                setTimeout(() => {
                    $btn.text(originalText);
                }, 2000);
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ADVANCED DYNAMIC CAROUSEL SWIPER
    |--------------------------------------------------------------------------
    | Supports Coverflow, Fade, Cube, Flip, Cards, Creative transitions,
    | responsive slides, custom bezier curves, and custom paging numbers.
    */
    function initSingleAdvancedSwiper(swiperElement, $scope) {
        const $swiper = $(swiperElement);
        const $wrapper = $swiper.find('.amna-advanced-swiper-wrapper');

        // Wrap direct children in swiper-slide if they are not already wrapped (frontend rendering support)
        $wrapper.children('.elementor-element').each(function () {
            const $child = $(this);
            if (!$child.parent().hasClass('amna-advanced-swiper-slide')) {
                $child.wrap('<div class="swiper-slide"><div class="amna-advanced-swiper-slide"></div></div>');
            }
        });

        if (swiperElement.swiper) {
            swiperElement.swiper.destroy(true, true);
        }
        const type = $swiper.data('type') || 'standard';
        const direction = $swiper.data('direction') || 'horizontal';
        const speed = parseInt($swiper.data('speed')) || 600;
        const easing = $swiper.data('easing') || 'ease';
        const customBezier = $swiper.data('bezier');
        const loop = $swiper.data('loop') === 'yes';
        const rewind = $swiper.data('rewind') === 'yes';

        // Responsive columns
        const columns = $swiper.data('spv') === 'auto' ? 'auto' : (parseInt($swiper.data('spv')) || 3);
        const columnsTablet = $swiper.data('spv-tablet') === 'auto' ? 'auto' : (parseInt($swiper.data('spv-tablet')) || 2);
        const columnsMobile = $swiper.data('spv-mobile') === 'auto' ? 'auto' : (parseInt($swiper.data('spv-mobile')) || 1);

        // Responsive slides to scroll
        const scroll = parseInt($swiper.data('slides-to-scroll')) || 1;
        const scrollTablet = parseInt($swiper.data('slides-to-scroll-tablet')) || scroll;
        const scrollMobile = parseInt($swiper.data('slides-to-scroll-mobile')) || scroll;

        // Gap
        const gap = parseInt($swiper.data('gap')) !== undefined ? parseInt($swiper.data('gap')) : 20;
        const gapTablet = parseInt($swiper.data('gap-tablet')) !== undefined ? parseInt($swiper.data('gap-tablet')) : gap;
        const gapMobile = parseInt($swiper.data('gap-mobile')) !== undefined ? parseInt($swiper.data('gap-mobile')) : gap;

        const equalHeight = $swiper.data('equal-height') === 'yes';
        const adaptiveHeight = $swiper.data('adaptive-height') === 'yes';

        // Autoplay
        const autoplayEnabled = $swiper.data('autoplay') === 'yes';
        const autoplayDelay = parseInt($swiper.data('autoplay-delay')) || 3000;
        const pauseHover = $swiper.data('pause-hover') === 'yes';
        const pauseInteraction = $swiper.data('pause-interaction') === 'yes';
        const reverse = $swiper.data('reverse') === 'yes';
        const stopLast = $swiper.data('stop-last') === 'yes';

        // Effect
        const effect = $swiper.data('effect') || 'slide';

        // Drag
        const mouseDrag = $swiper.data('mouse-drag') === 'yes';
        const touchDrag = $swiper.data('touch-drag') === 'yes';
        const threshold = parseInt($swiper.data('drag-threshold')) !== undefined ? parseInt($swiper.data('drag-threshold')) : 5;
        const freeMode = $swiper.data('free-mode') === 'yes';
        const momentum = $swiper.data('momentum') === 'yes';
        const centered = $swiper.data('centered') === 'yes';
        const initial = parseInt($swiper.data('initial')) || 0;

        // Navigation / Pagination Type
        const hasArrows = $swiper.data('has-arrows') === 'yes';
        const hasPagination = $swiper.data('has-pagination') === 'yes';
        const paginationType = $swiper.data('pagination-type') || 'bullets';
        const showNumbers = $scope.find('.amna-carousel-numbers').length > 0;
        const numberFormat = $scope.find('.amna-carousel-numbers').data('format') || 'fraction';

        // Set transition easing curve
        let easingValue = 'ease';
        if (easing === 'linear') easingValue = 'linear';
        else if (easing === 'ease-in') easingValue = 'ease-in';
        else if (easing === 'ease-out') easingValue = 'ease-out';
        else if (easing === 'ease-in-out') easingValue = 'ease-in-out';
        else if (easing === 'custom' && customBezier) easingValue = 'cubic-bezier(' + customBezier + ')';

        // Swiper config object
        const swiperConfig = {
            direction: direction,
            speed: speed,
            loop: type === 'marquee' ? true : loop,
            rewind: type === 'marquee' ? false : rewind,
            initialSlide: initial,
            centeredSlides: type === 'marquee' ? false : (type === 'center' || type === 'coverflow' ? true : centered),
            threshold: threshold,
            simulateTouch: mouseDrag,
            allowTouchMove: touchDrag,
            observer: true,
            observeParents: true,
            updateOnWindowResize: true,
        };

        // Handle Marquee vs Regular Carousel options
        if (type === 'marquee') {
            swiperConfig.freeMode = {
                enabled: true,
                momentum: false,
            };
            swiperConfig.autoplay = {
                delay: 0,
                disableOnInteraction: false,
                reverseDirection: reverse,
            };
            swiperConfig.slidesPerView = columns;
            swiperConfig.spaceBetween = gap;
            
            swiperConfig.breakpoints = {
                0: {
                    slidesPerView: columnsMobile === 'auto' ? 'auto' : columnsMobile,
                    spaceBetween: gapMobile,
                },
                768: {
                    slidesPerView: columnsTablet === 'auto' ? 'auto' : columnsTablet,
                    spaceBetween: gapTablet,
                },
                1024: {
                    slidesPerView: columns,
                    spaceBetween: gap,
                }
            };
            
            easingValue = 'linear'; // Continuous scrolling requires linear transition
        } else {
            // Equal/Adaptive heights
            swiperConfig.autoHeight = adaptiveHeight;

            // Free Mode
            if (freeMode) {
                swiperConfig.freeMode = {
                    enabled: true,
                    momentum: momentum,
                };
            }

            // Autoplay
            if (autoplayEnabled) {
                swiperConfig.autoplay = {
                    delay: autoplayDelay,
                    disableOnInteraction: !pauseInteraction,
                    pauseOnMouseEnter: pauseHover,
                    reverseDirection: reverse,
                    stopOnLastSlide: stopLast,
                };
            }

            // Effect
            let swiperEffect = effect;
            if (type === 'coverflow') {
                swiperEffect = 'coverflow';
            } else if (type === 'fade') {
                swiperEffect = 'fade';
            }

            if (swiperEffect !== 'slide' && type !== 'marquee') {
                swiperConfig.effect = swiperEffect;
                if (swiperEffect === 'fade') {
                    swiperConfig.fadeEffect = { crossFade: true };
                } else if (swiperEffect === 'coverflow') {
                    swiperConfig.coverflowEffect = {
                        rotate: 30,
                        stretch: 0,
                        depth: 100,
                        modifier: 1,
                        slideShadows: true,
                    };
                } else if (swiperEffect === 'flip') {
                    swiperConfig.flipEffect = { slideShadows: true, limitRotation: true };
                } else if (swiperEffect === 'cube') {
                    swiperConfig.cubeEffect = { shadow: true, slideShadows: true, shadowOffset: 20, shadowScale: 0.94 };
                } else if (swiperEffect === 'cards') {
                    swiperConfig.cardsEffect = { slideShadows: true };
                }
            }

            // Breakpoints / Slides per view
            if (swiperEffect === 'slide' || swiperEffect === 'coverflow') {
                swiperConfig.slidesPerView = columns;
                swiperConfig.spaceBetween = gap;
                swiperConfig.slidesPerGroup = scroll;
                
                swiperConfig.breakpoints = {
                    0: {
                        slidesPerView: columnsMobile === 'auto' ? 'auto' : 1,
                        spaceBetween: gapMobile,
                        slidesPerGroup: scrollMobile,
                    },
                    768: {
                        slidesPerView: columnsTablet === 'auto' ? 'auto' : columnsTablet,
                        spaceBetween: gapTablet,
                        slidesPerGroup: scrollTablet,
                    },
                    1024: {
                        slidesPerView: columns,
                        spaceBetween: gap,
                        slidesPerGroup: scroll,
                    }
                };
            } else {
                // Effects like Fade, Cube, Flip, Cards only support 1 slide per view
                swiperConfig.slidesPerView = 1;
                swiperConfig.spaceBetween = 0;
            }

            // Navigation
            if (hasArrows) {
                swiperConfig.navigation = {
                    prevEl: $scope.find('.amna-carousel-prev')[0],
                    nextEl: $scope.find('.amna-carousel-next')[0],
                };
            }

            // Pagination
            if (hasPagination) {
                swiperConfig.pagination = {
                    el: $scope.find('.amna-carousel-pagination')[0],
                    clickable: true,
                    type: paginationType === 'dynamic' ? 'bullets' : paginationType,
                    dynamicBullets: paginationType === 'dynamic',
                };
            }
        }

        // Custom slide numbers callback
        if (showNumbers) {
            const updateNumbers = function(swiper) {
                const totalSlides = swiper.el.querySelectorAll('.swiper-slide:not(.swiper-slide-duplicate)').length;
                if (!totalSlides) return;
                
                let currentIdx = swiper.realIndex + 1;
                let currentStr = currentIdx.toString();
                let totalStr = totalSlides.toString();

                if (numberFormat === 'padded') {
                    currentStr = currentStr.padStart(2, '0');
                    totalStr = totalStr.padStart(2, '0');
                }

                $scope.find('.amna-carousel-number-current').text(currentStr);
                $scope.find('.amna-carousel-number-total').text(totalStr);
            };

            swiperConfig.on = {
                init: function() {
                    updateNumbers(this);
                },
                slideChange: function() {
                    updateNumbers(this);
                }
            };
        }

        // Initialize Swiper
        const swiperInstance = new Swiper(swiperElement, swiperConfig);

        // Apply transition timing function to wrapper
        $wrapper.css('transition-timing-function', easingValue);

        // Continuous Marquee needs wrapper animation style overrides
        if (type === 'marquee') {
            $wrapper.css('transition-timing-function', 'linear');
        }

        // Force update layouts
        setTimeout(() => {
            swiperInstance.update();
        }, 100);
        setTimeout(() => {
            swiperInstance.update();
        }, 500);
    }

    function initAmnaAdvancedSwiper($scope) {
        if (window.elementorFrontend && elementorFrontend.isEditMode()) {
            return;
        }
        let swiperContainers = $scope.find('.amna-advanced-swiper');
        if (!swiperContainers.length) {
            return;
        }
        swiperContainers.each(function () {
            initSingleAdvancedSwiper(this, $(this).closest('.amna-advanced-carousel-wrapper'));
        });
    }

    function initEditorAdvancedCarousel($scope) {
        const swiperElement = $scope.find('.amna-advanced-swiper')[0];
        if (!swiperElement) return;

        const $wrapper = $(swiperElement).find('.amna-advanced-swiper-wrapper');
        if (!$wrapper.length) return;

        const widgetId = $scope.closest('.elementor-element').data('id') || $scope.data('id');
        if (!widgetId) return;

        let observer = null;
        let observerTarget = null;
        let updateTimeout = null;

        // Cleanup any previous observers/listeners for this specific widget from the registry
        window._amnaEditorRegistry = window._amnaEditorRegistry || {};
        if (window._amnaEditorRegistry[widgetId]) {
            const old = window._amnaEditorRegistry[widgetId];
            if (old.editorObserver) {
                old.editorObserver.disconnect();
            }
            if (old.onResizeHandler) {
                $(window).off('resize', old.onResizeHandler);
            }
            if (old.onDeviceChangeHandler) {
                if (window.elementor && elementor.channels && elementor.channels.deviceMode) {
                    elementor.channels.deviceMode.off('change', old.onDeviceChangeHandler);
                }
            }
            if (old.editorChannelHandler) {
                if (window.elementor && elementor.channels && elementor.channels.editor) {
                    elementor.channels.editor.off('change', old.editorChannelHandler);
                }
            }
            if (old.autoplayTimer) {
                clearInterval(old.autoplayTimer);
            }
            delete window._amnaEditorRegistry[widgetId];
        }

        $scope.off('.amnaAutoplay');

        const startAutoplay = function(delay, reverse, pauseHover) {
            stopAutoplay();

            const timer = setInterval(function() {
                // Check if mouse is hovering over the widget using `:hover` (avoids stuck states)
                const hoverActive = $scope.is(':hover') || $scope.find(':hover').length > 0;
                if (pauseHover && hoverActive) return;

                // Check if user is actively editing text/input or typing inside the widget
                const isEditing = $scope.find(':focus').length > 0 || 
                                  $scope.find('.elementor-inline-editing-active').length > 0 ||
                                  (document.activeElement && $scope[0].contains(document.activeElement));
                if (isEditing) return;
                
                const $children = $wrapper.children('.elementor-element');
                if (!$children.length) return;
                
                let activeIndex = swiperElement.lastActiveIndex !== undefined ? swiperElement.lastActiveIndex : 0;
                let targetIndex;
                
                if (reverse) {
                    targetIndex = activeIndex - 1;
                    if (targetIndex < 0) targetIndex = $children.length - 1;
                } else {
                    targetIndex = activeIndex + 1;
                    if (targetIndex >= $children.length) targetIndex = 0;
                }
                
                swiperElement.lastActiveIndex = targetIndex;
                scheduleUpdateLayout();
            }, delay);

            if (window._amnaEditorRegistry[widgetId]) {
                window._amnaEditorRegistry[widgetId].autoplayTimer = timer;
            }
        };

        const stopAutoplay = function() {
            if (window._amnaEditorRegistry[widgetId] && window._amnaEditorRegistry[widgetId].autoplayTimer) {
                clearInterval(window._amnaEditorRegistry[widgetId].autoplayTimer);
                window._amnaEditorRegistry[widgetId].autoplayTimer = null;
            }
        };

        // Store navigate fn on the DOM node — document-level handler calls it
        swiperElement._amnaEditorNavigate = function(direction) {
            const $children = $wrapper.children('.elementor-element');
            if (!$children.length) return;
            let activeIndex = swiperElement.lastActiveIndex !== undefined ? swiperElement.lastActiveIndex : 0;
            let targetIndex;
            if (direction === 'prev') {
                targetIndex = activeIndex - 1;
                if (targetIndex < 0) targetIndex = $children.length - 1;
            } else {
                targetIndex = activeIndex + 1;
                if (targetIndex >= $children.length) targetIndex = 0;
            }
            swiperElement.lastActiveIndex = targetIndex;
            scheduleUpdateLayout();
        };

        // Expose updateLayout on the DOM element so it can be called from global event handler
        swiperElement._amnaEditorUpdateLayout = function() {
            scheduleUpdateLayout();
        };

        // ─── Helper: read settings from Elementor model (live) or data attrs (fallback) ───
        const getSettings = function() {
            let spv = null, gap = null, spvTablet = null, spvMobile = null, gapTablet = null, gapMobile = null;
            let autoplay = null, autoplayDelay = null, pauseHover = null, pauseInteraction = null, reverseDirection = null;
            let carouselType = null, transitionEffect = null, paginationType = null, showSlideNumbers = null;

            // Prefer Elementor's live model — ONLY if it matches the current widget ID!
            try {
                if (window.elementor && elementor.getPanelView) {
                    const editedView = elementor.getPanelView().getOption('editedElementView');
                    if (editedView && editedView.model && editedView.model.id === widgetId) {
                        const s = editedView.model.get('settings');
                        spv       = s.get('slides_per_view');
                        spvTablet = s.get('slides_per_view_tablet');
                        spvMobile = s.get('slides_per_view_mobile');
                        const gapObj       = s.get('slide_gap');
                        const gapObjTablet = s.get('slide_gap_tablet');
                        const gapObjMobile = s.get('slide_gap_mobile');
                        if (gapObj && gapObj.size !== undefined)       gap       = gapObj.size;
                        if (gapObjTablet && gapObjTablet.size !== undefined) gapTablet = gapObjTablet.size;
                        if (gapObjMobile && gapObjMobile.size !== undefined) gapMobile = gapObjMobile.size;

                        autoplay = s.get('autoplay') === 'yes';
                        autoplayDelay = parseInt(s.get('autoplay_delay')) || 3000;
                        pauseHover = s.get('pause_on_hover') === 'yes';
                        pauseInteraction = s.get('pause_on_interaction') === 'yes';
                        reverseDirection = s.get('reverse_direction') === 'yes';

                        carouselType = s.get('carousel_type');
                        transitionEffect = s.get('transition_effect');
                        paginationType = s.get('pagination_type');
                        showSlideNumbers = s.get('show_slide_numbers') === 'yes';
                    }
                }
            } catch(e) {}

            // Fallback: read from data attributes (set by content_template on re-render)
            if (!spv)       spv       = $(swiperElement).attr('data-spv')       || '3';
            if (!spvTablet) spvTablet = $(swiperElement).attr('data-spv-tablet') || spv;
            if (!spvMobile) spvMobile = $(swiperElement).attr('data-spv-mobile') || spv;
            if (gap       === null) gap       = $(swiperElement).attr('data-gap')        || '20';
            if (gapTablet === null) gapTablet = $(swiperElement).attr('data-gap-tablet') || gap;
            if (gapMobile === null) gapMobile = $(swiperElement).attr('data-gap-mobile') || gap;

            if (autoplay === null)             autoplay = $(swiperElement).attr('data-autoplay') === 'yes';
            if (autoplayDelay === null)        autoplayDelay = parseInt($(swiperElement).attr('data-autoplay-delay')) || 3000;
            if (pauseHover === null)           pauseHover = $(swiperElement).attr('data-pause-hover') === 'yes';
            if (pauseInteraction === null)     pauseInteraction = $(swiperElement).attr('data-pause-interaction') === 'yes';
            if (reverseDirection === null)     reverseDirection = $(swiperElement).attr('data-reverse') === 'yes';

            if (carouselType === null)         carouselType = $(swiperElement).attr('data-type') || 'standard';
            if (transitionEffect === null)     transitionEffect = $(swiperElement).attr('data-effect') || 'slide';
            if (paginationType === null)       paginationType = $(swiperElement).attr('data-pagination-type') || 'bullets';
            if (showSlideNumbers === null)     showSlideNumbers = $scope.find('.amna-carousel-numbers').length > 0;

            return { spv, spvTablet, spvMobile, gap, gapTablet, gapMobile, autoplay, autoplayDelay, pauseHover, pauseInteraction, reverseDirection, carouselType, transitionEffect, paginationType, showSlideNumbers };
        };

        // Layout update function
        const updateLayout = function() {
            if (observer) {
                observer.disconnect();
            }

            const cfg = getSettings();

            let deviceMode = 'desktop';
            if (window.elementor && elementor.channels && elementor.channels.deviceMode) {
                deviceMode = elementor.channels.deviceMode.request('currentMode');
            }

            let spv = cfg.spv;
            let gap = cfg.gap;
            if (deviceMode === 'tablet') { spv = cfg.spvTablet || spv; gap = cfg.gapTablet !== null ? cfg.gapTablet : gap; }
            if (deviceMode === 'mobile') { spv = cfg.spvMobile || spv; gap = cfg.gapMobile !== null ? cfg.gapMobile : gap; }

            if (spv === 'auto') spv = '3';
            spv = parseInt(spv) || 3;
            gap = parseInt(gap) || 0;

            $wrapper.css({
                '--amna-editor-spv': spv,
                '--amna-editor-gap': gap + 'px'
            });

            const $children = $wrapper.children('.elementor-element');
            const totalSlides = $children.length;

            // Find which slide is active or contains the active element
            let activeIndex = swiperElement.lastActiveIndex !== undefined ? swiperElement.lastActiveIndex : 0;
            let $activeChild = $children.filter('.elementor-active');
            if (!$activeChild.length) {
                $activeChild = $children.filter(function() {
                    return $(this).find('.elementor-active').length > 0;
                });
            }

            if ($activeChild.length) {
                activeIndex = $children.index($activeChild);
            }

            // Clamp activeIndex to valid range
            if (totalSlides === 0) {
                activeIndex = 0;
            } else if (activeIndex >= totalSlides) {
                activeIndex = totalSlides - 1;
            }
            swiperElement.lastActiveIndex = activeIndex;

            const isCenterMode = cfg.carouselType === 'center' || cfg.carouselType === 'coverflow';
            const isFadeMode = cfg.carouselType === 'fade' || cfg.transitionEffect === 'fade';
            const isCoverflow = cfg.carouselType === 'coverflow' || cfg.transitionEffect === 'coverflow';

            if (isFadeMode) {
                spv = 1;
                $wrapper.css({
                    'display': 'block',
                    'position': 'relative',
                    'transform': 'none',
                    'perspective': '',
                    'transform-style': ''
                });

                $children.each(function(idx) {
                    const $child = $(this);
                    if (idx === activeIndex) {
                        $child.css({
                            'position': 'relative',
                            'top': 'auto',
                            'left': 'auto',
                            'width': '100%',
                            'opacity': '1',
                            'z-index': '2',
                            'pointer-events': 'auto',
                            'transition': 'opacity 0.4s ease',
                            'transform': ''
                        });
                    } else {
                        $child.css({
                            'position': 'absolute',
                            'top': '0',
                            'left': '0',
                            'width': '100%',
                            'opacity': '0',
                            'z-index': '1',
                            'pointer-events': 'none',
                            'transition': 'opacity 0.4s ease',
                            'transform': ''
                        });
                    }
                });
            } else {
                // Standard or Center Mode or Coverflow
                $wrapper.css({
                    'display': '',
                    'position': '',
                    'perspective': isCoverflow ? '1200px' : '',
                    'transform-style': isCoverflow ? 'preserve-3d' : ''
                });

                let slideIndex = activeIndex;
                if (isCenterMode) {
                    // Center the active slide in the layout row
                    const centerOffset = (spv - 1) / 2;
                    slideIndex = activeIndex - centerOffset;
                } else {
                    let maxIndex = Math.max(0, totalSlides - spv);
                    slideIndex = Math.min(Math.max(0, activeIndex), maxIndex);
                }

                if (totalSlides > 0) {
                    const offset    = -1 * (slideIndex / spv) * 100;
                    const gapOffset = -1 * (slideIndex / spv) * gap;
                    $wrapper.css('transform', `translateX(calc(${offset}% + ${gapOffset}px))`);
                } else {
                    $wrapper.css('transform', 'none');
                }

                $children.each(function(idx) {
                    const $child = $(this);
                    // Reset fade/absolute styles
                    $child.css({
                        'position': '',
                        'top': '',
                        'left': '',
                        'width': '',
                        'opacity': '',
                        'z-index': '',
                        'pointer-events': '',
                        'transition': 'transform 0.4s ease, opacity 0.4s ease'
                    });

                    if (isCoverflow) {
                        const diff = idx - activeIndex;
                        if (diff === 0) {
                            $child.css({
                                'transform': 'scale(1) rotateY(0deg) translateZ(0px)',
                                'opacity': '1',
                                'z-index': '10'
                            });
                        } else if (diff < 0) {
                            const translateVal = diff * 10;
                            $child.css({
                                'transform': `scale(0.85) rotateY(45deg) translate3d(${translateVal}px, 0, -100px)`,
                                'opacity': '0.7',
                                'z-index': 10 - Math.abs(diff)
                            });
                        } else {
                            const translateVal = diff * -10;
                            $child.css({
                                'transform': `scale(0.85) rotateY(-45deg) translate3d(${translateVal}px, 0, -100px)`,
                                'opacity': '0.7',
                                'z-index': 10 - Math.abs(diff)
                            });
                        }
                    } else {
                        $child.css({
                            'transform': '',
                            'z-index': ''
                        });
                    }
                });
            }

            // ─── Pagination Bullets in Editor ───
            const $pagContainer = $scope.find('.amna-carousel-pagination');
            if ($pagContainer.length) {
                if (cfg.paginationType === 'none' || totalSlides === 0) {
                    $pagContainer.hide();
                } else {
                    $pagContainer.show();
                    $pagContainer.empty();
                    
                    if (cfg.paginationType === 'bullets' || cfg.paginationType === 'dynamic') {
                        // Render mock bullets equal to total slides
                        for (let i = 0; i < totalSlides; i++) {
                            const isActive = (i === activeIndex);
                            const $bullet = $('<span class="swiper-pagination-bullet"></span>');
                            if (isActive) {
                                $bullet.addClass('swiper-pagination-bullet-active');
                            }
                            $pagContainer.append($bullet);
                        }
                    } else if (cfg.paginationType === 'fraction') {
                        let currentStr = (activeIndex + 1).toString();
                        let totalStr = totalSlides.toString();
                        $pagContainer.html(`<span class="swiper-pagination-current">${currentStr}</span> / <span class="swiper-pagination-total">${totalStr}</span>`);
                    } else if (cfg.paginationType === 'progressbar') {
                        const progress = totalSlides > 0 ? ((activeIndex + 1) / totalSlides) * 100 : 0;
                        $pagContainer.html(`<span class="swiper-pagination-progressbar-fill" style="transform: translate3d(0px, 0px, 0px) scaleX(${progress / 100}) scaleY(1); transition-duration: 300ms; width: 100%; height: 100%; display: block; background: #000;"></span>`);
                    }
                }
            }

            // ─── Slide Numbers in Editor ───
            const $numbersContainer = $scope.find('.amna-carousel-numbers');
            if ($numbersContainer.length) {
                if (cfg.showSlideNumbers && totalSlides > 0) {
                    $numbersContainer.show();
                    const numberFormat = $numbersContainer.data('format') || 'fraction';
                    let currentIdx = activeIndex + 1;
                    let currentStr = currentIdx.toString();
                    let totalStr = totalSlides.toString();

                    if (numberFormat === 'padded') {
                        currentStr = currentStr.padStart(2, '0');
                        totalStr = totalStr.padStart(2, '0');
                    }

                    $numbersContainer.find('.amna-carousel-number-current').text(currentStr);
                    $numbersContainer.find('.amna-carousel-number-total').text(totalStr);
                } else {
                    $numbersContainer.hide();
                }
            }

            // ─── Autoplay Logic in Editor ───
            if (cfg.autoplay && totalSlides > 0) {
                startAutoplay(cfg.autoplayDelay, cfg.reverseDirection, cfg.pauseHover);
            } else {
                stopAutoplay();
            }

            if (observer && observerTarget) {
                observer.observe(observerTarget, { 
                    attributes: true, 
                    attributeFilter: ['class'], 
                    attributeOldValue: true,
                    subtree: true,
                    childList: true 
                });
            }
        };

        const scheduleUpdateLayout = function() {
            if (updateTimeout) {
                cancelAnimationFrame(updateTimeout);
            }
            updateTimeout = requestAnimationFrame(function() {
                if (!document.body.contains(swiperElement)) {
                    updateTimeout = null;
                    return;
                }
                updateLayout();
                updateTimeout = null;
            });
        };

        // Initial layout
        updateLayout();

        // ── Listen to Elementor editor settings channel ──────────────────────────────
        // This fires for EVERY control change in the panel (no template re-render needed).
        let editorChannelHandler = null;
        if (window.elementor && elementor.channels && elementor.channels.editor) {
            editorChannelHandler = function(controlView) {
                if (!controlView || !controlView.container) {
                    scheduleUpdateLayout();
                    return;
                }
                
                const changedId = controlView.container.id;
                if (changedId === widgetId) {
                    scheduleUpdateLayout();
                    return;
                }
                
                // Traverse parents to see if this change belongs to a slide inside our widget
                let current = controlView.container;
                let isChild = false;
                while (current) {
                    if (current.parent) {
                        if (current.parent.id === widgetId) {
                            isChild = true;
                            break;
                        }
                        current = current.parent;
                    } else {
                        break;
                    }
                }
                
                if (isChild) {
                    scheduleUpdateLayout();
                }
            };
            elementor.channels.editor.on('change', editorChannelHandler);
        }

        // 1. Observe class changes on direct children (slides) and slide list mutations to prevent subtree hover noise
        observer = new MutationObserver(function(mutations) {
            let shouldUpdate = false;
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    // Only trigger layout updates if direct slides are added/removed
                    if (mutation.target === $wrapper[0]) {
                        shouldUpdate = true;
                    }
                } else if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const target = mutation.target;
                    // Only trigger layout updates if class changes on a direct child of the swiper wrapper (the slide itself)
                    if (target && target.parentNode === $wrapper[0]) {
                        const hasActiveNow = target.classList && target.classList.contains('elementor-active');
                        const oldValue = mutation.oldValue || '';
                        const hadActiveBefore = oldValue.split(/\s+/).indexOf('elementor-active') !== -1;
                        if (hasActiveNow !== hadActiveBefore) {
                            shouldUpdate = true;
                        }
                    }
                }
            });
            if (shouldUpdate) {
                scheduleUpdateLayout();
            }
        });
        observerTarget = $wrapper[0];

        // 2. Window Resize Handler
        const onResizeHandler = function() {
            scheduleUpdateLayout();
        };
        $(window).on('resize', onResizeHandler);

        // 3. Elementor Device Mode Change Handler
        let onDeviceChangeHandler = null;
        if (window.elementor && elementor.channels && elementor.channels.deviceMode) {
            onDeviceChangeHandler = function() {
                scheduleUpdateLayout();
            };
            elementor.channels.deviceMode.on('change', onDeviceChangeHandler);
        }

        // Save the current registry object
        window._amnaEditorRegistry[widgetId] = {
            editorObserver: observer,
            onResizeHandler: onResizeHandler,
            onDeviceChangeHandler: onDeviceChangeHandler,
            editorChannelHandler: editorChannelHandler,
            autoplayTimer: null // will be set inside startAutoplay
        };

    }

    /*
     * ONE-TIME document-level capture handler for carousel arrows in editor.
     * Registered once at script load — persists across ALL widget re-renders,
     * settings changes, and content edits. Intercepts CAPTURE phase (fires before
     * Elementor's BUBBLE phase widget-selection handler on the body).
     */
    (function() {
        if (document._amnaCarouselArrowHandlerAttached) return;
        document._amnaCarouselArrowHandlerAttached = true;

        function handleArrowEvent(e) {
            if (!document.body.classList.contains('elementor-editor-active')) return;

            const arrowBtn = e.target.closest('.amna-carousel-prev, .amna-carousel-next');
            if (!arrowBtn) return;

            const carouselWrapper = arrowBtn.closest('.amna-advanced-carousel-wrapper');
            if (!carouselWrapper) return;

            const swiperEl = carouselWrapper.querySelector('.amna-advanced-swiper');
            if (!swiperEl || !swiperEl._amnaEditorNavigate) return;

            e.stopPropagation();
            e.preventDefault();

            if (e.type === 'mousedown' || e.type === 'pointerdown') {
                const direction = arrowBtn.classList.contains('amna-carousel-prev') ? 'prev' : 'next';
                swiperEl._amnaEditorNavigate(direction);
            }
        }

        document.addEventListener('mousedown',   handleArrowEvent, true);
        document.addEventListener('click',       handleArrowEvent, true);
        document.addEventListener('pointerdown', handleArrowEvent, true);
    })();

    /*
     * ONE-TIME document-level capture handler for carousel pagination in editor.
     * Registered once at script load — persists across ALL widget re-renders,
     * settings changes, and content edits. Intercepts CAPTURE phase.
     */
    (function() {
        if (document._amnaCarouselPaginationHandlerAttached) return;
        document._amnaCarouselPaginationHandlerAttached = true;

        function handlePaginationEvent(e) {
            if (!document.body.classList.contains('elementor-editor-active')) return;

            const bullet = e.target.closest('.amna-carousel-pagination .swiper-pagination-bullet');
            if (!bullet) return;

            const carouselWrapper = bullet.closest('.amna-advanced-carousel-wrapper');
            if (!carouselWrapper) return;

            const swiperEl = carouselWrapper.querySelector('.amna-advanced-swiper');
            if (!swiperEl || !swiperEl._amnaEditorUpdateLayout) return;

            e.stopPropagation();
            e.preventDefault();

            if (e.type === 'mousedown' || e.type === 'pointerdown') {
                const bullets = Array.from(bullet.parentElement.querySelectorAll('.swiper-pagination-bullet'));
                const index = bullets.indexOf(bullet);
                if (index !== -1) {
                    swiperEl.lastActiveIndex = index;
                    swiperEl._amnaEditorUpdateLayout();
                }
            }
        }

        document.addEventListener('mousedown',   handlePaginationEvent, true);
        document.addEventListener('click',       handlePaginationEvent, true);
        document.addEventListener('pointerdown', handlePaginationEvent, true);
    })();

    /*
    |--------------------------------------------------------------------------
    | FRONTEND
    |--------------------------------------------------------------------------
    */

    $(window).on('load', function () {

        initAmnaSwiper($(document));
        initAmnaAdvancedSwiper($(document));

    });

    /*
    |--------------------------------------------------------------------------
    | ELEMENTOR EDITOR
    |--------------------------------------------------------------------------
    */

    jQuery(window).on('elementor/frontend/init', function () {

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/amna_dynamic_post_carousel.default',
			function ($scope) {

				const swiperElement = $scope.find('.amna-core-swiper')[0];

				if (!swiperElement) {
					return;
				}

				/*
				|--------------------------------------------------------------------------
				| DESTROY OLD SWIPER
				|--------------------------------------------------------------------------
				*/

				if (swiperElement.swiper) {
					swiperElement.swiper.destroy(true, true);
				}

				/*
				|--------------------------------------------------------------------------
				| INIT SWIPER
				|--------------------------------------------------------------------------
				*/

				new Swiper(swiperElement, {

					slidesPerView:
						parseInt(swiperElement.dataset.columns) || 1,

					spaceBetween: 30,

					loop:
						swiperElement.dataset.loop === 'yes',

					speed:
						parseInt(swiperElement.dataset.speed) || 600,

					direction:
						swiperElement.dataset.direction || 'horizontal',

					autoplay:
						swiperElement.dataset.autoplay === 'yes'
							? {
								  delay:
									  parseInt(
										  swiperElement.dataset.autoplaySpeed
									  ) || 3000,
								  disableOnInteraction: false,
							  }
							: false,

					navigation: {
						nextEl: $scope.find('.swiper-button-next')[0],
						prevEl: $scope.find('.swiper-button-prev')[0],
					},

					pagination: {
						el: $scope.find('.swiper-pagination')[0],
						clickable: true,
					},

					breakpoints: {

						768: {

							slidesPerView:
								parseInt(swiperElement.dataset.columns) || 1,
						},
					},
				});
			}
		);

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/amna_advanced_dynamic_carousel.default',
			function ($scope) {
				if (elementorFrontend.isEditMode()) {
					initEditorAdvancedCarousel($scope);
					return;
				}
				const swiperElement = $scope.find('.amna-advanced-swiper')[0];
				if (swiperElement) {
					initSingleAdvancedSwiper(swiperElement, $scope);
				}
			}
		);
	});

})(jQuery);