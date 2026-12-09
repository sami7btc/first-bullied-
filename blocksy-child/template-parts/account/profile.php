<?php
defined( 'ABSPATH' ) || exit;
$user = $args['user'];
$phone = get_user_meta( $user->ID, 'billing_phone', true );
?>
<section class="wajhat-account-profile" dir="rtl" aria-label="ملخص الحساب">
	<div class="wajhat-account-profile__intro">
		<span class="wajhat-account-profile__avatar" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( $user->display_name, 1 ) ); ?></span>
		<div><span>أهلًا بك</span><strong><?php echo esc_html( $user->display_name ); ?></strong></div>
	</div>
	<div class="wajhat-account-profile__details">
		<bdi><?php echo esc_html( $user->user_email ); ?></bdi>
		<?php if ( $phone ) : ?><bdi><?php echo esc_html( $phone ); ?></bdi><?php endif; ?>
	</div>
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">تعديل البيانات</a>
</section>
