<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Invitation_Links {
	public static function register() {
		add_action( 'template_redirect', [ self::class, 'view' ], 0 );
		add_action( 'admin_post_wajhat_manage_invitation', [ self::class, 'manage' ] );
	}

	public static function url( $token ) {
		return add_query_arg( 'wajhat_invite', $token, home_url( '/' ) );
	}

	public static function whatsapp( $url ) {
		return 'https://wa.me/?text=' . rawurlencode( "تفضّلوا رابط الدعوة\n" . $url );
	}

	public static function nonce_action( $order_id, $item_id ) {
		return 'wajhat_manage_invitation_' . $order_id . '_' . $item_id;
	}

	public static function manage() {
		$order_id = self::request_number( 'order_id' );
		$item_id = self::request_number( 'item_id' );
		$order = wc_get_order( $order_id );
		$nonce = $_POST['_wpnonce'] ?? null;
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' )
			|| ! Delivery::is_owner_of_paid_order( $order )
			|| ! is_string( $nonce )
			|| ! wp_verify_nonce( wp_unslash( $nonce ), self::nonce_action( $order_id, $item_id ) ) ) {
			wp_die( 'هذه العملية متاحة لصاحب الطلب المدفوع فقط.', '', [ 'response' => 403 ] );
		}

		$item = $order->get_item( $item_id );
		$original = Delivery::original_fields( $item, $order_id );
		if ( ! $original ) {
			wp_die( 'البطاقة غير موجودة في هذا الطلب.', '', [ 'response' => 404 ] );
		}
		$intent = $_POST['wajhat_intent'] ?? '';
		$result = 'unavailable';
		if ( Card_Revisions::ready() ) {
			switch ( $intent ) {
				case 'enable':
				case 'disable':
					$result = Card_Revisions::change_link( $item_id, $order_id, 'enable' === $intent );
					break;
				case 'edit':
					$fields = Card_Fields::from_request( Design::order_item_version( $item ) );
					if ( ! is_wp_error( $fields ) && isset( $fields['palette'] ) && $fields['palette'] !== ( $original['palette'] ?? 'ivory' ) ) {
						$fields['tint'] = '1';
					}
					$result = is_wp_error( $fields )
						? 'invalid'
						: Card_Revisions::revise( $item_id, $order_id, self::request_number( 'revision' ), $original, $fields );
					break;
			}
		}
		$back = add_query_arg( [ 'wajhat_item' => $item_id, 'wajhat_result' => $result ], $order->get_view_order_url() );
		wp_safe_redirect( $back . '#wajhat-card-' . $item_id, 303 );
		exit;
	}

	private static function request_number( $key ) {
		$value = $_POST[ $key ] ?? null;
		return is_string( $value ) && ctype_digit( $value ) ? (int) $value : -1;
	}

	public static function view() {
		if ( ! array_key_exists( 'wajhat_invite', $_GET ) ) {
			return;
		}
		$token = $_GET['wajhat_invite'];
		$fields = null;
		$version = 0;
		if ( in_array( $_SERVER['REQUEST_METHOD'] ?? '', [ 'GET', 'HEAD' ], true )
			&& is_string( $token ) && preg_match( '/\A[a-f0-9]{64}\z/', $token ) ) {
			$record = Card_Revisions::by_token( $token );
			$order = $record ? wc_get_order( (int) $record->order_id ) : false;
			if ( Delivery::is_paid_order( $order ) && get_userdata( $order->get_customer_id() ) ) {
				$item = $order->get_item( (int) $record->item_id );
				$original = Delivery::original_fields( $item, $order->get_id() );
				if ( $original ) {
					$version = Design::order_item_version( $item );
					$fields = Card_Revisions::latest( $original, $record );
				}
			}
		}

		status_header( $fields ? 200 : 404 );
		nocache_headers();
		header( 'Referrer-Policy: no-referrer' );
		header( 'X-Robots-Tag: noindex, nofollow, noarchive' );
		header( 'Content-Type: text/html; charset=UTF-8' );
		if ( 'HEAD' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			require dirname( __DIR__ ) . '/templates/shared-invitation.php';
		}
		exit;
	}
}
