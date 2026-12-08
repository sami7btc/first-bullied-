<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Customizer {
	public static function register() {
		add_action( 'woocommerce_before_add_to_cart_button', [ self::class, 'render' ] );
		add_action( 'wp_enqueue_scripts', [ self::class, 'assets' ] );
		add_filter( 'woocommerce_product_single_add_to_cart_text', [ self::class, 'button' ], 10, 2 );
		add_filter( 'woocommerce_loop_add_to_cart_link', [ self::class, 'catalog_link' ], 10, 2 );
	}

	public static function assets() {
		if ( ! is_product() || ! Design::matches( wc_get_product( get_queried_object_id() ) ) ) {
			return;
		}
		wp_enqueue_style( 'wajhat-cards', plugins_url( 'assets/customizer.css', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION );
		wp_enqueue_script( 'wajhat-cards-preview', plugins_url( 'assets/live-preview.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
		wp_enqueue_script( 'wajhat-cards-draft', plugins_url( 'assets/draft.js', WAJHAT_CARDS_FILE ), [ 'wajhat-cards-preview' ], WAJHAT_CARDS_VERSION, true );
	}

	public static function render() {
		global $product;
		if ( Design::matches( $product ) ) {
			require dirname( __DIR__ ) . '/templates/customize.php';
		}
	}

	public static function button( $text, $product ) {
		return Design::matches( $product ) ? 'أضف البطاقة إلى السلة' : $text;
	}

	public static function catalog_link( $html, $product ) {
		if ( ! Design::matches( $product ) ) {
			return $html;
		}
		return sprintf( '<a class="button" href="%s">%s</a>', esc_url( $product->get_permalink() ), esc_html( 'خصّصها الحين' ) );
	}
}
