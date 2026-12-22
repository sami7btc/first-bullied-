<?php defined( 'ABSPATH' ) || exit; ?>
<?php
$tools_nav = [
	'text' => [ 'النصوص', 'M4 7V4h16v3M12 4v16m-4 0h8' ],
	'photo' => [ 'الصورة', 'M3 3h18v18H3z M3 17l6-6 4 4 3-3 5 5 M16 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 1 0 0-3' ],
	'art' => [ 'الزخارف', 'M10 3Q10 12 2 12Q10 12 10 21Q10 12 18 12Q10 12 10 3Z M19 2v6m-3-3h6 M19 16v6m-3-3h6' ],
	'layers' => [ 'الطبقات', 'M2 7l10-5 10 5-10 5z M2 12l10 5 10-5 M2 17l10 5 10-5' ],
];
?>
<div class="wj-nav" role="group" aria-label="أدوات التصميم">
	<?php foreach ( $tools_nav as $key => [ $label, $path ] ) : ?>
		<button type="button" data-tool="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo 'text' === $key ? 'true' : 'false'; ?>">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( $path ); ?>"/></svg>
			<?php echo esc_html( $label ); ?>
		</button>
	<?php endforeach; ?>
</div>
<div class="wj-layers">
	<input type="hidden" name="wajhat_card[layers]" maxlength="8192" value="" data-stack>
	<input type="hidden" name="wajhat_card[photo]" maxlength="131072" value="" data-photo>
	<div data-pane="photo" hidden>
		<strong>صورتك على الدعوة</strong>
		<button type="button" data-upload>＋ صورة</button>
		<input type="file" hidden data-file accept="image/png,image/jpeg,image/webp">
		<small>حدّد الجزء الذي تريده داخل الإطار الدائري. اختر صورة JPG أو PNG أو WebP حتى ٨ ميغابايت.</small>
		<small>تُحفظ الصورة في مسودة هذا الجهاز ومع الطلب، وتظهر لمن تشاركه الدعوة.</small>
	</div>
	<div data-pane="art" hidden>
		<strong>اختر زخرفة لإضافتها</strong>
		<div class="wj-add">
			<?php foreach ( [
				'bloom' => [ 'زهرة', 'M12 12C-1 0 25 0 12 12C24 -1 24 25 12 12C25 24 -1 24 12 12C0 25 0 -1 12 12Z' ],
				'heart' => [ 'قلب', 'M12 21C-8 9 7 -2 12 7C17 -2 32 9 12 21Z' ],
				'spark' => [ 'نجمة', $tools_nav['art'][1] ],
				'leaf' => [ 'غصن', 'M4 22L20 3 M8 17Q1 15 5 7Q11 12 8 17 M8 17Q14 12 20 17Q14 21 8 17 M13 11Q9 5 15 2Q18 6 13 11 M13 11Q19 6 22 10Q20 14 13 11' ],
			] as $key => [ $label, $shape ] ) : ?>
				<button type="button" data-add="<?php echo esc_attr( $key ); ?>">
					<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="<?php echo esc_attr( $shape ); ?>"/></svg>
					<?php echo esc_html( $label ); ?>
				</button>
			<?php endforeach; ?>
		</div>
		<small>يمكنك إضافة ٨ عناصر تشمل صورة واحدة.</small>
	</div>
	<div role="status" data-layer-status></div>
	<div data-pane="layers" hidden>
		<div data-empty>بطاقتك تحتوي على النصوص فقط. أضف نصًا حرًا أو صورة أو زخرفة للتحكم بحجمها وترتيبها هنا.</div>
	<div data-layer-tools hidden>
		<div data-caption-tools hidden>
			<label>النص الحر<input type="text" data-caption maxlength="48" autocomplete="off" placeholder="اكتب عبارتك هنا"></label>
			<label>الخط<select data-prop="font">
				<?php foreach ( \Wajhat\Cards\Design::choices()['font']['options'] as $id => $label ) : ?>
					<option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select></label>
			<small>اسحب النص على البطاقة. للعبارات الطويلة أضف سطرًا آخر.</small>
		</div>
		<label>الطبقات من الأمام إلى الخلف<select size="3" data-list></select></label>
		<div class="wj-actions">
			<button type="button" data-step="1">تقديم</button>
			<button type="button" data-step="-1">تأخير</button>
			<button type="button" data-remove>حذف</button>
		</div>
		<div data-transform>
			<div class="wj-actions">
				<button type="button" data-center>توسيط أفقي</button>
				<button type="button" data-clone>تكرار</button>
				<button type="button" data-reset-shape>ضبط الحجم والدوران</button>
			</div>
			<label>لون العنصر
				<select data-prop="ink">
					<option value="custom" disabled>لون مخصص</option><option value="gold">ذهبي</option><option value="wine">عنابي</option><option value="green">زيتوني</option><option value="white">أبيض</option><option value="black">أسود</option>
				</select>
			</label>
			<label class="wj-colour-field">اختر لونًا آخر<input type="color" data-layer-ink value="#792544"></label>
			<?php foreach ( [ 'size' => [ 'الحجم', 60, 600 ], 'angle' => [ 'الدوران', -180, 180 ], 'x' => [ 'أفقي', 0, 1200 ], 'y' => [ 'رأسي', 0, 1680 ] ] as $key => [ $label, $min, $max ] ) : ?>
				<label><span><?php echo esc_html( $label ); ?> <output dir="ltr"></output></span>
					<input dir="ltr" type="range" data-prop="<?php echo esc_attr( $key ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>">
				</label>
			<?php endforeach; ?>
		</div>
	</div>
	</div>
</div>
