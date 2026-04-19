<?php

function register_styles(){
    wp_enqueue_style(
        'my-theme',
        get_stylesheet_url()
    );
}

add_action('wp_enque_scripts', 'register_styles');

function get_my_name() {
    return "Albert";
}

?>