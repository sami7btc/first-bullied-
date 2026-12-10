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
