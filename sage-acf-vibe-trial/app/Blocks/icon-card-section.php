<?php
/**
 * Icon Card Section Block
 * High-performance ACF block for Sage 11
 */

acf_register_block_type([
    'name' => 'icon-card-section',
    'title' => __('Icon Card Section'),
    'description' => __('A responsive section with icon cards'),
    'render_template' => 'blocks/icon-card-section.blade.php',
    'category' => 'vibe-blocks',
    'icon' => 'grid-view',
    'keywords' => ['icon', 'card', 'features'],
    'supports' => [
        'align' => ['wide', 'full'],
        'anchor' => true,
        'mode' => false,
        'jsx' => true,
    ],
    'enqueue_assets' => function() {
        wp_enqueue_style('vibe-blocks-style', get_template_directory_uri() . '/resources/css/app.css', [], '1.0');
    },
]);

