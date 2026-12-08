<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Design {
	public const ID = 'wedding-noor';
	public const VERSION = 1;
	public const PRODUCT_META = '_wajhat_card_design';

	public static function matches( $product ) {
		return $product instanceof \WC_Product
			&& $product->is_type( 'simple' )
			&& self::ID === $product->get_meta( self::PRODUCT_META );
	}

	public static function preview() {
		require dirname( __DIR__ ) . '/templates/cards/wedding-noor/v1/preview.php';
	}
}
