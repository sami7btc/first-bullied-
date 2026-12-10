<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_url() {
	$archive = post_type_exists( 'product' ) ? get_post_type_archive_link( 'product' ) : false;
	return $archive ?: home_url( '/#occasions' );
}

function wajhat_catalog_route_fields( $url ) {
	parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $route );
	if ( 'product' === ( $route['post_type'] ?? '' ) ) {
		echo '<input type="hidden" name="post_type" value="product">';
	} elseif ( ! empty( $route['page_id'] ) ) {
		echo '<input type="hidden" name="page_id" value="' . esc_attr( absint( $route['page_id'] ) ) . '">';
	}
}
