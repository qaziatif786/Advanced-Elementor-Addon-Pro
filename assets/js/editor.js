(function () {
    const init = function () {
        const types = window.elementor && elementor.modules && elementor.modules.elements && elementor.modules.elements.types;
        if (!window.elementor || !window.elementorCommon || !window.$e || !elementor.elementsManager || !types || !types.NestedElementBase || typeof types.NestedElementBase !== 'function') {
            // Not ready yet, retry in 50ms
            setTimeout(init, 50);
            return;
        }

        // Now we are ready! Let's patch elementsManager
        patchElementsManager(elementor.elementsManager);

        // Patch getContainer to prevent infinite recursion crashes (e.g. from duplicate element IDs in DB)
        patchGetContainer();

        // Patch delete command to prevent deselectRecursive crashes during element deletion
        patchDeleteCommand();

        // Patch atomic duplicate hooks to prevent crashes from null results when duplicating slides
        patchAtomicDuplicateHooks();

        // Patch nested repeater duplicate hook to fix visual container duplication rendering with promises
        patchNestedRepeaterDuplicateHook();

        // Register the Nested Element
        registerNestedCarousel();

        // ---------------------------------------------------------------
        // AMNA HOVER BIND — Editor JS
        // ---------------------------------------------------------------

        /**
         * Collect all containers that have aeo_hover_bind_enabled = 'yes'
         * Returns array of { id, label }
         */
        var getEnabledHoverContainers = function() {
            var results = [];
            var added   = new Set();

            if (!window.elementor || !elementor.elements || !elementor.elements.models) {
                return results;
            }

            var traverse = function(models) {
                models.forEach(function(el) {
                    if (!el) return;
                    var elType   = typeof el.get === 'function' ? el.get('elType') : el.elType;
                    var elId     = typeof el.get === 'function' ? el.get('id')     : el.id;
                    var settings = typeof el.get === 'function' ? el.get('settings') : el.settings;

                    if (elType === 'container' && settings) {
                        var enabled = typeof settings.get === 'function'
                            ? settings.get('aeo_hover_bind_enabled')
                            : settings.aeo_hover_bind_enabled;

                        if (enabled === 'yes' && elId && !added.has(elId)) {
                            added.add(elId);
                            results.push({ id: elId, label: elId });
                        }
                    }

                    var children = typeof el.get === 'function' ? el.get('elements') : el.elements;
                    if (children) {
                        if (children.models)         traverse(children.models);
                        else if (Array.isArray(children)) traverse(children);
                    }
                });
            };

            traverse(elementor.elements.models);
            return results;
        };

        /**
        /**
         * Rebuild options of the hover-bind dropdown for widgets (only show parent containers)
         */
        jQuery(document).on('focus mousedown', 'select[data-setting="aeo_element_hover_bind_to"]', function() {
            var $select      = jQuery(this);
            var currentValue = $select.val();

            // Find currently edited element view
            var editedElement = elementor.getPanelView &&
                                elementor.getPanelView().getCurrentPageView &&
                                elementor.getPanelView().getCurrentPageView().getOption &&
                                elementor.getPanelView().getCurrentPageView().getOption('editedElementView');

            var container = editedElement && editedElement.getContainer && editedElement.getContainer();
            if (!container && elementor.getPanelView && elementor.getPanelView().getCurrentPageView) {
                var currentPageView = elementor.getPanelView().getCurrentPageView();
                container = currentPageView.getContainer && currentPageView.getContainer();
            }

            var parentContainers = [];
            if (container) {
                var currentContainer = container.parent;
                var visited = new Set();
                while (currentContainer) {
                    var elId = currentContainer.id;
                    var elType = currentContainer.model ? currentContainer.model.get('elType') : '';
                    if (!elType && currentContainer.get) elType = currentContainer.get('elType');
                    
                    if (elId && !visited.has(elId)) {
                        visited.add(elId);
                        
                        var settings = currentContainer.model ? currentContainer.model.get('settings') : null;
                        var enabled = "no";
                        if (settings) {
                            enabled = typeof settings.get === 'function'
                                ? settings.get('aeo_hover_bind_enabled')
                                : settings.aeo_hover_bind_enabled;
                        }
                        
                        if (elType === 'container' && settings) {
                            if (enabled === 'yes' && elId) {
                                parentContainers.push({ id: elId, label: elId });
                            }
                        }
                        currentContainer = currentContainer.parent;
                    } else {
                        break;
                    }
                }
            }

            $select.empty();
            $select.append(jQuery('<option>').val('').text('Select Container...'));

            // Always allow retaining the current value if set
            if (currentValue && !parentContainers.find(function(c){ return c.id === currentValue; })) {
                parentContainers.push({ id: currentValue, label: currentValue });
            }

            parentContainers.forEach(function(c) {
                var $opt = jQuery('<option>').val(c.id).text(c.label);
                if (c.id === currentValue) $opt.prop('selected', true);
                $select.append($opt);
            });
        });

        // Toggle .aeo-hovered class on hover inside the Elementor editor preview iframe
        if (window.elementor) {
            elementor.on('preview:loaded', function() {
                if (!elementor.$previewContents) return;

                elementor.$previewContents.off('mouseenter mouseleave', '.elementor-element');
                elementor.$previewContents.on('mouseenter', '.elementor-element', function(e) {
                    jQuery(this).addClass('aeo-hovered');
                }).on('mouseleave', '.elementor-element', function(e) {
                    jQuery(this).removeClass('aeo-hovered');
                });
            });
        }

        /**
         * Show the container's element ID inside the "Hover Bind" info box
         * whenever the panel is re-rendered for a container element.
         */
        var updateContainerIdDisplay = function() {
            var $infoBox = jQuery('.aeo-container-element-id');
            if (!$infoBox.length) return;

            // Get the currently edited model from the Elementor panel
            var editedElement = elementor.getPanelView &&
                                elementor.getPanelView().getCurrentPageView &&
                                elementor.getPanelView().getCurrentPageView().getOption &&
                                elementor.getPanelView().getCurrentPageView().getOption('editedElementView');

            if (!editedElement || !editedElement.model) return;

            var elId = editedElement.model.get('id');
            if (elId) {
                $infoBox.text(elId);
            }
        };

        // Re-run when panel content changes (tab switch, section open, etc.)
        jQuery(document).on('mouseenter', '.aeo-hover-bind-info', function() {
            updateContainerIdDisplay();
        });

        /**
         * Rebuild and inject CSS rules for hover-bound elements inside the editor iframe.
         */
        var updateEditorHoverBindStyles = function() {
            if (!window.elementor || !elementor.$preview || !elementor.$preview[0]) {
                return;
            }
            
            var iframe = elementor.$preview[0].contentWindow;
            if (!iframe) {
                return;
            }
            
            var doc = iframe.document;
            if (!doc || !doc.head) {
                return;
            }
            
            var containers = getEnabledHoverContainers();
            var enabledIds = containers.map(function(c) { return c.id; });
            var mappings = [];
            
            var traverse = function(models) {
                models.forEach(function(el) {
                    if (!el) return;
                    var settings = typeof el.get === 'function' ? el.get('settings') : el.settings;
                    var elId = typeof el.get === 'function' ? el.get('id') : el.id;
                    
                    if (settings) {
                        var bindTo = typeof settings.get === 'function' ? settings.get('aeo_element_hover_bind_to') : settings.aeo_element_hover_bind_to;
                        if (bindTo && enabledIds.indexOf(bindTo) !== -1) {
                            mappings.push({ childId: elId, parentId: bindTo });
                        }
                    }
                    
                    var children = typeof el.get === 'function' ? el.get('elements') : el.elements;
                    if (children) {
                        if (children.models) traverse(children.models);
                        else if (Array.isArray(children)) traverse(children);
                    }
                });
            };
            
            if (window.elementor && elementor.elements && elementor.elements.models) {
                traverse(elementor.elements.models);
            } else {
                return;
            }
            
            if (mappings.length === 0) {
                var $style = jQuery(doc).find('#aeo-hover-bind-editor-styles');
                if ($style.length) $style.remove();
                return;
            }
            
            var customCss = '';
            var sheets = doc.styleSheets;
            
            for (var i = 0; i < sheets.length; i++) {
                var sheet = sheets[i];
                try {
                    var rules = sheet.cssRules || sheet.rules;
                    if (!rules) continue;
                    
                    for (var j = 0; j < rules.length; j++) {
                        var rule = rules[j];
                        if (rule.type === 1) { // CSSStyleRule
                            var selector = rule.selectorText;
                            if (!selector) continue;
                            
                            mappings.forEach(function(m) {
                                var childSel = '.elementor-element-' + m.childId;
                                var parentSel = '.elementor-element-' + m.parentId;
                                
                                var parts = selector.split(',');
                                var newParts = [];
                                var matched = false;
                                
                                parts.forEach(function(part) {
                                    part = part.trim();
                                    if (part.indexOf(childSel) !== -1 && part.indexOf(':hover') !== -1) {
                                        var escapedChild = childSel.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
                                        var regex = new RegExp(escapedChild + '(.*?):hover(.*)', 'i');
                                        var newPart = part.replace(regex, parentSel + ':hover ' + childSel + '$1$2, ' + parentSel + '.aeo-hovered ' + childSel + '$1$2');
                                        newParts.push(newPart);
                                        matched = true;
                                    } else {
                                        newParts.push(part);
                                    }
                                });
                                
                                if (matched) {
                                    var newSelector = newParts.join(', ');
                                    customCss += newSelector + ' { ' + rule.style.cssText + ' }\n';
                                }
                            });
                        }
                    }
                } catch (e) {
                    // Cross-origin warning, ignore
                }
            }
            
            // Inject or update style tag in iframe
            var $style = jQuery(doc).find('#aeo-hover-bind-editor-styles');
            if (!$style.length) {
                $style = jQuery('<style id="aeo-hover-bind-editor-styles">').appendTo(doc.head);
            }
            $style.text(customCss);
        };

        // Run whenever Elementor opens/changes the panel
        if (window.elementor && elementor.channels && elementor.channels.editor) {
            elementor.channels.editor.on('change', function(controlView) {
                if (!controlView || !controlView.model) return;
 
                var controlName = controlView.model.get('name');
 
                // When hover bind toggle is changed, refresh the info box
                if (controlName === 'aeo_hover_bind_enabled') {
                    setTimeout(updateContainerIdDisplay, 100);
                }
                
                // Update CSS rules in the editor preview frame
                if (controlName === 'aeo_hover_bind_enabled' || controlName === 'aeo_element_hover_bind_to') {
                    setTimeout(updateEditorHoverBindStyles, 300);
                }
            });
        }
 
        // Hook into panel render and preview events
        if (window.elementor) {
            elementor.on('panel:open', function() {
                setTimeout(updateContainerIdDisplay, 200);
                setTimeout(updateEditorHoverBindStyles, 500);
            });
            
            elementor.on('preview:loaded', function() {
                setTimeout(updateEditorHoverBindStyles, 1000);
            });

            // Bind to element models collection changes to ensure styles are updated instantly on load/edit
            if (elementor.elements) {
                elementor.elements.on('change add remove reset', function() {
                    setTimeout(updateEditorHoverBindStyles, 200);
                });
            }

            jQuery(document).on('click', '.elementor-panel-navigation-tab', function() {
                setTimeout(updateContainerIdDisplay, 200);
                setTimeout(updateEditorHoverBindStyles, 300);
            });

            jQuery(document).on('click', '.elementor-control-section__toggle', function() {
                setTimeout(updateContainerIdDisplay, 150);
                setTimeout(updateEditorHoverBindStyles, 350);
            });
        }
 
        // Startup runner: wait until Elementor is fully loaded and elements are available, then run once
        var startupTries = 0;
        var runStartupHoverBind = function() {
            startupTries++;
            if (window.elementor && elementor.elements && elementor.elements.models && elementor.$preview && elementor.$preview[0]) {
                var iframe = elementor.$preview[0].contentWindow;
                if (iframe && iframe.document && (iframe.document.readyState === 'complete' || iframe.document.readyState === 'interactive')) {
                    updateEditorHoverBindStyles();
                    return;
                }
            }
            if (startupTries < 150) { // Try for up to 7.5 seconds
                setTimeout(runStartupHoverBind, 50);
            }
        };
        runStartupHoverBind();
    };

    // Helper to patch elementsManager
    const patchElementsManager = function(manager) {
        if (manager && manager.registerElementType && !manager.registerElementType.isPatched) {
            const originalRegister = manager.registerElementType;
            manager.registerElementType = function (element) {
                try {
                    const type = element.getType ? element.getType() : null;
                    if (type && this.elements && this.elements.hasOwnProperty(type)) {
                        return this;
                    }
                } catch (e) {
                    console.error('Error during duplicate registerElementType check:', e);
                }

                try {
                    return originalRegister.apply(this, arguments);
                } catch (err) {
                    const errMsg = err && err.message ? err.message : (err ? err.toString() : '');
                    if (errMsg.indexOf('already registered') !== -1) {
                        return this;
                    }
                    throw err;
                }
            };
            manager.registerElementType.isPatched = true;
        }
    };

    // Helper to patch getContainer to prevent recursion crashes
    const patchGetContainer = function() {
        if (window.elementor && elementor.getContainer && !elementor.getContainer.isPatched) {
            const originalGetContainer = elementor.getContainer;
            let depth = 0;
            let activeLookups = new Set();
            elementor.getContainer = function (id) {
                if (depth > 100 || (id && activeLookups.has(id))) {
                    return null;
                }
                depth++;
                if (id) activeLookups.add(id);
                try {
                    return originalGetContainer.apply(this, arguments);
                } finally {
                    depth--;
                    if (id) activeLookups.delete(id);
                }
            };
            elementor.getContainer.isPatched = true;
        }
    };

    // Helper to patch delete command to prevent deselectRecursive crashes during element deletion
    const patchDeleteCommand = function () {
        try {
            const docElementsComponent = window.$e && $e.components && typeof $e.components.get === 'function' ? $e.components.get('document/elements') : null;
            let patchedTarget = false;

            if (docElementsComponent && docElementsComponent.commands) {
                const cmdClass = docElementsComponent.commands['delete'];
                if (cmdClass && cmdClass.prototype && typeof cmdClass.prototype.deselectRecursive === 'function') {
                    if (!cmdClass.prototype.deselectRecursive.isPatched) {
                        cmdClass.prototype.deselectRecursive = function (id) {
                            try {
                                const container = window.elementor && elementor.getContainer && elementor.getContainer(id);
                                if (!container) return;

                                if (elementor.selection && typeof elementor.selection.has === 'function' && elementor.selection.has(container)) {
                                    $e.run('document/elements/deselect', {
                                        container: container
                                    });
                                }

                                if (container.model) {
                                    const elements = container.model.get('elements');
                                    if (elements && typeof elements.forEach === 'function') {
                                        elements.forEach((childModel) => {
                                            if (childModel && typeof childModel.get === 'function') {
                                                this.deselectRecursive(childModel.get('id'));
                                            }
                                        });
                                    }
                                }
                            } catch (e) {
                                console.error('Error in patched deselectRecursive:', e);
                            }
                        };
                        cmdClass.prototype.deselectRecursive.isPatched = true;
                    }
                    patchedTarget = true;
                }
            }

            // Fallback loop to patch all components/commands that have deselectRecursive
            if (window.$e && $e.components) {
                const components = typeof $e.components.getAll === 'function' ? $e.components.getAll() : {};
                for (const compKey in components) {
                    if (components.hasOwnProperty(compKey) && components[compKey]) {
                        const component = components[compKey];
                        if (component && component.commands) {
                            const commands = component.commands;
                            for (const cmdKey in commands) {
                                if (commands.hasOwnProperty(cmdKey) && commands[cmdKey]) {
                                    const cmdClass = commands[cmdKey];
                                    if (cmdClass && cmdClass.prototype && typeof cmdClass.prototype.deselectRecursive === 'function' && !cmdClass.prototype.deselectRecursive.isPatched) {
                                        cmdClass.prototype.deselectRecursive = function (id) {
                                            try {
                                                const container = window.elementor && elementor.getContainer && elementor.getContainer(id);
                                                if (!container) return;

                                                if (elementor.selection && typeof elementor.selection.has === 'function' && elementor.selection.has(container)) {
                                                    $e.run('document/elements/deselect', {
                                                        container: container
                                                    });
                                                }

                                                if (container.model) {
                                                    const elements = container.model.get('elements');
                                                    if (elements && typeof elements.forEach === 'function') {
                                                        elements.forEach((childModel) => {
                                                            if (childModel && typeof childModel.get === 'function') {
                                                                this.deselectRecursive(childModel.get('id'));
                                                            }
                                                        });
                                                    }
                                                }
                                            } catch (e) {
                                                console.error('Error in patched deselectRecursive:', e);
                                            }
                                        };
                                        cmdClass.prototype.deselectRecursive.isPatched = true;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Keep track of retries to prevent infinite loops
            window.AEOPatchRetries = window.AEOPatchRetries || 0;
            if (!patchedTarget && window.AEOPatchRetries < 200) {
                window.AEOPatchRetries++;
                // If elements/delete is not ready/registered yet, retry in 50ms
                setTimeout(patchDeleteCommand, 50);
            }
        } catch (e) {
            console.error('Error patching Elementor delete command:', e);
        }
    };

    // Helper to patch atomic-widgets duplication hooks to prevent null model crashes
    const patchAtomicDuplicateHooks = function () {
        try {
            const hookIds = [
                'regenerate-local-style-ids--document/elements/duplicate',
                'regenerate-local-style-ids--document/elements/paste',
                'regenerate-local-style-ids--document/elements/import'
            ];

            let allPatched = true;
            if (window.$e && $e.hooks && $e.hooks.ui) {
                hookIds.forEach(id => {
                    const callbackObj = typeof $e.hooks.ui.get === 'function' ? $e.hooks.ui.get(id) : null;
                    if (callbackObj) {
                        if (callbackObj.callback && !callbackObj.callback.isPatched) {
                            const originalCallback = callbackObj.callback;
                            callbackObj.callback = function (args, result) {
                                try {
                                    if (result === null || result === undefined) {
                                        return;
                                    }
                                    if (Array.isArray(result)) {
                                        const filtered = result.filter(Boolean);
                                        if (filtered.length === 0) {
                                            return;
                                        }
                                        arguments[1] = filtered;
                                    }
                                } catch (err) {
                                    console.error(`Error in AEO hook wrapper for ${id}:`, err);
                                }
                                return originalCallback.apply(this, arguments);
                            };
                            callbackObj.callback.isPatched = true;
                        }
                    } else {
                        allPatched = false;
                    }
                });
            } else {
                allPatched = false;
            }

            window.AEODupPatchRetries = window.AEODupPatchRetries || 0;
            if (!allPatched && window.AEODupPatchRetries < 300) {
                window.AEODupPatchRetries++;
                setTimeout(patchAtomicDuplicateHooks, 50);
            }
        } catch (e) {
            console.error('Error patching Atomic duplicate hooks:', e);
        }
    };

    // Helper to patch nested repeater duplicate hook to support asynchronous/Promise duplicate command execution
    const patchNestedRepeaterDuplicateHook = function () {
        try {
            if (window.$e && $e.hooks && $e.hooks.data) {
                const hookId = 'document/repeater/duplicate--nested-repeater-duplicate-container';
                const callbackObj = typeof $e.hooks.data.get === 'function' ? $e.hooks.data.get(hookId) : null;
                if (callbackObj) {
                    if (callbackObj.callback && !callbackObj.callback.isPatched) {
                        const originalCallback = callbackObj.callback;
                        callbackObj.callback = function (args) {
                            const container = args.container;
                            const index = args.index;
                            
                            // Find child container
                            let childContainer = null;
                            try {
                                const settings = container.model.get('settings');
                                const slides = typeof settings.get === 'function' ? settings.get('slides') : settings.slides;
                                if (slides) {
                                    const repeaterItem = typeof slides.at === 'function' ? slides.at(index) : (Array.isArray(slides) ? slides[index] : null);
                                    if (repeaterItem) {
                                        const repeaterId = typeof repeaterItem.get === 'function' ? repeaterItem.get('_id') : (repeaterItem._id || repeaterItem.id);
                                        if (repeaterId) {
                                            // Find in children
                                            let childrenList = [];
                                            if (container.children) {
                                                if (Array.isArray(container.children)) {
                                                    childrenList = container.children;
                                                } else if (container.children.models) {
                                                    childrenList = container.children.models;
                                                } else if (typeof container.children.toJSON === 'function') {
                                                    childrenList = container.children.models || [];
                                                }
                                            }
                                            for (let child of childrenList) {
                                                if (child && child.model) {
                                                    const childSettings = child.model.get('settings');
                                                    const slideId = childSettings ? (typeof childSettings.get === 'function' ? childSettings.get('_slide_id') : childSettings._slide_id) : null;
                                                    if (slideId === repeaterId) {
                                                        childContainer = child;
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            } catch (err) {
                                console.error('AEO Core: failed to find child container by ID in duplicate hook:', err);
                            }
                            
                            // Fallback to index-based view search if ID lookup failed
                            if (!childContainer) {
                                try {
                                    const childView = container.view.children.findByIndex(index);
                                    if (childView) {
                                        childContainer = childView.getContainer();
                                    }
                                } catch (err) {
                                    // console.error('AEO Core: failed to find child container by index in duplicate hook:', err);
                                }
                            }
                            
                            if (!childContainer) {
                                return originalCallback.apply(this, arguments);
                            }
                            
                            // Run duplicate command
                            const result = $e.run('document/elements/duplicate', {
                                container: childContainer,
                                options: {
                                    edit: false
                                }
                            });
                            
                            const widgetType = container.settings.get('widgetType');
                            const isAtomic = widgetType === 'aeo_advanced_dynamic_carousel' || 
                                             widgetType === 'aeo_slider_builder' || 
                                             (elementor.widgetsCache && elementor.widgetsCache[widgetType] && 
                                              elementor.widgetsCache[widgetType].support_nesting && 
                                              elementor.widgetsCache[widgetType].support_atomic_repeaters);
                                              
                            if (isAtomic) {

                                
                                const dispatchEvent = (resolvedContainer) => {
                                    if (!elementor.$preview || !elementor.$preview[0] || !elementor.$preview[0].contentWindow) {
                                        return;
                                    }
                                    elementor.$preview[0].contentWindow.dispatchEvent(new CustomEvent('elementor/nested-container/atomic-repeater', {
                                        detail: {
                                            container: container,
                                            targetContainer: resolvedContainer,
                                            index: index,
                                            action: {
                                                type: 'duplicate'
                                            }
                                        }
                                    }));
                                };
                                
                                if (result && typeof result.then === 'function') {
                                    result.then((resolvedResult) => {
                                        let resolvedContainer = resolvedResult;
                                        if (Array.isArray(resolvedResult)) {
                                            resolvedContainer = resolvedResult[0];
                                        }
                                        dispatchEvent(resolvedContainer);
                                    }).catch((err) => {
                                        console.error('AEO Core: error during duplicate promise resolution:', err);
                                    });
                                } else {
                                    let resolvedContainer = result;
                                    if (Array.isArray(result)) {
                                        resolvedContainer = result[0];
                                    }
                                    dispatchEvent(resolvedContainer);
                                }
                            } else {
                                if (typeof container.render === 'function') {
                                    container.render();
                                }
                            }
                            
                            return true;
                        };
                        callbackObj.callback.isPatched = true;
                    }
                    return;
                }
            }
            
            window.AEONestedDupPatchRetries = window.AEONestedDupPatchRetries || 0;
            if (window.AEONestedDupPatchRetries < 300) {
                window.AEONestedDupPatchRetries++;
                setTimeout(patchNestedRepeaterDuplicateHook, 50);
            }
        } catch (e) {
            console.error('Error patching Nested Repeater Duplicate hook:', e);
        }
    };


    class AEOCarouselPopulateBeforeHook extends $e.modules.hookUI.Before {
        getCommand() {
            return 'document/elements/create';
        }

        getId() {
            return 'aeo-carousel-populate-before-hook';
        }

        getConditions(args) {
            // Only trigger when adding a new slide item manually or duplicating via repeater click!
            if (!$e.commands || !$e.commands.isCurrentFirstTrace('document/repeater/insert')) {
                return false;
            }

            const parentContainer = args.container;
            const model = args.model;
            if (!parentContainer || !parentContainer.model || typeof parentContainer.model.get !== 'function' || !model) {
                return false;
            }

            const widgetType = parentContainer.model.get('widgetType');
            if (widgetType !== 'aeo_advanced_dynamic_carousel' && widgetType !== 'aeo_slider_builder') {
                return false;
            }

            if (model.elType !== 'container') {
                return false;
            }

            return true;
        }

        apply(args) {
            const parentContainer = args.container;
            const model = args.model;
            
            model.settings = model.settings || {};
            
            if (model.settings.background_background === undefined) {
                model.settings.background_background = 'classic';
            }
            if (model.settings.background_color === undefined) {
                model.settings.background_color = '#ffffff';
            }
            if (model.settings.border_radius === undefined) {
                model.settings.border_radius = {
                    top: '12',
                    right: '12',
                    bottom: '12',
                    left: '12',
                    unit: 'px',
                    isLinked: true
                };
            }
            if (model.settings._title === undefined) {
                model.settings._title = 'Slide Item';
            }

            // Try to resolve and set the _slide_id directly from the new repeater item!
            try {
                const settings = parentContainer.model.get('settings');
                if (settings) {
                    const slides = typeof settings.get === 'function' ? settings.get('slides') : settings.slides;
                    if (slides) {
                        // Get all current repeater IDs
                        const repeaterIds = [];
                        if (typeof slides.at === 'function') {
                            for (let i = 0; i < slides.length; i++) {
                                const slide = slides.at(i);
                                if (slide) {
                                    const id = typeof slide.get === 'function' ? slide.get('_id') : (slide._id || (slide.attributes ? slide.attributes._id : undefined));
                                    if (id) repeaterIds.push(id);
                                }
                            }
                        } else if (Array.isArray(slides)) {
                            slides.forEach(slide => {
                                if (slide && slide._id) repeaterIds.push(slide._id);
                            });
                        }

                        // Get all claimed IDs by existing children
                        const claimedIds = new Set();
                        let children = [];
                        if (parentContainer.children) {
                            if (Array.isArray(parentContainer.children)) {
                                children = parentContainer.children;
                            } else if (parentContainer.children.models) {
                                children = parentContainer.children.models;
                            } else if (typeof parentContainer.children.toJSON === 'function') {
                                children = parentContainer.children.models || [];
                            }
                        }
                        children.forEach(child => {
                            if (!child || !child.model) return;
                            const childSettings = child.model.get('settings');
                            if (childSettings) {
                                const slideId = typeof childSettings.get === 'function' ? childSettings.get('_slide_id') : childSettings._slide_id;
                                if (slideId) claimedIds.add(slideId);
                            }
                        });

                        // The first unclaimed repeater ID belongs to this new container
                        const unclaimedId = repeaterIds.find(id => !claimedIds.has(id));
                        if (unclaimedId) {
                            model.settings._slide_id = unclaimedId;
                        }
                    }
                }
            } catch (e) {
                console.error('Error resolving _slide_id in Before hook:', e);
            }

            // Only populate default child elements if the model is empty (i.e. adding, not duplicating)
            const hasChildren = (model.children && model.children.length > 0) || (model.elements && model.elements.length > 0);
            if (!hasChildren) {
                // Helper to generate a unique 7-char alphanumeric ID
                const generateId = () => {
                    let id = '';
                    const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
                    for (let i = 0; i < 7; i++) {
                        id += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    return id;
                };

                // Natively populate default child elements (image, heading, text editor, button)
                model.elements = [
                    {
                        id: generateId(),
                        elType: 'widget',
                        widgetType: 'image',
                        settings: {},
                        elements: []
                    },
                    {
                        id: generateId(),
                        elType: 'widget',
                        widgetType: 'heading',
                        settings: {
                            title: 'New Slide Title',
                            header_size: 'h3',
                            title_color: '#111111',
                            typography_typography: 'custom',
                            typography_font_family: 'Outfit',
                            typography_font_weight: '700',
                            margin: {
                                bottom: '15',
                                unit: 'px',
                                isLinked: false
                            }
                        },
                        elements: []
                    },
                    {
                        id: generateId(),
                        elType: 'widget',
                        widgetType: 'text-editor',
                        settings: {
                            editor: 'This is a beautiful dynamic carousel slide. Customize this text or drag new widgets here.',
                            text_color: '#666666',
                            margin: {
                                bottom: '20',
                                unit: 'px',
                                isLinked: false
                            }
                        },
                        elements: []
                    },
                    {
                        id: generateId(),
                        elType: 'widget',
                        widgetType: 'button',
                        settings: {
                            text: 'Read More',
                            button_text_color: '#ffffff',
                            background_color: '#d4008e',
                            border_radius: {
                                top: '8',
                                right: '8',
                                bottom: '8',
                                left: '8',
                                unit: 'px',
                                isLinked: true
                            }
                        },
                        elements: []
                    }
                ];
            }
        }
    }

    const resequenceSlideNames = function (container) {
        try {
            if (!container || !container.model) return;
            const settings = container.model.get('settings');
            if (!settings) return;
            const slides = typeof settings.get === 'function' ? settings.get('slides') : settings.slides;
            if (!slides) return;
            
            let changed = false;
            if (typeof slides.at === 'function') {
                for (let i = 0; i < slides.length; i++) {
                    const slide = slides.at(i);
                    if (slide) {
                        const currentName = typeof slide.get === 'function' ? slide.get('slide_name') : slide.slide_name;
                        if (!currentName || currentName.match(/^Slide\s*#?\d+$/i) || currentName === 'Slide Item') {
                            const newName = 'Slide ' + (i + 1);
                            if (currentName !== newName) {
                                if (typeof slide.set === 'function') {
                                    slide.set('slide_name', newName);
                                } else {
                                    slide.slide_name = newName;
                                }
                                changed = true;
                            }
                        }
                    }
                }
            } else if (Array.isArray(slides)) {
                slides.forEach((slide, i) => {
                    const currentName = slide.slide_name;
                    if (!currentName || currentName.match(/^Slide\s*#?\d+$/i) || currentName === 'Slide Item') {
                        const newName = 'Slide ' + (i + 1);
                        if (currentName !== newName) {
                            slide.slide_name = newName;
                            changed = true;
                        }
                    }
                });
            }

            if (changed) {
                try {
                    if (typeof slides.trigger === 'function') {
                        slides.trigger('change');
                        slides.trigger('update');
                    }
                    const settingsModel = container.model.get('settings');
                    if (settingsModel && typeof settingsModel.trigger === 'function') {
                        settingsModel.trigger('change change:slides');
                    }
                } catch (err) {
                    console.error('AEO Core: failed to trigger settings model/collection change:', err);
                }
            }
        } catch (e) {
            console.error('AEO Core: error re-sequencing slide names:', e);
        }
    };

    const syncSlideIds = function (parentContainer) {
        if (!parentContainer || !parentContainer.model) return;

        // Automatically re-sequence slide names to match their 1-based index (e.g. Slide 1, Slide 2, Slide 3, etc.)
        resequenceSlideNames(parentContainer);

        const settings = parentContainer.model.get('settings');
        if (!settings) return;

        const slides = typeof settings.get === 'function' ? settings.get('slides') : settings.slides;
        if (!slides) return;

        // Get all children containers
        let children = [];
        if (parentContainer.children) {
            if (Array.isArray(parentContainer.children)) {
                children = parentContainer.children;
            } else if (parentContainer.children.models) {
                children = parentContainer.children.models;
            } else if (typeof parentContainer.children.toJSON === 'function') {
                children = parentContainer.children.models || [];
            }
        }
        if (!children || children.length === 0) return;

        // Step 1: Get all repeater IDs
        const repeaterIds = [];
        if (typeof slides.at === 'function') {
            for (let i = 0; i < slides.length; i++) {
                const slide = slides.at(i);
                if (slide) {
                    const id = typeof slide.get === 'function' ? slide.get('_id') : (slide._id || (slide.attributes ? slide.attributes._id : undefined));
                    if (id) {
                        repeaterIds.push(id);
                    }
                }
            }
        } else if (Array.isArray(slides)) {
            slides.forEach(slide => {
                if (slide && slide._id) {
                    repeaterIds.push(slide._id);
                }
            });
        }

        // Step 2: Track which repeater IDs are claimed and by which container
        const claimedIds = new Set();
        const containersToAssign = [];

        children.forEach(child => {
            if (!child || !child.model) return;
            const childSettings = child.model.get('settings');
            if (!childSettings) {
                containersToAssign.push(child);
                return;
            }

            const slideId = typeof childSettings.get === 'function' ? childSettings.get('_slide_id') : childSettings._slide_id;

            // If this child has a slideId that exists in the repeater and isn't already claimed
            if (slideId && repeaterIds.indexOf(slideId) !== -1 && !claimedIds.has(slideId)) {
                claimedIds.add(slideId);
            } else {
                // Either no slideId, or the slideId is not in the repeater, or it's a duplicate
                containersToAssign.push(child);
            }
        });

        // Step 3: Find unclaimed repeater IDs
        const unclaimedIds = repeaterIds.filter(id => !claimedIds.has(id));

        // Step 4: Assign unclaimed IDs to containers that need assignment
        const minLength = Math.min(containersToAssign.length, unclaimedIds.length);
        for (let i = 0; i < minLength; i++) {
            const container = containersToAssign[i];
            const slideId = unclaimedIds[i];

            const currentSettings = container.model.get('settings');
            const currentId = currentSettings ? (typeof currentSettings.get === 'function' ? currentSettings.get('_slide_id') : currentSettings._slide_id) : null;

            if (currentId !== slideId) {
                try {
                    if (container.model && typeof container.model.setSetting === 'function') {
                        container.model.setSetting('_slide_id', slideId);
                    } else if (container.model && container.model.get('settings') && typeof container.model.get('settings').setExternalChange === 'function') {
                        container.model.get('settings').setExternalChange('_slide_id', slideId);
                    } else {
                        // Command queue fallback
                        $e.run('document/element/update_settings', {
                            container: container,
                            settings: {
                                _slide_id: slideId
                            },
                            options: {
                                external: true
                            }
                        });
                    }
                } catch (e) {
                    console.error('Error assigning slide ID setting directly:', e);
                }
            }
        }
    };

    const registerNestedCarousel = function () {
        try {
            const nestedElementsComponent = $e.components.get('nested-elements');
            if (!nestedElementsComponent) {
                return false;
            }

            const NestedView = nestedElementsComponent.exports.NestedView;

            class AEOCarouselNestedView extends NestedView {
                initialize() {
                    if (super.initialize) {
                        super.initialize(...arguments);
                    } else if (NestedView.prototype.initialize) {
                        NestedView.prototype.initialize.apply(this, arguments);
                    }

                    // Ensure delete command is patched
                    patchDeleteCommand();

                    const container = this.container || this.options.container;
                    if (!container) return;

                    const model = this.model;
                    if (!model) return;

                    const settings = model.get('settings');
                    if (!settings) return;

                    const slides = settings.get('slides');
                    if (!slides) return;

                    // Define the comparator on children collection to match repeater order
                    if (container.children) {
                        container.children.comparator = function (childModel) {
                            if (!childModel || typeof childModel.get !== 'function') return 999;
                            const childSettings = childModel.get('settings');
                            if (!childSettings) return 999;

                            const slideId = typeof childSettings.get === 'function' ? childSettings.get('_slide_id') : childSettings._slide_id;
                            if (!slideId) return 999;

                            if (typeof slides.at === 'function') {
                                for (let i = 0; i < slides.length; i++) {
                                    const slide = slides.at(i);
                                    if (slide) {
                                        const id = typeof slide.get === 'function' ? slide.get('_id') : (slide._id || (slide.attributes ? slide.attributes._id : undefined));
                                        if (id === slideId) {
                                            return i;
                                        }
                                    }
                                }
                            } else if (Array.isArray(slides)) {
                                for (let i = 0; i < slides.length; i++) {
                                    if (slides[i] && slides[i]._id === slideId) {
                                        return i;
                                    }
                                }
                            }
                            return 999;
                        };
                    }

                    // Debounced slide ID sync function
                    let syncTimeoutId = null;
                    const debouncedSync = () => {
                        if (syncTimeoutId) {
                            clearTimeout(syncTimeoutId);
                        }
                        syncTimeoutId = setTimeout(() => {
                            if (this.isDestroyed || this._isDestroyed || !container.model || !container.children) {
                                return;
                            }
                            try {
                                syncSlideIds(container);
                            } catch (e) {
                                console.error('Error syncing slide IDs:', e);
                            }
                        }, 50);
                    };

                    // Listen to 'sort' event of slides to reorder children visually in the editor preview
                    if (slides && typeof slides.on === 'function') {
                        this.listenTo(slides, 'sort', () => {
                            setTimeout(() => {
                                if (this.isDestroyed || this._isDestroyed || !container.children) return;
                                try {
                                    if (typeof container.children.sort === 'function') {
                                        container.children.sort();
                                    }
                                } catch (e) {
                                    console.error('Error sorting children:', e);
                                }
                            }, 10);
                        });
                    }

                    // Listen to structural events only to prevent performance lag when editing slide contents
                    if (slides && typeof slides.on === 'function') {
                        this.listenTo(slides, 'add remove reset sort update', debouncedSync);
                    }

                    // Listen to container children collection structural events only
                    if (container.children && typeof container.children.on === 'function') {
                        this.listenTo(container.children, 'add remove reset sort update', debouncedSync);
                    }

                    // Run initial sync & sort
                    setTimeout(() => {
                        if (this.isDestroyed || this._isDestroyed) return;
                        debouncedSync();
                        try {
                            if (container.children && typeof container.children.sort === 'function') {
                                container.children.sort();
                            }
                        } catch (e) {}
                    }, 100);
                }

                onDestroy() {
                    if (super.onDestroy) {
                        super.onDestroy(...arguments);
                    } else if (NestedView.prototype.onDestroy) {
                        NestedView.prototype.onDestroy.apply(this, arguments);
                    }
                    this.isDestroyed = true;
                }

                cloneItem(item) {
                    if (item && !(item instanceof Backbone.Model) && !item.elements) {
                        item.elements = [];
                    }
                    if (super.cloneItem) {
                        return super.cloneItem(item);
                    } else if (NestedView.prototype.cloneItem) {
                        return NestedView.prototype.cloneItem.call(this, item);
                    }
                    return item;
                }
            }

            class AEOCarouselNestedElement extends elementor.modules.elements.types.NestedElementBase {
                getType() {
                    return 'aeo_advanced_dynamic_carousel';
                }

                getView() {
                    return AEOCarouselNestedView;
                }

                getEmptyView() {
                    const NestedElementBase = elementor.modules.elements.types.NestedElementBase;
                    if (NestedElementBase && NestedElementBase.prototype && typeof NestedElementBase.prototype.getEmptyView === 'function') {
                        return NestedElementBase.prototype.getEmptyView.call(this);
                    }
                    const containerType = elementor.elementsManager.getElementTypeClass('container');
                    return containerType ? containerType.prototype.getEmptyView() : null;
                }
            }

            const typeName = 'aeo_advanced_dynamic_carousel';

            if (elementor.elementsManager && elementor.elementsManager.elements) {
                if (elementor.elementsManager.elements.hasOwnProperty(typeName)) {
                    delete elementor.elementsManager.elements[typeName];
                }
            }

            elementor.elementsManager.registerElementType(new AEOCarouselNestedElement());

            class AEOSliderBuilderNestedElement extends elementor.modules.elements.types.NestedElementBase {
                getType() {
                    return 'aeo_slider_builder';
                }

                getView() {
                    return AEOCarouselNestedView;
                }

                getEmptyView() {
                    const NestedElementBase = elementor.modules.elements.types.NestedElementBase;
                    if (NestedElementBase && NestedElementBase.prototype && typeof NestedElementBase.prototype.getEmptyView === 'function') {
                        return NestedElementBase.prototype.getEmptyView.call(this);
                    }
                    const containerType = elementor.elementsManager.getElementTypeClass('container');
                    return containerType ? containerType.prototype.getEmptyView() : null;
                }
            }

            const typeNameBuilder = 'aeo_slider_builder';

            if (elementor.elementsManager && elementor.elementsManager.elements) {
                if (elementor.elementsManager.elements.hasOwnProperty(typeNameBuilder)) {
                    delete elementor.elementsManager.elements[typeNameBuilder];
                }
            }

            elementor.elementsManager.registerElementType(new AEOSliderBuilderNestedElement());

            if ($e.hooks && !window.AEOCarouselHooksRegistered) {
                $e.hooks.registerUIBefore(new AEOCarouselPopulateBeforeHook());
                window.AEOCarouselHooksRegistered = true;
            }

            return true;
        } catch (error) {
            console.error('Error registering AEO Advanced Dynamic Carousel Nested Element:', error);
            return false;
        }
    };

    // ---------------------------------------------------------------
    // AMNA — EXTEND ELEMENTOR NATIVE POSITION DROPDOWN
    // Adds "Static" and "Sticky" options to the native _position select
    // in the Advanced tab of every widget / container.
    // ---------------------------------------------------------------

    function amnaExtendPositionDropdown() {

        /**
         * Patch a single <select data-setting="_position"> element.
         * Elementor already provides: Default (""), Absolute, Fixed.
         * We add: Static ("static") and Sticky ("sticky").
         */
        function patchSelect($select) {

            // Add "Static" after the Default option if not already present
            if ($select.find('option[value="static"]').length === 0) {
                var $default = $select.find('option[value=""]');
                if ($default.length) {
                    $default.after('<option value="static">Static</option>');
                } else {
                    $select.prepend('<option value="static">Static</option>');
                }
            }

            // Add "Relative" after the Static option if not already present
            if ($select.find('option[value="relative"]').length === 0) {
                var $static = $select.find('option[value="static"]');
                if ($static.length) {
                    $static.after('<option value="relative">Relative</option>');
                } else {
                    $select.prepend('<option value="relative">Relative</option>');
                }
            }

            // Add "Sticky" at the end if not already present
            if ($select.find('option[value="sticky"]').length === 0) {
                $select.append('<option value="sticky">Sticky</option>');
            }
        }

        /**
         * Scan the panel for position selects and patch them.
         */
        function scanAndPatch() {
            jQuery('select[data-setting^="_position"], select[data-setting^="position"]').each(function () {
                patchSelect(jQuery(this));
            });
        }

        // Run immediately for any already-visible panel
        scanAndPatch();

        // Listen on document for focus, mousedown, mouseenter, and click events on the select
        jQuery(document).on('focus mousedown mouseenter click', 'select[data-setting^="_position"], select[data-setting^="position"]', function () {
            patchSelect(jQuery(this));
        });

        // Watch for panel re-renders via MutationObserver
        if (window.MutationObserver) {
            var observer = new MutationObserver(function (mutations) {
                var needsPatch = false;
                for (var i = 0; i < mutations.length; i++) {
                    if (mutations[i].addedNodes.length) {
                        needsPatch = true;
                        break;
                    }
                }
                if (needsPatch) {
                    scanAndPatch();
                }
            });

            var panel = document.getElementById('elementor-panel');
            if (panel) {
                observer.observe(panel, { childList: true, subtree: true });
            }
        }

        // Also re-patch whenever the edited element changes
        if (window.elementor && elementor.channels && elementor.channels.editor) {
            elementor.channels.editor.on('change:editedElement', function () {
                setTimeout(scanAndPatch, 100);
            });
        }
    }

    // Defer until Elementor is ready
    jQuery(window).on('elementor:init', function () {
        jQuery(window).on('elementor:editor:ready', amnaExtendPositionDropdown);
        // Fallback: run after a small delay in case the event already fired
        setTimeout(amnaExtendPositionDropdown, 1500);
    });
    // Extra fallback when this script runs after elementor:init
    setTimeout(amnaExtendPositionDropdown, 2000);

    // Start initialization wait loop
    if (window.jQuery) {
        jQuery(window).on('elementor:init', init);
    }
    // Also run init immediately/fallback to ensure it runs even if elementor:init already fired
    init();

})();
