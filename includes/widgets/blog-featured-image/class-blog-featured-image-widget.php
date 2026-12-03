<?php
namespace AdvancedElementorAddon\Pro;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit;
}

class Blog_Featured_Image_Widget extends Widget_Base {

    public function get_name() {
        return 'aeo_blog_featured_image';
    }

    public function get_title() {
        return esc_html__('Featured Image', 'advanced-elementor-addon');
    }

    public function get_description() {
        return esc_html__('Display the current post featured image with aspect ratio, hover zoom/filters, caption, and fallback support.', 'advanced-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-featured-image';
    }

    public function get_categories() {
        return ['aeo-blog'];
    }

    public function get_style_depends() {
        return ['aeo-blog-featured-image'];
    }

    protected function register_controls() {
        /*
        |--------------------------------------------------------------------------
        | CONTENT TAB: IMAGE SETTINGS
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_image',
            [
                'label' => esc_html__('Featured Image', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'    => 'image',
                'default' => 'large',
            ]
        );

        $this->add_responsive_control(
            'aspect_ratio',
            [
                'label'   => esc_html__('Aspect Ratio', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    ''       => esc_html__('Original', 'advanced-elementor-addon'),
                    '16/9'   => '16:9',
                    '4/3'    => '4:3',
                    '3/2'    => '3:2',
                    '1/1'    => '1:1 (Square)',
                    '4/5'    => '4:5',
                    '9/16'   => '9:16',
                    'custom' => esc_html__('Custom', 'advanced-elementor-addon'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-media' => 'aspect-ratio: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_aspect_ratio',
            [
                'label'       => esc_html__('Custom Aspect Ratio', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => '16/10',
                'description' => esc_html__('Enter ratio like 16/10 or 2.35/1.', 'advanced-elementor-addon'),
                'condition'   => [
                    'aspect_ratio' => 'custom',
                ],
                'selectors'   => [
                    '{{WRAPPER}} .aeo-bfi-media' => 'aspect-ratio: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'object_fit',
            [
                'label'     => esc_html__('Object Fit', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'cover',
                'options'   => [
                    'cover'      => esc_html__('Cover', 'advanced-elementor-addon'),
                    'contain'    => esc_html__('Contain', 'advanced-elementor-addon'),
                    'fill'       => esc_html__('Fill', 'advanced-elementor-addon'),
                    'none'       => esc_html__('None', 'advanced-elementor-addon'),
                    'scale-down' => esc_html__('Scale Down', 'advanced-elementor-addon'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'object_position',
            [
                'label'     => esc_html__('Object Position', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'center center',
                'options'   => [
                    'center center' => esc_html__('Center Center', 'advanced-elementor-addon'),
                    'center top'    => esc_html__('Center Top', 'advanced-elementor-addon'),
                    'center bottom' => esc_html__('Center Bottom', 'advanced-elementor-addon'),
                    'left center'   => esc_html__('Left Center', 'advanced-elementor-addon'),
                    'right center'  => esc_html__('Right Center', 'advanced-elementor-addon'),
                    'left top'      => esc_html__('Left Top', 'advanced-elementor-addon'),
                    'right top'     => esc_html__('Right Top', 'advanced-elementor-addon'),
                    'left bottom'   => esc_html__('Left Bottom', 'advanced-elementor-addon'),
                    'right bottom'  => esc_html__('Right Bottom', 'advanced-elementor-addon'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-img' => 'object-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_to',
            [
                'label'   => esc_html__('Link', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'  => esc_html__('None', 'advanced-elementor-addon'),
                    'post'  => esc_html__('Post', 'advanced-elementor-addon'),
                    'media' => esc_html__('Media File', 'advanced-elementor-addon'),
                ],
            ]
        );

        $this->add_control(
            'open_new_tab',
            [
                'label'        => esc_html__('Open in New Tab', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'link_to!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'show_caption',
            [
                'label'        => esc_html__('Show Caption', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('Hide', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'caption_source',
            [
                'label'     => esc_html__('Caption Source', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'attachment',
                'options'   => [
                    'attachment' => esc_html__('Attachment Caption', 'advanced-elementor-addon'),
                    'post_title' => esc_html__('Post Title', 'advanced-elementor-addon'),
                ],
                'condition' => [
                    'show_caption' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'fallback_image',
            [
                'label'       => esc_html__('Fallback Placeholder Image', 'advanced-elementor-addon'),
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('Displayed when the current post has no featured image.', 'advanced-elementor-addon'),
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: IMAGE
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => esc_html__('Image', 'advanced-elementor-addon'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'width',
            [
                'label'      => esc_html__('Width', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw'],
                'range'      => [
                    '%'  => ['min' => 1, 'max' => 100],
                    'px' => ['min' => 20, 'max' => 1600],
                    'vw' => ['min' => 1, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-figure' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'max_width',
            [
                'label'      => esc_html__('Max Width', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw'],
                'range'      => [
                    '%'  => ['min' => 1, 'max' => 100],
                    'px' => ['min' => 20, 'max' => 1600],
                    'vw' => ['min' => 1, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-figure' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label'      => esc_html__('Height', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh', 'em'],
                'range'      => [
                    'px' => ['min' => 40, 'max' => 1200],
                    'vh' => ['min' => 5, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-media' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_image_effects');

        $this->start_controls_tab(
            'tab_image_normal',
            [
                'label' => esc_html__('Normal', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'opacity',
            [
                'label'     => esc_html__('Opacity', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => ['min' => 0, 'max' => 1, 'step' => 0.05],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} .aeo-bfi-img',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .aeo-bfi-figure',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_image_hover',
            [
                'label' => esc_html__('Hover', 'advanced-elementor-addon'),
            ]
        );

        $this->add_control(
            'opacity_hover',
            [
                'label'     => esc_html__('Opacity', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => ['min' => 0, 'max' => 1, 'step' => 0.05],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-figure:hover .aeo-bfi-img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'enable_hover_zoom',
            [
                'label'        => esc_html__('Hover Zoom', 'advanced-elementor-addon'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'advanced-elementor-addon'),
                'label_off'    => esc_html__('No', 'advanced-elementor-addon'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'hover_zoom',
            [
                'label'     => esc_html__('Hover Zoom Scale', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => ['min' => 1, 'max' => 1.5, 'step' => 0.02],
                ],
                'default'   => [
                    'size' => 1.05,
                ],
                'condition' => [
                    'enable_hover_zoom' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-figure:hover .aeo-bfi-img' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters_hover',
                'selector' => '{{WRAPPER}} .aeo-bfi-figure:hover .aeo-bfi-img',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'image_box_shadow_hover',
                'selector' => '{{WRAPPER}} .aeo-bfi-figure:hover',
            ]
        );

        $this->add_control(
            'transition_duration',
            [
                'label'     => esc_html__('Transition Duration (ms)', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => ['min' => 0, 'max' => 2000, 'step' => 50],
                ],
                'default'   => [
                    'size' => 350,
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-img, {{WRAPPER}} .aeo-bfi-figure' => 'transition-duration: {{SIZE}}ms;',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
            'image_bg_color',
            [
                'label'     => esc_html__('Box Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-figure' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'selector' => '{{WRAPPER}} .aeo-bfi-figure',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-figure' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .aeo-bfi-media'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-figure' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label'      => esc_html__('Margin', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /*
        |--------------------------------------------------------------------------
        | STYLE TAB: CAPTION
        |--------------------------------------------------------------------------
        */
        $this->start_controls_section(
            'section_style_caption',
            [
                'label'     => esc_html__('Caption', 'advanced-elementor-addon'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_caption' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'caption_align',
            [
                'label'   => esc_html__('Alignment', 'advanced-elementor-addon'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'advanced-elementor-addon'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-caption' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'caption_color',
            [
                'label'     => esc_html__('Text Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-caption' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'caption_bg_color',
            [
                'label'     => esc_html__('Background Color', 'advanced-elementor-addon'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .aeo-bfi-caption' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'caption_typography',
                'selector' => '{{WRAPPER}} .aeo-bfi-caption',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'     => 'caption_text_shadow',
                'selector' => '{{WRAPPER}} .aeo-bfi-caption',
            ]
        );

        $this->add_responsive_control(
            'caption_padding',
            [
                'label'      => esc_html__('Padding', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'caption_spacing',
            [
                'label'      => esc_html__('Top Spacing', 'advanced-elementor-addon'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .aeo-bfi-caption' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post     = Loop_Post_Helper::get_current_post();

        if (!$post instanceof \WP_Post) {
            return;
        }

        $size          = !empty($settings['image_size']) ? $settings['image_size'] : 'large';
        $thumbnail_id  = ($post->ID > 0) ? (int) get_post_thumbnail_id($post->ID) : 0;
        $image_url     = '';
        $image_alt     = $post->post_title;
        $caption_text  = '';
        $media_url     = '';

        if ($thumbnail_id > 0) {
            if ('custom' === $size) {
                $image_url = Group_Control_Image_Size::get_attachment_image_src($thumbnail_id, 'image', $settings);
            } else {
                $src = wp_get_attachment_image_src($thumbnail_id, $size);
                $image_url = !empty($src[0]) ? $src[0] : '';
            }
            $media_url = wp_get_attachment_url($thumbnail_id) ?: $image_url;
            $alt_meta  = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
            if (!empty($alt_meta)) {
                $image_alt = $alt_meta;
            }
            $caption_text = wp_get_attachment_caption($thumbnail_id) ?: '';
        } elseif (!empty($settings['fallback_image']['id'])) {
            $fallback_id = (int) $settings['fallback_image']['id'];
            if ('custom' === $size) {
                $image_url = Group_Control_Image_Size::get_attachment_image_src($fallback_id, 'image', $settings);
            } else {
                $src = wp_get_attachment_image_src($fallback_id, $size);
                $image_url = !empty($src[0]) ? $src[0] : '';
            }
            $media_url = wp_get_attachment_url($fallback_id) ?: $image_url;
        } elseif (!empty($settings['fallback_image']['url'])) {
            $image_url = $settings['fallback_image']['url'];
            $media_url = $image_url;
        } elseif (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
            $image_url = Utils::get_placeholder_image_src();
            $media_url = $image_url;
        }

        if (empty($image_url)) {
            return;
        }

        if ('yes' === ($settings['show_caption'] ?? '') && 'post_title' === ($settings['caption_source'] ?? 'attachment')) {
            $caption_text = get_the_title($post);
        }

        $link_to  = $settings['link_to'] ?? 'none';
        $link_url = '';
        if ('post' === $link_to) {
            $link_url = ($post->ID > 0) ? get_permalink($post) : home_url('/');
        } elseif ('media' === $link_to) {
            $link_url = $media_url;
        }

        $target_attr = ('yes' === ($settings['open_new_tab'] ?? '')) ? ' target="_blank" rel="noopener noreferrer"' : '';

        echo '<div class="aeo-bfi-wrapper">';
        echo '<figure class="aeo-bfi-figure">';
        echo '<div class="aeo-bfi-media">';

        $img_html = sprintf(
            '<img class="aeo-bfi-img" src="%s" alt="%s" loading="lazy" />',
            esc_url($image_url),
            esc_attr($image_alt)
        );

        if (!empty($link_url)) {
            echo '<a class="aeo-bfi-link" href="' . esc_url($link_url) . '"' . $target_attr . '>' . $img_html . '</a>';
        } else {
            echo $img_html;
        }

        echo '</div>';

        if ('yes' === ($settings['show_caption'] ?? '') && '' !== $caption_text) {
            echo '<figcaption class="aeo-bfi-caption">' . esc_html($caption_text) . '</figcaption>';
        }

        echo '</figure>';
        echo '</div>';
    }
}
