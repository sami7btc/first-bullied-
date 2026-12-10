<?php
defined( 'ABSPATH' ) || exit;
$search = wajhat_catalog_input( 'design_search' );
if ( ! is_shop() || '' === $search ) {
	return;
}
$matches = get_terms( [
	'taxonomy' => 'product_cat',
	'hide_empty' => false,
	'name__like' => $search,
	'number' => 8,
] );
if ( ! $matches || is_wp_error( $matches ) ) {
	return;
}
$links = [];
foreach ( $matches as $match ) {
	$url = get_term_link( $match );
	if ( ! is_wp_error( $url ) ) {
		$links[] = [ 'label' => wajhat_occasion_label( $match ), 'url' => $url, 'active' => false ];
	}
}
if ( ! $links ) {
	return;
}
?>
<nav class="wajhat-catalog__matches" aria-label="مناسبات تطابق بحثك">
	<p>مناسبات تطابق بحثك</p>
	<ul class="wajhat-catalog__categories"><?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => $links ] ); ?></ul>
</nav>
