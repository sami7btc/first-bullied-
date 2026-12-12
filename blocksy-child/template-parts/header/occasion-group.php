<?php
defined( 'ABSPATH' ) || exit;
$occasion = $args['occasion'];
$children = wajhat_occasion_children( $occasion['term']->term_id );
?>
<div class="wajhat-occasion-group">
	<a class="wajhat-occasion-group__title" href="<?php echo esc_url( $occasion['url'] ); ?>" <?php if ( $occasion['active'] ) : ?>aria-current="page"<?php endif; ?>>
		<?php get_template_part( 'template-parts/chrome/occasion-image', null, [ 'occasion' => $occasion ] ); ?>
		<?php echo esc_html( $args['title'] ?? $occasion['label'] ); ?> <span aria-hidden="true">←</span></a>
	<?php if ( $children ) : ?>
		<ul><?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => $children ] ); ?></ul>
	<?php endif; ?>
</div>
