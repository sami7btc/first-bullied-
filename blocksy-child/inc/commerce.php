<?php
defined( 'ABSPATH' ) || exit;

function wajhat_commerce_page() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return '';
	}
	if ( is_cart() ) {
		return 'cart';
	}
	if ( is_checkout() ) {
		return 'checkout';
	}
	return is_account_page() ? 'account' : '';
}

add_filter( 'body_class', function ( $classes ) {
	$page = wajhat_commerce_page();
	if ( $page ) {
		$classes[] = 'wajhat-commerce';
		$classes[] = 'wajhat-commerce--' . $page;
	}
	return $classes;
} );

add_filter( 'the_content', function ( $content ) {
	$page = wajhat_commerce_page();
	if ( ! in_the_loop() || ! is_main_query() || get_the_ID() !== get_queried_object_id()
		|| ! in_array( $page, [ 'cart', 'checkout' ], true ) || is_wc_endpoint_url() ) {
		return $content;
	}
	ob_start();
	get_template_part( 'template-parts/commerce/steps', null, [ 'page' => $page ] );
	return ob_get_clean() . $content;
}, 20 );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$labels = [
		'dashboard'       => 'نظرة عامة',
		'orders'          => 'طلباتي',
		'downloads'       => 'التنزيلات',
		'edit-address'    => 'العناوين',
		'payment-methods' => 'طرق الدفع',
		'edit-account'    => 'بيانات الحساب',
		'customer-logout' => 'تسجيل الخروج',
	];
	return array_replace( $items, array_intersect_key( $labels, $items ) );
} );

add_action( 'woocommerce_account_dashboard', function () {
	get_template_part( 'template-parts/commerce/account-shortcuts' );
} );
