<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-hero__copy">
	<h1>فرحتك تبدأ <span>بدعوة</span></h1>
	<p>اختر التصميم، أضف تفاصيلك، وشارك دعوتك</p>
	<div class="wajhat-hero__actions">
		<a class="wajhat-button" href="<?php echo shortcode_exists( 'wajhat_card_demo' ) ? '#try-card' : '#occasions'; ?>">صمّم دعوتك <span aria-hidden="true">←</span></a>
		<a class="wajhat-browse" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">تصفّح التصاميم</a>
	</div>
</div>
