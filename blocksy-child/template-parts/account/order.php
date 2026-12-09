<?php
defined( 'ABSPATH' ) || exit;
$shop_order = $args['order'];
$actions = wc_get_account_orders_actions( $shop_order );
$date = $shop_order->get_date_created();
?>
<article class="wajhat-history-order">
	<header class="wajhat-history-order__head">
		<div><span>رقم الطلب</span><a href="<?php echo esc_url( $shop_order->get_view_order_url() ); ?>"><bdi>#<?php echo esc_html( $shop_order->get_order_number() ); ?></bdi></a></div>
		<?php if ( $date ) : ?><div><span>تاريخ الطلب</span><time datetime="<?php echo esc_attr( $date->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $date ) ); ?></time></div><?php endif; ?>
		<div><span>الإجمالي</span><strong><?php echo wp_kses_post( $shop_order->get_formatted_order_total() ); ?></strong></div>
		<span class="wajhat-history-order__status"><?php echo esc_html( wc_get_order_status_name( $shop_order->get_status() ) ); ?></span>
	</header>
	<ul class="wajhat-history-order__items">
		<?php foreach ( $shop_order->get_items() as $line ) : ?>
			<?php $product = $line->get_product(); ?>
			<li>
				<div class="wajhat-history-order__item">
					<?php if ( $product && $product->get_image_id() ) : ?><?php echo wp_kses_post( $product->get_image( 'thumbnail', [ 'alt' => '' ] ) ); ?><?php endif; ?>
					<strong><?php echo esc_html( $line->get_name() ); ?></strong>
				</div>
				<?php do_action( 'wajhat_account_order_item_actions', $shop_order, $line ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $actions ) : ?>
		<div class="wajhat-history-order__actions">
			<?php foreach ( $actions as $key => $action ) : ?>
				<a class="button <?php echo esc_attr( sanitize_html_class( $key ) ); ?>" href="<?php echo esc_url( $action['url'] ); ?>" aria-label="<?php echo esc_attr( $action['aria-label'] ?? ( $action['name'] . ' #' . $shop_order->get_order_number() ) ); ?>"><?php echo esc_html( $action['name'] ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</article>
