<?php
defined( 'ABSPATH' ) || exit;

function pagani_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption' ] );
}
add_action( 'after_setup_theme', 'pagani_setup' );

function pagani_enqueue() {
	wp_enqueue_style(
		'pagani-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Raleway:wght@300;400;600&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'pagani-style',
		get_stylesheet_uri(),
		[ 'pagani-fonts' ],
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'pagani_enqueue' );
