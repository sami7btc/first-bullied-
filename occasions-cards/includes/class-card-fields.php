<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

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

	public static function validate( array $input, $version = 1 ) {
		$values = [];
		foreach ( self::schema( $version ) as $key => $field ) {
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > 4 * $field['limit'] ) {
				return new \WP_Error( 'wajhat_length', sprintf( 'راجع طول حقل %s.', $field['label'] ) );
			}

			$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
			if ( preg_match_all( '/./us', $value ) > $field['limit'] || ( empty( $field['optional'] ) && '' === $value ) ) {
				return new \WP_Error( 'wajhat_field', sprintf( 'أدخل قيمة صالحة في حقل %s.', $field['label'] ) );
			}
			$values[ $key ] = $value;
		}

		$date = \DateTimeImmutable::createFromFormat( '!Y-m-d', $values['date'] );
		if ( ! $date || $date->format( 'Y-m-d' ) !== $values['date'] ) {
			return new \WP_Error( 'wajhat_date', 'أدخل تاريخًا صحيحًا للمناسبة.' );
		}
		if ( 2 === $version ) {
			if ( '' !== $values['time'] && ! preg_match( '/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $values['time'] ) ) {
				return new \WP_Error( 'wajhat_time', 'أدخل وقتًا صحيحًا للمناسبة.' );
			}
			foreach ( Design::choices() as $key => $choice ) {
				$value = $input[ $key ] ?? array_key_first( $choice['options'] );
				if ( ! is_string( $value ) || ! isset( $choice['options'][ $value ] ) ) {
					return new \WP_Error( 'wajhat_style', 'اختر لونًا وخطًا وحجمًا من الخيارات المتاحة.' );
				}
				$values[ $key ] = $value;
			}
		}
		return $values;
	}
}
