<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-container wajhat-mobile wajhat-footer__mobile">
	<div class="wajhat-footer__intro">
		<?php get_template_part( 'template-parts/chrome/wordmark', null, [ 'footer' => true ] ); ?>
		<p>دعوات رقمية تخصّصها بتفاصيل مناسبتك وتشاركها مع ضيوفك.</p>
	</div>
	<div class="wajhat-footer__mobile-links">
		<?php get_template_part( 'template-parts/footer/catalog' ); ?>
		<div class="wajhat-footer__group">
			<h2>عن المتجر</h2>
			<?php wajhat_menu( 'wajhat_footer', 'عن واجهة المناسبات' ); ?>
		</div>
	</div>
	<?php get_template_part( 'template-parts/footer/support' ); ?>
</div>
