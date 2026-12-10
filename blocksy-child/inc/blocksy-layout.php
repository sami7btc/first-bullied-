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

function wajhat_has_catalog_layout() {
	return did_action( 'wp' ) && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
}

add_filter( 'blocksy:hero:custom-source', function ( $source ) {
	return wajhat_has_catalog_layout() ? false : $source;
} );

add_filter( 'blocksy:vertical-spacing:components', function ( $spacing ) {
	return wajhat_has_catalog_layout() ? [] : $spacing;
} );

add_filter( 'nav_menu_item_id', function ( $id, $item, $args ) {
	return in_array( $args->theme_location ?? '', [ 'wajhat_primary', 'wajhat_footer' ], true ) ? '' : $id;
}, 10, 3 );
