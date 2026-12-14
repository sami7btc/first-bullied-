<?php
use Wajhat\Cards\Blueprints;
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
$view = Blueprints::for_view( $config );
$choices_style = Design::choices();
$choices_style['motif'] = [ 'label' => 'الزخرفة', 'options' => [
	'classic' => 'كلاسيكية', 'cap' => 'قبعة التخرج', 'moon' => 'هلال', 'stars' => 'نجوم', 'plain' => 'بدون زخرفة',
] ];
unset( $choices_style['paper'], $choices_style['text_size'], $choices_style['fit'], $choices_style['frame'] );
?>
<div class="wrap wajhat-builder" dir="rtl">
	<h1>استوديو البطاقات</h1>
	<?php if ( isset( $_GET['saved'] ) ) : ?>
		<div class="notice notice-success"><p>تم الحفظ. من بيانات المنتج البسيط اختر «بطاقة دعوة قابلة للتخصيص» ثم اختر <?php echo esc_html( $choices[ $id ] ); ?> وحدّث المنتج.</p></div>
	<?php endif; ?>
	<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
		<input type="hidden" name="post_type" value="product">
		<input type="hidden" name="page" value="wajhat-studio">
		<label>ابدأ من قالب
			<select name="base">
				<?php foreach ( $choices as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, $id ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<button class="button">فتح القالب</button>
	</form>
	<form class="wb-grid" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-art="<?php echo esc_url( $view['background'] ); ?>">
		<?php wp_nonce_field( 'wajhat_save_template' ); ?>
		<input type="hidden" name="action" value="wajhat_save_template">
		<input type="hidden" name="base" value="<?php echo esc_attr( $id ); ?>">
		<input type="hidden" name="art" value="keep">
		<input type="hidden" name="layout" value="<?php echo esc_attr( $config['layout'] ); ?>">
		<section>
			<h2>بيانات التصميم</h2>
			<?php foreach ( [ 'name' => [ 'اسم القالب في المتجر', 65 ], 'title' => [ 'العنوان', 42 ], 'names' => [ 'مثال للأسماء للمعاينة فقط', 70 ], 'message' => [ 'عبارة الدعوة', 160 ] ] as $key => $field ) : ?>
				<label><?php echo esc_html( $field[0] ); ?>
					<input type="text" required name="<?php echo esc_attr( $key ); ?>" maxlength="<?php echo esc_attr( $field[1] ); ?>" value="<?php echo esc_attr( $config[ $key ] ); ?>">
				</label>
			<?php endforeach; ?>
			<div class="wb-row">
				<?php foreach ( $choices_style as $key => $style ) : ?>
					<label><?php echo esc_html( $style['label'] ); ?>
						<select name="<?php echo esc_attr( $key ); ?>">
							<?php foreach ( $style['options'] as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $value, $config[ $key ] ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				<?php endforeach; ?>
			</div>
			<h2>الخلفية</h2>
			<button type="button" class="button" data-choose>اختيار من المكتبة</button>
			<button type="button" class="button" data-clear>إزالة الصورة</button>
			<p>استخدم خلفية عامة خالية من بيانات العملاء بمقاس 1200 × 1680. نقتص الأطراف تلقائيًا لملء البطاقة.</p>
			<h2>تنسيق النصوص</h2>
			<?php foreach ( [ 'title' => 'العنوان', 'names' => 'الأسماء', 'message' => 'العبارة', 'date' => 'التاريخ', 'venue' => 'المكان' ] as $key => $label ) : ?>
				<details data-layer="<?php echo esc_attr( $key ); ?>">
					<summary><?php echo esc_html( $label ); ?></summary>
					<div class="wb-row">
						<label>الحجم %<input type="number" data-style="size" min="70" max="140" value="100" required></label>
						<label>أفقي<input type="number" data-style="x" min="-400" max="400" value="0" required></label>
						<label>رأسي<input type="number" data-style="y" min="-120" max="120" value="0" required></label>
						<label>اللون<select data-style="ink"><option value="auto">تلقائي</option><option value="wine">عنابي</option><option value="green">أخضر</option><option value="brown">بني</option><option value="black">أسود</option></select></label>
					</div>
				</details>
			<?php endforeach; ?>
		</section>
		<aside>
			<canvas width="600" height="840" aria-label="معاينة القالب"></canvas>
			<p role="status"></p>
			<button class="button button-primary" type="submit" disabled>حفظ كقالب جديد</button>
			<p>كل نسخة مستقلة. لن تتغير المنتجات أو الطلبات السابقة عند الحفظ.</p>
		</aside>
	</form>
</div>
