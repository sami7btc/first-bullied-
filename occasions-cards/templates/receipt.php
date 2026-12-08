<?php defined( 'ABSPATH' ) || exit; ?>
<section id="wajhat-delivery" class="wajhat-delivery" dir="rtl">
	<h2>بطاقات هذا الطلب</h2>
	<?php foreach ( $cards as $item_id => $fields ) : ?>
		<article class="wajhat-delivery-card" data-wajhat-delivery="<?php echo esc_attr( wp_json_encode( $fields ) ); ?>" data-item="<?php echo esc_attr( $item_id ); ?>">
			<h3><?php echo esc_html( $fields['names'] ); ?></h3>
			<p><?php echo esc_html( $fields['venue'] . ' · ' . $fields['date'] ); ?></p>
			<?php if ( '' !== $fields['message'] ) : ?>
				<p><?php echo nl2br( esc_html( $fields['message'] ) ); ?></p>
			<?php endif; ?>
			<div class="wajhat-download-actions">
				<button class="button" type="button" data-download="png">تنزيل الصورة PNG</button>
				<button class="button" type="button" data-download="pdf">تنزيل PDF</button>
			</div>
			<p role="status" data-download-status></p>
			<noscript>فعّل JavaScript في متصفحك لتتمكن من تنزيل البطاقة.</noscript>
		</article>
	<?php endforeach; ?>
</section>
