<?php
use Wajhat\Cards\Design;
use Wajhat\Cards\Blueprints;

defined( 'ABSPATH' ) || exit;
$default_paper = $product->get_meta( Design::PAPER_META );
if ( ! is_string( $default_paper ) || ! isset( Design::stationery()[ $default_paper ] ) ) {
	$default_paper = 'base';
}
$groups = [ 'all' => 'الكل', 'wedding-noor' => 'زواج', 'graduation' => 'تخرج', 'newborn' => 'مواليد', 'eid' => 'عيد', 'birthday' => 'ميلاد', 'gatherings' => 'تجمعات', 'congratulations' => 'شكر', 'business' => 'عمل' ];
?>
<div id="<?php echo esc_attr( $prefix ); ?>-library" data-studio-panel="library" class="wj-gallery" hidden>
	<div class="wj-gallery__filters" role="group" aria-label="تصفية التصاميم حسب المناسبة">
		<?php foreach ( $groups as $group => $caption ) : ?>
			<button type="button" data-occasion="<?php echo esc_attr( $group ); ?>" aria-pressed="<?php echo 'all' === $group ? 'true' : 'false'; ?>"><?php echo esc_html( $caption ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="wj-gallery__status">
		<span role="status" data-current-paper></span>
		<button type="button" data-paper-reset>استعادة الأصل</button>
	</div>
	<fieldset>
		<legend>اختر خلفية لدعوتك</legend>
		<input type="radio" name="wajhat_card[paper]" value="base" <?php checked( 'base', $default_paper ); ?> hidden>
		<div class="wj-gallery__grid">
			<?php foreach ( Design::stationery() as $paper => [ $name, $group ] ) :
				$example = Blueprints::find( $group );
				?>
				<label data-paper-group="<?php echo esc_attr( $group ); ?>" data-paper-name="<?php echo esc_attr( $name ); ?>" data-sample="<?php echo esc_attr( wp_json_encode( $example ) ); ?>">
					<input type="radio" name="wajhat_card[paper]" value="<?php echo esc_attr( $paper ); ?>" <?php checked( $paper, $default_paper ); ?>>
					<canvas width="300" height="420" aria-hidden="true"></canvas>
					<span><?php echo esc_html( $name ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<p>تتغيّر الخلفية وتبقى بياناتك. لتغيير الخط أو الإطار، اختر «المظهر».</p>
</div>
