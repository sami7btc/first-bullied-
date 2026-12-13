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

function wajhat_home_occasions() {
	$original = [
		'wedding'    => 'دعوات الزواج',
		'graduation' => 'بطاقات التخرج',
		'newborn'    => 'بشارات المواليد',
		'eid'        => 'بطاقات الأعياد',
	];
	$groups = [];
	foreach ( $original as $slug => $label ) {
		$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		$url = $term ? get_term_link( $term ) : '';
		$groups[ $slug ] = [ 'term' => $term, 'label' => $label, 'url' => is_wp_error( $url ) ? '' : $url ];
	}
	foreach ( wajhat_occasion_links() as $occasion ) {
		$slug = $occasion['term']->slug;
		if ( ! isset( $groups[ $slug ] ) ) {
			$groups[ $slug ] = $occasion;
		}
	}
	return $groups;
}

function wajhat_demo_product() {
	if ( ! class_exists( 'Wajhat\Cards\Design' ) ) {
		return null;
	}
	$ids = get_posts( [
		'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids',
		'meta_key' => \Wajhat\Cards\Design::PRODUCT_META,
		'meta_value' => \Wajhat\Cards\Design::ID,
		'posts_per_page' => 10, 'has_password' => false,
	] );
	foreach ( $ids as $id ) {
		$item = wc_get_product( $id );
		if ( \Wajhat\Cards\Design::matches( $item ) && $item->is_visible() && $item->is_purchasable() && $item->is_in_stock() ) {
			return $item;
		}
	}
	return null;
}
