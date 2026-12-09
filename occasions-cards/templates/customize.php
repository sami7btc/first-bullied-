<?php
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<div class="wajhat-customizer" dir="rtl" data-wajhat-customizer data-draft="<?php echo esc_attr( $product->get_id() . '-' . Design::ID . '-' . Design::VERSION ); ?>">
	<div class="wajhat-preview-panel">
		<?php Design::preview(); ?>
		<button class="wajhat-preview-open" type="button" data-preview-open hidden>تكبير المعاينة</button>
	</div>
	<div class="wajhat-editor">
		<div class="wajhat-preview-strip" data-preview-strip hidden>
			<span data-card-preview="names"><?php echo esc_html( \Wajhat\Cards\Card_Fields::schema()['names']['example'] ); ?></span>
			<button type="button" data-preview-open>عرض المعاينة</button>
		</div>
		<fieldset class="wajhat-card-fields">
			<legend>خصّص بطاقتك</legend>
			<p class="wajhat-card-fields__note">بطاقة رقمية بصيغتي PNG وPDF.</p>
			<?php wp_nonce_field( 'wajhat_card_' . $product->get_id(), 'wajhat_nonce' ); ?>
			<?php $demo = false; require __DIR__ . '/card-fields.php'; ?>
			<small>تُحفظ المسودة على جهازك.</small>
			<button class="wajhat-clear-draft" type="button" data-clear-draft hidden>مسح المسودة</button>
		</fieldset>
	</div>
	<dialog class="wajhat-preview-dialog" data-preview-dialog aria-label="معاينة البطاقة">
		<button type="button" data-preview-close autofocus>إغلاق المعاينة</button>
		<div data-preview-large></div>
	</dialog>
</div>
