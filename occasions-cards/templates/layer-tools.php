<?php defined( 'ABSPATH' ) || exit; ?>
<section class="wj-layers" aria-label="الصور والزخارف">
	<input type="hidden" name="wajhat_card[layers]" maxlength="1800" value="" data-stack>
	<input type="hidden" name="wajhat_card[photo]" maxlength="131072" value="" data-photo>
	<strong>الصور والزخارف</strong>
	<div class="wj-add">
		<button type="button" data-upload>＋ صورة</button>
		<button type="button" data-add="bloom" aria-label="أضف زهرة">❀</button>
		<button type="button" data-add="heart" aria-label="أضف قلبًا">♡</button>
		<button type="button" data-add="spark" aria-label="أضف نجمة">✦</button>
		<button type="button" data-add="leaf" aria-label="أضف غصنًا">🌿</button>
	</div>
	<input type="file" hidden data-file accept="image/png,image/jpeg,image/webp">
	<small>صورة واحدة بقص دائري من المنتصف، وحتى ٨ عناصر إجمالًا. تُحفظ الصورة في مسودة هذا الجهاز ومع الطلب، وتظهر لمن تشاركه الدعوة.</small>
	<div role="status" data-layer-status></div>
	<div data-layer-tools hidden>
		<label>الطبقات من الأمام إلى الخلف<select data-list></select></label>
		<div class="wj-actions">
			<button type="button" data-step="1">تقديم</button>
			<button type="button" data-step="-1">تأخير</button>
			<button type="button" data-remove>حذف</button>
		</div>
		<div data-transform>
			<label>لون الزخرفة أو إطار الصورة
				<select data-prop="ink">
					<option value="gold">ذهبي</option><option value="wine">عنابي</option><option value="green">زيتوني</option><option value="white">أبيض</option><option value="black">أسود</option>
				</select>
			</label>
			<?php foreach ( [ 'size' => [ 'الحجم', 60, 600 ], 'angle' => [ 'الدوران', -180, 180 ], 'x' => [ 'أفقي', 0, 1200 ], 'y' => [ 'رأسي', 0, 1680 ] ] as $key => [ $label, $min, $max ] ) : ?>
				<label><span><?php echo esc_html( $label ); ?> <output dir="ltr"></output></span>
					<input dir="ltr" type="range" data-prop="<?php echo esc_attr( $key ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>">
				</label>
			<?php endforeach; ?>
		</div>
	</div>
</section>
