<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/blocksy-layout.php';
require_once __DIR__ . '/inc/home.php';
require_once __DIR__ . '/inc/occasions.php';
if ( is_admin() ) {
	require_once __DIR__ . '/inc/occasion-setup.php';
}
require_once __DIR__ . '/inc/storefront.php';
require_once __DIR__ . '/inc/commerce.php';
require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/favorites.php';
require_once __DIR__ . '/inc/account.php';
require_once __DIR__ . '/inc/store-pages.php';
