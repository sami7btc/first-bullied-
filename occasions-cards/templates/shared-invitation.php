<?php
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
$styled = $fields && 2 === $version;
$title = $fields ? ( ( $fields['title'] ?? '' ) ?: ( $fields['_template']['title'] ?? 'دعوة زفاف' ) ) : 'الدعوة غير متاحة';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow, noarchive">
	<title><?php echo esc_html( $title ); ?></title>
	<link rel="stylesheet" href="<?php echo esc_url( Design::asset_url( 'assets/shared-invitation.css' ) ); ?>">
	<?php if ( $styled ) : ?>
		<link rel="stylesheet" href="<?php echo esc_url( Design::asset_url( 'assets/card-fonts.css' ) ); ?>">
		<script src="<?php echo esc_url( Design::asset_url( 'templates/cards/wedding-noor/v2/render.js' ) ); ?>" defer></script>
		<script src="<?php echo esc_url( Design::asset_url( 'assets/shared-v2.js' ) ); ?>" defer></script>
	<?php endif; ?>
</head>
<body>
	<main class="wajhat-shared">
		<?php if ( $fields ) : ?>
			<article class="wajhat-shared-card" <?php if ( $styled ) : ?>data-shared-invitation="<?php echo esc_attr( wp_json_encode( $fields ) ); ?>"<?php endif; ?>>
				<div class="wajhat-shared-card__copy">
					<p class="wajhat-shared-card__kind"><?php echo esc_html( $title ); ?></p>
					<h1><?php echo esc_html( $fields['names'] ); ?></h1>
					<p class="wajhat-shared-card__message"><?php echo esc_html( $fields['message'] ?: ( $fields['_template']['message'] ?? 'بحضوركم تكتمل فرحتنا' ) ); ?></p>
					<time datetime="<?php echo esc_attr( $fields['date'] ); ?>"><?php echo esc_html( $fields['date'] ); ?></time>
					<?php if ( ! empty( $fields['time'] ) ) : ?><p><time datetime="<?php echo esc_attr( $fields['time'] ); ?>"><?php echo esc_html( $fields['time'] ); ?></time></p><?php endif; ?>
					<p class="wajhat-shared-card__venue"><?php echo esc_html( $fields['venue'] ); ?></p>
				</div>
			</article>
		<?php else : ?>
			<h1>الدعوة غير متاحة</h1>
			<p>تأكد من الرابط أو اطلب رابطًا جديدًا من صاحب الدعوة.</p>
		<?php endif; ?>
	</main>
</body>
</html>
