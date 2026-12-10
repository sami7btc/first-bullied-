<?php
defined( 'ABSPATH' ) || exit;
$store = post_type_exists( 'product' );
$url = $store ? wajhat_catalog_url() : home_url( '/' );
?>
<form class="wajhat-header-search" role="search" aria-label="<?php echo esc_attr( $args['label'] ); ?>" method="get" action="<?php echo esc_url( $url ); ?>">
	<?php if ( $store ) { wajhat_catalog_route_fields( $url ); } ?>
	<label>
		<span class="wajhat-icon wajhat-icon--search" aria-hidden="true"></span>
		<span class="screen-reader-text"><?php echo $store ? 'ابحث عن تصميم' : 'ابحث في الموقع'; ?></span>
		<input type="search" name="<?php echo $store ? 'design_search' : 's'; ?>" maxlength="100" placeholder="<?php echo esc_attr( $store ? 'ابحث عن تصميم أو مناسبة' : 'ابحث في الموقع' ); ?>" value="<?php echo esc_attr( $store ? wajhat_catalog_input( 'design_search' ) : get_search_query( false ) ); ?>">
	</label>
	<button type="submit">بحث</button>
</form>
