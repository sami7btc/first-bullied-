<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Studio {
	const PAGE = 'wajhat-studio';
	const CAP = 'manage_woocommerce';

	public static function register() {
		add_action( 'init', static function () {
			register_post_type( Blueprints::TYPE, [
				'public' => false, 'show_ui' => false, 'rewrite' => false, 'query_var' => false,
				'capability_type' => 'wajhat_blueprint', 'supports' => [ 'title' ],
			] );
		} );
		add_action( 'admin_menu', static function () {
			$hook = add_submenu_page( 'edit.php?post_type=product', 'استوديو البطاقات', 'استوديو البطاقات', self::CAP, self::PAGE, [ self::class, 'page' ] );
			add_action( 'load-' . $hook, static function () {
				wp_enqueue_media();
				Design::enqueue_v2();
				wp_enqueue_style( 'wajhat-builder', Design::asset_url( 'assets/builder.css' ), [], WAJHAT_CARDS_VERSION );
				wp_enqueue_script( 'wajhat-builder', Design::asset_url( 'assets/builder.js' ), [ 'wajhat-card-render-v2', 'media-editor' ], WAJHAT_CARDS_VERSION, true );
			} );
		} );
		add_action( 'admin_post_wajhat_save_template', [ self::class, 'save' ] );
	}

	public static function url() {
		return admin_url( 'edit.php?post_type=product&page=' . self::PAGE );
	}

	public static function page() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( 'غير مسموح.' );
		}
		$choices = Blueprints::choices();
		$id = isset( $_GET['base'] ) && is_string( $_GET['base'] ) ? sanitize_key( $_GET['base'] ) : Design::ID;
		if ( ! isset( $choices[ $id ] ) ) {
			$id = Design::ID;
		}
		$config = Blueprints::find( $id ) ?: [
			'name' => 'زفاف نور', 'title' => 'دعوة زفاف', 'names' => 'لينا وراشد', 'message' => 'بحضوركم تكتمل فرحتنا',
			'motif' => 'classic', 'palette' => 'ivory', 'font' => 'naskh', 'background' => '', 'layout' => '',
		];
		require dirname( __DIR__ ) . '/templates/builder.php';
	}

	public static function save() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( 'غير مسموح.' );
		}
		check_admin_referer( 'wajhat_save_template' );
		$input = wp_unslash( $_POST );
		$config = [ 'schema' => 1 ];
		foreach ( [ 'title' => 42, 'names' => 70, 'message' => 160, 'name' => 65 ] as $key => $limit ) {
			$text = is_string( $input[ $key ] ?? null ) ? sanitize_text_field( $input[ $key ] ) : '';
			if ( '' === $text || preg_match_all( '/./us', $text ) > $limit ) {
				wp_die( 'راجع الحقول المطلوبة وأطوال النصوص.' );
			}
			$config[ $key ] = $text;
		}
		$choices = Design::choices();
		foreach ( [ 'motif' => [ 'classic', 'cap', 'moon', 'stars', 'plain' ], 'font' => array_keys( $choices['font']['options'] ), 'palette' => array_keys( $choices['palette']['options'] ) ] as $key => $allowed ) {
			if ( ! in_array( $input[ $key ] ?? '', $allowed, true ) ) {
				wp_die( 'خيار تصميم غير صالح.' );
			}
			$config[ $key ] = $input[ $key ];
		}
		$layout = Card_Fields::layout( $input['layout'] ?? '' );
		if ( ! $layout ) {
			wp_die( 'راجع مواضع النصوص وأحجامها.' );
		}
		$config['layout'] = wp_json_encode( $layout );
		$base = is_string( $input['base'] ?? null ) ? Blueprints::find( sanitize_key( $input['base'] ) ) : null;
		$art = $input['art'] ?? '';
		if ( ! is_string( $art ) || ! preg_match( '/^(keep|[0-9]+)$/D', $art ) || null === $base ) {
			wp_die( 'الخلفية غير صالحة.' );
		}
		$background = 'keep' === $art ? ( $base['background'] ?? '' ) : Blueprints::background( (int) $art );
		if ( is_wp_error( $background ) ) {
			wp_die( esc_html( $background->get_error_message() ) );
		}
		$config['background'] = $background;
		$post_id = wp_insert_post( wp_slash( [
			'post_type' => Blueprints::TYPE, 'post_status' => 'private', 'post_title' => $config['name'],
			'meta_input' => [ Blueprints::META => $config ],
		] ), true );
		if ( is_wp_error( $post_id ) || ! Blueprints::find( 'studio-' . $post_id ) ) {
			wp_die( 'تعذّر حفظ القالب.' );
		}
		wp_safe_redirect( add_query_arg( [ 'base' => 'studio-' . $post_id, 'saved' => 1 ], self::url() ) );
		exit;
	}
}
