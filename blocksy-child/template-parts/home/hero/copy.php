<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-hero__copy">
	<div class="wj-kicker">بطاقات دعوة رقمية</div>
	<h1>فرحتك تبدأ <span>بدعوة</span></h1>
	<p>اختر تصميمًا، أضف تفاصيل مناسبتك، وشارك دعوتك عبر واتساب.</p>
	<div class="wajhat-hero__actions">
		<a class="wajhat-button" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">تصفّح التصاميم <span aria-hidden="true">←</span></a>
		<?php if ( shortcode_exists( 'wajhat_card_demo' ) ) : ?><a class="wajhat-browse" href="#try-card">جرّب التخصيص</a><?php endif; ?>
	</div>
</div>
