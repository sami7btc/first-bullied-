<?php
defined( 'ABSPATH' ) || exit;
$design = $args['product'] ?? null;
if ( ! $design instanceof WC_Product || ! $design->is_visible() ) {
	return;
}
$link = $design->get_permalink();
$terms = get_the_terms( $design->get_id(), 'product_cat' );
$category = is_array( $terms ) && $terms ? wajhat_occasion_label( wajhat_deepest_occasion( reset( $terms ), $terms ) ) : '';
$customizable = class_exists( \Wajhat\Cards\Design::class ) && \Wajhat\Cards\Design::matches( $design );
?>
<li class="wajhat-design-card">
	<div class="wajhat-design-card__image">
		<a href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $design->get_name() ); ?>">
			<?php echo wp_kses_post( $design->get_image( 'woocommerce_single' ) ); ?>
		</a>
		<?php if ( $design->get_image_id() ) : ?>
			<button type="button" class="wajhat-preview" hidden data-preview="<?php echo esc_url( wp_get_attachment_image_url( $design->get_image_id(), 'large' ) ); ?>">معاينة سريعة</button>
		<?php endif; ?>
		<?php if ( $category ) : ?>
			<span class="wajhat-design-card__category"><?php echo esc_html( $category ); ?></span>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/catalog/favorite-button', null, [ 'product_id' => $design->get_id() ] ); ?>
	</div>
	<div class="wajhat-design-card__body">
		<h2><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $design->get_name() ); ?></a></h2>
		<?php if ( $design->get_rating_count() ) : ?>
			<p class="wajhat-design-card__rating"><span aria-label="التقييم">&#9733;</span> <?php echo esc_html( number_format_i18n( (float) $design->get_average_rating(), 1 ) ); ?></p>
		<?php endif; ?>
		<p class="wajhat-design-card__price"><?php echo wp_kses_post( $design->get_price_html() ); ?></p>
		<a class="wajhat-button" href="<?php echo esc_url( $link ); ?>"><?php echo $customizable ? 'خصّص دعوتك' : 'عرض التصميم'; ?></a>
	</div>
</li>
