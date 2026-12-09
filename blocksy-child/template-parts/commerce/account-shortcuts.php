<?php
defined( 'ABSPATH' ) || exit;
$account = wc_get_page_permalink( 'myaccount' );
?>
<section class="wajhat-account-shortcuts" aria-label="روابط حسابي" dir="rtl">
	<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', '', $account ) ); ?>">
		<strong>طلباتي وبطاقاتي</strong>
		<span>استلم بطاقاتك وأدر روابط الدعوات.</span>
	</a>
	<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account', '', $account ) ); ?>">
		<strong>بيانات الحساب</strong>
		<span>حدّث اسمك وبريدك وكلمة المرور.</span>
	</a>
</section>
