<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow, noarchive">
	<title><?php echo esc_html( $fields ? 'دعوة زفاف' : 'الدعوة غير متاحة' ); ?></title>
	<link rel="stylesheet" href="<?php echo esc_url( add_query_arg( 'ver', WAJHAT_CARDS_VERSION, plugins_url( 'assets/shared-invitation.css', WAJHAT_CARDS_FILE ) ) ); ?>">
</head>
<body>
	<main class="wajhat-shared">
		<?php if ( $fields ) : ?>
			<article class="wajhat-shared-card">
				<p class="wajhat-shared-card__kind">دعوة زفاف</p>
				<h1><?php echo esc_html( $fields['names'] ); ?></h1>
				<p class="wajhat-shared-card__message"><?php echo esc_html( $fields['message'] ?: 'بحضوركم تكتمل فرحتنا' ); ?></p>
				<time datetime="<?php echo esc_attr( $fields['date'] ); ?>"><?php echo esc_html( $fields['date'] ); ?></time>
				<p class="wajhat-shared-card__venue"><?php echo esc_html( $fields['venue'] ); ?></p>
			</article>
		<?php else : ?>
			<h1>الدعوة غير متاحة</h1>
			<p>تأكد من الرابط أو اطلب رابطًا جديدًا من صاحب الدعوة.</p>
		<?php endif; ?>
	</main>
</body>
</html>
