<?php
defined( 'ABSPATH' ) || exit;

if ( function_exists( 'is_shop' ) && is_shop() ) {
	wc_get_template( 'archive-product.php' );
	return;
}

get_header();
?>
<div class="wajhat-home" dir="rtl">
	<?php
	get_template_part( 'template-parts/home/quick-types' );
	get_template_part( 'template-parts/home/hero/hero' );
	get_template_part( 'template-parts/home/occasions' );
	get_template_part( 'template-parts/home/featured-designs' );
	get_template_part( 'template-parts/home/personalization' );
	get_template_part( 'template-parts/home/how-it-works' );
	get_template_part( 'template-parts/home/faq' );
	?>
</div>
<?php get_footer();
