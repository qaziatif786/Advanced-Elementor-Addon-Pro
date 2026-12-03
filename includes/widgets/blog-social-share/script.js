(function () {
    'use strict';

    function copyTextToClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            try {
                var textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                resolve();
            } catch (err) {
                reject(err);
            }
        });
    }

    function initSocialShareWidget(root) {
        var wrapper = root.classList && root.classList.contains('aeo-social-share-wrapper')
            ? root
            : root.querySelector('.aeo-social-share-wrapper');

        if (!wrapper || wrapper.getAttribute('data-share-init') === '1') {
            return;
        }
        wrapper.setAttribute('data-share-init', '1');

        wrapper.querySelectorAll('a.aeo-social-share-btn[data-popup="yes"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                var width = 600;
                var height = 460;
                var left = Math.max(0, (window.screen.width - width) / 2);
                var top = Math.max(0, (window.screen.height - height) / 2);
                window.open(
                    link.href,
                    'aeoSocialShare',
                    'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top + ',noopener,noreferrer'
                );
            });
        });

        wrapper.querySelectorAll('button.aeo-social-platform-copy_link').forEach(function (btn) {
            var resetTimer = null;
            btn.addEventListener('click', function () {
                var url = btn.getAttribute('data-copy-url') || window.location.href;
                var copiedText = btn.getAttribute('data-copied-text') || 'Copied!';
                var originalText = btn.getAttribute('data-original-text') || 'Copy Link';
                var textEl = btn.querySelector('.aeo-social-share-text');

                copyTextToClipboard(url).then(function () {
                    btn.classList.add('is-copied');
                    if (textEl) {
                        textEl.textContent = copiedText;
                    }
                    if (resetTimer) {
                        clearTimeout(resetTimer);
                    }
                    resetTimer = setTimeout(function () {
                        btn.classList.remove('is-copied');
                        if (textEl) {
                            textEl.textContent = originalText;
                        }
                    }, 2000);
                });
            });
        });
    }

    function initAll() {
        document.querySelectorAll('.aeo-social-share-wrapper').forEach(initSocialShareWidget);
    }

    function bindElementorHook() {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction('frontend/element_ready/aeo_blog_social_share.default', function ($scope) {
                initSocialShareWidget($scope[0]);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    bindElementorHook();
    if (window.jQuery) {
        window.jQuery(window).on('elementor/frontend/init', bindElementorHook);
    }
})();
