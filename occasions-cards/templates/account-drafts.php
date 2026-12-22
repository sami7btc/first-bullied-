<?php defined( 'ABSPATH' ) || exit; ?>
<section class="wj-notebook" dir="rtl">
	<h2>مسوداتي</h2>
	<?php if ( isset( $_GET['removed'] ) ) : ?>
		<p role="status"><?php echo '1' === $_GET['removed'] ? 'حُذفت المسودة من حسابك.' : 'تعذّر الحذف. راجع آخر تحديث للمسودة.'; ?></p>
	<?php endif; ?>
	<?php if ( ! $drafts ) : ?>
		<p>ما عندك مسودات بعد. افتح تصميمًا واضغط «حفظ» في المحرّر لتكمل من أي جهاز.</p>
		<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">تصفّح التصاميم</a>
	<?php else : ?>
	<p>افتح مسودة لمتابعة التعديل. آخر نسخة حفظتها في حسابك متاحة على جميع أجهزتك.</p>
	<?php foreach ( $drafts as $entry ) :
		$item = wc_get_product( $entry->product_id );
		$available = $item && 'publish' === $item->get_status() && ! post_password_required( $item->get_id() ) && \Wajhat\Cards\Design::matches( $item );
	?>
	<article>
		<?php if ( $available ) echo wp_kses_post( $item->get_image( 'woocommerce_thumbnail' ) ); ?>
		<div>
			<h3><?php echo esc_html( $entry->title ); ?></h3>
			<small><?php echo esc_html( ( $available ? $item->get_name() : 'التصميم غير متاح حاليًا' ) . ' · ' . get_date_from_gmt( $entry->updated, 'Y/m/d H:i' ) ); ?></small>
		</div>
		<?php if ( $available ) : ?>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'wj_draft', $entry->id, $item->get_permalink() ) ); ?>">متابعة التعديل</a>
		<?php endif; ?>
		<details><summary>حذف</summary>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="wj_delete_draft">
				<input type="hidden" name="draft" value="<?php echo esc_attr( $entry->id ); ?>">
				<input type="hidden" name="revision" value="<?php echo esc_attr( $entry->revision ); ?>">
				<?php wp_nonce_field( 'wj_delete_' . $entry->id ); ?>
				<button type="submit">تأكيد الحذف نهائيًا</button>
			</form>
		</details>
	</article>
	<?php endforeach; endif; ?>
</section>
