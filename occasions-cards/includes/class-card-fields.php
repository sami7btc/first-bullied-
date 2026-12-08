<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Card_Fields {
	public static function schema() {
		return [
			'names'   => [ 'label' => 'الأسماء', 'type' => 'text', 'limit' => 70, 'example' => 'لينا وراشد' ],
			'date'    => [ 'label' => 'التاريخ', 'type' => 'date', 'limit' => 10, 'example' => 'تاريخ المناسبة' ],
			'venue'   => [ 'label' => 'المكان', 'type' => 'text', 'limit' => 90, 'example' => 'مكان المناسبة' ],
			'message' => [ 'label' => 'نص الدعوة', 'type' => 'textarea', 'limit' => 160, 'example' => 'بحضوركم تكتمل فرحتنا' ],
		];
	}

	public static function from_request() {
		$input = $_POST['wajhat_card'] ?? null;
		if ( ! is_array( $input ) ) {
			return new \WP_Error( 'wajhat_fields', 'خصّص البطاقة من صفحة التصميم أولًا.' );
		}
		return self::validate( wp_unslash( $input ) );
	}

	public static function validate( array $input ) {
		$values = [];
		foreach ( self::schema() as $key => $field ) {
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > 4 * $field['limit'] ) {
				return new \WP_Error( 'wajhat_length', sprintf( 'راجع طول حقل %s.', $field['label'] ) );
			}

			$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
			if ( preg_match_all( '/./us', $value ) > $field['limit'] || ( 'message' !== $key && '' === $value ) ) {
				return new \WP_Error( 'wajhat_field', sprintf( 'أدخل قيمة صالحة في حقل %s.', $field['label'] ) );
			}
			$values[ $key ] = $value;
		}

		$date = \DateTimeImmutable::createFromFormat( '!Y-m-d', $values['date'] );
		if ( ! $date || $date->format( 'Y-m-d' ) !== $values['date'] ) {
			return new \WP_Error( 'wajhat_date', 'أدخل تاريخًا صحيحًا للمناسبة.' );
		}

		return $values;
	}
}
