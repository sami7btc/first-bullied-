<?php
defined( 'ABSPATH' ) || exit;

function wajhat_favorites_url() {
	return add_query_arg( 'wajhat_favorites', '1', home_url( '/' ) );
}

function wajhat_is_favorites() {
	return class_exists( 'WooCommerce' ) && isset( $_GET['wajhat_favorites'] ) && '1' === $_GET['wajhat_favorites'];
}

add_action( 'template_redirect', function () {
	if ( ! wajhat_is_favorites() ) {
		return;
	}
	status_header( 200 );
	header( 'X-Robots-Tag: noindex, follow' );
	get_template_part( 'template-parts/catalog/favorites' );
	exit;
}, 0 );

add_action( 'rest_api_init', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	register_rest_route( 'wajhat-store/v1', '/favorites', [
		'methods'             => WP_REST_Server::READABLE,
		'permission_callback' => '__return_true',
		'callback'            => static function ( WP_REST_Request $request ) {
			$list = $request->get_param( 'ids' );
			if ( ! is_string( $list ) || ! preg_match( '/\A[1-9][0-9]{0,14}(?:,[1-9][0-9]{0,14}){0,59}\z/', $list ) ) {
				return new WP_Error( 'invalid_ids', 'قائمة التصاميم غير صالحة.', [ 'status' => 400 ] );
			}
			$ids = array_values( array_unique( array_map( 'absint', explode( ',', $list ) ) ) );
			$products = wc_get_products( [ 'include' => $ids, 'limit' => count( $ids ), 'status' => 'publish' ] );
			$cards = [];
			foreach ( $products as $product ) {
				if ( ! in_array( $product->get_catalog_visibility(), [ 'visible', 'catalog' ], true )
					|| '' !== get_post_field( 'post_password', $product->get_id() )
					|| ! $product->is_visible() ) {
					continue;
				}
				ob_start();
				get_template_part( 'template-parts/catalog/product-card', null, [ 'product' => $product ] );
				$cards[ $product->get_id() ] = ob_get_clean();
			}
			$html = '';
			$shown = [];
			foreach ( $ids as $id ) {
				if ( ! empty( $cards[ $id ] ) ) {
					$html .= $cards[ $id ];
					$shown[] = $id;
				}
			}
			return rest_ensure_response( [ 'html' => $html, 'ids' => $shown ] );
		},
	] );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$filename = '/assets/js/favorites.js';
	wp_enqueue_script( 'wajhat-favorites', get_stylesheet_directory_uri() . $filename, [], (string) filemtime( get_stylesheet_directory() . $filename ), true );
	wp_add_inline_script( 'wajhat-favorites', 'window.wajhatFavorites = ' . wp_json_encode( [
		'endpoint' => rest_url( 'wajhat-store/v1/favorites' ),
		'page'     => wajhat_favorites_url(),
	] ) . ';', 'before' );
} );
