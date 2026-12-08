<?php
use Wajhat\Cards\Card_Fields;
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<div class="wajhat-customizer" dir="rtl" data-wajhat-customizer data-draft="<?php echo esc_attr( $product->get_id() . '-' . Design::ID . '-' . Design::VERSION ); ?>">
	<?php Design::preview(); ?>
	<fieldset class="wajhat-card-fields">
		<legend>خصّص بطاقتك</legend>
		<?php wp_nonce_field( 'wajhat_card_' . $product->get_id(), 'wajhat_nonce' ); ?>
		<?php foreach ( Card_Fields::schema() as $key => $field ) : ?>
			<label>
				<span><?php echo esc_html( $field['label'] ); ?></span>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" maxlength="<?php echo esc_attr( $field['limit'] ); ?>" rows="3"></textarea>
				<?php else : ?>
					<input name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" <?php if ( 'text' === $field['type'] ) : ?>maxlength="<?php echo esc_attr( $field['limit'] ); ?>"<?php endif; ?> required>
				<?php endif; ?>
			</label>
		<?php endforeach; ?>
		<small>تُحفظ المسودة على جهازك. تقدر تمسحها متى ما بغيت.</small>
		<button type="button" data-clear-draft hidden>مسح المسودة</button>
	</fieldset>
</div>
