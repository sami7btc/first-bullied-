<?php
use Wajhat\Cards\Invitation_Links;

defined( 'ABSPATH' ) || exit;

?>
<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( Invitation_Links::nonce_action( $order_id, $item_id ) ) ); ?>">
<input type="hidden" name="action" value="wajhat_manage_invitation">
<input type="hidden" name="order_id" value="<?php echo esc_attr( $order_id ); ?>">
<input type="hidden" name="item_id" value="<?php echo esc_attr( $item_id ); ?>">
