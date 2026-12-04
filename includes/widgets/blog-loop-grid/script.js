(function () {
    'use strict';

    function initLoopGrid(root) {
        if (!root) {
            return;
        }
        var wrapper = root.classList && root.classList.contains('aeo-lg-wrapper')
            ? root
            : root.querySelector('.aeo-lg-wrapper');

        if (!wrapper || wrapper.getAttribute('data-lg-init') === '1') {
            return;
        }
        wrapper.setAttribute('data-lg-init', '1');

        var rawConfig = wrapper.getAttribute('data-lg-config');
        if (!rawConfig) {
            return;
        }

        var config;
        try {
            config = JSON.parse(rawConfig);
        } catch (e) {
            return;
        }

        if (config.paginationType !== 'load_more' && config.paginationType !== 'infinite_scroll') {
            return;
        }

        var grid = wrapper.querySelector('.aeo-lg-grid');
        var btn = wrapper.querySelector('.aeo-lg-load-more-btn');
        var label = wrapper.querySelector('.aeo-lg-load-more-label');
        if (!grid || !btn) {
            return;
        }

        var documentId = wrapper.getAttribute('data-post-id') || '';
        var elementId = wrapper.getAttribute('data-element-id') || '';
        var currentPage = parseInt(config.currentPage, 10) || 1;
        var maxPages = parseInt(config.maxPages, 10) || 1;
        var isLoading = false;
        var originalText = label ? label.textContent : btn.textContent;

        function loadNextPage() {
            if (isLoading || currentPage >= maxPages || !window.aeoCoreLoopGrid) {
                return;
            }
            isLoading = true;
            btn.classList.add('is-loading');
            if (label && config.loadingText) {
                label.textContent = config.loadingText;
            }

            var nextPage = currentPage + 1;
            var body = new URLSearchParams();
            body.append('action', 'aeo_core_load_more');
            body.append('nonce', window.aeoCoreLoopGrid.nonce);
            body.append('widget_type', 'aeo_blog_loop_grid');
            body.append('document_id', documentId);
            body.append('element_id', elementId);
            body.append('page', String(nextPage));
            body.append('settings', JSON.stringify(config.settings || {}));

            fetch(window.aeoCoreLoopGrid.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: body.toString()
            })
                .then(function (res) {
                    return res.json();
                })
                .then(function (json) {
                    if (json && json.success && json.data && json.data.html) {
                        grid.insertAdjacentHTML('beforeend', json.data.html);
                        currentPage = nextPage;
                        if (currentPage >= maxPages) {
                            if (label && config.noMoreText) {
                                label.textContent = config.noMoreText;
                            }
                            btn.disabled = true;
                        } else if (label) {
                            label.textContent = originalText;
                        }
                    } else {
                        btn.disabled = true;
                    }
                })
                .catch(function () {
                    if (label) {
                        label.textContent = originalText;
                    }
                })
                .finally(function () {
                    isLoading = false;
                    btn.classList.remove('is-loading');
                });
        }

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            loadNextPage();
        });

        if (config.paginationType === 'infinite_scroll' && 'IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        loadNextPage();
                    }
                });
            }, { rootMargin: '150px 0px' });
            observer.observe(btn);
        }
    }

    function initAll() {
        document.querySelectorAll('.aeo-lg-wrapper').forEach(initLoopGrid);
    }

    function bindElementorHook() {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction('frontend/element_ready/aeo_blog_loop_grid.default', function ($scope) {
                initLoopGrid($scope[0]);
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
