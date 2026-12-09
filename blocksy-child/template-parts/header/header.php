<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-header" dir="rtl">
	<div class="wajhat-container wajhat-header__row">
		<?php get_template_part( 'template-parts/header/mobile' ); ?>
		<a class="wajhat-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">واجهة المناسبات</a>
		<?php get_template_part( 'template-parts/header/desktop' ); ?>
		<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
			<div class="wajhat-header__actions">
				<a class="wajhat-desktop" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">حسابي</a>
				<a class="wajhat-header__favorites" href="<?php echo esc_url( wajhat_favorites_url() ); ?>" aria-label="المفضلة"><span aria-hidden="true">&#9825;</span> <span class="wajhat-header__count" data-favorites-count aria-hidden="true">0</span></a>
				<a class="wajhat-header__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">السلة <span class="wajhat-header__count"><?php echo esc_html( (string) wajhat_cart_count() ); ?></span></a>
			</div>
		<?php endif; ?>
	</div>
</div>
