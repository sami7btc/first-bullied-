<?php defined( 'ABSPATH' ) || exit; ?>
<details class="wajhat-mobile wajhat-mobile-menu">
	<summary>القائمة</summary>
	<div class="wajhat-mobile-menu__panel">
		<?php wajhat_menu( 'wajhat_primary', 'قائمة الجوال' ); ?>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<a class="wajhat-mobile-menu__account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">حسابي</a>
		<?php endif; ?>
	</div>
</details>
