<?php
/**
 * FJP Tema Hijo
 */
function fjp_enqueue_styles() {
    wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'fjp_enqueue_styles' );
