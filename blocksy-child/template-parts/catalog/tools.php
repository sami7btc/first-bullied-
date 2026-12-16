<?php
defined( 'ABSPATH' ) || exit;
$order_by = wajhat_catalog_input( 'orderby' ) ?: get_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
?>
<div class="wajhat-catalog__tools">
	<div class="wajhat-catalog__search">
		<label>
			<span class="screen-reader-text">ابحث عن تصميم</span>
			<input type="search" name="design_search" value="<?php echo esc_attr( wajhat_catalog_input( 'design_search' ) ); ?>" placeholder="ابحث عن تصميم يناسب مناسبتك">
		</label>
		<button class="wajhat-button" type="submit">بحث</button>
	</div>
	<label class="wajhat-catalog__sort">
		<span class="screen-reader-text">ترتيب التصاميم</span>
		<select name="orderby">
			<?php foreach ( wajhat_catalog_sort_options() as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $order_by, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<button class="wajhat-button wajhat-button--outline wajhat-filter-open" type="button" data-filter-open hidden><svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><path d="M2 7h5m5 0h10M2 17h11m5 0h4"/><circle cx="9.5" cy="7" r="2.5"/><circle cx="15.5" cy="17" r="2.5"/></svg> تصفية</button>
</div>
