<?php
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<div class="wajhat-customizer wajhat-customizer--demo" dir="rtl" data-wajhat-customizer>
	<div class="wajhat-preview-panel"><?php Design::preview(); ?></div>
	<fieldset class="wajhat-card-fields">
		<legend>جرّب المعاينة</legend>
		<?php $demo = true; require __DIR__ . '/card-fields.php'; ?>
	</fieldset>
</div>
