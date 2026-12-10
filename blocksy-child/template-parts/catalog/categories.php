<?php
defined( 'ABSPATH' ) || exit;
$category = $args['category'];
$parent = $category && $category->parent ? get_term( $category->parent, 'product_cat' ) : $category;
$parent_url = $parent instanceof WP_Term ? get_term_link( $parent ) : null;
$items = $parent instanceof WP_Term ? wajhat_occasion_children( $parent->term_id ) : wajhat_occasion_links();
$children = $category && $category->parent ? wajhat_occasion_children( $category->term_id ) : [];
$has_parent = $parent_url && ! is_wp_error( $parent_url );
if ( ! $items && ! $has_parent ) {
	return;
}
?>
<div class="wajhat-catalog__discovery">
	<nav aria-label="<?php echo esc_attr( $has_parent ? 'أنواع بطاقات ' . wajhat_occasion_label( $parent ) : 'تصفّح حسب المناسبة' ); ?>">
		<ul class="wajhat-catalog__categories">
			<?php if ( $has_parent ) : ?>
				<li><a href="<?php echo esc_url( $parent_url ); ?>" <?php if ( $category->term_id === $parent->term_id ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( wajhat_is_uncategorized( $parent ) ? wajhat_occasion_label( $parent ) : 'كل ' . $parent->name ); ?></a></li>
			<?php else : ?>
				<li><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>" <?php if ( is_shop() && ! wajhat_catalog_selected( 'occasion' ) ) : ?>aria-current="page"<?php endif; ?>>الكل</a></li>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => $items ] ); ?>
		</ul>
	</nav>
	<?php if ( $children ) : ?>
		<nav aria-label="<?php echo esc_attr( 'أنواع بطاقات ' . wajhat_occasion_label( $category ) ); ?>">
			<ul class="wajhat-catalog__categories"><?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => $children ] ); ?></ul>
		</nav>
	<?php endif; ?>
</div>
