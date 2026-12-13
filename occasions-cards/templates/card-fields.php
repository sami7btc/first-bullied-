<?php
use Wajhat\Cards\Card_Fields;

defined( 'ABSPATH' ) || exit;
foreach ( Card_Fields::schema( $version ?? 1 ) as $key => $field ) :
	$value = $values[ $key ] ?? '';
	$field['example'] = $values['_template'][ $key ] ?? $config[ $key ] ?? $field['example'];
	?>
	<label>
		<span><?php echo esc_html( $field['label'] ); ?></span>
		<?php if ( 'textarea' === $field['type'] ) : ?>
			<textarea name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" maxlength="<?php echo esc_attr( $field['limit'] ); ?>" rows="3" placeholder="<?php echo esc_attr( $field['example'] ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
		<?php else : ?>
			<input name="wajhat_card[<?php echo esc_attr( $key ); ?>]" data-card-field="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php if ( 'text' === $field['type'] ) : ?>maxlength="<?php echo esc_attr( $field['limit'] ); ?>" placeholder="<?php echo esc_attr( $field['example'] ); ?>"<?php endif; ?> <?php if ( ! $demo && empty( $field['optional'] ) ) : ?>required<?php endif; ?>>
		<?php endif; ?>
	</label>
<?php endforeach; ?>
