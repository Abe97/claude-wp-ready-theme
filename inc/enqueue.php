<?php
function claude_wp_ready_theme_enqueue() {
  wp_enqueue_style(
    'claude-wp-ready-theme-style',
    get_template_directory_uri() . '/assets/css/main.css',
    [],
    '1.0.0'
  );
  wp_enqueue_script(
    'claude-wp-ready-theme-script',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    '1.0.0',
    true
  );
}
add_action('wp_enqueue_scripts', 'claude_wp_ready_theme_enqueue');
