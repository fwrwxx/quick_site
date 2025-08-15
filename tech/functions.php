<?php
function tech_enqueue_styles() {
    wp_enqueue_style('tech-tailwind', get_template_directory_uri() . '/dist/style.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'tech_enqueue_styles');
