<?php
defined( 'ABSPATH' ) || exit;
$questions = [
	'كيف أخصّص بطاقة الدعوة؟' => 'افتح التصميم الذي اخترته واكتب الأسماء وتاريخ المناسبة ومكانها. تتحدّث المعاينة أثناء الكتابة.',
	'كيف أستلم بطاقتي؟'       => 'بعد تأكيد الدفع، افتح الطلب من حسابك ونزّل البطاقة بصيغة PNG أو PDF.',
	'كيف أشارك الدعوة؟'       => 'نزّل صورة البطاقة أو ملف PDF وأرسله لضيوفك عبر تطبيق المراسلة الذي تستخدمه.',
];
?>
<section id="faq" class="wajhat-container wajhat-section wajhat-faq">
	<h2 class="wajhat-section__title wajhat-section__title--center">أسئلة شائعة</h2>
	<?php foreach ( $questions as $question => $answer ) : ?>
		<details>
			<summary><?php echo esc_html( $question ); ?></summary>
			<p><?php echo esc_html( $answer ); ?></p>
		</details>
	<?php endforeach; ?>
</section>
