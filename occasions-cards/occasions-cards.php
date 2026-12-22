<?php
/**
 * Plugin Name: واجهة المناسبات — البطاقات
 * Description: تخصيص بطاقات الدعوة واستلامها بعد الدفع.
 * Version: 0.22.1
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: occasions-cards
 */

defined( 'ABSPATH' ) || exit;

define( 'WAJHAT_CARDS_FILE', __FILE__ );
define( 'WAJHAT_CARDS_VERSION', '0.22.1' );

define( 'WAJHAT_CARDS_PDF_VERSION', '4.2.1' );

if ( ( isset( $_GET['wajhat_invite'] ) || isset( $_GET['wj_draft'] ) || isset( $_GET['wj-drafts'] ) ) && ! defined( 'DONOTCACHEPAGE' ) ) {
	define( 'DONOTCACHEPAGE', true );
}

require_once __DIR__ . '/includes/class-card-revisions.php';
require_once __DIR__ . '/includes/class-plugin.php';
register_activation_hook( __FILE__, [ \Wajhat\Cards\Card_Revisions::class, 'install' ] );
add_action( 'plugins_loaded', [ \Wajhat\Cards\Plugin::class, 'register' ] );
