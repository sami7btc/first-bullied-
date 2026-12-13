<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Card_Revisions {
	public const LIMIT = 2;
	private const SCHEMA_VERSION = '1';
	private const OPTION = 'wajhat_cards_schema';

	private static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wajhat_card_revisions';
	}

	public static function install() {
		global $wpdb;
		$table = self::table();
		$charset = $wpdb->get_charset_collate();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( "CREATE TABLE $table (
			item_id bigint(20) unsigned NOT NULL,
			order_id bigint(20) unsigned NOT NULL,
			share_token varchar(64) DEFAULT NULL,
			revision_count tinyint unsigned NOT NULL DEFAULT 0,
			revisions longtext NOT NULL,
			PRIMARY KEY  (item_id),
			KEY order_id (order_id),
			UNIQUE KEY share_token (share_token)
		) $charset;" );
		if ( $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) ) {
			update_option( self::OPTION, self::SCHEMA_VERSION );
		}
	}

	public static function register() {
		if ( ! self::ready() ) {
			self::install();
		}
		add_action( 'woocommerce_delete_order_item', [ self::class, 'remove_item' ] );
		add_action( 'woocommerce_delete_order', [ self::class, 'remove_order' ] );
		add_action( 'woocommerce_privacy_remove_order_personal_data', [ self::class, 'erase_order' ] );
		add_action( 'delete_user', [ self::class, 'erase_customer' ], 5 );
	}

	public static function ready() {
		return self::SCHEMA_VERSION === get_option( self::OPTION );
	}

	public static function get( $item_id, $order_id ) {
		global $wpdb;
		if ( ! self::ready() ) {
			return null;
		}
		$table = self::table();
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE item_id = %d AND order_id = %d", $item_id, $order_id ) );
	}

	public static function by_token( $token ) {
		global $wpdb;
		if ( ! self::ready() ) {
			return null;
		}
		$table = self::table();
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE share_token = %s", $token ) );
	}

	private static function ensure_row( $item_id, $order_id ) {
		global $wpdb;
		$table = self::table();
		$wpdb->query( $wpdb->prepare(
			"INSERT IGNORE INTO $table (item_id, order_id, revisions) VALUES (%d, %d, %s)",
			$item_id,
			$order_id,
			'[]'
		) );
		return self::get( $item_id, $order_id );
	}

	public static function latest( $original, $record ) {
		$revisions = $record ? json_decode( $record->revisions, true ) : [];
		$revision = $revisions[ (int) ( $record->revision_count ?? 0 ) - 1 ] ?? null;
		$fields = $revision['fields'] ?? $original;
		foreach ( [ '_template', 'layers', 'photo' ] as $key ) {
			if ( isset( $original[ $key ] ) ) {
				$fields[ $key ] = $original[ $key ];
			}
		}
		return $fields;
	}

	public static function change_link( $item_id, $order_id, $enable ) {
		global $wpdb;
		$record = self::ensure_row( $item_id, $order_id );
		if ( ! $record ) {
			return 'unavailable';
		}
		if ( $enable === ( null !== $record->share_token ) ) {
			return $enable ? 'enabled' : 'disabled';
		}

		$changed = $wpdb->update(
			self::table(),
			[ 'share_token' => $enable ? bin2hex( random_bytes( 32 ) ) : null ],
			[ 'item_id' => $item_id, 'order_id' => $order_id, 'share_token' => $record->share_token ],
			[ '%s' ],
			[ '%d', '%d', '%s' ]
		);
		return 1 === $changed ? ( $enable ? 'enabled' : 'disabled' ) : 'conflict';
	}

	public static function revise( $item_id, $order_id, $expected, $original, $fields ) {
		global $wpdb;
		$record = self::ensure_row( $item_id, $order_id );
		if ( ! $record ) {
			return 'unavailable';
		}
		$count = (int) $record->revision_count;
		if ( $count >= self::LIMIT ) {
			return 'limit';
		}
		if ( $expected !== $count ) {
			return 'conflict';
		}
		$current = self::latest( $original, $record );
		unset( $current['_template'], $current['layers'], $current['photo'], $fields['layers'], $fields['photo'] );
		if ( $current === $fields ) {
			return 'unchanged';
		}

		$revisions = json_decode( $record->revisions, true );
		if ( ! is_array( $revisions ) || count( $revisions ) !== $count ) {
			return 'unavailable';
		}
		$revisions[] = [ 'fields' => $fields, 'saved_at' => gmdate( 'c' ) ];
		$json = wp_json_encode( $revisions );
		if ( false === $json ) {
			return 'unavailable';
		}
		$changed = $wpdb->update(
			self::table(),
			[ 'revision_count' => $count + 1, 'revisions' => $json ],
			[ 'item_id' => $item_id, 'order_id' => $order_id, 'revision_count' => $count ],
			[ '%d', '%s' ],
			[ '%d', '%d', '%d' ]
		);
		return 1 === $changed ? 'saved' : 'conflict';
	}

	public static function remove_item( $item_id ) {
		global $wpdb;
		if ( self::ready() ) {
			$wpdb->delete( self::table(), [ 'item_id' => $item_id ], [ '%d' ] );
		}
	}

	public static function remove_order( $order_id ) {
		global $wpdb;
		if ( self::ready() ) {
			$wpdb->delete( self::table(), [ 'order_id' => $order_id ], [ '%d' ] );
		}
	}

	public static function erase_customer( $user_id ) {
		$page = 1;
		$size = 25;
		do {
			$orders = wc_get_orders( [
				'type'        => 'shop_order',
				'customer_id' => $user_id,
				'limit'       => $size,
				'paged'       => $page,
			] );
			foreach ( $orders as $order ) {
				self::erase_order( $order );
			}
			++$page;
		} while ( count( $orders ) === $size );
	}

	public static function erase_order( $order ) {
		self::remove_order( $order->get_id() );
		foreach ( $order->get_items() as $item ) {
			if ( $item->meta_exists( Cart_Order::META ) ) {
				$item->delete_meta_data( Cart_Order::META );
				$item->save_meta_data();
			}
		}
	}
}
