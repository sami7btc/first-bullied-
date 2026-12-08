<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'wajhat-almunasabat', get_stylesheet_directory() . '/languages' );
	register_nav_menus( [
		'wajhat_primary' => __( 'قائمة واجهة المناسبات', 'wajhat-almunasabat' ),
		'wajhat_footer'  => __( 'روابط التذييل', 'wajhat-almunasabat' ),
	] );
} );
