<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) || ! shortcode_exists( 'products' ) ) {
	return;
}
$ids = wc_get_products( [
	'status'  => 'publish',
	'featured' => true,
	'visibility' => 'visible',
	'limit'   => 4,
	'return'  => 'ids',
] );
if ( empty( $ids ) ) {
	return;
}
?>
<section class="wajhat-container wajhat-section">
	<h2>تصاميم مميزة</h2>
	<?php echo do_shortcode( '[products ids="' . implode( ',', array_map( 'absint', $ids ) ) . '" columns="4" orderby="post__in"]' ); ?>
</section>
