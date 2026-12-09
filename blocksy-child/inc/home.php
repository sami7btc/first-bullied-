<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_url() {
	return post_type_exists( 'product' ) ? get_post_type_archive_link( 'product' ) : home_url( '/#occasions' );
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
				<?php if ( 'wajhat_footer' === $location ) : ?>
					<?php if ( wajhat_about_url() ) : ?><li><a href="<?php echo esc_url( wajhat_about_url() ); ?>">من نحن وتواصل معنا</a></li><?php endif; ?>
					<?php if ( get_privacy_policy_url() ) : ?><li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">سياسة الخصوصية</a></li><?php endif; ?>
				<?php endif; ?>
			</ul>
			<?php
		}
		?>
	</nav>
	<?php
}
