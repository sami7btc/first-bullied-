<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Cart_Order {
	public const META = '_wajhat_card';

	public static function register() {
		add_filter( 'woocommerce_add_to_cart_validation', [ self::class, 'validate_classic_add' ], 10, 3 );
		add_action( 'woocommerce_store_api_validate_add_to_cart', [ self::class, 'validate_store_api_add' ], 10, 1 );
		add_filter( 'woocommerce_add_cart_item_data', [ self::class, 'add_data' ], 10, 2 );
		add_filter( 'woocommerce_is_sold_individually', [ self::class, 'one_per_line' ], 10, 2 );
		add_filter( 'woocommerce_get_item_data', [ self::class, 'display' ], 10, 2 );
		add_action( 'woocommerce_checkout_create_order_line_item', [ self::class, 'save_order_item' ], 10, 3 );
		add_action( 'woocommerce_after_checkout_validation', [ self::class, 'block_checkout' ], 10, 2 );
		add_action( 'woocommerce_store_api_checkout_order_processed', [ self::class, 'block_store_api_checkout' ] );
	}

	public static function one_per_line( $sold_individually, $product ) {
		return $sold_individually || Design::matches( $product );
	}

	public static function validate_classic_add( $valid, $product_id, $quantity ) {
		if ( ! $valid || ! Design::matches( wc_get_product( $product_id ) ) ) {
			return $valid;
		}
		$nonce = $_POST['wajhat_nonce'] ?? null;
		if ( ! is_string( $nonce ) || ! wp_verify_nonce( wp_unslash( $nonce ), 'wajhat_card_' . $product_id ) ) {
			wc_add_notice( 'افتح صفحة التصميم وخصّص البطاقة أولًا.', 'error' );
			return false;
		}

		$snapshot = Blueprints::snapshot( $product_id );
		if ( is_wp_error( $snapshot ) ) {
			wc_add_notice( $snapshot->get_error_message(), 'error' );
			return false;
		}
		$fields = Card_Fields::from_request();
		if ( is_wp_error( $fields ) ) {
			wc_add_notice( $fields->get_error_message(), 'error' );
			return false;
		}
		// Each line gets a UUID, so WooCommerce cannot detect identical cards itself.
		foreach ( WC()->cart->get_cart() as $item ) {
			$card = $item[ self::META ] ?? [];
			if ( (int) $item['product_id'] === (int) $product_id
				&& ( $card['design'] ?? '' ) === $snapshot['design']
				&& ( $card['design_version'] ?? null ) === Design::VERSION
				&& ( $card['fields'] ?? null ) === $fields ) {
				wc_add_notice( 'هذه الدعوة بنفس التفاصيل موجودة في السلة. يمكنك إتمام الطلب أو تغيير تفاصيل الدعوة.', 'error' );
				return false;
			}
		}
		return true;
	}

	public static function validate_store_api_add( $product ) {
		if ( Design::matches( $product ) ) {
			throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException(
				'wajhat_customization_required',
				'افتح صفحة التصميم وخصّص البطاقة أولًا.',
				400
			);
		}
	}

	public static function add_data( $data, $product_id ) {
		if ( ! Design::matches( wc_get_product( $product_id ) ) ) {
			return $data;
		}
		$fields = Card_Fields::from_request();
		if ( is_wp_error( $fields ) ) {
			throw new \Exception( $fields->get_error_message() );
		}

		$snapshot = Blueprints::snapshot( $product_id );
		if ( is_wp_error( $snapshot ) ) {
			throw new \Exception( $snapshot->get_error_message() );
		}
		$data[ self::META ] = $snapshot + [
			'id'             => wp_generate_uuid4(),
			'fields'         => $fields,
		];
		return $data;
	}

	public static function display( $item_data, $cart_item ) {
		$fields = $cart_item[ self::META ]['fields'] ?? [];
		$version = (int) ( $cart_item[ self::META ]['design_version'] ?? 1 );
		foreach ( Card_Fields::schema( $version ) as $key => $field ) {
			if ( isset( $fields[ $key ] ) && '' !== $fields[ $key ] ) {
				$item_data[] = [ 'key' => $field['label'], 'value' => $fields[ $key ] ];
			}
		}
		if ( 2 === $version ) {
			foreach ( Design::choices() as $key => $choice ) {
				$value = $choice['options'][ $fields[ $key ] ?? '' ] ?? '';
				if ( $value ) {
					$item_data[] = [ 'key' => $choice['label'], 'value' => $value ];
				}
			}
		}
		return $item_data;
	}

	public static function save_order_item( $item, $cart_key, $values ) {
		if ( isset( $values[ self::META ] ) ) {
			$item->add_meta_data( self::META, $values[ self::META ], true );
		}
	}

	private static function checkout_enabled() {
		return defined( 'WAJHAT_CARDS_ENABLE_CHECKOUT' ) && true === WAJHAT_CARDS_ENABLE_CHECKOUT;
	}

	private static function checkout_message() {
		return 'دفع البطاقات غير مفعّل على هذا المتجر.';
	}

	public static function block_checkout( $data, $errors ) {
		if ( ! WC()->cart ) {
			return;
		}

		foreach ( WC()->cart->get_cart() as $entry ) {
			if ( ! isset( $entry[ self::META ] ) && ! Design::matches( $entry['data'] ?? null ) ) {
				continue;
			}
			if ( ! self::checkout_enabled() ) {
				$errors->add( 'wajhat_cards_checkout_disabled', self::checkout_message() );
				return;
			}
			if ( empty( $entry[ self::META ]['fields'] ) ) {
				$errors->add( 'wajhat_card_data_missing', 'أعد تخصيص البطاقة من صفحة التصميم قبل الدفع.' );
				return;
			}
			if ( ! is_user_logged_in() && empty( $data['createaccount'] ) && ! WC()->checkout()->is_registration_required() ) {
				$errors->add( 'wajhat_customer_required', 'سجّل الدخول أو أنشئ حسابًا لحفظ بطاقتك.' );
				return;
			}
		}
	}

	public static function block_store_api_checkout( $order ) {
		foreach ( $order->get_items() as $item ) {
			$card = $item->get_meta( self::META );
			if ( ! $card && ! Design::matches( $item->get_product() ) ) {
				continue;
			}
			if ( ! self::checkout_enabled() ) {
				$message = self::checkout_message();
			} elseif ( empty( $card['fields'] ) ) {
				$message = 'أعد تخصيص البطاقة من صفحة التصميم قبل الدفع.';
			} elseif ( ! $order->get_customer_id() ) {
				$message = 'سجّل الدخول أو أنشئ حسابًا لحفظ بطاقتك.';
			} else {
				continue;
			}
			throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'wajhat_cards_checkout', $message, 400 );
		}
	}
}
