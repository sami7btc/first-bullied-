<?php
defined( 'ABSPATH' ) || exit;

function wajhat_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function wajhat_cart_badge() {
	return '<span class="wajhat-header__count--cart" data-wajhat-cart-count>' . esc_html( (string) ( wajhat_cart_count() ?: '' ) ) . '</span>';
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['[data-wajhat-cart-count]'] = wajhat_cart_badge();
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
			$links = [
				[ 'label' => 'الرئيسية', 'url' => home_url( '/' ), 'active' => is_front_page() && ! wajhat_is_favorites() ],
				[ 'label' => 'كيف تعمل؟', 'url' => home_url( '/#how-it-works' ), 'active' => false ],
			];
			$about = wajhat_about_url();
			$privacy = get_privacy_policy_url();
			if ( $about ) {
				$links[] = [ 'label' => 'من نحن وتواصل معنا', 'url' => $about, 'active' => is_page_template( 'page-templates/about-contact.php' ) ];
			}
			if ( $privacy ) {
				$links[] = [ 'label' => 'الخصوصية والشروط', 'url' => $privacy, 'active' => is_privacy_policy() ];
			}
			?>
			<ul>
				<?php foreach ( $links as $link ) : ?>
					<li><a href="<?php echo esc_url( $link['url'] ); ?>" <?php if ( $link['active'] ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $link['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php
		}
		?>
	</nav>
	<?php
}
