<?php
defined( 'ABSPATH' ) || exit;
$compact = is_front_page() && ! wajhat_is_favorites();
?>
<?php if ( ! $compact ) : ?>
<div class="wajhat-notice" dir="rtl">صمّم دعوتك في دقائق <span aria-hidden="true">✦</span> حمّلها صورة أو PDF</div>
<?php endif; ?>
<div class="wajhat-header<?php echo $compact ? ' wajhat-compact' : ''; ?>" id="wajhat-site-top" dir="rtl" data-wajhat-header>
	<div class="wajhat-container wajhat-header__row">
		<?php get_template_part( 'template-parts/header/mobile' ); ?>
		<?php get_template_part( 'template-parts/chrome/wordmark' ); ?>
		<?php if ( $compact ) : ?>
			<?php get_template_part( 'template-parts/header/desktop', null, [ 'compact' => true ] ); ?>
		<?php else : ?>
		<div class="wajhat-header__search wajhat-desktop">
			<?php get_template_part( 'template-parts/header/search', null, [ 'label' => 'البحث عن التصاميم' ] ); ?>
		</div>
		<?php endif; ?>
		<div class="wajhat-header__actions">
			<a class="wajhat-header__action wajhat-header__search-mobile" href="<?php echo esc_url( wajhat_catalog_url() ); ?>" data-wajhat-open-search>
				<span class="wajhat-icon wajhat-icon--search" aria-hidden="true"></span>
				<span class="wajhat-header__action-label">بحث</span>
			</a>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<a class="wajhat-header__action wajhat-header__account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<span class="wajhat-icon wajhat-icon--account" aria-hidden="true"></span>
					<span class="wajhat-header__action-label">حسابي</span>
				</a>
				<a class="wajhat-header__action wajhat-header__favorites" href="<?php echo esc_url( wajhat_favorites_url() ); ?>">
					<span class="wajhat-icon wajhat-icon--heart" aria-hidden="true">&#9825;</span>
					<span class="wajhat-header__action-label">المفضلة</span>
					<span class="wajhat-header__count--favorite" data-favorites-count>0</span>
				</a>
				<a class="wajhat-header__action wajhat-header__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<span class="wajhat-icon wajhat-icon--bag" aria-hidden="true"></span>
					<span class="wajhat-header__action-label">السلة</span>
					<?php echo wajhat_cart_badge(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by wajhat_cart_badge(). ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( ! $compact ) { get_template_part( 'template-parts/header/desktop' ); } ?>
	<?php get_template_part( 'template-parts/header/suggestions' ); ?>
	<dialog class="wajhat-header-dialog wajhat-header-dialog--menu" data-wajhat-menu-dialog aria-label="قائمة الجوال"></dialog>
	<dialog class="wajhat-header-dialog wajhat-header-dialog--search" data-wajhat-search-dialog aria-labelledby="wajhat-search-title">
		<header class="wajhat-header-dialog__heading">
			<h2 id="wajhat-search-title">ابحث عن دعوتك</h2>
			<button class="wajhat-header-dialog__close" type="button" data-wajhat-close-dialog>إغلاق</button>
		</header>
		<?php get_template_part( 'template-parts/header/search', null, [ 'label' => 'البحث عن التصاميم على الجوال' ] ); ?>
		<?php $occasions = wajhat_occasion_links(); ?>
		<?php if ( $occasions ) : ?>
			<ul class="wajhat-search-occasions" aria-label="اقتراحات حسب المناسبة">
				<?php foreach ( $occasions as $occasion ) : ?>
					<li><a href="<?php echo esc_url( $occasion['url'] ); ?>"><?php echo esc_html( $occasion['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</dialog>
</div>
