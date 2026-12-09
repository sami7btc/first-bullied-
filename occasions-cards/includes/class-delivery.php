<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Delivery {
	public static function register() {
		add_action( 'wp_enqueue_scripts', [ self::class, 'assets' ] );
		add_action( 'woocommerce_order_details_after_order_table', [ self::class, 'render' ] );
		add_filter( 'woocommerce_my_account_my_orders_actions', [ self::class, 'account_link' ], 10, 2 );
	}

	public static function is_paid_order( $order ) {
		return $order instanceof \WC_Order && $order->get_customer_id() && $order->is_paid() && $order->get_date_paid();
	}

	public static function is_owner_of_paid_order( $order ) {
		return self::is_paid_order( $order ) && get_current_user_id() === (int) $order->get_customer_id();
	}

	public static function original_fields( $item, $order_id ) {
		if ( ! $item instanceof \WC_Order_Item_Product || (int) $item->get_order_id() !== (int) $order_id ) {
			return null;
		}
		$card = $item->get_meta( Cart_Order::META );
		if ( ! is_array( $card )
			|| Design::ID !== ( $card['design'] ?? '' )
			|| Design::VERSION !== (int) ( $card['design_version'] ?? 0 )
			|| ! is_array( $card['fields'] ?? null ) ) {
			return null;
		}
		$fields = Card_Fields::validate( $card['fields'] );
		return is_wp_error( $fields ) ? null : $fields;
	}

	private static function cards( $order ) {
		if ( ! self::is_owner_of_paid_order( $order ) ) {
			return [];
		}
		$cards = [];
		foreach ( $order->get_items() as $item ) {
			$fields = self::original_fields( $item, $order->get_id() );
			if ( $fields ) {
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
		wp_enqueue_script( 'wajhat-card-share', $asset( 'assets/invitation-links.js' ), [], WAJHAT_CARDS_VERSION, true );
	}

	public static function render( $order ) {
		$cards = self::cards( $order );
		if ( $cards ) {
			require dirname( __DIR__ ) . '/templates/receipt.php';
		}
	}
}
