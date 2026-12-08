<?php
defined( 'ABSPATH' ) || exit;

function wajhat_catalog_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/#occasions' );
}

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
		} elseif ( 'wajhat_primary' === $location ) {
			?>
			<ul>
				<li><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">التصاميم</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>">كيف تشتغل؟</a></li>
			</ul>
			<?php
		}
		?>
	</nav>
	<?php
}
