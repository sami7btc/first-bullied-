<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/#occasions' );
}

function wajhat_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['.wajhat-header__count'] = '<span class="wajhat-header__count">' . esc_html( (string) wajhat_cart_count() ) . '</span>';
	return $fragments;
} );

function wajhat_menu( $location, $label ) {
	?>
	<nav aria-label="<?php echo esc_attr( $label ); ?>">
		<?php
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu( [
				'theme_location' => $location,
				'container'      => false,
				'fallback_cb'    => false,
			] );
		} else {
			?>
			<ul>
				<li><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">التصاميم</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#occasions' ) ); ?>">المناسبات</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>">كيف تعمل؟</a></li>
			</ul>
			<?php
		}
		?>
	</nav>
	<?php
}
