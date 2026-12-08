<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Delivery {
	public static function register() {
		add_action( 'wp_enqueue_scripts', [ self::class, 'assets' ] );
		add_action( 'woocommerce_order_details_after_order_table', [ self::class, 'render' ] );
		add_filter( 'woocommerce_my_account_my_orders_actions', [ self::class, 'account_link' ], 10, 2 );
	}

	private static function is_owner_of_paid_order( $order ) {
		$user_id = get_current_user_id();
		return $order instanceof \WC_Order && $user_id
			&& $user_id === (int) $order->get_customer_id()
			&& $order->is_paid() && $order->get_date_paid();
	}

	public static function cards( $order ) {
		$cards = [];
		if ( ! self::is_owner_of_paid_order( $order ) ) {
			return $cards;
		}

		foreach ( $order->get_items() as $item ) {
			$card = $item->get_meta( Cart_Order::META );
			if ( ! is_array( $card )
				|| Design::ID !== ( $card['design'] ?? '' )
				|| Design::VERSION !== (int) ( $card['design_version'] ?? 0 )
				|| ! is_array( $card['fields'] ?? null ) ) {
				continue;
			}
			$fields = Card_Fields::validate( $card['fields'] );
			if ( ! is_wp_error( $fields ) ) {
				$cards[ $item->get_id() ] = $fields;
			}
		}
		return $cards;
	}

	public static function account_link( $actions, $order ) {
		if ( self::cards( $order ) ) {
			$actions['wajhat_cards'] = [
				'url'  => $order->get_view_order_url() . '#wajhat-delivery',
				'name' => 'استلم بطاقتك',
			];
		}
		return $actions;
	}

	public static function assets() {
		if ( ! is_user_logged_in() || ( ! is_wc_endpoint_url( 'view-order' ) && ! is_order_received_page() ) ) {
			return;
		}
		$asset = static function ( $path ) {
			return plugins_url( $path, WAJHAT_CARDS_FILE );
		};
		wp_enqueue_style( 'wajhat-delivery', $asset( 'assets/delivery.css' ), [], WAJHAT_CARDS_VERSION );
		wp_enqueue_script( 'wajhat-card-render', $asset( 'templates/cards/wedding-noor/v1/render.js' ), [], WAJHAT_CARDS_VERSION, true );
		wp_enqueue_script( 'wajhat-jspdf', $asset( 'vendor/jspdf/jspdf.umd.min.js' ), [], WAJHAT_CARDS_PDF_VERSION, true );
		wp_enqueue_script( 'wajhat-card-download', $asset( 'assets/downloads.js' ), [ 'wajhat-card-render', 'wajhat-jspdf' ], WAJHAT_CARDS_VERSION, true );
	}

	public static function render( $order ) {
		$cards = self::cards( $order );
		if ( $cards ) {
			require dirname( __DIR__ ) . '/templates/receipt.php';
		}
	}
}
