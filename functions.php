<?php
function hello_child_enqueue_styles()
{
    // Load parent theme style
    wp_enqueue_style(
        'hello-parent-style',
        get_template_directory_uri() . '/style.css'
    );
    // Load child custom CSS
    wp_enqueue_style(
        'hello-child-style',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array('hello-parent-style'), // dependency
        filemtime(get_stylesheet_directory() . '/assets/css/main.css')
    );
}
add_action('wp_enqueue_scripts', 'hello_child_enqueue_styles');
