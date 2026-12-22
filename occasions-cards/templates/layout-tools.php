<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wajhat-layout-tools wajhat-studio__fields" data-layout-tools hidden>
	<?php require __DIR__ . '/layer-tools.php'; ?>
	<div data-pane="text" class="wajhat-studio__fields">
	<button type="button" class="wj-new-caption" data-add="caption">＋ إضافة نص حر</button>
	<label><span>النص المحدد</span>
		<select data-layout-field>
			<?php foreach ( [ 'title', 'names', 'message', 'date', 'venue' ] as $key ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $example_fields[ $key ]['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<div class="wajhat-studio__fields" data-layout-copy></div>
	<div class="wajhat-layout-pair">
		<label>الخط<select data-property="font"><option value="auto">خط البطاقة</option><?php foreach ( \Wajhat\Cards\Design::choices()['font']['options'] as $font_id => $font_label ) : ?>
			<option value="<?php echo esc_attr( $font_id ); ?>"><?php echo esc_html( $font_label ); ?></option>
		<?php endforeach; ?></select></label>
		<label>اللون<select data-property="ink"><option value="auto">لون البطاقة</option><option value="wine">عنابي</option><option value="green">زيتي</option><option value="brown">بني</option><option value="black">أسود</option><option value="custom" disabled>مخصص</option></select></label>
	</div>
	<label class="wj-colour-field">لون نص مخصص<input type="color" data-text-ink value="#792544"></label>
	<div class="wj-text-actions" role="group" aria-label="أدوات النص السريعة" data-studio-enhanced hidden>
		<button type="button" data-size-step="-5" aria-label="تصغير الخط">−</button>
		<button type="button" data-center-text>توسيط النص</button>
		<button type="button" data-size-step="5" aria-label="تكبير الخط">+</button>
	</div>
	<label>المحاذاة<select data-property="align"><option value="center">وسط</option><option value="right">يمين</option><option value="left">يسار</option></select></label>
	<?php foreach ( [ 'size' => [ 'حجم الخط', 70, 140, 100 ], 'angle' => [ 'الدوران بالدرجات', -180, 180, 0 ], 'spacing' => [ 'تباعد الأسطر', 120, 170, 133 ], 'x' => [ 'الموضع الأفقي', -400, 400, 0 ], 'y' => [ 'الموضع الرأسي', -120, 120, 0 ] ] as $property => [ $label, $min, $max, $initial ] ) : ?>
		<label><span><?php echo esc_html( $label ); ?> <output dir="ltr"></output></span>
			<input type="range" dir="ltr" data-property="<?php echo esc_attr( $property ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $initial ); ?>">
		</label>
	<?php endforeach; ?>
	<button type="button" data-layout-reset>استعادة تنسيق هذا النص</button>
	</div>
</div>
