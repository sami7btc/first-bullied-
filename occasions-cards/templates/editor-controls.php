<?php
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<input type="hidden" name="wajhat_card[layout]" maxlength="1600" value="<?php echo esc_attr( $values['layout'] ?? '' ); ?>" data-card-layout>
<?php
foreach ( Design::choices() as $key => $choice ) :
	$value = $values[ $key ] ?? array_key_first( $choice['options'] );
	?>
	<fieldset class="wajhat-studio-choice">
		<legend><?php echo esc_html( $choice['label'] ); ?></legend>
		<div class="wajhat-studio-choice__options">
			<?php foreach ( $choice['options'] as $option => $label ) : ?>
				<label>
					<input type="radio" name="wajhat_card[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $option ); ?>" <?php checked( $option, $value ); ?>>
					<span>
						<?php if ( 'palette' === $key ) : ?><i class="wajhat-swatch wajhat-swatch--<?php echo esc_attr( $option ); ?>" aria-hidden="true"></i><?php endif; ?>
						<?php echo esc_html( $label ); ?>
					</span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
<?php endforeach; ?>
