<?php
use Wajhat\Cards\Card_Fields;

defined( 'ABSPATH' ) || exit;
$fields = Card_Fields::schema();
?>
<div class="wajhat-card-preview" aria-label="معاينة بطاقة الزواج">
	<div class="wajhat-card-preview__content">
		<p>دعوة زفاف</p>
		<strong data-card-preview="names"><?php echo esc_html( $fields['names']['example'] ); ?></strong>
		<p data-card-preview="message"><?php echo esc_html( $fields['message']['example'] ); ?></p>
		<time data-card-preview="date"><?php echo esc_html( $fields['date']['example'] ); ?></time>
		<span data-card-preview="venue"><?php echo esc_html( $fields['venue']['example'] ); ?></span>
	</div>
	<span class="wajhat-card-preview__mark">معاينة</span>
</div>
