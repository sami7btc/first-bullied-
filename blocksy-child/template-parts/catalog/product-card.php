<?php
defined( 'ABSPATH' ) || exit;
$design = $args['product'] ?? null;
if ( ! $design instanceof WC_Product || ! $design->is_visible() ) {
	return;
}
$link = $design->get_permalink();
$customizable = class_exists( \Wajhat\Cards\Design::class ) && \Wajhat\Cards\Design::matches( $design );
$paper = (string) $design->get_meta( '_wajhat_default_paper' );
$tones = [
	1 => [ 'laurel', 'olive', 'ivy', 'honor', 'oasis', 'feast', 'jasmine' ],
	2 => [ 'diploma', 'lantern', 'lattice', 'vows', 'summit', 'dawn', 'stars' ],
	3 => [ 'balloon', 'moon', 'cloud', 'forum', 'pearls', 'crescent' ],
	4 => [ 'fawn', 'bloom', 'orchid', 'silk', 'confetti', 'orbit' ],
];
$tone = 0;
foreach ( $tones as $index => $papers ) {
	if ( in_array( $paper, $papers, true ) ) {
		$tone = $index;
		break;
	}
}
?>
<li class="wajhat-design-card" data-tone="<?php echo esc_attr( (string) $tone ); ?>">
	<div class="wajhat-design-card__image">
		<?php if ( $design->is_featured() ) : ?><span class="wj-pick">مختارة</span><?php endif; ?>
		<a class="wj-paper" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $design->get_name() ); ?>">
			<span class="wj-envelope" aria-hidden="true"></span>
			<span class="wj-print">
				<?php if ( $design->get_image_id() ) : ?>
					<?php echo wp_kses_post( $design->get_image( 'woocommerce_single', [ 'decoding' => 'async', 'sizes' => '(max-width: 767px) 48vw, 350px' ] ) ); ?>
				<?php else : ?>
					<span class="wj-letter"><?php echo esc_html( $design->get_name() ); ?></span>
				<?php endif; ?>
			</span>
		</a>
	</div>
	<?php if ( $customizable && $design->get_image_id() && $paper ) : ?>
		<div class="wj-colours" hidden role="group" aria-label="<?php echo esc_attr( 'لون بطاقة ' . $design->get_name() ); ?>">
			<?php foreach ( [ 'pearl' => 'لؤلؤي', 'rose' => 'وردي ترابي', 'olive' => 'زيتوني' ] as $key => $label ) : ?>
				<button type="button" data-colour="<?php echo esc_attr( $key ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( $label ); ?>" title="<?php echo esc_attr( $label ); ?>"></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="wj-actions">
		<?php if ( $design->get_image_id() ) : ?>
			<button type="button" class="wajhat-preview" hidden data-preview="<?php echo esc_url( wp_get_attachment_image_url( $design->get_image_id(), 'large' ) ); ?>" aria-label="<?php echo esc_attr( 'معاينة ' . $design->get_name() ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6M7 10h6M10 7v6"/></svg><span>معاينة</span></button>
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
