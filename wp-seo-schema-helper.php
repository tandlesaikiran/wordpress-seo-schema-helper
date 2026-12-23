<?php
/**
 * Plugin Name: WP SEO Schema Helper
 * Description: Lightweight JSON-LD Organization and WebSite schema output for Technical SEO.
 * Version: 1.0.0
 * Author: Tandle Saikiran
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => is_front_page() ? 'WebSite' : 'WebPage',
        'name'     => get_bloginfo('name'),
        'url'      => is_front_page() ? home_url('/') : get_permalink(),
        'description' => get_bloginfo('description'),
    ];

    echo "\n" . '<script type="application/ld+json">'
        . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . '</script>' . "\n";
}, 20);
