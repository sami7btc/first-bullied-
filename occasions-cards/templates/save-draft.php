<?php
defined( 'ABSPATH' ) || exit;
use Wajhat\Cards\Drafts;

$entry = Drafts::current( $product );
$logged = is_user_logged_in();
?>
<button type="button" data-cloud-open hidden>حفظ</button>
<dialog class="wj-cloud" dir="rtl" aria-label="حفظ المسودة" data-user="<?php echo esc_attr( get_current_user_id() ); ?>" data-product="<?php echo esc_attr( $product->get_id() ); ?>"
	data-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-nonce="<?php echo esc_attr( $logged ? wp_create_nonce( 'wj_save_draft' ) : '' ); ?>"
	data-id="<?php echo esc_attr( $entry->id ?? '' ); ?>" data-revision="<?php echo esc_attr( $entry->revision ?? 0 ); ?>"
	data-fields="<?php echo esc_attr( $entry->payload ?? '' ); ?>">
	<button type="button" data-dismiss aria-label="إغلاق">×</button>
	<h3>حفظ في حسابي</h3>
	<?php if ( $logged ) : ?>
		<label>اسم المسودة<input type="text" maxlength="60" data-draft-title value="<?php echo esc_attr( $entry->title ?? $product->get_name() ); ?>"></label>
		<p>تشمل المسودة النصوص والصورة والزخارف. اضغط «حفظ» بعد التعديل لتحديثها على أجهزتك.</p>
		<button type="button" data-save>حفظ المسودة</button>
		<button type="button" data-copy-draft hidden>حفظ نسخة جديدة</button>
		<p role="status" data-cloud-message></p>
		<a href="<?php echo esc_url( Drafts::url() ); ?>">عرض مسوداتي</a>
	<?php else : ?>
		<p>سجّل دخولك ثم ارجع لهذه النافذة واضغط حفظ لفتح دعوتك من أي جهاز.</p>
		<a target="_blank" rel="noopener" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">تسجيل الدخول في نافذة أخرى</a>
		<button type="button" data-reload>تحديث بعد الدخول</button>
	<?php endif; ?>
</dialog>
