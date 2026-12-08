<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'blocksy:builder:header:custom-output', function () {
	ob_start();
	get_template_part( 'template-parts/header/header' );
	return ob_get_clean();
} );

add_filter( 'blocksy:builder:footer:custom-output', function () {
	ob_start();
	get_template_part( 'template-parts/footer/footer' );
	return ob_get_clean();
} );

add_filter( 'nav_menu_item_id', function ( $id, $item, $args ) {
	return in_array( $args->theme_location ?? '', [ 'wajhat_primary', 'wajhat_footer' ], true ) ? '' : $id;
}, 10, 3 );
