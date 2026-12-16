<?php
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$page_title = is_shop() ? 'جميع التصاميم' : woocommerce_page_title( false );
$shop = wajhat_catalog_url();
$term = is_product_taxonomy() ? get_queried_object() : null;
$category = $term instanceof WP_Term && 'product_cat' === $term->taxonomy ? $term : null;
if ( $category && wajhat_is_uncategorized( $category ) ) {
	$page_title = wajhat_occasion_label( $category );
}
$term_link = $term instanceof WP_Term ? get_term_link( $term ) : null;
$scope = $term_link && ! is_wp_error( $term_link ) ? $term_link : $shop;
?>
<section class="wajhat-catalog wajhat-container" dir="rtl">
	<header class="wajhat-catalog__header">
		<?php if ( $term instanceof WP_Term ) : ?>
			<nav class="wajhat-catalog__breadcrumbs" aria-label="المسار">
				<a href="<?php echo esc_url( $shop ); ?>">جميع التصاميم</a>
				<?php foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor_id ) : ?>
					<?php
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					$ancestor_url = $ancestor instanceof WP_Term ? get_term_link( $ancestor ) : null;
					?>
					<?php if ( $ancestor_url && ! is_wp_error( $ancestor_url ) ) : ?>
						<a href="<?php echo esc_url( $ancestor_url ); ?>"><?php echo esc_html( wajhat_occasion_label( $ancestor ) ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<h1><?php echo esc_html( $page_title ); ?></h1>
		<?php if ( $term instanceof WP_Term && $term->description ) : ?>
			<?php echo wp_kses_post( wpautop( $term->description ) ); ?>
		<?php else : ?>
			<p>اختر دعوتك، وجرّب تفاصيلها قبل الطلب.</p>
		<?php endif; ?>
	</header>
	<?php get_template_part( 'template-parts/catalog/categories', null, [ 'category' => $category ] ); ?>

	<form class="wajhat-catalog__form" action="<?php echo esc_url( $scope ); ?>" method="get">
		<?php
		wajhat_catalog_route_fields( $scope );
		get_template_part( 'template-parts/catalog/tools' );
		get_template_part( 'template-parts/catalog/filters', null, [ 'category' => $category, 'scope' => $scope ] );
		?>
	</form>
	<div class="wajhat-catalog__results">
		<?php get_template_part( 'template-parts/catalog/active-filters', null, [ 'scope' => $scope ] ); ?>
		<?php get_template_part( 'template-parts/catalog/matching-occasions' ); ?>
		<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
			<div class="wj-grid-options"><p class="wajhat-catalog__count"><?php printf( '%s تصميم', esc_html( number_format_i18n( wc_get_loop_prop( 'total' ) ) ) ); ?></p>
				<div class="wj-density" role="group" aria-label="حجم عرض التصاميم" hidden>
					<button type="button" aria-pressed="true" data-view="grid">شبكة</button>
					<button type="button" aria-pressed="false" data-view="large">عرض مكبّر</button>
				</div>
			</div>
			<ul class="wajhat-design-grid">
				<?php while ( have_posts() ) : ?>
					<?php
					the_post();
					do_action( 'woocommerce_shop_loop' );
					get_template_part( 'template-parts/catalog/product-card', null, [ 'product' => wc_get_product( get_the_ID() ) ] );
					?>
				<?php endwhile; ?>
			</ul>
			<?php do_action( 'woocommerce_after_shop_loop' ); ?>
		<?php else : ?>
			<div class="wajhat-catalog__empty">
				<p>ما لقينا تصاميم تطابق اختيارك.</p>
				<?php $parent_url = $category && $category->parent ? get_term_link( $category->parent, 'product_cat' ) : null; ?>
				<?php if ( $parent_url && ! is_wp_error( $parent_url ) ) : ?>
					<a class="wajhat-button" href="<?php echo esc_url( $parent_url ); ?>">عرض تصاميم المناسبة</a>
				<?php endif; ?>
				<a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( $shop ); ?>">عرض جميع التصاميم</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
