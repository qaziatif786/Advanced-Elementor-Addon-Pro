---
name: Elementor Widget Development
description: Core guidelines, design principles, control registration, and styling strategies for building free and pro Elementor widgets.
---

# Elementor Widget Development Quick Reference

Use this reference to build backwards-compatible, feature-rich Elementor widgets quickly without searching through old codebase patterns.

---

## 1. Core Widget Skeleton

Every Elementor widget must extend `\Elementor\Widget_Base` and implement the following methods:

```php
<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

class My_Custom_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'aeo_my_custom_widget'; // Unique slug
    }

    public function get_title() {
        return esc_html__('My Custom Widget', 'textdomain');
    }

    public function get_icon() {
        return 'eicon-post-list'; // Elementor icons class
    }

    public function get_categories() {
        return ['advanced-elementor-addons']; // Addon category slug
    }

    protected function register_controls() {
        // Controls are defined here
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        // HTML markup generation is executed here
    }
}
```

---

## 2. Common Control Types & Registrations

Controls are organized inside sections using `start_controls_section()` and `end_controls_section()`.

### A. Text & Select Controls (Content)
```php
$this->add_control(
    'title_text',
    [
        'label' => esc_html__('Title', 'textdomain'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => esc_html__('Enter title here', 'textdomain'),
    ]
);

$this->add_control(
    'layout_type',
    [
        'label' => esc_html__('Layout', 'textdomain'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'grid',
        'options' => [
            'grid' => esc_html__('Grid', 'textdomain'),
            'list' => esc_html__('List', 'textdomain'),
        ],
    ]
);
```

### B. Style Controls (CSS Binding)
To map values directly to CSS properties, use the `selectors` parameter:
```php
$this->add_control(
    'title_color',
    [
        'label' => esc_html__('Title Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .aeo-title' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_control(
    'card_padding',
    [
        'label' => esc_html__('Padding', 'textdomain'),
        'type' => \Elementor\Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors' => [
            '{{WRAPPER}} .aeo-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
    ]
);
```

### C. Repeater Control (Dynamic Lists)
```php
$repeater = new \Elementor\Repeater();

$repeater->add_control(
    'item_type',
    [
        'label' => esc_html__('Item Type', 'textdomain'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'title',
        'options' => [
            'title' => esc_html__('Title', 'textdomain'),
            'excerpt' => esc_html__('Excerpt', 'textdomain'),
        ],
    ]
);

$this->add_control(
    'content_items',
    [
        'label' => esc_html__('Layout Items', 'textdomain'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $repeater->get_controls(),
        'default' => [
            ['item_type' => 'title'],
            ['item_type' => 'excerpt'],
        ],
    ]
);
```

---

## 3. Best Practices for Backward Compatibility

To introduce new design defaults to existing widgets without breaking live/legacy widget layouts:

1. **No Style Defaults in Control Registrations**: Do **NOT** set default styling attributes (`'default' => '#fff'`, etc.) on controls that generate CSS. Otherwise, Elementor will force them onto legacy widgets that do not have these keys saved in the database.
2. **Use Scoped Styling Classes**: Write default styling inside the stylesheet under a specific scoped class (e.g. `.aeo-core-card.aeo-default-styles`).
3. **Inspect Raw Settings for Version Checks**: Inspect database settings directly via `$this->get_data('settings')` to confirm if the widget is legacy:
   ```php
   $raw_settings = $this->get_data('settings');
   $is_new_widget = isset($raw_settings['aeo_widget_version']) || !isset($raw_settings['content_items']);
   
   if ($is_new_widget) {
       $card_classes[] = 'aeo-default-styles';
   }
   ```
4. **Consider Widget Versioning (v2)**: For massive widget overhauls, deprecate the old class and register a fresh `v2` widget class to ensure zero-risk backward isolation.

---

## 4. Query Handling & Mock Data fallbacks

When querying custom post types/posts, implement dynamic placeholder data to help site editors preview layouts before real content is published:

```php
$query = new \WP_Query($query_args);

if (!$query->have_posts()) {
    if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
        // Render dummy post list to populate layout in editor
        global $post;
        $original_post = $post;
        
        $dummy_posts = [
            ['title' => 'Mock Title 1', 'excerpt' => 'Placeholder excerpt content 1...'],
            ['title' => 'Mock Title 2', 'excerpt' => 'Placeholder excerpt content 2...']
        ];
        
        foreach ($dummy_posts as $index => $data) {
            $post = new \WP_Post((object)[
                'ID' => -100 - $index,
                'post_title' => $data['title'],
                'post_excerpt' => $data['excerpt'],
                'post_type' => 'post',
                'filter' => 'raw'
            ]);
            setup_postdata($post);
            $this->render_post_card($settings);
        }
        
        $post = $original_post;
        wp_reset_postdata();
    } else {
        echo '<div class="no-posts">' . esc_html__('No posts found.', 'textdomain') . '</div>';
    }
    return;
}
```
