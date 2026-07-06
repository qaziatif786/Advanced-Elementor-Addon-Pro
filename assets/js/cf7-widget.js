(function($) {
    'use strict';

    var AEOCF7Widget = {
        init: function($scope) {
            var $container = $scope.find('.aeo-cf7-container');
            if (!$container.length) return;

            var $form = $scope.find('.wpcf7-form');
            if (!$form.length) return;

            // Re-initialize Contact Form 7 on this form to bind AJAX handlers if not already done
            if (window.wpcf7 && typeof wpcf7.init === 'function' && $form[0] && !$form[0].wpcf7) {
                wpcf7.init($form[0]);
            }

            // 1. Transform input[type="submit"] to button[type="submit"] and wrap
            $form.find('.wpcf7-submit').each(function() {
                var $input = $(this);
                var $button = $input;
                
                if ($input.is('input')) {
                    $button = $('<button type="submit" class="wpcf7-submit"></button>');
                    // Copy attributes
                    $.each(this.attributes, function() {
                        if (this.name !== 'type' && this.name !== 'value') {
                            $button.attr(this.name, this.value);
                        }
                    });
                    // Copy submit button text/HTML
                    $button.html($input.val() || 'Send');
                    $input.replaceWith($button);
                }
                
                // Ensure it is wrapped for alignment control
                if (!$button.parent().hasClass('wpcf7-submit-wrapper')) {
                    $button.wrap('<div class="wpcf7-submit-wrapper"></div>');
                }

                // If image button is selected, output the image inside the button
                if ($container.hasClass('aeo-cf7-submit-image')) {
                    var imageUrl = $container.attr('data-submit-image-url');
                    if (imageUrl) {
                        $button.html('<img src="' + imageUrl + '" alt="Submit" class="aeo-cf7-submit-img-element">');
                    }
                } else {
                    // Regular button with potential icon
                    var submitIcon = $container.attr('data-submit-icon');
                    var submitIconPosition = $container.attr('data-submit-icon-position') || 'left';
                    if (submitIcon && !$button.find('.aeo-submit-icon').length) {
                        var iconClass = 'aeo-submit-icon aeo-submit-icon-' + submitIconPosition;
                        var iconHTML = '<span class="' + iconClass + '">' + submitIcon + '</span>';
                        var currentText = $button.html();
                        if (submitIconPosition === 'left') {
                            $button.html(iconHTML + currentText);
                        } else {
                            $button.html(currentText + iconHTML);
                        }
                    }
                }
            });

            // 2. Initialize Label Text Wrapping & Floating Labels
            $form.find('label').each(function() {
                var $label = $(this);
                var $input = $label.find('input, textarea, select').not('input[type="hidden"], input[type="submit"]');
                
                if ($input.length) {
                    if ($label.hasClass('aeo-label-wrapped') || $label.hasClass('aeo-floated-processed')) {
                        return;
                    }

                    var isFloatable = $input.filter('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="password"], textarea, select').length > 0;

                    var $formControl = $label.find('.wpcf7-form-control-wrap, input, select, textarea').first();
                    if ($formControl.length) {
                        var contents = $label.contents();
                        var beforeNodes = [];
                        
                        var controlDirectChild = $formControl;
                        while (controlDirectChild.parent()[0] !== $label[0] && controlDirectChild.parent().length) {
                            controlDirectChild = controlDirectChild.parent();
                        }
                        
                        var controlIndex = contents.index(controlDirectChild);
                        if (controlIndex >= 0) {
                            for (var i = 0; i < controlIndex; i++) {
                                beforeNodes.push(contents[i]);
                            }
                            
                            // Filter out line breaks
                            beforeNodes = beforeNodes.filter(function(node) {
                                return !(node.nodeName && node.nodeName.toLowerCase() === 'br');
                            });
                            
                            if (beforeNodes.length) {
                                var $span;
                                if (isFloatable && $container.hasClass('aeo-cf7-floating-labels')) {
                                    $span = $('<span class="aeo-cf7-floating-label-active"></span>');
                                } else {
                                    $span = $('<span class="aeo-cf7-label-text"></span>');
                                }
                                
                                controlDirectChild.before($span);
                                $(beforeNodes).appendTo($span);
                                
                                if (isFloatable && $container.hasClass('aeo-cf7-floating-labels')) {
                                    $label.addClass('aeo-floated-processed');
                                    $label.css('position', 'relative');
                                    
                                    var $floatInput = $input.filter('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="password"], textarea, select').first();
                                    
                                    $floatInput.on('focus', function() {
                                        $span.addClass('floated');
                                    }).on('blur', function() {
                                        if ($floatInput.val() === '') {
                                            $span.removeClass('floated');
                                        }
                                    });

                                    if ($floatInput.val() !== '') {
                                        $span.addClass('floated');
                                    }
                                } else {
                                    $label.addClass('aeo-label-wrapped');
                                }
                            }
                        }
                    }
                } else {
                    // Non-nested label handling
                    var labelFor = $label.attr('for');
                    var $targetInput = labelFor ? $form.find('#' + labelFor) : $label.next().find('input, textarea, select').not('input[type="hidden"], input[type="submit"]');
                    
                    if ($targetInput.length && !$label.hasClass('aeo-label-wrapped') && !$label.hasClass('aeo-floated-processed')) {
                        var isFloatable = $targetInput.filter('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="password"], textarea, select').length > 0;
                        
                        if (isFloatable && $container.hasClass('aeo-cf7-floating-labels')) {
                            $label.addClass('aeo-cf7-floating-label-active');
                            $label.parent().css('position', 'relative');
                            $label.addClass('aeo-floated-processed');

                            var $floatTarget = $targetInput.first();
                            $floatTarget.on('focus', function() {
                                $label.addClass('floated');
                            }).on('blur', function() {
                                if ($floatTarget.val() === '') {
                                    $label.removeClass('floated');
                                }
                            });

                            if ($floatTarget.val() !== '') {
                                $label.addClass('floated');
                            }
                        } else {
                            $label.addClass('aeo-cf7-label-text');
                            $label.addClass('aeo-label-wrapped');
                        }
                    }
                }
            });

            // 3. Initialize Input Icons
            if ($container.hasClass('aeo-cf7-has-icons')) {
                this.initInputIcons($container, $form);
            }
        },

        initInputIcons: function($container, $form) {
            var settings = $container.data('icon-settings');
            if (!settings) return;

            $form.find('.wpcf7-form-control-wrap').each(function() {
                var $wrap = $(this);
                var $input = $wrap.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="date"], input[type="password"]');
                
                if ($input.length && !$wrap.hasClass('aeo-icons-processed')) {
                    var inputType = $input.attr('type');
                    var iconHTML = '';

                    if (inputType === 'email' && settings.email_icon) {
                        iconHTML = settings.email_icon;
                    } else if (inputType === 'tel' && settings.tel_icon) {
                        iconHTML = settings.tel_icon;
                    } else if (inputType === 'password' && settings.password_icon) {
                        iconHTML = settings.password_icon;
                    } else if (inputType === 'date' && settings.date_icon) {
                        iconHTML = settings.date_icon;
                    } else if (settings.default_icon) {
                        iconHTML = settings.default_icon;
                    }

                    if (iconHTML) {
                        $wrap.prepend('<span class="aeo-cf7-input-icon">' + iconHTML + '</span>');
                        $wrap.addClass('aeo-icons-processed');
                    }
                }
            });
        }
    };

    // Document Events for Contact Form 7 Ajax Submissions
    $(document).on('wpcf7beforesubmit', '.wpcf7', function(event) {
        var $form = $(event.target);
        var $widget = $form.closest('.elementor-widget-aeo_advanced_cf7');
        if (!$widget.length) return;

        var $container = $widget.find('.aeo-cf7-container');
        var showSpinner = $container.data('show-spinner') === 'yes';
        var spinnerType = $container.data('spinner-type') || 'default';
        var loadingText = $container.data('loading-text') || '';
        var $submit = $form.find('.wpcf7-submit');

        if ($submit.length) {
            $submit.addClass('aeo-cf7-button-loading');
            
            // Store original text
            var originalText = $submit.html();
            $submit.data('original-text', originalText);

            var spinnerHTML = '';
            if (showSpinner) {
                if (spinnerType === 'circle') {
                    spinnerHTML = '<span class="aeo-cf7-spinner aeo-cf7-spinner-circle"></span>';
                } else if (spinnerType === 'dots') {
                    spinnerHTML = '<span class="aeo-cf7-spinner aeo-cf7-spinner-dots"><span></span><span></span><span></span></span>';
                } else if (spinnerType === 'pulse') {
                    spinnerHTML = '<span class="aeo-cf7-spinner aeo-cf7-spinner-pulse"></span>';
                } else {
                    spinnerHTML = '<span class="aeo-cf7-spinner aeo-cf7-spinner-circle"></span>';
                }
            }

            if (loadingText) {
                $submit.html(spinnerHTML + ' ' + loadingText);
            } else {
                $submit.prepend(spinnerHTML);
            }
        }
    });

    $(document).on('wpcf7submit wpcf7mailsent wpcf7mailfailed', '.wpcf7', function(event) {
        var $form = $(event.target);
        var $widget = $form.closest('.elementor-widget-aeo_advanced_cf7');
        if (!$widget.length) return;

        var $submit = $form.find('.wpcf7-submit');
        if ($submit.length) {
            $submit.removeClass('aeo-cf7-button-loading');
            var originalText = $submit.data('original-text');
            if (originalText !== undefined) {
                $submit.html(originalText);
            }
        }
    });

    // Elementor JS Handler Hook
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/aeo_advanced_cf7.default', function($scope) {
            AEOCF7Widget.init($scope);
        });
    });

})(jQuery);
