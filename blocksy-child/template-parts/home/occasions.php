<?php
defined( 'ABSPATH' ) || exit;
$categories = [
	'wedding'    => 'دعوات الزواج',
	'graduation' => 'بطاقات التخرج',
	'newborn'    => 'بشارات المواليد',
	'eid'        => 'بطاقات الأعياد',
];
?>
<section id="occasions" class="wajhat-container wajhat-section">
	<h2 class="wajhat-section__title wajhat-section__title--center">وش مناسبتك؟</h2>
	<ul class="wajhat-occasions">
		<?php foreach ( $categories as $slug => $label ) : ?>
			<?php
			$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
			$url = $term ? get_term_link( $term ) : null;
			?>
			<li>
				<?php if ( $url && ! is_wp_error( $url ) ) : ?>
					<a href="<?php echo esc_url( $url ); ?>">
				<?php endif; ?>
				<span class="wajhat-occasion__image wajhat-occasion__image--<?php echo esc_attr( $slug ); ?>" aria-hidden="true"></span>
				<span class="wajhat-occasion__label"><?php echo esc_html( $label ); ?></span>
				<?php if ( $url && ! is_wp_error( $url ) ) : ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
