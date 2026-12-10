<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_url() {
	$archive = post_type_exists( 'product' ) ? get_post_type_archive_link( 'product' ) : false;
	return $archive ?: home_url( '/#occasions' );
}

function wajhat_catalog_route_fields( $url ) {
	parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $route );
	foreach ( [ 'post_type', 'page_id', 'product_cat', 'product_tag', 'taxonomy', 'term' ] as $key ) {
		if ( isset( $route[ $key ] ) && is_scalar( $route[ $key ] ) ) {
			echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $route[ $key ] ) . '">';
		}
	}
}
