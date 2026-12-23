<?php
defined( 'ABSPATH' ) || exit;
$categories = wajhat_home_occasions();
$titles = [ 'wedding' => 'زواج', 'graduation' => 'تخرج', 'newborn' => 'مواليد', 'eid' => 'العيد' ];
$more = array_diff_key( $categories, $titles );
?>
<section id="occasions" class="wajhat-container wajhat-section">
	<h2 class="wajhat-section__title">وش مناسبتك؟</h2>
	<ul class="wajhat-occasions">
		<?php foreach ( $titles as $slug => $title ) : ?>
			<li class="wajhat-occasion-card">
				<a class="wajhat-occasion-card__cover" href="<?php echo esc_url( $categories[ $slug ]['url'] ?: wajhat_catalog_url() ); ?>">
					<img class="wajhat-occasion__image" width="496" height="614" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/olive-' . $slug . '.webp' ) ); ?>" alt="">
					<span class="wajhat-occasion__label"><?php echo esc_html( $title ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $more ) : ?>
		<details class="wajhat-extra">
			<summary>المزيد من المناسبات</summary>
			<?php foreach ( $more as $occasion ) : ?>
				<a href="<?php echo esc_url( $occasion['url'] ?: wajhat_catalog_url() ); ?>"><?php echo esc_html( $occasion['label'] ); ?></a>
			<?php endforeach; ?>
		</details>
	<?php endif; ?>
</section>
