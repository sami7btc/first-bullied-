<?php
defined( 'ABSPATH' ) || exit;
$page_id = $args['page_id'];
$email = wajhat_support_email();
$whatsapp = wajhat_whatsapp_number( (string) get_theme_mod( 'wajhat_support_whatsapp' ) );
$messages = [
	'sent'    => 'أرسلنا رسالتك لفريق المتجر.',
	'invalid' => 'راجع الحقول وتأكد من صحة البريد الإلكتروني.',
	'wait'    => 'انتظر قليلًا قبل إرسال رسالة ثانية.',
	'error'   => 'تعذّر إرسال الرسالة. حاول مرة ثانية.',
];
$result = $_GET['wajhat_contact'] ?? '';
?>
<section id="wajhat-contact" class="wajhat-contact">
	<div class="wajhat-info-panel">
		<h2>تواصل معنا</h2>
		<p>عندك سؤال عن تصميم أو طلب؟ ارسل لنا التفاصيل من النموذج.</p>
		<?php if ( is_string( $result ) && isset( $messages[ $result ] ) ) : ?>
			<p class="wajhat-info-feedback" role="status"><?php echo esc_html( $messages[ $result ] ); ?></p>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="wajhat-contact-form">
			<input type="hidden" name="action" value="wajhat_send_contact">
			<input type="hidden" name="contact_page" value="<?php echo esc_attr( $page_id ); ?>">
			<?php wp_nonce_field( 'wajhat_contact_' . $page_id, '_wpnonce', false ); ?>
			<label><span>الاسم</span><input name="contact_name" type="text" maxlength="100" autocomplete="name" required></label>
			<label><span>البريد الإلكتروني</span><input name="contact_email" type="email" maxlength="254" autocomplete="email" dir="ltr" required></label>
			<label><span>رقم الجوال (اختياري)</span><input name="contact_phone" type="tel" maxlength="25" autocomplete="tel" dir="ltr"></label>
			<label>
				<span>نوع الاستفسار</span>
				<select name="contact_topic" required>
					<option value="">اختر نوع الاستفسار</option>
					<?php foreach ( wajhat_contact_topics() as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="wajhat-contact-form__full"><span>الرسالة</span><textarea name="contact_message" rows="5" maxlength="3000" required></textarea></label>
			<label hidden><span>اترك هذا الحقل فارغًا</span><input name="contact_company_website" type="text" tabindex="-1" autocomplete="off"></label>
			<div class="wajhat-contact-form__full"><button class="wajhat-button" type="submit">إرسال الرسالة</button></div>
		</form>
	</div>
	<?php if ( $email || preg_match( '/\A[1-9][0-9]{7,14}\z/', $whatsapp ) ) : ?>
		<aside class="wajhat-info-panel wajhat-contact__direct">
			<h2>قنوات التواصل المباشر</h2>
			<?php if ( preg_match( '/\A[1-9][0-9]{7,14}\z/', $whatsapp ) ) : ?><p><a class="wajhat-button" href="<?php echo esc_url( 'https://wa.me/' . $whatsapp ); ?>">تواصل عبر واتساب</a></p><?php endif; ?>
			<?php if ( $email ) : ?><p><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><bdi><?php echo esc_html( $email ); ?></bdi></a></p><?php endif; ?>
		</aside>
	<?php endif; ?>
</section>
