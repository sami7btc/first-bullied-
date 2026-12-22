<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Customizer {
	public static function register() {
		add_action( 'woocommerce_before_add_to_cart_button', [ self::class, 'render' ] );
		add_action( 'woocommerce_after_add_to_cart_button', [ self::class, 'close_purchase_bar' ] );
		add_action( 'wp_enqueue_scripts', [ self::class, 'assets' ] );
		add_filter( 'body_class', [ self::class, 'body_class' ] );
		add_filter( 'woocommerce_product_single_add_to_cart_text', [ self::class, 'button' ], 10, 2 );
		add_filter( 'woocommerce_loop_add_to_cart_link', [ self::class, 'catalog_link' ], 10, 2 );
		add_shortcode( 'wajhat_card_demo', [ self::class, 'demo' ] );
	}

	private static function on_card_product() {
		return is_product() && Design::matches( wc_get_product( get_queried_object_id() ) );
	}

	private static function enqueue_editor() {
		wp_enqueue_style( 'wajhat-cards', plugins_url( 'assets/customizer.css', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION );
		wp_enqueue_script( 'wajhat-cards-preview', plugins_url( 'assets/live-preview.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
	}

	public static function assets() {
		if ( self::on_card_product() ) {
			self::enqueue_editor();
			Design::enqueue_v2();
			wp_enqueue_style( 'wajhat-studio', plugins_url( 'assets/editor.css', WAJHAT_CARDS_FILE ), [ 'wajhat-cards', 'wajhat-card-fonts' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_script( 'wajhat-cards-draft', plugins_url( 'assets/draft.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_style( 'wajhat-layers', plugins_url( 'assets/layers.css', WAJHAT_CARDS_FILE ), [ 'wajhat-studio' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_script( 'wajhat-layers', plugins_url( 'assets/layers.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_script( 'wajhat-layout', plugins_url( 'assets/layout.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_script( 'wj-account-drafts', plugins_url( 'assets/account-drafts.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_style( 'wj-direct', plugins_url( 'assets/direct.css', WAJHAT_CARDS_FILE ), [ 'wj-desk' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_script( 'wj-direct', plugins_url( 'assets/direct.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_script( 'wajhat-studio', plugins_url( 'assets/editor.js', WAJHAT_CARDS_FILE ), [ 'wj-direct', 'wj-account-drafts', 'wajhat-card-render-v2', 'wajhat-cards-draft', 'wajhat-layout', 'wajhat-layers' ], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_style( 'wajhat-workspace', plugins_url( 'assets/workspace.css', WAJHAT_CARDS_FILE ), [ 'wajhat-layers' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_style( 'wj-desk', plugins_url( 'assets/desk.css', WAJHAT_CARDS_FILE ), [ 'wajhat-workspace', 'wajhat-library', 'wj-drafts' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_script( 'wj-desk', plugins_url( 'assets/desk.js', WAJHAT_CARDS_FILE ), [ 'wajhat-studio' ], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_script( 'wajhat-workspace', plugins_url( 'assets/workspace.js', WAJHAT_CARDS_FILE ), [ 'wj-desk' ], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_script( 'wajhat-designs', plugins_url( 'assets/designs.js', WAJHAT_CARDS_FILE ), [ 'wajhat-workspace' ], WAJHAT_CARDS_VERSION, true );
			wp_enqueue_style( 'wajhat-library', plugins_url( 'assets/library.css', WAJHAT_CARDS_FILE ), [ 'wajhat-workspace' ], WAJHAT_CARDS_VERSION );
			wp_enqueue_script( 'wajhat-library', plugins_url( 'assets/library.js', WAJHAT_CARDS_FILE ), [ 'wajhat-designs' ], WAJHAT_CARDS_VERSION, true );
		} elseif ( is_front_page() ) {
			self::enqueue_editor();
		}
	}

	public static function body_class( $classes ) {
		if ( self::on_card_product() ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product->is_purchasable() && $product->is_in_stock() ) {
				$classes[] = 'wajhat-card-product';
			}
		}
		return $classes;
	}

	public static function render() {
		global $product;
		if ( Design::matches( $product ) ) {
			require dirname( __DIR__ ) . '/templates/customize.php';
			echo '<div class="wajhat-purchase-bar" dir="rtl">';
			echo '<span class="wajhat-purchase-bar__price">' . wp_kses_post( $product->get_price_html() ) . '</span>';
		}
	}

	public static function close_purchase_bar() {
		global $product;
		if ( Design::matches( $product ) ) {
			echo '</div>';
		}
	}

	public static function demo() {
		self::enqueue_editor();
		ob_start();
		require dirname( __DIR__ ) . '/templates/demo.php';
		return ob_get_clean();
	}

	public static function button( $text, $product ) {
		return Design::matches( $product ) ? 'أضف البطاقة إلى السلة' : $text;
	}

	public static function catalog_link( $html, $product ) {
		if ( ! Design::matches( $product ) ) {
			return $html;
		}
		return sprintf( '<a class="button" href="%s">%s</a>', esc_url( $product->get_permalink() ), esc_html( 'خصّصها الآن' ) );
	}
}
