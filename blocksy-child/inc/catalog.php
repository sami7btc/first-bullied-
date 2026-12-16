<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_facets() {
	return [
		'product_cat' => [ 'key' => 'occasion', 'label' => 'المناسبة' ],
		'pa_style'    => [ 'key' => 'style', 'label' => 'النمط والتصميم' ],
		'pa_theme'    => [ 'key' => 'theme', 'label' => 'موضوع البطاقة' ],
		'pa_color'    => [ 'key' => 'color', 'label' => 'لون البطاقة' ],
		'pa_card_shape' => [ 'key' => 'shape', 'label' => 'شكل البطاقة' ],
	];
}

function wajhat_catalog_input( $key ) {
	$value = $_GET[ $key ] ?? '';
	return is_string( $value ) ? sanitize_text_field( wp_unslash( $value ) ) : '';
}

function wajhat_catalog_selected( $key ) {
	$values = $_GET[ 'wajhat_' . $key ] ?? [];
	if ( ! is_array( $values ) ) {
		return [];
	}
	return array_values( array_filter( array_map( static function ( $value ) {
		return is_string( $value ) ? sanitize_title( wp_unslash( $value ) ) : '';
	}, array_slice( $values, 0, 20 ) ) ) );
}

function wajhat_catalog_sort_options() {
	return [
		'menu_order' => 'الترتيب الافتراضي',
		'date'       => 'الأحدث',
		'popularity' => 'الأكثر طلبًا',
		'rating'     => 'الأعلى تقييمًا',
		'price'      => 'السعر من الأقل',
		'price-desc' => 'السعر من الأعلى',
	];
}

add_action( 'woocommerce_product_query', function ( $query ) {
	$search = wajhat_catalog_input( 'design_search' );
	if ( '' !== $search ) {
		$query->set( 's', $search );
	}

	$tax_query = (array) $query->get( 'tax_query' );
	foreach ( wajhat_catalog_facets() as $taxonomy => $facet ) {
		$terms = wajhat_catalog_selected( $facet['key'] );
		if ( $terms && taxonomy_exists( $taxonomy ) ) {
			$tax_query[] = [
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $terms,
			];
		}
	}
	$query->set( 'tax_query', $tax_query );

	// WooCommerce applies these bounds against its product-price lookup table.
	foreach ( [ 'min_price', 'max_price' ] as $bound ) {
		$value = wajhat_catalog_input( 'wajhat_' . $bound );
		if ( preg_match( '/\A\d{1,7}(?:\.\d{1,2})?\z/', $value ) ) {
			$_GET[ $bound ] = $value;
		}
	}
} );

function wajhat_catalog_filter_url( $base, $skip = '', $value = '' ) {
	$args = [];
	foreach ( [ 'design_search', 'orderby', 'wajhat_min_price', 'wajhat_max_price' ] as $key ) {
		$input = wajhat_catalog_input( $key );
		if ( $key !== $skip && '' !== $input ) {
			$args[ $key ] = $input;
		}
	}
	foreach ( wajhat_catalog_facets() as $facet ) {
		$key = 'wajhat_' . $facet['key'];
		$terms = wajhat_catalog_selected( $facet['key'] );
		if ( $key === $skip ) {
			$terms = '' === $value ? [] : array_values( array_diff( $terms, [ $value ] ) );
		}
		if ( $terms ) {
			$args[ $key ] = array_map( 'rawurldecode', $terms );
		}
	}
	return add_query_arg( urlencode_deep( $args ), $base );
}

add_filter( 'loop_shop_per_page', function ( $count ) {
	return is_shop() || is_product_taxonomy() ? 12 : $count;
} );

add_action( 'woocommerce_before_shop_loop_item', function () {
	global $product;
	if ( $product instanceof WC_Product ) {
		get_template_part( 'template-parts/catalog/favorite-button', null, [ 'product_id' => $product->get_id() ] );
	}
}, 5 );


// Fetch product suggestions only when a visitor uses search.
add_action( 'rest_api_init', static function () {
	if ( ! function_exists( 'wc_get_products' ) ) return;
	register_rest_route( 'wajhat-store/v1', '/suggestions', [
		'methods' => WP_REST_Server::READABLE,
		'permission_callback' => '__return_true',
		'callback' => static function () {
			$results = [];
			foreach ( wc_get_products( [ 'limit' => 60, 'status' => 'publish', 'visibility' => 'visible', 'orderby' => 'date' ] ) as $item ) {
				if ( 'visible' !== $item->get_catalog_visibility() || ! $item->is_visible() || '' !== get_post_field( 'post_password', $item->get_id() ) ) continue;
				$results[] = [
					'name' => $item->get_name(),
					'url' => esc_url_raw( $item->get_permalink() ),
					'image' => wp_get_attachment_image_url( $item->get_image_id(), 'thumbnail' ),
				];
			}
			return rest_ensure_response( $results );
		},
	] );
} );
