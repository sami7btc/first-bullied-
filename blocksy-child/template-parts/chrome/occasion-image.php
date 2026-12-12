<?php
defined( 'ABSPATH' ) || exit;
$term = $args['occasion']['term'];
$slug = $term ? $term->slug : ( $args['slug'] ?? '' );
$id   = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
?>
<span class="wajhat-occasion__image wajhat-occasion__image--<?php echo esc_attr( $slug ); ?>" aria-hidden="true">
	<?php if ( $id ) {
		echo wp_get_attachment_image( $id, 'medium', false, [ 'alt' => '', 'loading' => 'lazy' ] );
	} ?>
</span>
