<?php
use Wajhat\Cards\Card_Fields;

defined( 'ABSPATH' ) || exit;
foreach ( Card_Fields::schema() as $key => $field ) :
	?>
	<label>
		<span><?php echo esc_html( $field['label'] ); ?></span>
		<?php if ( 'textarea' === $field['type'] ) : ?>
			<textarea name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" maxlength="<?php echo esc_attr( $field['limit'] ); ?>" rows="3"></textarea>
		<?php else : ?>
			<input name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" <?php if ( 'text' === $field['type'] ) : ?>maxlength="<?php echo esc_attr( $field['limit'] ); ?>"<?php endif; ?> <?php if ( ! $demo ) : ?>required<?php endif; ?>>
		<?php endif; ?>
	</label>
<?php endforeach; ?>
