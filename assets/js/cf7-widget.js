(function($) {
    'use strict';

    var AmnaCF7Widget = {
        init: function($scope) {
            var $container = $scope.find('.amna-cf7-container');
            if (!$container.length) return;

            var $form = $scope.find('.wpcf7-form');
            if (!$form.length) return;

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
            });

            // 2. Initialize Floating Labels
            if ($container.hasClass('amna-cf7-floating-labels')) {
                this.initFloatingLabels($form);
            }

            // 3. Initialize Input Icons
            if ($container.hasClass('amna-cf7-has-icons')) {
                this.initInputIcons($container, $form);
            }
        },

        initFloatingLabels: function($form) {
            $form.find('label').each(function() {
                var $label = $(this);
                var $input = $label.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="password"], textarea');
                
                if ($input.length) {
                    if ($label.hasClass('amna-floated-processed')) {
                        return;
                    }

                    // Extract text content of the label (excluding nested form controls and line breaks)
                    var labelText = $label.contents().filter(function() {
                        return this.nodeType === 3 && $.trim(this.nodeValue) !== '';
                    }).text().trim();

                    if (labelText) {
                        // Remove raw text nodes and <br> elements from the label
                        $label.contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $label.find('br').remove();

                        // Wrap the label text in an active floating span
                        var $floatingSpan = $('<span class="amna-cf7-floating-label-active">' + labelText + '</span>');
                        $label.prepend($floatingSpan);
                        $label.css('position', 'relative');
                        $label.addClass('amna-floated-processed');

                        // Event binding
                        $input.on('focus', function() {
                            $floatingSpan.addClass('floated');
                        }).on('blur', function() {
                            if ($input.val() === '') {
                                $floatingSpan.removeClass('floated');
                            }
                        });

                        // Set initial state
                        if ($input.val() !== '') {
                            $floatingSpan.addClass('floated');
                        }
                    }
                } else {
                    // Non-nested label handling
                    var labelFor = $label.attr('for');
                    var $targetInput = labelFor ? $form.find('#' + labelFor) : $label.next().find('input, textarea');
                    
                    if ($targetInput.length && !$label.hasClass('amna-floated-processed')) {
                        $label.addClass('amna-cf7-floating-label-active');
                        $label.parent().css('position', 'relative');
                        $label.addClass('amna-floated-processed');

                        $targetInput.on('focus', function() {
                            $label.addClass('floated');
                        }).on('blur', function() {
                            if ($targetInput.val() === '') {
                                $label.removeClass('floated');
                            }
                        });

                        if ($targetInput.val() !== '') {
                            $label.addClass('floated');
                        }
                    }
                }
            });
        },

        initInputIcons: function($container, $form) {
            var settings = $container.data('icon-settings');
            if (!settings) return;

            $form.find('.wpcf7-form-control-wrap').each(function() {
                var $wrap = $(this);
                var $input = $wrap.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], input[type="url"], input[type="date"], input[type="password"]');
                
                if ($input.length && !$wrap.hasClass('amna-icons-processed')) {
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
                        $wrap.prepend('<span class="amna-cf7-input-icon">' + iconHTML + '</span>');
                        $wrap.addClass('amna-icons-processed');
                    }
                }
            });
        }
    };

    // Document Events for Contact Form 7 Ajax Submissions
    $(document).on('wpcf7beforesubmit', '.wpcf7', function(event) {
        var $form = $(event.target);
        var $widget = $form.closest('.elementor-widget-amna_advanced_cf7');
        if (!$widget.length) return;

        var $container = $widget.find('.amna-cf7-container');
        var showSpinner = $container.data('show-spinner') === 'yes';
        var spinnerType = $container.data('spinner-type') || 'default';
        var loadingText = $container.data('loading-text') || '';
        var $submit = $form.find('.wpcf7-submit');

        if ($submit.length) {
            $submit.addClass('amna-cf7-button-loading');
            
            // Store original text
            var originalText = $submit.html();
            $submit.data('original-text', originalText);

            var spinnerHTML = '';
            if (showSpinner) {
                if (spinnerType === 'circle') {
                    spinnerHTML = '<span class="amna-cf7-spinner amna-cf7-spinner-circle"></span>';
                } else if (spinnerType === 'dots') {
                    spinnerHTML = '<span class="amna-cf7-spinner amna-cf7-spinner-dots"><span></span><span></span><span></span></span>';
                } else if (spinnerType === 'pulse') {
                    spinnerHTML = '<span class="amna-cf7-spinner amna-cf7-spinner-pulse"></span>';
                } else {
                    spinnerHTML = '<span class="amna-cf7-spinner amna-cf7-spinner-circle"></span>';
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
        var $widget = $form.closest('.elementor-widget-amna_advanced_cf7');
        if (!$widget.length) return;

        var $submit = $form.find('.wpcf7-submit');
        if ($submit.length) {
            $submit.removeClass('amna-cf7-button-loading');
            var originalText = $submit.data('original-text');
            if (originalText !== undefined) {
                $submit.html(originalText);
            }
        }
    });

    // Elementor JS Handler Hook
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/amna_advanced_cf7.default', function($scope) {
            AmnaCF7Widget.init($scope);
        });
    });

})(jQuery);
