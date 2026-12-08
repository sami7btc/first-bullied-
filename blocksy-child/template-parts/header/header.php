<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-header" dir="rtl">
	<div class="wajhat-container wajhat-header__row">
		<a class="wajhat-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">واجهة المناسبات</a>
		<?php
		get_template_part( 'template-parts/header/desktop' );
		get_template_part( 'template-parts/header/mobile' );
		?>
	</div>
</div>
