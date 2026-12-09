<?php
defined( 'ABSPATH' ) || exit;
$in_cart = 'cart' === $args['page'];
?>
<nav class="wajhat-commerce-steps" aria-label="مراحل الشراء" dir="rtl">
	<ol>
		<li>
			<?php if ( $in_cart ) : ?>
				<span aria-current="step">السلة</span>
			<?php else : ?>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>">السلة</a>
			<?php endif; ?>
		</li>
		<li>
			<span <?php if ( ! $in_cart ) : ?>aria-current="step"<?php endif; ?>>إتمام الطلب</span>
		</li>
		<li><span>الاستلام</span></li>
	</ol>
</nav>
