<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Admin {
	public static function register() {
		add_action( 'woocommerce_product_options_general_product_data', [ self::class, 'product_field' ] );
		add_action( 'woocommerce_admin_process_product_object', [ self::class, 'save' ] );
	}

	public static function product_field() {
		woocommerce_wp_select( [
			'id'            => Design::PRODUCT_META,
			'label'         => 'بطاقة دعوة قابلة للتخصيص',
			'description'   => 'اختر قالب الدعوة للمنتج البسيط.',
			'options'       => [ '' => 'منتج عادي' ] + Blueprints::choices(),
			'wrapper_class' => 'show_if_simple',
		] );
	}

	public static function save( $product ) {
		// WooCommerce authenticates and authorizes the product editor before this hook.
		$selected = $_POST[ Design::PRODUCT_META ] ?? null;
		if ( ! is_string( $selected ) || ( '' !== $selected && null === Blueprints::find( $selected ) ) ) {
			return;
		}
		if ( $product->is_type( 'simple' ) && '' !== $selected ) {
			$product->update_meta_data( Design::PRODUCT_META, $selected );
			$product->set_virtual( true );
			return;
		}

		$product->delete_meta_data( Design::PRODUCT_META );
	}
}
