<?php
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<input type="hidden" name="wajhat_card[tint]" value="<?php echo ! empty( $library_panel ) || ! empty( $values['tint'] ) ? '1' : ''; ?>">
<input type="hidden" name="wajhat_card[layout]" maxlength="1600" value="<?php echo esc_attr( $values['layout'] ?? '' ); ?>" data-card-layout>
<?php
foreach ( Design::choices() as $key => $choice ) :
	if ( 'paper' === $key && ! empty( $library_panel ) ) {
		continue;
	}
	$value = $values[ $key ] ?? array_key_first( $choice['options'] );
	?>
	<fieldset class="wajhat-studio-choice" data-choice="<?php echo esc_attr( $key ); ?>">
		<legend><?php echo esc_html( $choice['label'] ); ?></legend>
		<div class="wajhat-studio-choice__options">
			<?php foreach ( $choice['options'] as $option => $label ) : ?>
				<label>
					<input type="radio" name="wajhat_card[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $option ); ?>" <?php checked( $option, $value ); ?>>
					<span>
						<?php if ( 'palette' === $key ) : ?>
							<?php if ( ! empty( $library_panel ) ) : ?>
								<canvas hidden data-tone="<?php echo esc_attr( $option ); ?>" width="120" height="168" aria-hidden="true"></canvas>
							<?php endif; ?>
							<i class="wajhat-swatch wajhat-swatch--<?php echo esc_attr( $option ); ?>" aria-hidden="true"></i>
						<?php endif; ?>
						<?php if ( 'frame' === $key ) : ?><canvas hidden data-frame="<?php echo esc_attr( $option ); ?>" width="120" height="168" aria-hidden="true"></canvas><?php endif; ?>
						<?php if ( 'font' === $key ) : ?><bdi data-font-sample="<?php echo esc_attr( $option ); ?>" aria-hidden="true"></bdi><?php endif; ?>
						<?php echo esc_html( $label ); ?>
					</span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
<?php endforeach; ?>
