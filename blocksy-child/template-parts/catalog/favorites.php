<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<section class="wajhat-container wajhat-favorites" dir="rtl" data-favorites-page>
	<header class="wajhat-catalog__header">
		<h1 data-favorites-title>المفضلة</h1>
		<p data-favorites-note>التصاميم اللي حفظتها للرجوع لها وتخصيصها لاحقًا.</p>
	</header>
	<div class="wajhat-favorites__actions" data-favorite-actions hidden>
		<button class="wajhat-button wajhat-button--outline" type="button" data-favorites-share>مشاركة القائمة</button>
		<button class="wajhat-button wajhat-button--outline" type="button" data-favorites-clear>مسح الكل</button>
	</div>
	<label class="wajhat-favorites__share" data-favorites-share-field hidden>
		<span>رابط مشاركة القائمة</span>
		<input type="url" readonly dir="ltr">
	</label>
	<p role="status" data-favorites-status>جاري تحميل التصاميم…</p>
	<ul class="wajhat-design-grid" data-favorites-grid></ul>
	<a class="wajhat-button wajhat-button--outline" href="<?php echo esc_url( wajhat_catalog_url() ); ?>">تصفّح التصاميم</a>
	<noscript>فعّل JavaScript لعرض التصاميم المحفوظة على هذا الجهاز.</noscript>
</section>
<?php get_footer(); ?>
