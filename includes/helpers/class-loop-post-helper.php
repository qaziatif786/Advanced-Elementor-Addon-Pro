<?php
namespace AdvancedElementorAddon\Pro;

if (!defined('ABSPATH')) exit;

/**
 * Class Loop_Post_Helper
 * Resolves the active post context for single templates, Elementor loops,
 * and editor previews, along with taxonomy and author utility helpers.
 * PHP 8.2+ compatible.
 */
class Loop_Post_Helper {

    /**
     * Resolve the current post for single templates, loops, or Elementor editor previews.
     *
     * @param string $fallback_post_type Post type to query when in edit mode without a post context.
     * @return \WP_Post|null
     */
    public static function get_current_post(string $fallback_post_type = 'post'): ?\WP_Post {
        global $post;

        if ($post instanceof \WP_Post && !self::is_excluded_post_type($post->post_type)) {
            return $post;
        }

        $queried_object = get_queried_object();
        if ($queried_object instanceof \WP_Post && !self::is_excluded_post_type($queried_object->post_type)) {
            return $queried_object;
        }

        $is_edit_mode = class_exists('\Elementor\Plugin')
            && isset(\Elementor\Plugin::$instance->editor)
            && \Elementor\Plugin::$instance->editor->is_edit_mode();

        $is_template_context = ($post instanceof \WP_Post && self::is_excluded_post_type($post->post_type))
            || ($queried_object instanceof \WP_Post && self::is_excluded_post_type($queried_object->post_type));

        if (!$is_edit_mode && !$is_template_context) {
            return null;
        }

        $target_type = !empty($fallback_post_type)
            && post_type_exists($fallback_post_type)
            && !self::is_excluded_post_type($fallback_post_type)
            ? $fallback_post_type
            : 'post';

        $posts = get_posts([
            'post_type'           => $target_type,
            'post_status'         => 'publish',
            'numberposts'         => 1,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
        ]);

        if (!empty($posts) && $posts[0] instanceof \WP_Post) {
            return $posts[0];
        }

        $public_types = get_post_types(['public' => true], 'names');
        $public_types = array_filter(
            $public_types,
            static fn(string $type): bool => !self::is_excluded_post_type($type)
        );

        if (!empty($public_types)) {
            $fallback_posts = get_posts([
                'post_type'           => array_values($public_types),
                'post_status'         => 'publish',
                'numberposts'         => 1,
                'orderby'             => 'date',
                'order'               => 'DESC',
                'ignore_sticky_posts' => true,
            ]);

            if (!empty($fallback_posts) && $fallback_posts[0] instanceof \WP_Post) {
                return $fallback_posts[0];
            }
        }

        return self::create_mock_post($target_type);
    }

    /**
     * Check whether a post type is an internal template or system type.
     *
     * @param string $post_type
     * @return bool
     */
    private static function is_excluded_post_type(string $post_type): bool {
        if ($post_type === '') {
            return true;
        }

        $exact_excluded = [
            'elementor_library',
            'elementor-hf',
            'amna_template',
            'wp_template',
            'wp_template_part',
            'wp_navigation',
            'wp_global_styles',
            'nav_menu_item',
            'revision',
            'attachment',
        ];

        if (in_array($post_type, $exact_excluded, true)) {
            return true;
        }

        $prefix_excluded = [
            'amna-theme',
            'amna_theme',
            'amna_',
            'acf-',
            'wp_template',
        ];

        foreach ($prefix_excluded as $prefix) {
            if (str_starts_with($post_type, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get public taxonomy names and labels for a given post's post type.
     *
     * @param \WP_Post|null $post
     * @return array<string, string> Associative array of taxonomy slug => label.
     */
    public static function get_post_taxonomies(?\WP_Post $post): array {
        if (!$post instanceof \WP_Post || empty($post->post_type)) {
            return [];
        }

        $taxonomies = get_object_taxonomies($post->post_type, 'objects');
        if (empty($taxonomies) || !is_array($taxonomies)) {
            return [];
        }

        $result = [];
        foreach ($taxonomies as $taxonomy) {
            if (!$taxonomy instanceof \WP_Taxonomy) {
                continue;
            }
            if (!$taxonomy->public || $taxonomy->name === 'post_format') {
                continue;
            }
            $result[$taxonomy->name] = !empty($taxonomy->label)
                ? $taxonomy->label
                : $taxonomy->name;
        }

        return $result;
    }

    /**
     * Get the uppercase first 2 characters of an author's name.
     *
     * @param string $name
     * @return string
     */
    public static function get_author_initials(string $name): string {
        $name = trim($name);
        if ($name === '') {
            return '';
        }

        if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
            return mb_strtoupper(mb_substr($name, 0, 2, 'UTF-8'), 'UTF-8');
        }

        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Create a temporary mock WP_Post object for Elementor editor preview.
     *
     * @param string $post_type
     * @return \WP_Post
     */
    private static function create_mock_post(string $post_type = 'post'): \WP_Post {
        $now     = current_time('mysql');
        $now_gmt = current_time('mysql', true);

        $author_id = get_current_user_id();
        if (!$author_id) {
            $users = get_users(['fields' => 'ID', 'number' => 1]);
            $author_id = !empty($users) ? (int) $users[0] : 1;
        }

        $mock_content = implode("\n\n", [
            '<p>' . esc_html__('Modern editorial websites rely on clear typographic hierarchy, scannable sections, and modular components that adapt cleanly across devices.', 'advanced-elementor-addon') . '</p>',
            '<h2>' . esc_html__('Structuring Long-Form Content', 'advanced-elementor-addon') . '</h2>',
            '<p>' . esc_html__('Breaking articles into logical sections with descriptive headings helps readers navigate complex topics quickly and improves overall engagement.', 'advanced-elementor-addon') . '</p>',
            '<h3>' . esc_html__('Using Clear Section Headings', 'advanced-elementor-addon') . '</h3>',
            '<p>' . esc_html__('Consistent heading levels create an automatic outline for table of contents navigation and assistive technologies alike.', 'advanced-elementor-addon') . '</p>',
            '<h2>' . esc_html__('Designing Reusable Blog Components', 'advanced-elementor-addon') . '</h2>',
            '<p>' . esc_html__('Separating featured media, author attribution, reading time, and social sharing into dedicated widgets gives designers full control over single-post templates and loop cards.', 'advanced-elementor-addon') . '</p>',
        ]);

        return new \WP_Post((object) [
            'ID'                => -101,
            'post_author'       => $author_id,
            'post_date'         => $now,
            'post_date_gmt'     => $now_gmt,
            'post_modified'     => $now,
            'post_modified_gmt' => $now_gmt,
            'post_title'        => __('Sample Blog Article: Designing Modern Editorial Layouts', 'advanced-elementor-addon'),
            'post_excerpt'      => __('Explore practical layout patterns, typography scales, and modular Elementor components for modern editorial pages.', 'advanced-elementor-addon'),
            'post_content'      => $mock_content,
            'post_status'       => 'publish',
            'post_type'         => $post_type,
            'post_name'         => 'sample-blog-article',
            'comment_status'    => 'open',
            'ping_status'       => 'open',
            'filter'            => 'raw',
        ]);
    }
}
