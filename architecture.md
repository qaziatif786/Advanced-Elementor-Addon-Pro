# Amna Core - Architecture & Technical Design Document

This document provides a detailed architectural analysis of the **Amna Core** WordPress plugin codebase. 

---

## 1. Overview & Purpose
**Amna Core** is an advanced companion plugin for the Amna WordPress Theme. Its primary objective is to extend the **Elementor Page Builder** by adding highly configurable and dynamic widgets to query and render WordPress posts. 

Key technical aspects include:
- **Dynamic Content Repeater:** Enables users to design custom post card layouts from within Elementor, selecting and ordering components (e.g., Title, Excerpt, Featured Image, Date, Taxonomy, Rating, Custom Fields, Buttons, Custom Text).
- **Reusable Style Architecture:** Style controls are separated into a modular utility class, allowing different widgets to inherit identical TAB_STYLE settings without duplicating styling boilerplate.
- **Swiper.js Carousel Integration:** Dynamic posts can be displayed in a responsive Carousel layout driven by Swiper.js, supporting autoplay, touch gestures, custom navigation positions, and infinite loops.
- **AJAX-friendly Pagination:** Built-in standard and custom URL query-based pagination.

---

## 2. Directory & File Structure

Here is a visual map of the files comprising `amna-core`:

```mermaid
graph TD
    Root[amna-core/] --> Entry[amna-core.php]
    Root --> Assets[assets/]
    Root --> Includes[includes/]

    Assets --> CSS[css/]
    CSS --> W_CSS[widget.css]
    CSS --> D_CSS[dynamic-posts.css]

    Assets --> JS[js/]
    JS --> W_JS[widget.js]
    JS --> D_JS[dynamic-posts.js]
    JS --> CP_JS[copy-paste.js]

    Includes --> Controls[controls/]
    Controls --> StyleC[class-style-controls.php]

    Includes --> Helpers[helpers/]
    Helpers --> RenderH[class-render-helper.php]

    Includes --> Manager[manager/]
    Manager --> AssetsM[class-assets.php]
    Manager --> CatM[class-category.php]
    Manager --> WidM[class-widget-loader.php]

    Includes --> Traits[traits/]
    Traits --> QueryT[trait-query.php]

    Includes --> Widgets[widgets/]
    Widgets --> GridW[class-dynamic-post-grid-widget.php]
    Widgets --> CaroW[class-dynamic-post-carousel-widget.php]
```

---

## 3. Architecture Blueprint

The class and component relationships are structured hierarchically:

```mermaid
classDiagram
    class Amna_Core {
        +__construct()
        +init()
    }

    class Amna_Core_Assets {
        +__construct()
        +register_assets()
    }

    class Amna_Core_Category {
        +__construct()
        +register_category(manager)
    }

    class Amna_Core_Widget_Loader {
        +__construct()
        +register_widgets(widgets_manager)
    }

    class Amna_Core_Style_Controls {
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

    class Amna_Core_Render_Helper {
        +render_title(item)
        +render_excerpt(item)
        +render_image(item)
        +render_date(item)
        +render_meta(meta_key, item)
        +render_rating(meta_key, item)
        +render_link(meta_key, item)
    }

    class Amna_Core_Query_Trait {
        <<trait>>
        +amna_core_get_query(settings)
    }

    class Amna_Core_Dynamic_Post_Grid_Widget {
        +get_name()
        +get_title()
        +get_icon()
        +get_categories()
        +get_style_depends()
        +get_script_depends()
        +register_controls()
        +render()
    }

    class Amna_Core_Dynamic_Post_Carousel_Widget {
        +get_name()
        +get_title()
        +get_icon()
        +get_categories()
        +get_style_depends()
        +get_script_depends()
        +register_controls()
        +render()
    }

    Amna_Core --> Amna_Core_Assets : Instantiates on plugins_loaded
    Amna_Core --> Amna_Core_Category : Instantiates on plugins_loaded
    Amna_Core --> Amna_Core_Widget_Loader : Instantiates on plugins_loaded
    
    Amna_Core_Widget_Loader --> Amna_Core_Style_Controls : Loads style registers
    Amna_Core_Widget_Loader --> Amna_Core_Render_Helper : Loads output formatters
    Amna_Core_Widget_Loader --> Amna_Core_Dynamic_Post_Grid_Widget : Registers to Elementor
    Amna_Core_Widget_Loader --> Amna_Core_Dynamic_Post_Carousel_Widget : Registers to Elementor

    Amna_Core_Dynamic_Post_Grid_Widget ..> Amna_Core_Query_Trait : Uses for WP_Query
    Amna_Core_Dynamic_Post_Carousel_Widget ..> Amna_Core_Query_Trait : Uses for WP_Query

    Amna_Core_Dynamic_Post_Grid_Widget ..> Amna_Core_Style_Controls : Registers style controls
    Amna_Core_Dynamic_Post_Carousel_Widget ..> Amna_Core_Style_Controls : Registers style controls

    Amna_Core_Dynamic_Post_Grid_Widget ..> Amna_Core_Render_Helper : Calls for template rendering
    Amna_Core_Dynamic_Post_Carousel_Widget ..> Amna_Core_Render_Helper : Calls for template rendering
```

---

## 4. File-by-File Technical Breakdown

### 4.1 Entry Point & Core Orchestration
*   **[amna-core.php](file:///d:/Amna/amna-core/amna-core.php)**
    *   **Class:** [Amna_Core](file:///d:/Amna/amna-core/amna-core.php#L14)
    *   **Role:** The main bootstrap file. Initiates the singleton process, verifies that Elementor is loaded (`elementor/loaded`), and loads the asset manager, category manager, and widget loaders under the `plugins_loaded` hook.

### 4.2 System Managers
*   **[class-assets.php](file:///d:/Amna/amna-core/includes/manager/class-assets.php)**
    *   **Class:** [Amna_Core_Assets](file:///d:/Amna/amna-core/includes/manager/class-assets.php#L7)
    *   **Role:** Registers frontend stylesheets and script bundles. Enqueues the third-party Swiper.js library via CDN (`https://cdn.jsdelivr.net/npm/swiper@11/...`) and maps internal CSS/JS files dependencies.
*   **[class-category.php](file:///d:/Amna/amna-core/includes/manager/class-category.php)**
    *   **Class:** [Amna_Core_Category](file:///d:/Amna/amna-core/includes/manager/class-category.php#L5)
    *   **Role:** Registers a new dedicated widget tab/category in the Elementor Editor named `"Amna"` (`amna-core`), helping organize the theme's custom modules.
*   **[class-widget-loader.php](file:///d:/Amna/amna-core/includes/manager/class-widget-loader.php)**
    *   **Class:** [Amna_Core_Widget_Loader](file:///d:/Amna/amna-core/includes/manager/class-widget-loader.php#L5)
    *   **Role:** Requires helper libraries, styling managers, queries, traits, and registers both `Amna_Core_Dynamic_Post_Grid_Widget` and `Amna_Core_Dynamic_Post_Carousel_Widget` classes under the `elementor/widgets/register` hook.

### 4.3 Controls, Helpers, and Traits
*   **[class-style-controls.php](file:///d:/Amna/amna-core/includes/controls/class-style-controls.php)**
    *   **Class:** [Amna_Core_Style_Controls](file:///d:/Amna/amna-core/includes/controls/class-style-controls.php#L7)
    *   **Role:** An optimization class that implements the *Dry (Don't Repeat Yourself)* design pattern. It exposes static registry methods (e.g. `register_card_controls()`, `register_title_controls()`) containing Elementor control fields mapping to CSS attributes via selectors (`{{WRAPPER}} .amna-core-card`, etc.). This enables both Grid and Carousel widgets to implement identical styling options without redundant code.
*   **[class-render-helper.php](file:///d:/Amna/amna-core/includes/helpers/class-render-helper.php)**
    *   **Class:** [Amna_Core_Render_Helper](file:///d:/Amna/amna-core/includes/helpers/class-render-helper.php#L7)
    *   **Role:** Declares pure static output methods to generate HTML wrappers for core metadata elements (e.g., standard titles, excerpts, featured images, and metadata values). Used dynamically during post iteration.
*   **[trait-query.php](file:///d:/Amna/amna-core/includes/traits/trait-query.php)**
    *   **Trait:** [Amna_Core_Query_Trait](file:///d:/Amna/amna-core/includes/traits/trait-query.php#L5)
    *   **Role:** Reusable trait containing the basic post querying mechanism (`amna_core_get_query()`) using `WP_Query`.

### 4.4 Elementor Widgets
*   **[class-dynamic-post-grid-widget.php](file:///d:/Amna/amna-core/includes/widgets/class-dynamic-post-grid-widget.php)**
    *   **Class:** [Amna_Core_Dynamic_Post_Grid_Widget](file:///d:/Amna/amna-core/includes/widgets/class-dynamic-post-grid-widget.php#L7)
    *   **Role:** Creates a post-grid layout. Integrates an Elementor Repeater allowing the editor to dynamically sort, enable links, customize class names, and define layout tokens for the cards. Style controls are loaded by calling static functions in `Amna_Core_Style_Controls`.
*   **[class-dynamic-post-carousel-widget.php](file:///d:/Amna/amna-core/includes/widgets/class-dynamic-post-carousel-widget.php)**
    *   **Class:** [Amna_Core_Dynamic_Post_Carousel_Widget](file:///d:/Amna/amna-core/includes/widgets/class-dynamic-post-carousel-widget.php#L7)
    *   **Role:** Similar to the Grid widget, but configures layout structures compatible with Swiper.js, exposing autoplay speeds, pause-on-hover switches, infinite loops, and layout position parameters for pagination/navigation nodes.

### 4.5 Asset Libraries (Stylesheets and JS Handlers)
*   **[widget.css](file:///d:/Amna/amna-core/assets/css/widget.css)**
    *   **Role:** Standard stylesheets for grids (using CSS Grid Template columns), card hover translations, Swiper layout fixes, responsive page break positions, page numbers, pagination wrappers, and carousel navigation positioning.
*   **[widget.js](file:///d:/Amna/amna-core/assets/js/widget.js)**
    *   **Role:** Instantiates Swiper slide controls. It monitors if a Swiper instance already exists (destroying old instances to prevent slide duplicates) and re-evaluates configurations. It binds custom event listeners to reload carousels when an editor triggers changes inside the Elementor Editor panel (`elementor/frontend/init` hook).
*   **[dynamic-posts.js](file:///d:/Amna/amna-core/assets/js/dynamic-posts.js)** & **[dynamic-posts.css](file:///d:/Amna/amna-core/assets/css/dynamic-posts.css)**
    *   **Role:** Supporting files for legacy/alternative dynamic-post modules.
*   **[copy-paste.js](file:///d:/Amna/amna-core/assets/js/copy-paste.js)**
    *   **Role:** Editor utility file that logs confirmation when initialized.

---

## 5. Lifecycle Execution Flow

### 5.1 Load / Registration Flow
```
[WordPress Boots]
       │
       ▼
[amna-core.php loaded]
       │
       ▼
[Hook: plugins_loaded] ──► Checks did_action('elementor/loaded')
                                  │ (If active)
                                  ▼
                        [Loads Managers]
                         ├─ Amna_Core_Assets (Hooks assets registers)
                         ├─ Amna_Core_Category (Hooks elementor categories)
                         └─ Amna_Core_Widget_Loader
                                  │ (Hooks elementor widgets)
                                  ▼
                        [Hook: elementor/widgets/register]
                         ├─ Requires styles, helpers, traits
                         └─ Registers Grid and Carousel classes
```

### 5.2 Dynamic Card Rendering Pipeline (Render Loop)
When a widget renders:
1. **Query:** Widget queries posts using criteria configured via `$this->get_settings_for_display()`.
2. **Layout Wrappers:** Outputs parent grid structure or `.swiper-wrapper` layout.
3. **Card Loop:** Iterates through posts. For each post:
    - Renders parent card `.amna-core-card`.
    - Iterates over user-defined layout items in `content_items` repeater (e.g., Image, Title, Excerpt).
    - If the item isn't an image and the `.amna-core-content` container isn't open yet, it opens the content layout container.
    - Generates dynamic link wraps (`get_permalink()`) if link options are active.
    - Evaluates `item_type` and outputs HTML components using `the_title()`, `get_the_excerpt()`, `get_the_date()`, or custom field values via `get_post_meta()`.
    - Closes card containers.
4. **Pagination:** Generates Swiper navigation placeholders (for Carousels) or URL-based page limits via `paginate_links()` (for Grids).
5. **Reset:** Resets core query parameters with `wp_reset_postdata()`.
