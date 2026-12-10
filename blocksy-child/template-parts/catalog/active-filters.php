<?php
defined( 'ABSPATH' ) || exit;
$scope = $args['scope'];
$active = [];
foreach ( wajhat_catalog_facets() as $taxonomy => $facet ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		continue;
	}
	foreach ( wajhat_catalog_selected( $facet['key'] ) as $slug ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( $term ) {
			$active[] = [ wajhat_occasion_label( $term ), wajhat_catalog_filter_url( $scope, 'wajhat_' . $facet['key'], $slug ) ];
		}
	}
}
foreach ( [ 'design_search' => 'بحث', 'wajhat_min_price' => 'أقل سعر', 'wajhat_max_price' => 'أعلى سعر' ] as $key => $label ) {
	$value = wajhat_catalog_input( $key );
	if ( '' !== $value ) {
		$active[] = [ $label . ' · ' . $value, wajhat_catalog_filter_url( $scope, $key ) ];
	}
}
if ( ! $active ) {
	return;
}
?>
<ul class="wajhat-catalog__active" aria-label="الفلاتر المطبّقة">
	<?php foreach ( $active as [ $label, $url ] ) : ?>
		<li><a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( 'إزالة فلتر ' . $label ); ?>"><?php echo esc_html( $label ); ?> <span aria-hidden="true">×</span></a></li>
	<?php endforeach; ?>
	<li><a href="<?php echo esc_url( $scope ); ?>">مسح الفلاتر</a></li>
</ul>
