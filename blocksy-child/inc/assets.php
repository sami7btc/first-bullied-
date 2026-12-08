<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$styles = [ 'tokens', 'base', 'header', 'footer' ];
	if ( is_front_page() ) {
		$styles[] = 'home';
	}

	$dependencies = [];
	foreach ( $styles as $style ) {
		$file = '/assets/css/' . $style . '.css';
		$handle = 'wajhat-' . $style;
		wp_enqueue_style( $handle, get_stylesheet_directory_uri() . $file, $dependencies, (string) filemtime( get_stylesheet_directory() . $file ) );
		$dependencies = [ $handle ];
	}
}, 20 );
