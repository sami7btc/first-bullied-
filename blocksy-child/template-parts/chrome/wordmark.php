<?php
defined( 'ABSPATH' ) || exit;
$logo = ! empty( $args['footer'] ) ? 'wajhat-reverse.svg' : 'wajhat-signature.svg';
?>
<a class="wajhat-brand wajhat-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
	<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/brand/' . $logo ); ?>"
		width="828" height="110" alt="واجهة المناسبات">
</a>
