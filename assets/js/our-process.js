(function($) {
    "use strict";

    var AeoOurProcessHandler = function($scope, $) {
        var $timeline = $scope.find('.aeo-process-timeline');
        if (!$timeline.length) return;

        var $items = $timeline.find('.aeo-process-item');
        var $track = $timeline.find('.aeo-process-track');
        var $progress = $timeline.find('.aeo-process-progress');
        var isVertical = $timeline.hasClass('aeo-layout-vertical');
        var isScroll = $timeline.hasClass('aeo-timeline-scroll');

        function updateTimeline() {
            if (!$items.length) return;

            var $firstNode = $items.first().find('.aeo-process-node-wrap');
            var $lastNode = $items.last().find('.aeo-process-node-wrap');

            if (!$firstNode.length || !$lastNode.length) return;

            // Handle line track geometry adjustments (fit track between first and last node centers)
            var timelineRect = $timeline.get(0).getBoundingClientRect();
            var firstNodeRect = $firstNode.get(0).getBoundingClientRect();
            var lastNodeRect = $lastNode.get(0).getBoundingClientRect();
            var lineThickness = parseFloat(getComputedStyle($timeline.get(0)).getPropertyValue('--line-thickness')) || 3;

            if (isVertical) {
                var firstTop = firstNodeRect.top - timelineRect.top + (firstNodeRect.height / 2);
                var lastTop = lastNodeRect.top - timelineRect.top + (lastNodeRect.height / 2);
                var trackHeight = lastTop - firstTop;
                var nodeLeft = firstNodeRect.left - timelineRect.left + (firstNodeRect.width / 2) - (lineThickness / 2);

                $track.css({
                    'top': firstTop + 'px',
                    'height': trackHeight + 'px',
                    'left': nodeLeft + 'px',
                    'transform': 'none'
                });
            } else if (isScroll) {
                // Horizontal Scroll mode geometry
                var firstLeft = firstNodeRect.left - timelineRect.left + $timeline.scrollLeft() + (firstNodeRect.width / 2);
                var lastLeft = lastNodeRect.left - timelineRect.left + $timeline.scrollLeft() + (lastNodeRect.width / 2);
                var trackWidth = lastLeft - firstLeft;
                var nodeTop = firstNodeRect.top - timelineRect.top + (firstNodeRect.height / 2) - (lineThickness / 2);

                $track.css({
                    'left': firstLeft + 'px',
                    'width': trackWidth + 'px',
                    'top': nodeTop + 'px'
                });
                
                // Save custom property for absolute scrolling
                $timeline.get(0).style.setProperty('--aj-track-width', trackWidth + 'px');
            } else {
                // Standard Horizontal grid mode geometry
                var firstLeft = firstNodeRect.left - timelineRect.left + (firstNodeRect.width / 2);
                var lastLeft = lastNodeRect.left - timelineRect.left + (lastNodeRect.width / 2);
                var trackWidth = lastLeft - firstLeft;
                var nodeTop = firstNodeRect.top - timelineRect.top + (firstNodeRect.height / 2) - (lineThickness / 2);

                $track.css({
                    'left': firstLeft + 'px',
                    'width': trackWidth + 'px',
                    'top': nodeTop + 'px'
                });
            }

            // Only update progress indicators if Scroll Progress is enabled
            if ($timeline.hasClass('aeo-scroll-progress-active')) {
                var scrollProgress = 0;
                var windowHeight = $(window).height();
                var triggerPoint = windowHeight * 0.65; // Trigger at 65% page height

                var activeIndex = -1;

                if (isScroll) {
                    // Calculate scroll progress for horizontal scroll overflow container
                    var scrollLeft = $timeline.scrollLeft();
                    var maxScroll = $timeline.get(0).scrollWidth - $timeline.outerWidth();
                    if (maxScroll > 0) {
                        scrollProgress = scrollLeft / maxScroll;
                    } else {
                        scrollProgress = 1;
                    }

                    // Determine active items by checking viewport intersection in horizontal container
                    var timelineLeft = $timeline.offset().left;
                    var timelineWidth = $timeline.outerWidth();

                    $items.each(function(index) {
                        var $itemNode = $(this).find('.aeo-process-node-wrap');
                        if ($itemNode.length) {
                            var nodeLeft = $itemNode.offset().left - timelineLeft;
                            if (nodeLeft < (timelineWidth * 0.5)) {
                                activeIndex = index;
                            }
                        }
                    });
                } else {
                    // Standard vertical or horizontal scroll behavior linked to page scroll
                    var timelineOffset = $timeline.offset().top;
                    var timelineHeight = $timeline.outerHeight();
                    var pageScroll = $(window).scrollTop() + triggerPoint;

                    if (pageScroll >= timelineOffset) {
                        var diff = pageScroll - timelineOffset;
                        scrollProgress = Math.min(1, Math.max(0, diff / timelineHeight));
                    } else {
                        scrollProgress = 0;
                    }

                    // Determine active index based on vertical/page scroll offset
                    $items.each(function(index) {
                        var $itemNode = $(this).find('.aeo-process-node-wrap');
                        if ($itemNode.length) {
                            var nodeTop = $itemNode.offset().top;
                            if ($(window).scrollTop() + triggerPoint > nodeTop) {
                                activeIndex = index;
                            }
                        }
                    });
                }

                // Apply calculated progress and active classes
                if (isVertical) {
                    $progress.css({
                        'transform': 'scaleY(' + scrollProgress + ')',
                        'width': '100%',
                        'height': '100%'
                    });
                } else {
                    $progress.css({
                        'transform': 'scaleX(' + scrollProgress + ')',
                        'width': '100%',
                        'height': '100%'
                    });
                }

                // Update active states
                $items.each(function(index) {
                    if (index <= activeIndex) {
                        $(this).addClass('is-active');
                    } else {
                        $(this).removeClass('is-active');
                    }
                });
            }
        }

        // Initialize and bind hooks
        $(window).on('scroll resize load', updateTimeline);
        if (isScroll) {
            $timeline.on('scroll', updateTimeline);
        }
        
        // Initial execution
        setTimeout(updateTimeline, 200);

        // Cleanup events on element destroy (prevent memory leaks in editor)
        $scope.on('elementor/destroy', function() {
            $(window).off('scroll resize load', updateTimeline);
        });
    };

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/aeo_our_process.default', AeoOurProcessHandler);
    });
})(jQuery);
