# Advanced Elementor Addon Pro (AEO) - Architecture & Technical Design Document

This document provides a detailed architectural analysis of the **Advanced Elementor Addon Pro (AEO)** WordPress plugin codebase.

---

## 1. Overview & Purpose
**Advanced Elementor Addon Pro (AEO)** is a high-performance Elementor extension plugin (PHP 8.2+ compatible). It registers specialized widgets and custom extensions to enhance Elementor-based page layout design and query performance.

Key technical aspects include:
- **Dynamic Content Repeater:** Enables users to design custom post card layouts from within Elementor, selecting and ordering components (e.g., Title, Excerpt, Featured Image, Date, Taxonomy, Rating, Custom Fields, Buttons, Custom Text).
- **Slider Builder (Nested Elements):** Driven by Elementor's native Swiper library (without loading external CDNs), users can drag and drop any other Elementor widgets inside individual slides, with support for coverflow, fades, loopings, and responsive columns.
- **Reusable Style Architecture:** Style controls are separated into a modular utility class, allowing different widgets to inherit identical TAB_STYLE settings without duplicating styling boilerplate.
- **Advanced Extensions**: Integrates responsive position controls (such as Static and Sticky) for widgets/containers and real-time hover binding between widgets.
- **Optimization & Security**: AJAX pagination features anti-CSRF/DoS verification using WordPress Nonces and optimized SQL queries skipping `SQL_CALC_FOUND_ROWS` when pagination is inactive.

---

## 2. Directory & File Structure

Here is a visual map of the files comprising the plugin:

```mermaid
graph TD
    Root[elementor-aeo/] --> Entry[elementor-aeo.php]
    Root --> Assets[assets/]
    Root --> Includes[includes/]

    Assets --> CSS[css/]
    CSS --> W_CSS[widget.css]
    CSS --> Ed_CSS[editor.css]
    CSS --> CF7_CSS[cf7-widget.css]
    CSS --> TL_CSS[timeline.css]

    Assets --> JS[js/]
    JS --> W_JS[widget.js]
    JS --> Ed_JS[editor.js]
    JS --> CF7_JS[cf7-widget.js]
    JS --> TL_JS[timeline.js]
    JS --> CP_JS[copy-paste.js]

    Includes --> Controls[controls/]
    Controls --> StyleC[class-style-controls.php]

    Includes --> Helpers[helpers/]
    Helpers --> RenderH[class-render-helper.php]
    Helpers --> HoverB[class-hover-binder.php]
    Helpers --> IconL[class-icon-list-extender.php]
    Helpers --> PosEx[class-position-extender.php]

    Includes --> Manager[manager/]
    Manager --> AssetsM[class-assets.php]
    Manager --> CatM[class-category.php]
    Manager --> WidM[class-widget-loader.php]
    Manager --> AjaxH[class-ajax-handler.php]
    Manager --> CssH[class-custom-css.php]
    Manager --> MigH[class-migration.php]

    Includes --> Traits[traits/]
    Traits --> QueryT[trait-query.php]

    Includes --> Widgets[widgets/]
    Widgets --> GridW[class-dynamic-post-grid-widget.php]
    Widgets --> CaroW[class-dynamic-post-carousel-widget.php]
    Widgets --> CarouselB[class-advanced-dynamic-carousel-widget.php]
    Widgets --> SliderB[class-slider-builder-widget.php]
    Widgets --> CF7W[class-advanced-cf7-widget.php]
    Widgets --> HeadW[class-dynamic-heading-widget.php]
    Widgets --> TimeW[class-timeline-widget.php]
```

---

## 3. Architecture Blueprint

The class and component relationships are structured hierarchically under the `AdvancedElementorAddon\Pro` namespace:

```mermaid
classDiagram
    class Core {
        +__construct()
        +init()
        +activate_migration()
    }

    class Assets {
        +__construct()
        +register_assets()
        +enqueue_editor_styles()
        +enqueue_editor_scripts()
        +print_editor_styles()
        +print_frontend_styles()
    }

    class Category {
        +__construct()
        +register_category(elements_manager)
    }

    class Widget_Loader {
        +__construct()
        +register_widgets(widgets_manager)
    }

    class Style_Controls {
        +register_card_controls(widget)
        +register_image_controls(widget)
        +register_title_controls(widget)
        +register_excerpt_controls(widget)
        +register_meta_controls(widget)
        +register_date_controls(widget)
        +register_category_controls(widget)
        +register_custom_text_controls(widget)
        +register_button_controls(widget)
        +register_arrow_controls(widget)
    }

    class Render_Helper {
        +render_title(item)
        +render_excerpt(item)
        +render_image(item)
        +render_date(item)
        +render_meta(meta_key, item)
        +render_rating(meta_key, item)
        +render_link(meta_key, item)
    }

    class Query_Trait {
        <<trait>>
        +aeo_core_get_query(settings)
    }

    class Carousel_Builder_Widget {
        +get_name() -- aeo_advanced_dynamic_carousel
        +get_title() -- Carousel Builder
        +register_controls()
        +render()
    }

    class Slider_Builder_Widget {
        +get_name() -- aeo_slider_builder
        +get_title() -- Slider Builder (Drag & Drop)
        +register_controls()
        +render()
    }

    Core --> Assets : Instantiates on plugins_loaded
    Core --> Category : Instantiates on plugins_loaded
    Core --> Widget_Loader : Instantiates on plugins_loaded
    
    Widget_Loader --> Style_Controls : Loads style registers
    Widget_Loader --> Render_Helper : Loads output formatters
    Widget_Loader --> Carousel_Builder_Widget : Registers to Elementor
    Widget_Loader --> Slider_Builder_Widget : Registers to Elementor
```

---

## 4. File-by-File Technical Breakdown

### 4.1 Entry Point & Core Orchestration
*   **[elementor-aeo.php](file:///d:/Amna/elementor-aeo/elementor-aeo.php)**
    *   **Class:** `Core`
    *   **Role:** The main bootstrap file. Initiates the singleton process, verifies that Elementor is loaded (`elementor/loaded`), and loads assets, category, and widget managers under the `plugins_loaded` hook.

### 4.2 System Managers
*   **[class-assets.php](file:///d:/Amna/elementor-aeo/includes/manager/class-assets.php)**
    *   **Class:** `Assets`
    *   **Role:** Registers frontend stylesheets and script bundles. Utilizes Elementor's native Swiper library and enqueues custom CSS/JS assets.
*   **[class-category.php](file:///d:/Amna/elementor-aeo/includes/manager/class-category.php)**
    *   **Class:** `Category`
    *   **Role:** Registers a new dedicated widget category in the Elementor Editor named `"Advanced Elementor Addon (AEO)"` (`aeo-core`).
*   **[class-widget-loader.php](file:///d:/Amna/elementor-aeo/includes/manager/class-widget-loader.php)**
    *   **Class:** `Widget_Loader`
    *   **Role:** Requires helper libraries, styling managers, queries, traits, and registers all AEO custom widgets under the `elementor/widgets/register` hook.
*   **[class-ajax-handler.php](file:///d:/Amna/elementor-aeo/includes/manager/class-ajax-handler.php)**
    *   **Class:** `Ajax`
    *   **Role:** Registers `wp_ajax_aeo_core_load_more` and `wp_ajax_nopriv_aeo_core_load_more` endpoints with strict Nonce security validation.

### 4.3 Controls, Helpers, and Traits
*   **[class-style-controls.php](file:///d:/Amna/elementor-aeo/includes/controls/class-style-controls.php)**
    *   **Class:** `Style_Controls`
    *   **Role:** Exposes static control registry methods containing Elementor style controls mapping to CSS selectors to prevent code duplication across the Grid and Carousel widgets.
*   **[class-render-helper.php](file:///d:/Amna/elementor-aeo/includes/helpers/class-render-helper.php)**
    *   **Class:** `Render_Helper`
    *   **Role:** Declares pure static output methods to generate HTML wrappers for core metadata elements.
*   **[class-position-extender.php](file:///d:/Amna/elementor-aeo/includes/helpers/class-position-extender.php)**
    *   **Class:** `Position_Extender`
    *   **Role:** Extends Elementor's native position controls with "Static" and "Sticky" settings.
*   **[class-hover-binder.php](file:///d:/Amna/elementor-aeo/includes/helpers/class-hover-binder.php)**
    *   **Class:** `Hover_Binder`
    *   **Role:** Registers advanced controls to bind hover actions between separate widgets.
*   **[trait-query.php](file:///d:/Amna/elementor-aeo/includes/traits/trait-query.php)**
    *   **Trait:** `Query_Trait`
    *   **Role:** Reusable trait containing the basic post querying mechanism (`aeo_core_get_query()`) using `WP_Query`.

---

## 5. Lifecycle Execution Flow

### 5.1 Load / Registration Flow
```
[WordPress Boots]
       │
       ▼
[elementor-aeo.php loaded]
       │
       ▼
[Hook: plugins_loaded] ──► Checks did_action('elementor/loaded')
                                  │ (If active)
                                  ▼
                        [Loads Managers]
                         ├─ Assets (Hooks assets registers)
                         ├─ Category (Hooks elementor categories)
                         └─ Widget_Loader
                                  │ (Hooks elementor widgets)
                                  ▼
                        [Hook: elementor/widgets/register]
                         ├─ Requires styles, helpers, traits
                         └─ Registers Grid, Carousel, Slider Builder, CF7, Heading, and Timeline widgets
```
