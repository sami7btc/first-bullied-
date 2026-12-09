<?php
defined( 'ABSPATH' ) || exit;
$messages = [
	'sent'    => 'أرسلنا رابط تأكيد طلب حذف البيانات إلى بريد حسابك.',
	'pending' => 'فيه طلب حذف سابق قيد المراجعة أو التأكيد.',
	'error'   => 'تعذّر إرسال رابط التأكيد. جرّب مرة ثانية أو تواصل معنا.',
];
$result = $_GET['wajhat_erasure'] ?? '';
?>
<section id="wajhat-privacy-request" class="wajhat-account-section wajhat-account-privacy" dir="rtl">
	<h2>الخصوصية والبيانات</h2>
	<p>تقدر تطلب حذف بياناتك الشخصية. يوصلك رابط تأكيد على بريد حسابك، وبعد التأكيد يراجع فريق المتجر الطلب.</p>
	<?php if ( is_string( $result ) && isset( $messages[ $result ] ) ) : ?>
		<p class="wajhat-account-feedback" role="status"><?php echo esc_html( $messages[ $result ] ); ?></p>
	<?php endif; ?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="wajhat_request_erasure">
		<?php wp_nonce_field( 'wajhat_request_erasure', '_wpnonce', false ); ?>
		<button class="wajhat-button wajhat-button--outline" type="submit">طلب حذف بياناتي</button>
		<?php if ( get_privacy_policy_url() ) : ?>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">سياسة الخصوصية</a>
		<?php endif; ?>
	</form>
</section>
