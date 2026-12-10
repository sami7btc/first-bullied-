<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$designs = wc_get_products( [
	'status'     => 'publish',
	'featured'   => true,
	'visibility' => 'visible',
	'limit'      => 8,
] );
if ( ! $designs ) {
	return;
}
?>
<section class="wajhat-container wajhat-section wajhat-featured">
	<h2 class="wajhat-section__title">تصاميم مختارة لك</h2>
	<ul class="wajhat-design-grid">
		<?php foreach ( $designs as $design ) : ?>
			<?php get_template_part( 'template-parts/catalog/product-card', null, [ 'product' => $design ] ); ?>
		<?php endforeach; ?>
	</ul>
	<div class="wajhat-featured__more"><a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">عرض جميع التصاميم</a></div>
</section>
