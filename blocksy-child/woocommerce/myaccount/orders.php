<?php
/**
 * Customer's order history, using WooCommerce's paginated order data and actions.
 *
 * @version 9.5.0
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
$visible_orders = [];
$ready_count = 0;
foreach ( $customer_orders->orders as $customer_order ) {
	$shop_order = wc_get_order( $customer_order );
	if ( $shop_order && (int) $shop_order->get_customer_id() === get_current_user_id() ) {
		$visible_orders[] = $shop_order;
		$ready_count += (int) apply_filters( 'wajhat_account_ready_card_count', 0, $shop_order );
	}
}
?>
<section class="wajhat-order-history" dir="rtl">
	<h2>طلباتي السابقة</h2>
	<div class="wajhat-order-history__stats">
		<div><span>إجمالي الطلبات</span><strong><?php echo esc_html( number_format_i18n( (int) $customer_orders->total ) ); ?></strong></div>
		<?php if ( has_filter( 'wajhat_account_ready_card_count' ) ) : ?>
			<div><span>دعوات جاهزة في هذه الصفحة</span><strong><?php echo esc_html( number_format_i18n( $ready_count ) ); ?></strong></div>
		<?php endif; ?>
		<a href="<?php echo esc_url( wajhat_favorites_url() ); ?>"><span>التصاميم المفضلة</span><strong data-favorites-count>0</strong></a>
	</div>
	<?php if ( $has_orders ) : ?>
		<div class="woocommerce-orders-table wajhat-order-history__list">
			<?php foreach ( $visible_orders as $shop_order ) : ?>
				<?php get_template_part( 'template-parts/account/order', null, [ 'order' => $shop_order ] ); ?>
			<?php endforeach; ?>
		</div>
		<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>
		<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
			<nav class="wajhat-order-history__pagination" aria-label="صفحات الطلبات">
				<?php if ( 1 < $current_page ) : ?><a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>">السابق</a><?php endif; ?>
				<?php if ( (int) $customer_orders->max_num_pages > $current_page ) : ?><a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>">التالي</a><?php endif; ?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<p>ما عندك طلبات سابقة.</p>
		<a class="wajhat-button" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">تصفّح التصاميم</a>
	<?php endif; ?>
</section>
<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
