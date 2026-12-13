<?php
defined( 'ABSPATH' ) || exit;
if ( ! shortcode_exists( 'wajhat_card_demo' ) ) {
	return;
}
$sample = wajhat_demo_product();
?>
<section id="try-card" class="wajhat-home-demo">
	<div class="wajhat-container wajhat-section wajhat-sample" data-wajhat-customizer>
		<div class="wajhat-sample__inputs">
			<h2 class="wajhat-section__title">جرّب دعوتك</h2>
			<label>الأسماء<input type="text" maxlength="70" placeholder="سارة وعبدالله" data-card-field="names"></label>
			<label>التاريخ<input type="date" data-card-field="date"></label>
			<a class="wajhat-button" <?php if ( $sample ) : ?>data-start-design="<?php echo esc_attr( $sample->get_id() ); ?>"<?php endif; ?> href="<?php echo esc_url( $sample ? $sample->get_permalink() : wajhat_catalog_url() ); ?>"><?php echo $sample ? 'ابدأ التخصيص' : 'اختر تصميمك'; ?></a>
			<small>معاينة تجريبية. يظهر التصميم النهائي في محرّر البطاقة.</small>
		</div>
		<div class="wajhat-arch" aria-label="معاينة الدعوة">
			<strong data-card-preview="names">سارة وعبدالله</strong>
			<time data-card-preview="date"></time>
		</div>
	</div>
</section>
