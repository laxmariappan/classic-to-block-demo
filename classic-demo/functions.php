<?php

add_theme_support( 'title-tag' );

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'classic-demo', get_stylesheet_uri() );
} );

register_nav_menus( [ 'primary' => 'Primary Menu' ] );
