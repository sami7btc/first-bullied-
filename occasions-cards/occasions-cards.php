<?php
/**
 * Plugin Name: واجهة المناسبات — البطاقات
 * Description: تخصيص بطاقات الدعوة ومعاينتها وربطها بالسلة.
 * Version: 0.2.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: occasions-cards
 */

defined( 'ABSPATH' ) || exit;

define( 'WAJHAT_CARDS_FILE', __FILE__ );
define( 'WAJHAT_CARDS_VERSION', '0.2.0' );

require_once __DIR__ . '/includes/class-plugin.php';
add_action( 'plugins_loaded', [ \Wajhat\Cards\Plugin::class, 'register' ] );
