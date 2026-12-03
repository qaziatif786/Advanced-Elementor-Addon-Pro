(function () {
    'use strict';

    function slugify(text) {
        return String(text)
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function findScopeContainer(wrapper, selector) {
        if (selector) {
            var custom = document.querySelector(selector);
            if (custom) {
                return custom;
            }
        }

        var fallbacks = [
            '.aeo-bpc-content',
            '.elementor-widget-aeo_blog_post_content',
            '.elementor-widget-theme-post-content',
            '.entry-content',
            'article',
            'main'
        ];

        for (var i = 0; i < fallbacks.length; i++) {
            var el = document.querySelector(fallbacks[i]);
            if (el && !el.isSameNode(wrapper) && !wrapper.contains(el)) {
                return el;
            }
        }

        return document.body;
    }

    function collectHeadings(wrapper, config) {
        var levels = Array.isArray(config.levels) && config.levels.length ? config.levels : ['h2', 'h3', 'h4'];
        var scope = findScopeContainer(wrapper, config.container);
        if (!scope) {
            return [];
        }

        var nodes = scope.querySelectorAll(levels.join(','));
        var usedIds = {};
        document.querySelectorAll('[id]').forEach(function (el) {
            usedIds[el.id] = true;
        });

        var items = [];
        nodes.forEach(function (node) {
            if (wrapper.contains(node) || node.closest('.aeo-toc-wrapper')) {
                return;
            }
            if (config.exclude && node.matches(config.exclude)) {
                return;
            }
            var text = (node.textContent || '').trim();
            if (!text) {
                return;
            }

            if (!node.id) {
                var base = slugify(text) || 'heading';
                var candidate = base;
                var counter = 2;
                while (usedIds[candidate]) {
                    candidate = base + '-' + counter++;
                }
                node.id = candidate;
                usedIds[candidate] = true;
            }

            items.push({
                id: node.id,
                text: text,
                level: parseInt(node.tagName.substring(1), 10) || 2,
                node: node
            });
        });

        return items;
    }

    function buildList(items, listStyle, hierarchical) {
        var listTag = listStyle === 'numbers' ? 'ol' : 'ul';
        var rootList = document.createElement(listTag);
        rootList.className = 'aeo-toc-list';

        if (!hierarchical) {
            items.forEach(function (item) {
                var li = document.createElement('li');
                li.className = 'aeo-toc-item aeo-toc-level-' + item.level;
                var a = document.createElement('a');
                a.className = 'aeo-toc-link';
                a.href = 'javascript:void(0);';
                a.textContent = item.text;
                a.setAttribute('role', 'button');
                a.setAttribute('data-toc-target', item.id);
                a.setAttribute('data-target-id', item.id);
                li.appendChild(a);
                rootList.appendChild(li);
            });
            return rootList;
        }

        var minLevel = items.reduce(function (min, item) {
            return Math.min(min, item.level);
        }, 6);

        var stack = [{ level: minLevel - 1, list: rootList }];

        items.forEach(function (item) {
            while (stack.length > 1 && item.level <= stack[stack.length - 1].level) {
                stack.pop();
            }

            var current = stack[stack.length - 1];
            if (item.level > current.level + 1 && current.list.lastElementChild) {
                var nested = document.createElement(listTag);
                nested.className = 'aeo-toc-list';
                current.list.lastElementChild.appendChild(nested);
                stack.push({ level: item.level - 1, list: nested });
                current = stack[stack.length - 1];
            }

            var li = document.createElement('li');
            li.className = 'aeo-toc-item aeo-toc-level-' + item.level;
            var a = document.createElement('a');
            a.className = 'aeo-toc-link';
            a.href = 'javascript:void(0);';
            a.textContent = item.text;
            a.setAttribute('role', 'button');
            a.setAttribute('data-toc-target', item.id);
            a.setAttribute('data-target-id', item.id);
            li.appendChild(a);
            current.list.appendChild(li);

            stack[stack.length - 1].lastLi = li;
        });

        return rootList;
    }

    function renderTocBody(wrapper, body, config) {
        var headings = collectHeadings(wrapper, config);
        var minHeadings = parseInt(config.minHeadings, 10) || 1;
        var usingMock = false;

        if (headings.length < minHeadings) {
            if (config.isEditMode && Array.isArray(config.mockHeadings) && config.mockHeadings.length > 0) {
                headings = config.mockHeadings;
                usingMock = true;
            } else if (config.isEditMode) {
                body.innerHTML = '';
                var msg = document.createElement('p');
                msg.className = 'aeo-toc-empty';
                msg.textContent = config.emptyMessage || 'No headings found in this post.';
                body.appendChild(msg);
                return false;
            } else {
                wrapper.classList.add('is-hidden-empty');
                return false;
            }
        }

        wrapper.classList.remove('is-hidden-empty');
        body.innerHTML = '';
        body.appendChild(buildList(headings, config.listStyle, !!config.hierarchical));

        var links = wrapper.querySelectorAll('.aeo-toc-link');
        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (usingMock) {
                    return;
                }
                var targetId = link.getAttribute('data-toc-target') || link.getAttribute('data-target-id');
                var target = targetId ? document.getElementById(targetId) : null;
                if (!target) {
                    return;
                }
                var offset = parseInt(config.scrollOffset, 10) || 0;
                var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({
                    top: Math.max(0, top),
                    behavior: config.smoothScroll ? 'smooth' : 'auto'
                });
            });
        });

        if (config.activeHighlight && !usingMock && headings.length > 0) {
            var offset = (parseInt(config.scrollOffset, 10) || 80) + 20;
            var updateActive = function () {
                var activeId = headings[0].id;
                for (var i = 0; i < headings.length; i++) {
                    var node = headings[i].node;
                    if (node && node.getBoundingClientRect().top <= offset) {
                        activeId = headings[i].id;
                    }
                }
                links.forEach(function (link) {
                    if (link.getAttribute('data-target-id') === activeId) {
                        link.classList.add('is-active');
                    } else {
                        link.classList.remove('is-active');
                    }
                });
            };

            window.addEventListener('scroll', updateActive, { passive: true });
            updateActive();
        }

        return !usingMock;
    }

    function initTocWidget(root) {
        if (!root) {
            return;
        }
        var wrapper = root.classList && root.classList.contains('aeo-toc-wrapper')
            ? root
            : root.querySelector('.aeo-toc-wrapper');

        if (!wrapper || wrapper.getAttribute('data-toc-init') === '1') {
            return;
        }
        wrapper.setAttribute('data-toc-init', '1');

        var rawConfig = wrapper.getAttribute('data-toc-config');
        if (!rawConfig) {
            return;
        }

        var config;
        try {
            config = JSON.parse(rawConfig);
        } catch (e) {
            return;
        }

        var body = wrapper.querySelector('.aeo-toc-body');
        if (!body) {
            return;
        }

        var header = wrapper.querySelector('.aeo-toc-header.is-collapsible');
        var toggleBtn = wrapper.querySelector('.aeo-toc-close-btn, .aeo-toc-toggle');
        var toggleCollapse = function () {
            var collapsed = wrapper.classList.toggle('is-collapsed');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            }
            if (collapsed) {
                body.setAttribute('hidden', '');
            } else {
                body.removeAttribute('hidden');
            }
        };

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (config.closeAction === 'dismiss' && !config.isEditMode) {
                    wrapper.style.display = 'none';
                    return;
                }
                toggleCollapse();
            });
        }

        if (header) {
            header.addEventListener('click', function (e) {
                if (e.target.closest('a') || e.target.closest('.aeo-toc-close-btn, .aeo-toc-toggle')) {
                    return;
                }
                toggleCollapse();
            });
        }

        var foundReal = renderTocBody(wrapper, body, config);
        if (!foundReal) {
            // Retry briefly in case sibling content widgets render after TOC in Elementor editor.
            setTimeout(function () {
                renderTocBody(wrapper, body, config);
            }, 250);
        }
    }

    function initAll() {
        document.querySelectorAll('.aeo-toc-wrapper').forEach(initTocWidget);
    }

    function bindElementorHook() {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction('frontend/element_ready/aeo_blog_table_of_contents.default', function ($scope) {
                initTocWidget($scope[0]);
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
