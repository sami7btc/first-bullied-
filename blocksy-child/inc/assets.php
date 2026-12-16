<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$styles = [ 'tokens', 'base', 'header', 'occasion-navigation', 'footer', 'discovery' ];
	if ( is_front_page() ) {
		$styles[] = 'home';
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$styles[] = 'product';
	}

	if ( class_exists( 'WooCommerce' ) ) {
		$styles[] = 'catalog';
		if ( is_shop() || is_product_taxonomy() ) {
			$script = '/assets/js/catalog.js';
			wp_enqueue_script( 'wajhat-catalog', get_stylesheet_directory_uri() . $script, [], (string) filemtime( get_stylesheet_directory() . $script ), true );
		}
	}

	$commerce = wajhat_commerce_page();
	if ( $commerce ) {
		$styles[] = 'commerce';
		if ( 'account' === $commerce ) {
			$styles[] = 'account';
			$styles[] = 'customer';
		}
	}

	if ( is_page_template( [ 'page-templates/about-contact.php', 'page-templates/privacy-terms.php' ] ) ) {
		$styles[] = 'info';
	}

	if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}

	$styles[] = 'storefront';
	$styles[] = 'collection';
	if ( is_front_page() || ( function_exists( 'is_product' ) && is_product() ) ) {
		$path = '/assets/js/demo-handoff.js';
		wp_enqueue_script( 'wajhat-demo-handoff', get_stylesheet_directory_uri() . $path, [], (string) filemtime( get_stylesheet_directory() . $path ), true );
	}
	foreach ( [ 'suggestions', 'quick-view' ] as $feature ) {
		$path = '/assets/js/' . $feature . '.js';
		wp_enqueue_script( 'wajhat-' . $feature, get_stylesheet_directory_uri() . $path, [], (string) filemtime( get_stylesheet_directory() . $path ), true );
	}
	$script = '/assets/js/storefront.js';
	wp_enqueue_script( 'wajhat-storefront', get_stylesheet_directory_uri() . $script, [], (string) filemtime( get_stylesheet_directory() . $script ), true );

	$dependencies = [];
	foreach ( $styles as $style ) {
		$file = '/assets/css/' . $style . '.css';
		$handle = 'wajhat-' . $style;
		wp_enqueue_style( $handle, get_stylesheet_directory_uri() . $file, $dependencies, (string) filemtime( get_stylesheet_directory() . $file ) );
		$dependencies = [ $handle ];
	}
}, 20 );
