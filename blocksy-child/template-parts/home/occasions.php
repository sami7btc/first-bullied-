<?php
defined( 'ABSPATH' ) || exit;
$categories = wajhat_occasion_links();
if ( ! $categories ) {
	return;
}
?>
<section id="occasions" class="wajhat-container wajhat-section">
	<div class="wajhat-occasions-heading">
		<h2 class="wajhat-section__title">تصفّح حسب المناسبة</h2>
		<a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">جميع التصاميم <span aria-hidden="true">←</span></a>
	</div>
	<ul class="wajhat-occasions">
		<?php foreach ( $categories as $occasion ) : ?>
			<?php
			$term = $occasion['term'];
			$image_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
			$children = wajhat_occasion_children( $term->term_id );
			?>
			<li class="wajhat-occasion-card">
				<a class="wajhat-occasion-card__cover" href="<?php echo esc_url( $occasion['url'] ); ?>">
					<span class="wajhat-occasion__image wajhat-occasion__image--<?php echo esc_attr( $term->slug ); ?>" aria-hidden="true">
						<?php if ( $image_id ) : ?>
							<?php echo wp_get_attachment_image( $image_id, 'medium_large', false, [ 'alt' => '', 'sizes' => '(max-width: 767px) 50vw, 25vw' ] ); ?>
						<?php endif; ?>
					</span>
					<span class="wajhat-occasion__label"><?php echo esc_html( $occasion['label'] ); ?> <span aria-hidden="true">←</span></span>
				</a>
				<?php if ( $children ) : ?>
					<ul class="wajhat-occasion-card__types" aria-label="<?php echo esc_attr( 'أنواع بطاقات ' . $occasion['label'] ); ?>"><?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => array_slice( $children, 0, 3 ) ] ); ?></ul>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
