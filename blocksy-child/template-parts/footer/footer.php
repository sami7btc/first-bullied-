<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-footer" dir="rtl">
	<?php get_template_part( 'template-parts/footer/dock' ); ?>
	<?php get_template_part( 'template-parts/footer/desktop' ); ?>
	<?php get_template_part( 'template-parts/footer/mobile' ); ?>
	<div class="wajhat-container wajhat-footer__bottom">
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> واجهة المناسبات</p>
		<a href="#wajhat-site-top">أعلى الصفحة <span aria-hidden="true">↑</span></a>
	</div>
</div>
