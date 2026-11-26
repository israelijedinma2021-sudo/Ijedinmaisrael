<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'david-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Public+Sans:wght@400;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'david-style', get_stylesheet_uri(), array( 'david-fonts' ), wp_get_theme()->get( 'Version' ) );
} );

add_action( 'wp_head', function () {
	if ( is_front_page() ) {
		echo '<meta name="description" content="Portfolio of Egbokwu David Chimmapka, web developer. Contact: bestdavid597@gmail.com.">' . "\n";
	}
}, 1 );
