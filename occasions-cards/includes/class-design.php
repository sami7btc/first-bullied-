<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Design {
	public const ID = 'wedding-noor';
	public const VERSION = 2;
	public const PAPER_META = '_wajhat_default_paper';
	public const PRODUCT_META = '_wajhat_card_design';

	public static function matches( $product ) {
		return $product instanceof \WC_Product
			&& $product->is_type( 'simple' )
			&& null !== Blueprints::find( $product->get_meta( self::PRODUCT_META ) );
	}

	public static function stationery() {
		return [
			'peony'    => [ 'ورد عنابي', 'wedding-noor' ],
			'orchid'   => [ 'أوركيد اللؤلؤ', 'wedding-noor' ],
			'laurel'   => [ 'فخر التخرّج', 'graduation' ],
			'diploma'  => [ 'وشاح الإنجاز', 'graduation' ],
			'balloon'  => [ 'منطاد الغيم', 'newborn' ],
			'fawn'     => [ 'غزال الورد', 'newborn' ],
			'crescent' => [ 'هلال وذهب', 'eid' ],
			'lantern'  => [ 'فوانيس العيد', 'eid' ],
			'iris' => [ 'سوسن', 'wedding-noor' ],
			'jasmine' => [ 'ياسمين', 'wedding-noor' ],
			'silk' => [ 'حرير', 'wedding-noor' ],
			'olive' => [ 'زيتون', 'wedding-noor' ],
			'pearls' => [ 'لآلئ', 'wedding-noor' ],
			'vows' => [ 'ميثاق', 'wedding-noor' ],
			'honor' => [ 'وسام', 'graduation' ],
			'summit' => [ 'القمة', 'graduation' ],
			'orbit' => [ 'مدارات', 'graduation' ],
			'ivy' => [ 'إكليل', 'graduation' ],
			'cloud' => [ 'غيمة', 'newborn' ],
			'bloom' => [ 'براعم', 'newborn' ],
			'dream' => [ 'حلم', 'newborn' ],
			'moon' => [ 'قمر', 'newborn' ],
			'oasis' => [ 'واحة', 'eid' ],
			'dawn' => [ 'فجر', 'eid' ],
			'lattice' => [ 'مشربية', 'eid' ],
			'stars' => [ 'نجوم', 'eid' ],
			'confetti' => [ 'بهجة', 'birthday' ],
			'feast' => [ 'لمّة', 'gatherings' ],
			'grace' => [ 'امتنان', 'congratulations' ],
			'forum' => [ 'آفاق', 'business' ],
		];
	}

	public static function choices() {
		return [
			'palette'   => [ 'label' => 'لون البطاقة', 'options' => [ 'ivory' => 'عاجي', 'rose' => 'وردي ترابي', 'olive' => 'زيتوني', 'pearl' => 'لؤلؤي', 'sand' => 'رملي' ] ],
			'font'      => [ 'label' => 'الخط', 'options' => [ 'naskh' => 'نسخ', 'tajawal' => 'تجوال', 'amiri' => 'أميري', 'ruqaa' => 'عارف رقعة' ] ],
			'paper'     => [ 'label' => 'خلفية الدعوة', 'options' => [ 'base' => 'التصميم الأصلي' ] + array_map( static function ( $item ) { return $item[0]; }, self::stationery() ) ],
			'frame'     => [ 'label' => 'إطار الدعوة', 'options' => [ 'original' => 'الأصلي', 'arch' => 'قوس', 'sprig' => 'غصن', 'minimal' => 'بسيط' ] ],
			'fit'       => [ 'label' => 'توزيع الأسطر', 'options' => [ 'legacy' => 'عادي', 'balanced' => 'متوازن' ] ],
			'text_size' => [ 'label' => 'حجم الكتابة', 'options' => [ 'normal' => 'عادي', 'large' => 'أكبر' ] ],
		];
	}

	public static function order_item_version( $item ) {
		$card = $item->get_meta( Cart_Order::META );
		if ( ! is_array( $card ) || ! is_string( $card['design'] ?? null ) ) {
			return 0;
		}
		$version = (int) ( $card['design_version'] ?? 0 );
		if ( self::ID !== $card['design'] ) {
			return self::VERSION === $version && 1 === ( $card['template']['schema'] ?? null )
				&& preg_match( '/^(graduation|newborn|eid|birthday|gatherings|congratulations|business|studio-[1-9][0-9]*)$/D', $card['design'] ) ? $version : 0;
		}
		return in_array( $version, [ 1, self::VERSION ], true ) ? $version : 0;
	}

	public static function asset_url( $path ) {
		return add_query_arg( 'ver', WAJHAT_CARDS_VERSION, plugins_url( $path, WAJHAT_CARDS_FILE ) );
	}

	public static function enqueue_v2() {
		wp_enqueue_style( 'wajhat-card-fonts', plugins_url( 'assets/card-fonts.css', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION );
		wp_enqueue_script( 'wajhat-card-render-v2', plugins_url( 'templates/cards/wedding-noor/v2/render.js', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION, true );
	}

	public static function preview() {
		require dirname( __DIR__ ) . '/templates/cards/wedding-noor/v1/preview.php';
	}
}
