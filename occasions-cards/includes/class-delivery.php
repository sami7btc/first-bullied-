<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Delivery {
	private static $confirmation_order = 0;

	public static function register() {
		add_action( 'wp_enqueue_scripts', [ self::class, 'assets' ] );
		add_filter( 'wajhat_account_ready_card_count', [ self::class, 'account_ready_card_count' ], 10, 2 );
		add_action( 'wajhat_account_order_item_actions', [ self::class, 'account_card_actions' ], 10, 2 );
		add_action( 'woocommerce_before_thankyou', [ self::class, 'confirmation' ] );
		add_action( 'woocommerce_thankyou', [ self::class, 'continue_shopping' ], 80 );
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
		$version = Design::order_item_version( $item );
		if ( ! $version || ! is_array( $card['fields'] ?? null ) ) {
			return null;
		}
		$fields = Card_Fields::validate( $card['fields'], $version );
		if ( ! is_wp_error( $fields ) && ! empty( $card['template'] ) ) {
			$fields['_template'] = Blueprints::for_view( $card['template'] );
		}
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
		if ( ! is_user_logged_in() || ( ! is_wc_endpoint_url( 'view-order' ) && ! is_wc_endpoint_url( 'orders' ) && ! is_order_received_page() ) ) {
			return;
		}
		$asset = static function ( $path ) {
			return plugins_url( $path, WAJHAT_CARDS_FILE );
		};
		Design::enqueue_v2();
		wp_enqueue_style( 'wajhat-delivery', $asset( 'assets/delivery.css' ), [], WAJHAT_CARDS_VERSION );
		wp_enqueue_script( 'wajhat-card-render', $asset( 'templates/cards/wedding-noor/v1/render.js' ), [], WAJHAT_CARDS_VERSION, true );
		wp_enqueue_script( 'wajhat-jspdf', $asset( 'vendor/jspdf/jspdf.umd.min.js' ), [], WAJHAT_CARDS_PDF_VERSION, true );
		wp_enqueue_script( 'wajhat-card-download', $asset( 'assets/downloads.js' ), [ 'wajhat-card-render', 'wajhat-card-render-v2', 'wajhat-jspdf' ], WAJHAT_CARDS_VERSION, true );
		wp_enqueue_script( 'wajhat-card-share', $asset( 'assets/invitation-links.js' ), [], WAJHAT_CARDS_VERSION, true );
	}

	public static function account_ready_card_count( $count, $order ) {
		return count( self::cards( $order ) );
	}

	public static function account_card_actions( $order, $item ) {
		if ( ! self::is_owner_of_paid_order( $order ) ) {
			return;
		}
		$original = self::original_fields( $item, $order->get_id() );
		if ( ! $original ) {
			return;
		}

		$record = Card_Revisions::get( $item->get_id(), $order->get_id() );
		$fields = Card_Revisions::latest( $original, $record );
		require dirname( __DIR__ ) . '/templates/account-card-actions.php';
	}

	public static function confirmation( $order_id ) {
		if ( ! is_order_received_page() || self::$confirmation_order ) {
			return;
		}
		$order = wc_get_order( $order_id );
		$cards = self::cards( $order );
		if ( $cards ) {
			self::$confirmation_order = $order->get_id();
			$confirmation = true;
			require dirname( __DIR__ ) . '/templates/order-confirmation.php';
			require dirname( __DIR__ ) . '/templates/receipt.php';
		}
	}

	public static function continue_shopping( $order_id ) {
		if ( self::$confirmation_order !== (int) $order_id ) {
			return;
		}
		?>
		<div class="wajhat-order-confirmed__actions" dir="rtl">
			<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">تصفح المزيد من التصاميم</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a>
		</div>
		<?php
	}

	public static function render( $order ) {
		if ( $order instanceof \WC_Order && $order->get_id() === self::$confirmation_order ) {
			return;
		}
		$cards = self::cards( $order );
		if ( $cards ) {
			$confirmation = false;
			require dirname( __DIR__ ) . '/templates/receipt.php';
		}
	}
}
