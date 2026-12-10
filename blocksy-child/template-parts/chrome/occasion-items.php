<?php defined( 'ABSPATH' ) || exit; ?>
<?php foreach ( $args['items'] as $item ) : ?>
	<li><a href="<?php echo esc_url( $item['url'] ); ?>" <?php if ( $item['active'] ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $item['label'] ); ?></a></li>
<?php endforeach; ?>
