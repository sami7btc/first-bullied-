<?php
use Wajhat\Cards\Invitation_Links;
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
?>
<div class="wajhat-history-card" data-wajhat-delivery="<?php echo esc_attr( wp_json_encode( $fields ) ); ?>" data-item="<?php echo esc_attr( $item->get_id() ); ?>" data-design-version="<?php echo esc_attr( Design::order_item_version( $item ) ); ?>">
	<div class="wajhat-download-actions">
		<button class="button wajhat-download-primary" type="button" data-download="pdf">تحميل PDF</button>
		<button class="button wajhat-download-secondary" type="button" data-download="png">تحميل PNG</button>
		<?php if ( ! empty( $record->share_token ) ) : ?>
			<a class="button" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( Invitation_Links::whatsapp( Invitation_Links::url( $record->share_token ) ) ); ?>">مشاركة واتساب</a>
		<?php endif; ?>
	</div>
	<a href="<?php echo esc_url( $order->get_view_order_url() . '#wajhat-card-' . $item->get_id() ); ?>">إدارة البطاقة</a>
	<p role="status" data-download-status></p>
</div>
