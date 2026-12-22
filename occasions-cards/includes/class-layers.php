<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Layers {
	public static function validate( $raw, $photo ) {
		$error = new \WP_Error( 'wajhat_layers', 'راجع عناصر البطاقة أو احذف الصورة وأضفها من جديد.' );
		if ( ! is_string( $raw ) || strlen( $raw ) > 8192 || ! is_string( $photo ) || strlen( $photo ) > 131072 ) {
			return $error;
		}
		$layers = json_decode( $raw, true, 4 );
		if ( ! is_array( $layers ) || count( $layers ) > 9 || array_keys( $layers ) !== range( 0, count( $layers ) - 1 ) ) {
			return $error;
		}
		$texts = 0;
		$photos = 0;
		foreach ( $layers as $layer ) {
			if ( 'text' === $layer ) {
				++$texts;
				continue;
			}
			if ( ! is_array( $layer ) || count( $layer ) !== ( 'caption' === ( $layer['kind'] ?? null ) ? 8 : 6 )
				|| ! in_array( $layer['kind'] ?? null, [ 'caption', 'photo', 'heart', 'bloom', 'spark', 'leaf', 'lotus', 'butterfly', 'palm', 'rings', 'bow', 'crown', 'moonstar', 'lantern', 'rosette', 'cap', 'balloons', 'gift' ], true )
				|| ! is_string( $layer['ink'] ?? null )
				|| ( ! preg_match( '/^#[0-9a-f]{6}$/iD', $layer['ink'] ) && ! in_array( $layer['ink'] ?? null, [ 'wine', 'green', 'gold', 'white', 'black' ], true ) ) ) {
				return $error;
			}
			if ( 'caption' === $layer['kind'] ) {
				$label = $layer['label'] ?? null;
				if ( ! is_string( $label ) || '' === trim( $label ) || preg_match( '/[<>\x00-\x1f]/u', $label )
					|| preg_match_all( '/./us', $label ) > 48 || ! in_array( $layer['font'] ?? null, [ 'naskh', 'tajawal', 'amiri', 'ruqaa' ], true ) ) {
					return $error;
				}
			}
			$photos += (int) ( 'photo' === $layer['kind'] );
			foreach ( [ 'size' => [ 60, 600 ], 'angle' => [ -180, 180 ], 'x' => [ 0, 1200 ], 'y' => [ 0, 1680 ] ] as $key => $bounds ) {
				if ( ! is_int( $layer[ $key ] ?? null ) || $layer[ $key ] < $bounds[0] || $layer[ $key ] > $bounds[1] ) {
					return $error;
				}
			}
			$r = $layer['size'] / 2;
			if ( min( $layer['x'], 1200 - $layer['x'], $layer['y'], 1680 - $layer['y'] ) < $r ) {
				return $error;
			}
		}
		if ( 1 !== $texts || $photos !== (int) ( '' !== $photo ) ) {
			return $error;
		}
		$values = [ 'layers' => wp_json_encode( $layers, JSON_UNESCAPED_UNICODE ) ];
		if ( $photos ) {
			$bytes = base64_decode( $photo, true );
			$info = $bytes ? @getimagesizefromstring( $bytes ) : false;
			if ( ! $info || IMAGETYPE_JPEG !== $info[2] || 600 !== $info[0] || 600 !== $info[1]
				|| base64_encode( $bytes ) !== $photo || substr( $bytes, -2 ) !== "\xff\xd9" ) {
				return $error;
			}
			$values['photo'] = $photo;
		}
		return $values;
	}
}
