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
		<nav class="wajhat-mobile-occasions" aria-label="تصفّح المتجر">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a>
			<a href="<?php echo esc_url( wajhat_catalog_url() ); ?>">جميع التصاميم</a>
			<?php foreach ( wajhat_occasion_links() as $occasion ) : ?>
				<?php if ( wajhat_occasion_children( $occasion['term']->term_id ) ) : ?>
					<details <?php if ( $occasion['branch'] ) : ?>open<?php endif; ?>>
						<summary><?php echo esc_html( $occasion['label'] ); ?></summary>
						<?php get_template_part( 'template-parts/header/occasion-group', null, [ 'occasion' => $occasion, 'title' => 'عرض كل التصاميم' ] ); ?>
					</details>
				<?php else : ?>
					<a href="<?php echo esc_url( $occasion['url'] ); ?>" <?php if ( $occasion['active'] ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $occasion['label'] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<?php if ( has_nav_menu( 'wajhat_primary' ) ) : ?>
			<?php wajhat_menu( 'wajhat_primary', 'روابط المتجر' ); ?>
		<?php endif; ?>
		<div class="wajhat-mobile-menu__secondary">
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a href="<?php echo esc_url( wajhat_favorites_url() ); ?>">المفضلة</a>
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
