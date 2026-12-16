<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$query = [
	'status'     => 'publish',
	'visibility' => 'catalog',
	'limit'      => 6,
	'orderby'    => 'date',
	'order'      => 'DESC',
];
$visible = static function ( $design ) {
	return $design && $design->is_visible() && ! post_password_required( $design->get_id() );
};
$popular_ids = get_posts( [
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'fields'         => 'ids',
	'posts_per_page' => 8,
	'meta_key'       => 'total_sales',
	'meta_value'     => 0,
	'meta_compare'   => '>',
	'meta_type'      => 'NUMERIC',
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
] );
$popular = array_slice( array_filter( array_map( 'wc_get_product', $popular_ids ), $visible ), 0, 6 );
$heading = 'الأكثر طلبًا';
if ( ! $popular ) {
	$popular = array_filter( wc_get_products( $query + [ 'featured' => true ] ), $visible );
	$heading = 'تصاميم مختارة لك';
}
if ( count( $popular ) < 6 ) {
	$heading = 'تصاميم مختارة لك';
	$fill = array_filter( wc_get_products( $query + [ 'exclude' => array_map( static function ( $item ) { return $item->get_id(); }, $popular ) ] ), $visible );
	$popular = array_slice( array_merge( $popular, $fill ), 0, 6 );
}
$recent = array_filter( wc_get_products( $query + [ 'exclude' => array_map( static function ( $product ) { return $product->get_id(); }, $popular ) ] ), $visible );
foreach ( [ $heading => $popular, 'أحدث التصاميم' => $recent ] as $heading => $designs ) :
	if ( ! $designs ) {
		continue;
	}
?>
<section class="wajhat-container wajhat-section wajhat-featured">
	<div class="wj-shelf"><h2 class="wajhat-section__title"><?php echo esc_html( $heading ); ?></h2><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">عرض الكل ←</a></div>
	<ul class="wajhat-design-grid">
		<?php foreach ( $designs as $design ) : ?>
			<?php get_template_part( 'template-parts/catalog/product-card', null, [ 'product' => $design ] ); ?>
		<?php endforeach; ?>
	</ul>

</section>
<?php endforeach; ?>
