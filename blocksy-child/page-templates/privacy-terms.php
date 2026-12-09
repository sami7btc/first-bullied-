<?php
/**
 * Template Name: واجهة المناسبات - الخصوصية والشروط
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) {
		$policy = apply_filters( 'the_content', get_the_content() );
	} else {
		ob_start();
		get_template_part( 'template-parts/info/privacy-content' );
		$policy = ob_get_clean();
	}
	[ $policy, $headings ] = wajhat_policy_sections( $policy );
	$contact = wajhat_about_url();
	?>
	<section class="wajhat-info wajhat-policy wajhat-container" dir="rtl">
		<header class="wajhat-policy__header">
			<h1><?php the_title(); ?></h1>
			<p>تفاصيل استخدام المتجر وإدارة بيانات حسابك ودعواتك.</p>
		</header>
		<div class="wajhat-policy__layout">
			<?php if ( $headings ) : ?>
				<nav class="wajhat-info-panel wajhat-policy__nav" aria-label="فهرس الصفحة">
					<h2>فهرس الصفحة</h2>
					<ul>
						<?php foreach ( $headings as $heading ) : ?>
							<li><a href="#<?php echo esc_attr( $heading['id'] ); ?>"><?php echo esc_html( $heading['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $contact ) : ?><a class="wajhat-button" href="<?php echo esc_url( $contact . '#wajhat-contact' ); ?>">تواصل معنا</a><?php endif; ?>
				</nav>
			<?php endif; ?>
			<div class="wajhat-info-panel wajhat-policy__content"><?php echo $policy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Normal WordPress editor content. ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
