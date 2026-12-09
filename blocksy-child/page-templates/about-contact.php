<?php
/**
 * Template Name: واجهة المناسبات - من نحن وتواصل معنا
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="wajhat-container wajhat-info" dir="rtl">
		<div class="wajhat-about-intro">
			<div>
				<h1><?php the_title(); ?></h1>
				<?php if ( trim( get_the_content() ) ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p>واجهة المناسبات متجر للدعوات الرقمية. اختر تصميمًا للزواج أو التخرج أو المواليد أو الأعياد، وأضف له تفاصيل مناسبتك وشاهد النتيجة قبل الطلب.</p>
					<p>تستلم دعواتك من حسابك بعد تأكيد الدفع، وتقدر تشارك رابطها مع ضيوفك.</p>
				<?php endif; ?>
				<div class="wajhat-info-actions">
					<a class="wajhat-button" href="#wajhat-contact">تواصل معنا</a>
					<a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">تصفّح التصاميم</a>
				</div>
			</div>
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stationery-hero.jpg' ) ); ?>" alt="" width="1536" height="1024">
		</div>
		<section class="wajhat-about-benefits">
			<h2>ليش واجهة المناسبات؟</h2>
			<div>
				<article><h3>تصاميم للمناسبات</h3><p>اختَر بطاقة تناسب مناسبتك وذوقك.</p></article>
				<article><h3>معاينة أثناء التخصيص</h3><p>شوف الأسماء والتاريخ والمكان على البطاقة قبل الطلب.</p></article>
				<article><h3>تحميل ومشاركة</h3><p>حمّل PNG أو PDF وشارك رابط الدعوة مع ضيوفك.</p></article>
			</div>
		</section>
		<?php get_template_part( 'template-parts/info/contact', null, [ 'page_id' => get_the_ID() ] ); ?>
		<section class="wajhat-info-panel wajhat-about-faq">
			<h2>أسئلة سريعة</h2>
			<details><summary>متى أستلم الدعوة؟</summary><p>بعد تأكيد الدفع تظهر الدعوة في صفحة تأكيد الطلب وفي سجل طلباتك.</p></details>
			<details><summary>هل أقدر أعدّل بيانات الدعوة؟</summary><p>تقدر تعدّل بيانات كل بطاقة مرتين بعد الشراء من صفحة الطلب.</p></details>
		</section>
	</section>
	<?php
endwhile;
get_footer();
