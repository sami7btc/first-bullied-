<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'wajhat-almunasabat', get_stylesheet_directory() . '/languages' );
	register_nav_menus( [
		'wajhat_primary' => __( 'قائمة واجهة المناسبات', 'wajhat-almunasabat' ),
		'wajhat_footer'  => __( 'روابط التذييل', 'wajhat-almunasabat' ),
	] );
} );

// Use the brand icon until the store owner selects a custom WordPress icon.
add_filter( 'get_site_icon_url', function ( $url ) {
	return $url ?: get_stylesheet_directory_uri() . '/assets/brand/wajhat-seal-512.png';
} );
