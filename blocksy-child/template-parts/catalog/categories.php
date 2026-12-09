<?php
defined( 'ABSPATH' ) || exit;
$categories = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'number' => 10 ] );
if ( ! $categories || is_wp_error( $categories ) ) {
	return;
}
?>
<nav class="wajhat-catalog__categories" aria-label="تصفّح حسب المناسبة">
	<a href="<?php echo esc_url( wajhat_catalog_url() ); ?>" <?php if ( is_shop() && ! wajhat_catalog_selected( 'occasion' ) ) : ?>aria-current="page"<?php endif; ?>>الكل</a>
	<?php foreach ( $categories as $category ) : ?>
		<?php $link = get_term_link( $category ); ?>
		<?php if ( ! is_wp_error( $link ) ) : ?>
			<a href="<?php echo esc_url( $link ); ?>" <?php if ( is_product_category( $category->term_id ) ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $category->name ); ?></a>
		<?php endif; ?>
	<?php endforeach; ?>
</nav>
