<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) || ! shortcode_exists( 'products' ) ) {
	return;
}
$ids = wc_get_products( [
	'status'     => 'publish',
	'featured'   => true,
	'visibility' => 'visible',
	'limit'      => 8,
	'return'     => 'ids',
] );
if ( ! $ids ) {
	return;
}
?>
<section class="wajhat-container wajhat-section wajhat-featured">
	<h2 class="wajhat-section__title">تصاميم مختارة لك</h2>
	<?php echo do_shortcode( '[products ids="' . implode( ',', array_map( 'absint', $ids ) ) . '" columns="4" orderby="post__in"]' ); ?>
	<div class="wajhat-featured__more"><a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">عرض جميع التصاميم</a></div>
</section>
