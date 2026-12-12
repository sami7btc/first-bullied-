<?php
defined( 'ABSPATH' ) || exit;
$popular = [];
foreach ( array_slice( wajhat_occasion_links(), 0, 5 ) as $occasion ) {
	$children = wajhat_occasion_children( $occasion['term']->term_id );
	$popular[] = $children[0] ?? $occasion;
}
if ( ! $popular ) {
	return;
}
?>
<nav class="wajhat-home-types wajhat-container" aria-label="اختصارات أنواع البطاقات">
	<ul><?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => $popular ] ); ?></ul>
	<a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">كل التصاميم <span aria-hidden="true">←</span></a>
</nav>
