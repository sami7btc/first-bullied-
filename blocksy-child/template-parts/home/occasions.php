<?php
defined( 'ABSPATH' ) || exit;
$categories = wajhat_home_occasions();
?>
<section id="occasions" class="wajhat-container wajhat-section">
	<div class="wajhat-occasions-heading">
		<h2 class="wajhat-section__title">تصفّح حسب المناسبة</h2>
		<a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">جميع التصاميم <span aria-hidden="true">←</span></a>
	</div>
	<ul class="wajhat-occasions">
		<?php foreach ( $categories as $slug => $occasion ) : ?>
			<li class="wajhat-occasion-card">
				<?php if ( $occasion['url'] ) : ?>
					<a class="wajhat-occasion-card__cover" href="<?php echo esc_url( $occasion['url'] ); ?>">
				<?php else : ?>
					<div class="wajhat-occasion-card__cover">
				<?php endif; ?>
					<?php get_template_part( 'template-parts/chrome/occasion-image', null, [ 'occasion' => $occasion, 'slug' => $slug ] ); ?>
					<span class="wajhat-occasion__label"><?php echo esc_html( $occasion['label'] ); ?></span>
				<?php if ( $occasion['url'] ) : ?>
					</a>
				<?php else : ?>
					</div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
