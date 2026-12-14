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
		woocommerce_wp_select( [
			'id' => Design::PAPER_META,
			'label' => 'الخلفية الافتراضية',
			'options' => Design::choices()['paper']['options'],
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
			$paper = $_POST[ Design::PAPER_META ] ?? null;
			if ( is_string( $paper ) && isset( Design::choices()['paper']['options'][ $paper ] ) ) {
				$product->update_meta_data( Design::PAPER_META, $paper );
			}
			$product->set_virtual( true );
			return;
		}

		$product->delete_meta_data( Design::PRODUCT_META );
		$product->delete_meta_data( Design::PAPER_META );
	}
}
