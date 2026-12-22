<?php
namespace Wajhat\Cards;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	public static function register() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		require_once __DIR__ . '/class-design.php';
		require_once __DIR__ . '/class-admin.php';
		require_once __DIR__ . '/class-card-fields.php';
		require_once __DIR__ . '/class-customizer.php';
		require_once __DIR__ . '/class-cart-order.php';
		require_once __DIR__ . '/class-delivery.php';
		require_once __DIR__ . '/class-invitation-links.php';

		require_once __DIR__ . '/class-blueprints.php';
		require_once __DIR__ . '/class-studio.php';
		require_once __DIR__ . '/class-catalog.php';
		require_once __DIR__ . '/class-customer-access.php';
		require_once __DIR__ . '/class-drafts.php';
		Drafts::register();
		Customer_Access::register();
		Catalog::register();
		Studio::register();
		Admin::register();
		Customizer::register();
		Cart_Order::register();
		Delivery::register();
		Card_Revisions::register();
		Invitation_Links::register();
	}
}
