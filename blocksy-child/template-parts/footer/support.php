<?php
defined( 'ABSPATH' ) || exit;
$about = wajhat_about_url();
$email = wajhat_support_email();
$has_account = function_exists( 'wc_get_page_permalink' );
if ( ! $about && ! $email && ! $has_account ) {
	return;
}
?>
<div class="wajhat-footer__group wajhat-footer__support">
	<h2>المساعدة</h2>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">الأسئلة الشائعة</a></li>
		<?php if ( shortcode_exists( 'wajhat_card_demo' ) ) : ?>
			<li><a href="<?php echo esc_url( home_url( '/#try-card' ) ); ?>">جرّب التخصيص</a></li>
		<?php endif; ?>
		<?php if ( $has_account ) : ?>
			<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">طلباتي وتنزيلاتي</a></li>
		<?php endif; ?>
		<?php if ( $about ) : ?>
			<li><a href="<?php echo esc_url( $about . '#wajhat-contact' ); ?>">تواصل مع الدعم</a></li>
		<?php elseif ( $email ) : ?>
			<li><a href="<?php echo esc_url( 'mailto:' . $email ); ?>">راسل الدعم</a></li>
		<?php endif; ?>
	</ul>
</div>
