<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-layers.php';

final class Card_Fields {
	public static function schema( $version = 1 ) {
		$fields = [
			'names'   => [ 'label' => 'الأسماء', 'type' => 'text', 'limit' => 70, 'example' => 'لينا وراشد' ],
			'date'    => [ 'label' => 'التاريخ', 'type' => 'date', 'limit' => 10, 'example' => 'تاريخ المناسبة' ],
			'venue'   => [ 'label' => 'المكان', 'type' => 'text', 'limit' => 90, 'example' => 'مكان المناسبة' ],
			'message' => [ 'label' => 'نص الدعوة', 'type' => 'textarea', 'limit' => 160, 'example' => 'بحضوركم تكتمل فرحتنا', 'optional' => true ],
		];
		if ( 2 === $version ) {
			$fields = [
				'title' => [ 'label' => 'عنوان الدعوة', 'type' => 'text', 'limit' => 42, 'example' => 'دعوة زفاف', 'optional' => true ],
				'names' => $fields['names'],
				'date'  => $fields['date'],
				'time'  => [ 'label' => 'وقت المناسبة', 'type' => 'time', 'limit' => 5, 'example' => '', 'optional' => true ],
				'venue' => $fields['venue'],
				'message' => $fields['message'],
			];
		}
		return $fields;
	}

	public static function from_request( $version = Design::VERSION ) {
		$input = $_POST['wajhat_card'] ?? null;
		if ( ! is_array( $input ) ) {
			return new \WP_Error( 'wajhat_fields', 'خصّص البطاقة من صفحة التصميم أولًا.' );
		}
		return self::validate( wp_unslash( $input ), $version );
	}

	public static function validate( array $input, $version = 1, $draft = false ) {
		$values = [];
		foreach ( self::schema( $version ) as $key => $field ) {
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > 4 * $field['limit'] ) {
				return new \WP_Error( 'wajhat_length', sprintf( 'راجع طول حقل %s.', $field['label'] ) );
			}

			$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
			if ( preg_match_all( '/./us', $value ) > $field['limit'] || ( ! $draft && empty( $field['optional'] ) && '' === $value ) ) {
				return new \WP_Error( 'wajhat_field', sprintf( 'أدخل قيمة صالحة في حقل %s.', $field['label'] ) );
			}
			$values[ $key ] = $value;
		}

		$date = \DateTimeImmutable::createFromFormat( '!Y-m-d', $values['date'] );
		if ( ( ! $draft || '' !== $values['date'] ) && ( ! $date || $date->format( 'Y-m-d' ) !== $values['date'] ) ) {
			return new \WP_Error( 'wajhat_date', 'أدخل تاريخًا صحيحًا للمناسبة.' );
		}
		if ( 2 === $version ) {
			if ( '' !== $values['time'] && ! preg_match( '/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $values['time'] ) ) {
				return new \WP_Error( 'wajhat_time', 'أدخل وقتًا صحيحًا للمناسبة.' );
			}
			// Orders created before paper tinting retain their original artwork.
			if ( '1' === ( $input['tint'] ?? '' ) ) {
				$values['tint'] = '1';
			}
			foreach ( Design::choices() as $key => $choice ) {
				$value = $input[ $key ] ?? array_key_first( $choice['options'] );
				if ( ! is_string( $value ) || ! isset( $choice['options'][ $value ] ) ) {
					return new \WP_Error( 'wajhat_style', 'اختر لونًا وخطًا وحجمًا من الخيارات المتاحة.' );
				}
				// Keep the previous field structure for unchanged classic cards.
				if ( ! $draft && ( ( 'paper' === $key && 'base' === $value ) || ( 'fit' === $key && 'legacy' === $value ) || ( 'frame' === $key && 'original' === $value ) ) ) {
					continue;
				}
				$values[ $key ] = $value;
			}
		}
		if ( 2 === $version && isset( $input['layout'] ) && '' !== $input['layout'] ) {
			$layout = self::layout( $input['layout'] );
			if ( ! $layout ) {
				return new \WP_Error( 'wajhat_layout', 'راجع تنسيق النصوص أو أعد ضبطه.' );
			}
			$values['layout'] = wp_json_encode( $layout );
		}
		if ( 2 === $version && ( '' !== ( $input['layers'] ?? '' ) || '' !== ( $input['photo'] ?? '' ) ) ) {
			$art = Layers::validate( $input['layers'] ?? '', $input['photo'] ?? '' );
			if ( is_wp_error( $art ) ) {
				return $art;
			}
			$values += $art;
		}
		return $values;
	}

	public static function layout( $raw ) {
		if ( ! is_string( $raw ) || strlen( $raw ) > 1600 ) {
			return false;
		}
		$items = json_decode( $raw, true, 4 );
		$keys = [ 'title', 'names', 'message', 'date', 'venue' ];
		if ( ! is_array( $items ) || array_diff( array_keys( $items ), $keys ) ) {
			return false;
		}
		$ranges = [ 'angle' => [ -180, 180 ], 'size' => [ 70, 140 ], 'x' => [ -400, 400 ], 'y' => [ -120, 120 ], 'spacing' => [ 120, 170 ] ];
		$options = [
			'font' => array_merge( [ 'auto' ], array_keys( Design::choices()['font']['options'] ) ),
			'align' => [ 'center', 'right', 'left' ],
			'ink' => [ 'auto', 'wine', 'green', 'brown', 'black' ],
		];
		foreach ( $items as $style ) {
			if ( ! is_array( $style ) || ! $style || array_diff_key( $style, $ranges, $options ) ) {
				return false;
			}
			foreach ( $style as $key => $value ) {
				if ( 'ink' === $key && is_string( $value ) && preg_match( '/^#[0-9a-f]{6}$/iD', $value ) ) {
					continue;
				}
				if ( isset( $ranges[ $key ] ) ) {
					if ( ! is_int( $value ) || $value < $ranges[ $key ][0] || $value > $ranges[ $key ][1] ) {
						return false;
					}
				} elseif ( ! in_array( $value, $options[ $key ], true ) ) {
					return false;
				}
			}
		}
		return $items;
	}
}
