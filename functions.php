


<?php

function landingseguros_cargar_recursos() {

    $css_path = get_stylesheet_directory() . '/assets/css/main.css';
    $js_path  = get_stylesheet_directory() . '/assets/js/main.js';

    wp_enqueue_style(
        'landingseguros-estilos',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array(),
        file_exists($css_path) ? filemtime($css_path) : '1.0'
    );

    wp_enqueue_script(
        'landingseguros-scripts',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array(),
        file_exists($js_path) ? filemtime($js_path) : '1.0',
        true
    );

}

add_action('wp_enqueue_scripts', 'landingseguros_cargar_recursos');


