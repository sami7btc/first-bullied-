<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-hero__copy">
	<span class="wajhat-kicker">دعوات رقمية لكل مناسبة</span>
	<h1>فرحتك تبدأ <span>بدعوة</span></h1>
	<p>اختر التصميم، واكتب تفاصيل مناسبتك، وشاهد دعوتك تتغيّر أمامك. بعد الدفع حمّلها وشاركها مع ضيوفك.</p>
	<div class="wajhat-hero__actions">
		<a class="wajhat-button" href="#occasions">تصفّح المناسبات <span aria-hidden="true">←</span></a>
		<?php if ( shortcode_exists( 'wajhat_card_demo' ) ) : ?>
			<a class="wajhat-button wajhat-button--outline" href="#try-card">جرّب التخصيص</a>
		<?php else : ?>
			<a class="wajhat-button wajhat-button--outline" href="#how-it-works">كيف تعمل؟</a>
		<?php endif; ?>
	</div>
</div>
