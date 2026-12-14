<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Blueprints {
	const TYPE = 'wajhat_blueprint';
	const META = '_wajhat_blueprint';

	public static function presets() {
		return [
			'graduation' => [ 'فرحة التخرج', 'دعوة تخرج', 'سارة', 'بكل فخر أدعوكم لمشاركتي فرحة تخرجي', 'cap', 'olive', 'tajawal' ],
			'newborn'    => [ 'أهلًا بالصغير', 'دعوة استقبال مولود', 'يوسف', 'نسعد بحضوركم ومشاركتنا فرحة مولودنا', 'stars', 'rose', 'naskh' ],
			'birthday' => [ 'بهجة الميلاد', 'حفل ميلاد', 'ليان', 'تعالوا نحتفل بسنة جديدة من الفرح', 'stars', 'rose', 'tajawal' ],
			'gatherings' => [ 'لمّة أحباب', 'دعوة عائلية', 'عائلة خالد', 'تكتمل جمعتنا بحضوركم', 'stars', 'olive', 'naskh' ],
			'congratulations' => [ 'امتنان', 'حفل شكر وتقدير', 'فريق العطاء', 'ندعوكم للاحتفاء بمن تركوا أثرًا جميلًا', 'stars', 'ivory', 'naskh' ],
			'business' => [ 'آفاق', 'دعوة لحضور ملتقى', 'ملتقى الأعمال', 'يسعدنا حضوركم ومشاركتكم في اللقاء', 'stars', 'pearl', 'tajawal' ],
			'eid'        => [ 'هلال العيد', 'دعوة العيد', 'عائلة عبدالله', 'عيدنا أجمل بجمعتكم، ننتظركم بكل حب', 'moon', 'ivory', 'naskh' ],
		];
	}

	public static function choices() {
		$list = [ Design::ID => 'زفاف نور' ];
		foreach ( self::presets() as $id => $preset ) {
			$list[ $id ] = $preset[0];
		}
		foreach ( get_posts( [ 'post_type' => self::TYPE, 'post_status' => 'private', 'numberposts' => -1 ] ) as $post ) {
			$list[ 'studio-' . $post->ID ] = $post->post_title . ' · #' . $post->ID;
		}
		return $list;
	}

	public static function find( $id ) {
		if ( ! is_string( $id ) ) {
			return null;
		}
		if ( Design::ID === $id ) {
			return [];
		}
		$base = self::presets()[ $id ] ?? null;
		if ( $base ) {
			return array_combine( [ 'name', 'title', 'names', 'message', 'motif', 'palette', 'font' ], $base ) + [ 'schema' => 1, 'background' => '', 'layout' => '' ];
		}
		if ( preg_match( '/^studio-([1-9][0-9]*)$/D', $id, $matches ) && self::TYPE === get_post_type( $matches[1] ) && 'private' === get_post_status( $matches[1] ) ) {
			$config = get_post_meta( $matches[1], self::META, true );
			if ( is_array( $config ) && 1 === ( $config['schema'] ?? null ) ) {
				return $config;
			}
		}
		return null;
	}

	// Only server-created snapshots reach the renderer. Never read a template URL from customer fields.
	public static function for_view( $config ) {
		if ( ! empty( $config['background'] ) ) {
			$config['background'] = trailingslashit( wp_get_upload_dir()['baseurl'] ) . 'wajhat-art/' . basename( $config['background'] );
		}
		return $config;
	}

	public static function snapshot( $product_id ) {
		$id = wc_get_product( $product_id )->get_meta( Design::PRODUCT_META );
		$config = self::find( $id );
		$posted = $_POST['wajhat_template'] ?? '';
		if ( null === $config || ( Design::ID !== $id && $posted !== $id ) || ( '' !== $posted && $posted !== $id ) ) {
			return new \WP_Error( 'wajhat_stale', 'تغيّر قالب البطاقة. حدّث الصفحة وراجع التصميم قبل الإضافة.' );
		}
		return [ 'design' => $id, 'template' => $config, 'design_version' => Design::VERSION ];
	}

	public static function background( $attachment ) {
		if ( ! $attachment ) {
			return '';
		}
		$file = get_attached_file( $attachment );
		$uploads = wp_get_upload_dir();
		$base = realpath( $uploads['basedir'] );
		$path = $file ? realpath( $file ) : false;
		$invalid = new \WP_Error( 'art', 'اختر صورة محلية من المكتبة بصيغة PNG أو JPG أو WebP، بحجم أقصاه ٥ ميغابايت وأبعاد لا تتجاوز ٤٠٩٦ بكسل.' );
		if ( ! current_user_can( 'edit_post', $attachment ) || 'attachment' !== get_post_type( $attachment )
			|| ! $base || ! $path || 0 !== strpos( $path, $base . DIRECTORY_SEPARATOR ) || ! is_file( $path ) || filesize( $path ) > 5 * MB_IN_BYTES ) {
			return $invalid;
		}
		$info = wp_getimagesize( $path );
		$ext = [ 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp' ][ $info['mime'] ?? '' ] ?? '';
		if ( ! $ext || max( $info[0], $info[1] ) > 4096 ) {
			return $invalid;
		}
		// Keep an immutable public artwork copy, separate from customer data.
		$dir = $uploads['basedir'] . '/wajhat-art/';
		$hash = hash_file( 'sha256', $path );
		$name = $hash . '.' . $ext;
		if ( ! $hash || ! wp_mkdir_p( $dir ) || ( ! file_exists( $dir . $name ) && ! copy( $path, $dir . $name ) )
			|| hash_file( 'sha256', $dir . $name ) !== $hash ) {
			return new \WP_Error( 'save_art', 'تعذّر حفظ نسخة الخلفية في مجلد الرفع.' );
		}
		return $name;
	}
}
