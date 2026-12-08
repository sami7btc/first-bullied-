<?php
defined( 'ABSPATH' ) || exit;
$categories = [
	'wedding'    => 'زواج',
	'graduation' => 'تخرّج',
	'newborn'    => 'مواليد',
	'eid'        => 'العيد',
];
?>
<section id="occasions" class="wajhat-container wajhat-section">
	<h2>تصفّح حسب المناسبة</h2>
	<ul class="wajhat-occasions">
		<?php foreach ( $categories as $slug => $label ) : ?>
			<?php
			$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
			$url = $term ? get_term_link( $term ) : '';
			?>
			<li>
				<?php if ( $url && ! is_wp_error( $url ) ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
