<?php
defined( 'ABSPATH' ) || exit;

function wajhat_add_occasion_term( $slug, $name, $parent = 0 ) {
	$existing = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $existing ) {
		return (int) $existing->parent === $parent ? (int) $existing->term_id : 0;
	}
	$created = wp_insert_term( $name, 'product_cat', [ 'slug' => $slug, 'parent' => $parent ] );
	if ( is_wp_error( $created ) ) {
		// A same-name category under this parent may already have a custom slug.
		return (int) $created->get_error_data( 'term_exists' );
	}
	return (int) $created['term_id'];
}

function wajhat_install_occasion_tree() {
	$skipped = 0;
	foreach ( wajhat_occasion_defaults() as $slug => [ $label, $children ] ) {
		$parent = wajhat_add_occasion_term( $slug, $label );
		if ( ! $parent ) {
			$skipped += 1 + count( $children );
			continue;
		}
		foreach ( $children as $key => $name ) {
			if ( ! wajhat_add_occasion_term( $key, $name, $parent ) ) {
				++$skipped;
			}
		}
	}
	return $skipped;
}

add_action( 'admin_menu', function () {
	if ( taxonomy_exists( 'product_cat' ) ) {
		add_submenu_page( 'edit.php?post_type=product', 'أنواع البطاقات', 'أنواع البطاقات', 'manage_product_terms', 'wajhat-occasion-setup', 'wajhat_occasion_setup_screen' );
	}
} );

function wajhat_occasion_setup_screen() {
	if ( ! current_user_can( 'manage_product_terms' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>أنواع البطاقات</h1>
		<?php if ( isset( $_GET['wajhat_created'] ) ) : ?>
			<?php $skipped = absint( $_GET['wajhat_created'] ); ?>
			<div class="notice <?php echo $skipped ? 'notice-warning' : 'notice-success'; ?>"><p><?php echo esc_html( $skipped ? sprintf( 'أضيفت التصنيفات المتاحة. تعذرت إضافة %s تصنيفات. راجع الأسماء والتصنيف الأب في شاشة التصنيفات.', number_format_i18n( $skipped ) ) : 'تصنيفات المناسبات جاهزة. بإمكانك الآن ربط التصاميم بأنواعها من محرر المنتج.' ); ?></p></div>
		<?php endif; ?>
		<p>أضف تصنيفات فرعية للزواج والتخرج والمواليد والأعياد والميلاد والتجمعات والتهاني ومناسبات العمل. تبقى التصنيفات الحالية وتعيينات المنتجات كما هي.</p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="wajhat_install_occasions">
			<?php wp_nonce_field( 'wajhat_install_occasions' ); ?>
			<?php submit_button( 'إضافة التصنيفات المقترحة' ); ?>
		</form>
		<p><a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ); ?>">إدارة تصنيفات المنتجات</a></p>
	</div>
	<?php
}

add_action( 'admin_post_wajhat_install_occasions', function () {
	if ( ! current_user_can( 'manage_product_terms' ) || ! taxonomy_exists( 'product_cat' ) ) {
		wp_die( 'لا تملك صلاحية إدارة تصنيفات المنتجات.', '', [ 'response' => 403 ] );
	}
	check_admin_referer( 'wajhat_install_occasions' );
	$skipped = wajhat_install_occasion_tree();
	wp_safe_redirect( add_query_arg( 'wajhat_created', $skipped, admin_url( 'edit.php?post_type=product&page=wajhat-occasion-setup' ) ) );
	exit;
} );
