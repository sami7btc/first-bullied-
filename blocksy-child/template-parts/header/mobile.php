<?php defined( 'ABSPATH' ) || exit; ?>
<details class="wajhat-mobile wajhat-mobile-menu" data-wajhat-mobile-menu>
	<summary class="wajhat-header__action" aria-label="القائمة">
		<span class="wajhat-icon wajhat-icon--menu" aria-hidden="true"></span>
	</summary>
	<div class="wajhat-mobile-menu__panel" data-wajhat-menu-panel>
		<header class="wajhat-header-dialog__heading">
			<strong>القائمة</strong>
			<button class="wajhat-header-dialog__close" type="button" data-wajhat-close-dialog hidden>إغلاق</button>
		</header>
		<?php wajhat_menu( 'wajhat_primary', 'تصفّح المتجر' ); ?>
		<div class="wajhat-mobile-menu__secondary">
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">حسابي وطلباتي</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>">كيف تعمل؟</a>
			<?php $about = wajhat_about_url(); ?>
			<?php if ( $about ) : ?>
				<a href="<?php echo esc_url( $about . '#wajhat-contact' ); ?>">تواصل معنا</a>
			<?php endif; ?>
		</div>
	</div>
</details>
