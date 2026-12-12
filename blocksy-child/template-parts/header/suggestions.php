<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$latest = wc_get_products( [ 'limit' => 12, 'status' => 'publish', 'visibility' => 'visible', 'orderby' => 'date' ] );
?>
<template data-wajhat-suggestions>
	<?php foreach ( $latest as $design ) : ?>
		<?php if ( $design->get_catalog_visibility() !== 'visible' || ! $design->is_visible() || post_password_required( $design->get_id() ) ) { continue; } ?>
		<a href="<?php echo esc_url( $design->get_permalink() ); ?>">
			<?php echo wp_kses_post( $design->get_image( 'thumbnail', [ 'alt' => '' ] ) ); ?>
			<span><?php echo esc_html( $design->get_name() ); ?></span>
			<small>تصميم</small>
		</a>
	<?php endforeach; ?>
	<?php foreach ( wajhat_occasion_links() as $group ) : ?>
		<?php foreach ( array_merge( [ $group ], wajhat_occasion_children( $group['term']->term_id ) ) as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span><small>مناسبة</small></a>
		<?php endforeach; ?>
	<?php endforeach; ?>
</template>
