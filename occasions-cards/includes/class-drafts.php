<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Drafts {
	private static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wajhat_drafts';
	}

	public static function register() {
		if ( ! get_option( 'wajhat_drafts_v1' ) ) {
			global $wpdb;
			$table = self::table();
			$charset = $wpdb->get_charset_collate();
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta( "CREATE TABLE $table (
				id char(36) NOT NULL,
				owner_id bigint(20) unsigned NOT NULL,
				product_id bigint(20) unsigned NOT NULL,
				title varchar(80) NOT NULL,
				payload longtext NOT NULL,
				revision int unsigned NOT NULL,
				updated datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY owner_id (owner_id)
			) $charset;" );
			if ( $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) ) {
				update_option( 'wajhat_drafts_v1', 1 );
			}
		}
		add_action( 'wp_ajax_wj_save_draft', [ self::class, 'save' ] );
		add_action( 'admin_post_wj_delete_draft', [ self::class, 'delete' ] );
		add_action( 'delete_user', [ self::class, 'erase' ] );
		add_filter( 'wp_privacy_personal_data_erasers', static function ( $erasers ) {
			$erasers['wj-drafts'] = [
				'eraser_friendly_name' => 'مسودات الدعوات',
				'callback' => static function ( $email ) {
					$user = get_user_by( 'email', $email );
					$count = $user ? self::erase( $user->ID ) : 0;
					return [ 'items_removed' => (bool) $count, 'items_retained' => false === $count, 'messages' => [], 'done' => true ];
				},
			];
			return $erasers;
		} );
		add_filter( 'query_vars', static function ( $vars ) {
			$vars[] = 'wj-drafts';
			return $vars;
		} );
		add_filter( 'woocommerce_account_menu_items', static function ( $items ) {
			return array_slice( $items, 0, 1, true ) + [ 'wj-drafts' => 'مسوداتي' ] + $items;
		} );
		add_filter( 'woocommerce_get_endpoint_url', static function ( $url, $endpoint ) {
			return 'wj-drafts' === $endpoint ? self::url() : $url;
		}, 10, 2 );
		add_action( 'woocommerce_account_wj-drafts_endpoint', [ self::class, 'listing' ] );
		add_action( 'template_redirect', static function () {
			if ( isset( $_GET['wj_draft'] ) || isset( $_GET['wj-drafts'] ) ) {
				nocache_headers();
			}
		} );
		add_action( 'wp_enqueue_scripts', static function () {
			if ( is_account_page() || is_product() ) {
				wp_enqueue_style( 'wj-drafts', plugins_url( 'assets/account-drafts.css', WAJHAT_CARDS_FILE ), [], WAJHAT_CARDS_VERSION );
			}
		}, 30 );
	}

	public static function url() {
		return add_query_arg( 'wj-drafts', '1', wc_get_page_permalink( 'myaccount' ) );
	}

	public static function current( $product ) {
		global $wpdb;
		$id = $_GET['wj_draft'] ?? '';
		if ( ! get_current_user_id() || ! is_string( $id ) || ! wp_is_uuid( $id, 4 ) ) return null;
		$table = self::table();
		return $wpdb->get_row( $wpdb->prepare(
			"SELECT id, title, revision, payload FROM $table WHERE owner_id=%d AND product_id=%d AND id=%s",
			get_current_user_id(), $product->get_id(), $id
		) );
	}

	public static function save() {
		global $wpdb;
		check_ajax_referer( 'wj_save_draft', 'nonce' );
		$owner = get_current_user_id();
		$data = wp_unslash( $_POST );
		$product = wc_get_product( absint( $data['product'] ?? 0 ) );
		if ( ! $owner || ! Design::matches( $product ) || 'publish' !== $product->get_status() || post_password_required( $product->get_id() ) ) {
			wp_send_json_error( 'التصميم غير متاح.', 403 );
		}
		$title = sanitize_text_field( $data['title'] ?? '' );
		$input = $data['fields'] ?? null;
		if ( '' === $title || preg_match_all( '/./us', $title ) > 60 || ! is_array( $input ) ) {
			wp_send_json_error( 'اكتب اسمًا للمسودة من ١ إلى ٦٠ حرفًا.', 400 );
		}
		$fields = Card_Fields::validate( $input, 2, true );
		if ( is_wp_error( $fields ) ) wp_send_json_error( $fields->get_error_message(), 400 );
		$id = $data['id'] ?? '';
		$table = self::table();
		$row = [
			'title' => $title, 'updated' => current_time( 'mysql', true ),
			'payload' => wp_json_encode( $fields, JSON_UNESCAPED_UNICODE ),
		];
		if ( '' === $id ) {
			if ( (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE owner_id=%d", $owner ) ) >= 30 ) {
				wp_send_json_error( 'لديك ٣٠ مسودة. احذف مسودة قديمة لإضافة أخرى.', 400 );
			}
			$id = wp_generate_uuid4();
			$rev = 1;
			$result = $wpdb->insert( $table, $row + [ 'id' => $id, 'owner_id' => $owner, 'product_id' => $product->get_id(), 'revision' => $rev ] );
		} else {
			$previous = absint( $data['revision'] ?? 0 );
			if ( ! is_string( $id ) || ! wp_is_uuid( $id, 4 ) || ! $previous ) wp_send_json_error( 'مسودة غير متاحة.', 400 );
			$rev = $previous + 1;
			$result = $wpdb->update( $table, $row + [ 'revision' => $rev ], [
				'id' => $id, 'owner_id' => $owner, 'product_id' => $product->get_id(), 'revision' => $previous,
			] );
			if ( 0 === $result ) wp_send_json_error( 'تغيّرت المسودة أو حُذفت. احفظ نسخة للاحتفاظ بتعديلاتك.', 409 );
		}
		if ( ! $result ) wp_send_json_error( 'تعذر الحفظ. أعد المحاولة.', 500 );
		wp_send_json_success( [ 'id' => $id, 'revision' => $rev, 'title' => $title ] );
	}

	public static function listing() {
		global $wpdb;
		if ( ! get_current_user_id() ) return;
		$table = self::table();
		$drafts = $wpdb->get_results( $wpdb->prepare( "SELECT id, title, product_id, updated, revision FROM $table WHERE owner_id=%d ORDER BY updated DESC", get_current_user_id() ) );
		require dirname( __DIR__ ) . '/templates/account-drafts.php';
	}

	public static function erase( $user ) {
		global $wpdb;
		return $wpdb->delete( self::table(), [ 'owner_id' => $user ] );
	}

	public static function delete() {
		global $wpdb;
		$id = $_POST['draft'] ?? '';
		if ( ! is_string( $id ) || ! wp_is_uuid( $id, 4 ) ) wp_die( 'مسودة غير متاحة.' );
		check_admin_referer( 'wj_delete_' . $id );
		$result = $wpdb->delete( self::table(), [ 'owner_id' => get_current_user_id(), 'id' => $id, 'revision' => absint( $_POST['revision'] ?? 0 ) ] );
		wp_safe_redirect( add_query_arg( 'removed', $result ? 1 : 0, self::url() ) );
		exit;
	}
}
