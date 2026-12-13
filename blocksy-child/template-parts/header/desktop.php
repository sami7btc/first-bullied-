<?php
defined( 'ABSPATH' ) || exit;
$occasions = wajhat_occasion_links();
?>
<div class="wajhat-header__navigation wajhat-desktop">
	<div class="wajhat-container wajhat-header__navigation-row">
		<nav class="wajhat-occasion-nav" aria-label="القائمة الرئيسية">
			<ul class="wajhat-occasion-nav__list">
				<?php if ( empty( $args['compact'] ) ) : ?>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php if ( is_front_page() && ! wajhat_is_favorites() ) : ?>aria-current="page"<?php endif; ?>>الرئيسية</a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( wajhat_catalog_url() ); ?>" <?php if ( function_exists( 'is_shop' ) && is_shop() ) : ?>aria-current="page"<?php endif; ?>>جميع التصاميم</a></li>
				<?php foreach ( array_slice( $occasions, 0, empty( $args['compact'] ) ? 5 : 0 ) as $occasion ) : ?>
					<?php if ( ! wajhat_occasion_children( $occasion['term']->term_id ) ) : ?>
						<?php get_template_part( 'template-parts/chrome/occasion-items', null, [ 'items' => [ $occasion ] ] ); ?>
					<?php else : ?>
						<li>
							<details class="wajhat-nav-disclosure" data-occasion-menu>
								<summary <?php if ( $occasion['branch'] ) : ?>class="is-current"<?php endif; ?>><?php echo esc_html( $occasion['label'] ); ?></summary>
								<div class="wajhat-nav-disclosure__panel wajhat-nav-disclosure__panel--compact">
									<?php get_template_part( 'template-parts/header/occasion-group', null, [ 'occasion' => $occasion, 'title' => 'عرض كل التصاميم' ] ); ?>
								</div>
							</details>
						</li>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php if ( $occasions || has_nav_menu( 'wajhat_primary' ) ) : ?>
					<li class="wajhat-occasion-nav__all">
						<details class="wajhat-nav-disclosure" data-occasion-menu>
							<summary>كل المناسبات</summary>
							<div class="wajhat-nav-disclosure__panel wajhat-nav-disclosure__panel--all">
								<div class="wajhat-nav-disclosure__groups">
									<?php foreach ( $occasions as $occasion ) : ?>
										<?php get_template_part( 'template-parts/header/occasion-group', null, [ 'occasion' => $occasion ] ); ?>
									<?php endforeach; ?>
								</div>
								<?php if ( has_nav_menu( 'wajhat_primary' ) ) : ?>
									<div class="wajhat-nav-disclosure__custom"><?php wp_nav_menu( [ 'theme_location' => 'wajhat_primary', 'container' => false, 'fallback_cb' => false ] ); ?></div>
								<?php endif; ?>
							</div>
						</details>
					</li>
				<?php endif; ?>
			</ul>
		</nav>
		<a class="wajhat-header__guide" href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>">كيف تعمل؟</a>
	</div>
</div>
