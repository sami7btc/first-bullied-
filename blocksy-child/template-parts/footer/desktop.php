<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-container wajhat-desktop wajhat-footer__desktop">
	<div class="wajhat-footer__intro">
		<?php get_template_part( 'template-parts/chrome/wordmark', null, [ 'footer' => true ] ); ?>
		<p>دعوات رقمية تخصّصها بتفاصيل مناسبتك وتشاركها مع ضيوفك.</p>
	</div>
	<?php get_template_part( 'template-parts/footer/catalog' ); ?>
	<div class="wajhat-footer__group">
		<h2>عن المتجر</h2>
		<?php wajhat_menu( 'wajhat_footer', 'عن واجهة المناسبات' ); ?>
	</div>
	<?php get_template_part( 'template-parts/footer/support' ); ?>
</div>
