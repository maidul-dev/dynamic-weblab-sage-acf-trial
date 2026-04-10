<?php
/**
 * Dynamic Post Grid Block
 * REST API-powered infinite scroll grid
 */

acf_register_block_type([
    'name' => 'dynamic-post-grid',
    'title' => __('Dynamic Post Grid'),
    'description' => __('Infinite scroll post grid with filtering'),
    'render_template' => 'blocks/dynamic-post-grid.blade.php',
    'category' => 'vibe-blocks',
    'icon' => 'grid-view',
    'keywords' => ['posts', 'grid', 'blog'],
    'supports' => [
        'align' => ['wide', 'full'],
        'anchor' => true,
        'mode' => false,
        'jsx' => true,
    ],
    'enqueue_assets' => function() {
        wp_enqueue_style('vibe-blocks-style', get_template_directory_uri() . '/resources/css/app.css', [], '1.0');
        wp_enqueue_script('post-grid-js', get_template_directory_uri() . '/resources/js/post-grid.js', ['jquery'], '1.0', true);
        wp_localize_script('post-grid-js', 'vibeGrid', [
            'ajax_url' => rest_url('vibe/v1/posts'),
            'nonce' => wp_create_nonce('wp_rest'),
        ]);
    },
    'attributes' => [
        'posts_per_page' => [
            'type' => 'number',
            'default' => 12,
        ],
        'total_pages' => [
            'type' => 'number',
            'default' => 5,
        ],
    ],
]);

