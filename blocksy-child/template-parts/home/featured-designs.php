<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$query = [
	'status'     => 'publish',
	'visibility' => 'catalog',
	'limit'      => 8,
	'orderby'    => 'date',
	'order'      => 'DESC',
];
$is_visible = static function ( $design ) {
	return $design->is_visible();
};
$designs = array_filter( wc_get_products( $query + [ 'featured' => true ] ), $is_visible );
$heading = 'تصاميم مختارة لك';
if ( ! $designs ) {
	$designs = array_filter( wc_get_products( $query ), $is_visible );
	$heading = 'أحدث التصاميم';
}
if ( ! $designs ) {
	return;
}
?>
<section class="wajhat-container wajhat-section wajhat-featured">
	<h2 class="wajhat-section__title"><?php echo esc_html( $heading ); ?></h2>
	<ul class="wajhat-design-grid">
		<?php foreach ( $designs as $design ) : ?>
			<?php get_template_part( 'template-parts/catalog/product-card', null, [ 'product' => $design ] ); ?>
		<?php endforeach; ?>
	</ul>
	<div class="wajhat-featured__more"><a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">عرض جميع التصاميم</a></div>
</section>
