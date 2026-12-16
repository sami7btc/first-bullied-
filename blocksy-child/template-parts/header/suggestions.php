<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
?>
<template data-wajhat-suggestions data-source="<?php echo esc_url( rest_url( 'wajhat-store/v1/suggestions' ) ); ?>">
	<?php foreach ( wajhat_occasion_links() as $group ) : ?>
		<?php foreach ( array_merge( [ $group ], wajhat_occasion_children( $group['term']->term_id ) ) as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span><small>مناسبة</small></a>
		<?php endforeach; ?>
	<?php endforeach; ?>
</template>
