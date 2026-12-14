<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Customer_Access {
	public static function register() {
		add_filter( 'woocommerce_checkout_registration_required', [ self::class, 'requires_account' ] );
		add_action( 'woocommerce_email_after_order_table', [ self::class, 'receipt_link' ], 20, 4 );
		add_action( 'woocommerce_before_cart', [ self::class, 'account_notice' ] );
	}

	public static function requires_account( $required ) {
		if ( $required || is_user_logged_in() || ! WC()->cart ) return $required;
		foreach ( WC()->cart->get_cart() as $entry ) {
			if ( isset( $entry[ Cart_Order::META ] ) || Design::matches( $entry['data'] ?? null ) ) return true;
		}
		return $required;
	}

	public static function account_notice() {
		if ( ! self::requires_account( false ) ) return;
		echo '<p class="woocommerce-info">تحتاج حسابًا لاستلام دعوتك والرجوع إليها. <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">تسجيل الدخول</a></p>';
	}

	public static function receipt_link( $order, $admin, $plain, $email ) {
		if ( $admin || ! in_array( $email->id ?? '', [ 'customer_processing_order', 'customer_completed_order' ], true ) || ! Delivery::is_paid_order( $order ) ) return;
		foreach ( $order->get_items() as $item ) {
			if ( ! Delivery::original_fields( $item, $order->get_id() ) ) continue;
			$url = $order->get_view_order_url() . '#wajhat-delivery';
			$text = 'سجّل الدخول بحساب الطلب لتحميل دعوتك بصيغة PNG أو PDF';
			if ( $plain ) {
				echo "\n" . $text . "\n" . esc_url_raw( $url ) . "\n";
			} else {
				echo '<p dir="rtl"><a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></p>';
			}
			break;
		}
	}
}
