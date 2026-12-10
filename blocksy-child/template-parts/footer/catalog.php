<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-footer__group">
	<h2>التصاميم</h2>
	<ul>
		<li><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">جميع التصاميم</a></li>
		<?php foreach ( wajhat_occasion_links() as $occasion ) : ?>
			<li><a href="<?php echo esc_url( $occasion['url'] ); ?>"><?php echo esc_html( $occasion['label'] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</div>
