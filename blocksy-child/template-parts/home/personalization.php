<?php
defined( 'ABSPATH' ) || exit;
if ( ! shortcode_exists( 'wajhat_card_demo' ) ) {
	return;
}
?>
<section id="try-card" class="wajhat-home-demo">
	<div class="wajhat-container wajhat-section">
		<h2 class="wajhat-section__title wajhat-section__title--center">شاهد دعوتك تتغيّر أمامك</h2>
		<p>جرّب كتابة الأسماء وتاريخ المناسبة على بطاقة الزفاف.</p>
		<?php echo do_shortcode( '[wajhat_card_demo]' ); ?>
	</div>
</section>
