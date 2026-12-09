<?php
defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_account_navigation', function () {
	$user = wp_get_current_user();
	if ( $user->exists() ) {
		get_template_part( 'template-parts/account/profile', null, [ 'user' => $user ] );
	}
}, 5 );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$logout = $items['customer-logout'] ?? null;
	unset( $items['customer-logout'] );
	$items['wajhat-favorite-designs'] = 'التصاميم المحفوظة';
	if ( $logout ) {
		$items['customer-logout'] = $logout;
	}
	return $items;
}, 20 );

add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'wajhat-favorite-designs' === $endpoint ? wajhat_favorites_url() : $url;
}, 10, 2 );

add_action( 'woocommerce_before_edit_account_form', function () {
	echo '<h2 class="wajhat-settings-heading">إعدادات الحساب</h2>';
} );

add_action( 'woocommerce_edit_account_form_start', function () {
	echo '<section class="wajhat-account-section"><h2>المعلومات الشخصية</h2>';
} );

add_action( 'woocommerce_edit_account_form_fields', function () {
	$phone = get_user_meta( get_current_user_id(), 'billing_phone', true );
	?>
	<p class="woocommerce-form-row form-row form-row-wide">
		<label for="wajhat_account_phone">رقم الجوال</label>
		<input type="tel" id="wajhat_account_phone" name="wajhat_account_phone" autocomplete="tel" maxlength="25" dir="ltr" value="<?php echo esc_attr( $phone ); ?>">
	</p>
	<?php
}, 20 );

add_action( 'woocommerce_edit_account_form_fields', function () {
	echo '</section>';
}, PHP_INT_MAX );

add_action( 'woocommerce_save_account_details_errors', function ( $errors ) {
	$phone = $_POST['wajhat_account_phone'] ?? '';
	if ( ! is_string( $phone ) || ( '' !== $phone && ( strlen( $phone ) > 25 || ! WC_Validation::is_phone( wp_unslash( $phone ) ) ) ) ) {
		$errors->add( 'wajhat_account_phone', 'أدخل رقم جوال صالحًا.' );
	}
} );

add_action( 'woocommerce_save_account_details', function ( $user_id ) {
	if ( (int) $user_id !== get_current_user_id() || ! isset( $_POST['wajhat_account_phone'] ) ) {
		return;
	}
	update_user_meta( $user_id, 'billing_phone', wc_sanitize_phone_number( wp_unslash( $_POST['wajhat_account_phone'] ) ) );
} );

add_action( 'woocommerce_after_edit_account_form', function () {
	get_template_part( 'template-parts/account/privacy-request' );
} );

add_action( 'admin_post_wajhat_request_erasure', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! is_user_logged_in() ) {
		wp_die( 'سجّل الدخول وجرّب مرة ثانية.', '', [ 'response' => 403 ] );
	}
	check_admin_referer( 'wajhat_request_erasure' );
	$user = wp_get_current_user();
	$request = wp_create_user_request( $user->user_email, 'remove_personal_data' );
	if ( is_wp_error( $request ) ) {
		$result = 'duplicate_request' === $request->get_error_code() ? 'pending' : 'error';
	} else {
		$sent = wp_send_user_request( $request );
		if ( is_wp_error( $sent ) ) {
			wp_delete_post( $request, true );
		}
		$result = is_wp_error( $sent ) ? 'error' : 'sent';
	}
	$url = wc_get_account_endpoint_url( 'edit-account' );
	wp_safe_redirect( add_query_arg( 'wajhat_erasure', $result, $url ) . '#wajhat-privacy-request', 303 );
	exit;
} );
