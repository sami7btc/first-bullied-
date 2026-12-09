<?php
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$page_title = is_shop() ? 'جميع التصاميم' : woocommerce_page_title( false );
$shop = wajhat_catalog_url();
?>
<section class="wajhat-catalog wajhat-container" dir="rtl">
	<header class="wajhat-catalog__header">
		<h1><?php echo esc_html( $page_title ); ?></h1>
		<p>اختر بطاقة رقمية وأضف عليها تفاصيل مناسبتك.</p>
	</header>
	<?php get_template_part( 'template-parts/catalog/categories' ); ?>

	<form class="wajhat-catalog__form" action="<?php echo esc_url( $shop ); ?>" method="get">
		<?php
		parse_str( (string) wp_parse_url( $shop, PHP_URL_QUERY ), $route );
		if ( 'product' === ( $route['post_type'] ?? '' ) ) {
			echo '<input type="hidden" name="post_type" value="product">';
		} elseif ( ! empty( $route['page_id'] ) ) {
			echo '<input type="hidden" name="page_id" value="' . esc_attr( absint( $route['page_id'] ) ) . '">';
		}
		if ( is_product_category() && ! wajhat_catalog_selected( 'occasion' ) ) {
			$category = get_queried_object();
			$category_slug = $category instanceof WP_Term ? $category->slug : '';
		}
		get_template_part( 'template-parts/catalog/tools' );
		get_template_part( 'template-parts/catalog/filters', null, [ 'category' => $category_slug ?? '' ] );
		?>
	</form>
	<div class="wajhat-catalog__results">
		<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
			<p class="wajhat-catalog__count"><?php printf( '%s تصميم', esc_html( number_format_i18n( wc_get_loop_prop( 'total' ) ) ) ); ?></p>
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
				<p>ما لقينا تصاميم تطابق البحث.</p>
				<a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( $shop ); ?>">عرض جميع التصاميم</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
