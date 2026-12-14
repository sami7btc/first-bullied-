<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Catalog {
	const PAGE = 'wajhat-catalog';
	const ACTION = 'wajhat_publish_cards';

	public static function register() {
		add_action( 'admin_menu', static function () {
			add_submenu_page( 'edit.php?post_type=product', 'منتجات الدعوات', 'منتجات الدعوات', 'manage_woocommerce', self::PAGE, [ self::class, 'page' ] );
		} );
		add_action( 'admin_post_' . self::ACTION, [ self::class, 'publish' ] );
	}

	private static function authorize() {
		foreach ( [ 'manage_woocommerce', 'publish_products', 'edit_products', 'upload_files' ] as $permission ) {
			if ( ! current_user_can( $permission ) ) wp_die( 'غير مسموح.' );
		}
	}

	private static function existing( $key ) {
		$id = wc_get_product_id_by_sku( 'wj-paper-' . $key );
		if ( $id ) return $id;
		$ids = get_posts( [
			'post_type' => 'product', 'post_status' => [ 'publish', 'private', 'draft', 'pending', 'future', 'trash' ],
			'fields' => 'ids', 'posts_per_page' => 1, 'meta_key' => '_wajhat_catalog_key', 'meta_value' => $key,
		] );
		return $ids[0] ?? 0;
	}

	private static function category( $group, $key ) {
		$slugs = [
			'wedding-noor' => [ 'wedding-invitation', 'wedding' ],
			'graduation' => [ 'graduation-party', 'graduation' ],
			'newborn' => [ 'baby-shower', 'newborn' ],
			'birthday' => [ 'kids-birthday', 'birthday' ],
			'gatherings' => [ 'family-gathering', 'gatherings' ],
			'congratulations' => [ 'thank-you', 'congratulations' ],
			'business' => [ 'corporate-event', 'business' ],
			'eid' => [ in_array( $key, [ 'crescent', 'dawn', 'stars' ], true ) ? 'eid-fitr' : 'eid-adha', 'eid' ],
		];
		foreach ( $slugs[ $group ] as $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term ) return $term;
		}
		return null;
	}

	public static function page() {
		self::authorize();
		echo '<div class="wrap"><h1>منتجات الدعوات</h1>';
		echo '<p>تُنشر التصاميم الناقصة كمنتجات رقمية مستقلة. لا تتغيّر المنتجات الموجودة أو أسعارها.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( self::ACTION );
		echo '<input type="hidden" name="action" value="' . self::ACTION . '">';
		echo '<table class="widefat striped"><thead><tr><th>التصميم</th><th>التصنيف</th><th>الحالة</th></tr></thead><tbody>';
		$missing = 0;
		foreach ( Design::stationery() as $key => [ $name, $group ] ) {
			$term = self::category( $group, $key );
			$id = self::existing( $key );
			if ( ! $id && $term ) ++$missing;
			$status = $id ? ( 'publish' === get_post_status( $id ) ? 'منشور' : 'موجود وغير منشور' ) : ( $term ? 'جاهز للنشر' : 'التصنيف غير متوفر' );
			echo '<tr><td>' . esc_html( $name ) . '</td><td>' . esc_html( $term->name ?? '—' ) . '</td><td>' . esc_html( $status ) . '</td></tr>';
		}
		echo '</tbody></table>';
		if ( $missing ) {
			echo '<p><label>سعر كل منتج جديد (' . esc_html( get_woocommerce_currency() ) . ') <input type="number" name="unit_price" min="0.01" step="0.01" required value="39"></label></p>';
			submit_button( 'نشر التصاميم الجديدة (' . $missing . ')' );
		}
		echo '</form></div>';
	}

	private static function cover( $key, $name ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$file = dirname( __DIR__ ) . '/assets/covers/' . $key . '.webp';
		$temp = wp_tempnam( basename( $file ) );
		if ( ! $temp || ! copy( $file, $temp ) ) throw new \RuntimeException( 'تعذّر نسخ صورة التصميم.' );
		try {
			$id = media_handle_sideload( [ 'name' => 'wajhat-' . $key . '.webp', 'tmp_name' => $temp ], 0, $name );
			if ( is_wp_error( $id ) ) throw new \RuntimeException( $id->get_error_message() );
			update_post_meta( $id, '_wp_attachment_image_alt', $name );
			return $id;
		} finally {
			if ( is_file( $temp ) ) wp_delete_file( $temp );
		}
	}

	public static function publish() {
		self::authorize();
		check_admin_referer( self::ACTION );
		$price = $_POST['unit_price'] ?? '';
		if ( ! is_string( $price ) || ! preg_match( '/^\d{1,6}(?:\.\d{1,2})?$/D', $price ) || (float) $price <= 0 ) wp_die( 'راجع السعر.' );
		$lock = 'wajhat_catalog_running';
		$started = (int) get_option( $lock );
		if ( $started && $started < time() - 300 ) delete_option( $lock );
		if ( ! add_option( $lock, time(), '', false ) ) wp_die( 'يجري نشر التصاميم الآن.' );
		$errors = [];
		try {
			foreach ( Design::stationery() as $key => [ $name, $group ] ) {
				$category = self::category( $group, $key );
				if ( ! $category || self::existing( $key ) ) continue;
				try {
					$item = new \WC_Product_Simple();
					$item->set_name( $name );
					$item->set_slug( 'wajhat-' . $key );
					$item->set_sku( 'wj-paper-' . $key );
					$item->set_virtual( true );
					$item->set_regular_price( $price );
					$item->set_price( $price );
					$item->set_category_ids( [ $category->term_id ] );
					$item->set_catalog_visibility( 'visible' );
					$item->set_featured( in_array( $key, [ 'peony', 'laurel', 'balloon', 'crescent' ], true ) );
					$item->set_short_description( 'دعوة رقمية قابلة للتخصيص. أضف الأسماء والتاريخ والمكان وراجع التصميم قبل الطلب.' );
					$item->update_meta_data( Design::PRODUCT_META, $group );
					$item->update_meta_data( Design::PAPER_META, $key );
					$item->update_meta_data( '_wajhat_catalog_key', $key );
					$item->set_image_id( self::cover( $key, $category->name . ' — ' . $name ) );
					$item->set_status( 'publish' );
					if ( ! $item->save() ) throw new \RuntimeException( 'تعذّر حفظ المنتج.' );
				} catch ( \Throwable $error ) {
					$errors[] = $name . ' — ' . $error->getMessage();
				}
			}
		} finally {
			delete_option( $lock );
		}
		if ( $errors ) wp_die( esc_html( implode( ' / ', $errors ) ) );
		wp_safe_redirect( admin_url( 'edit.php?post_type=product&page=' . self::PAGE ) );
		exit;
	}
}
