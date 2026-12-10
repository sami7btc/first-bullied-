<?php
use Wajhat\Cards\Card_Revisions;
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
$order_id = $order->get_id();
?>
<section id="wajhat-delivery" class="wajhat-delivery" dir="rtl">
	<h2><?php echo $confirmation ? 'دعواتك الجاهزة للتحميل' : 'بطاقات هذا الطلب'; ?></h2>
	<div class="wajhat-delivery-grid">
		<?php foreach ( $cards as $item_id => $original ) : ?>
			<?php
			$record = Card_Revisions::get( $item_id, $order_id );
			$fields = Card_Revisions::latest( $original, $record );
			$item = $order->get_item( $item_id );
			$version = Design::order_item_version( $item );
			$product = $item->get_product();
			?>
			<article id="wajhat-card-<?php echo esc_attr( $item_id ); ?>" class="wajhat-delivery-card" data-wajhat-delivery="<?php echo esc_attr( wp_json_encode( $fields ) ); ?>" data-item="<?php echo esc_attr( $item_id ); ?>" data-design-version="<?php echo esc_attr( $version ); ?>">
				<?php if ( $product && $product->get_image_id() ) : ?>
					<div class="wajhat-delivery-card__image"><?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', [ 'alt' => '' ] ) ); ?></div>
				<?php endif; ?>
				<div class="wajhat-delivery-card__body">
					<h3><?php echo esc_html( $item->get_name() ); ?></h3>
					<dl class="wajhat-delivery-card__details">
						<div><dt>الأسماء</dt><dd><?php echo esc_html( $fields['names'] ); ?></dd></div>
						<div><dt>التاريخ</dt><dd><time datetime="<?php echo esc_attr( $fields['date'] ); ?>"><?php echo esc_html( $fields['date'] ); ?></time></dd></div>
						<?php if ( ! empty( $fields['time'] ) ) : ?><div><dt>الوقت</dt><dd><time datetime="<?php echo esc_attr( $fields['time'] ); ?>"><?php echo esc_html( $fields['time'] ); ?></time></dd></div><?php endif; ?>
						<div><dt>المكان</dt><dd><?php echo esc_html( $fields['venue'] ); ?></dd></div>
					</dl>
					<?php if ( '' !== $fields['message'] ) : ?>
						<p><?php echo nl2br( esc_html( $fields['message'] ) ); ?></p>
					<?php endif; ?>
					<div class="wajhat-download-actions">
						<button class="button wajhat-download-primary" type="button" data-download="pdf">تحميل PDF</button>
						<button class="button wajhat-download-secondary" type="button" data-download="png">تحميل PNG</button>
					</div>
					<p role="status" data-download-status></p>
					<noscript>فعّل JavaScript في متصفحك لتتمكن من تنزيل البطاقة.</noscript>
					<?php if ( Card_Revisions::ready() ) : ?>
						<?php require __DIR__ . '/invitation-management.php'; ?>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
