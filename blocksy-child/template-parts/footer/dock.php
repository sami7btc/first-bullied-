<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'is_shop' ) || is_checkout() || is_cart() || is_product() ) {
	return;
}
$saved = wajhat_is_favorites();
$links = [
	[ 'الرئيسية', home_url( '/' ), is_front_page() && ! $saved, 'M3 10 12 3 21 10V21H15V14H9V21H3Z' ],
	[ 'التصاميم', wajhat_catalog_url(), is_shop() || is_product_taxonomy(), 'M3 3H10V10H3Z M14 3H21V10H14Z M3 14H10V21H3Z M14 14H21V21H14Z' ],
	[ 'المفضلة', wajhat_favorites_url(), $saved, 'M12 21C-7 9 6 -2 12 7C18 -2 31 9 12 21Z' ],
	[ 'السلة', wc_get_cart_url(), false, 'M4 8H20L21 21H3Z M8 10V7A4 4 0 0 1 16 7V10' ],
	[ 'حسابي', wc_get_page_permalink( 'myaccount' ), is_account_page(), 'M8 7A4 4 0 1 0 16 7A4 4 0 1 0 8 7 M4 21C4 12 20 12 20 21Z' ],
];
?>
<nav class="wajhat-dock" aria-label="التنقل السريع">
	<?php foreach ( $links as [ $label, $url, $current, $path ] ) : ?>
		<a href="<?php echo esc_url( $url ); ?>" <?php if ( $current ) : ?>aria-current="page"<?php endif; ?>>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( $path ); ?>"/></svg>
			<?php echo esc_html( $label ); ?>
		</a>
	<?php endforeach; ?>
</nav>
