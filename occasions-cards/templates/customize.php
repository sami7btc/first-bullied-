<?php
use Wajhat\Cards\Card_Fields;
use Wajhat\Cards\Design;

defined( 'ABSPATH' ) || exit;
$version = Design::VERSION;
$design_id = $product->get_meta( Design::PRODUCT_META );
$config = \Wajhat\Cards\Blueprints::for_view( \Wajhat\Cards\Blueprints::find( $design_id ) );
$values = array_intersect_key( $config, array_flip( [ 'title', 'message', 'palette', 'font', 'layout' ] ) );
$values['fit'] = 'balanced';
$prefix = wp_unique_id( 'wajhat-studio-' );
$example_fields = Card_Fields::schema( $version );
?>
<section class="wajhat-studio" dir="rtl" data-wajhat-studio data-blueprint="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-draft="<?php echo esc_attr( $product->get_id() . '-' . $design_id ); ?>" aria-labelledby="<?php echo esc_attr( $prefix ); ?>-heading">
	<header class="wajhat-studio__toolbar">
		<button type="button" data-workspace hidden>تخصيص بملء الشاشة</button>
		<h2 id="<?php echo esc_attr( $prefix ); ?>-heading">محرّر الدعوة <small><?php echo esc_html( $product->get_name() ); ?></small></h2>
		<div class="wajhat-modes" role="group" aria-label="وضع التخصيص" data-studio-enhanced hidden>
			<button type="button" data-mode="quick" aria-pressed="true">تخصيص سريع</button>
			<button type="button" data-mode="advanced" aria-pressed="false">تخصيص متقدم</button>
		</div>
		<button type="button" class="wj-proof-button" data-studio-enlarge aria-label="معاينة مكبّرة" title="معاينة مكبّرة"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3.3"/></svg><span>معاينة</span></button>
		<?php require __DIR__ . '/save-draft.php'; ?>
		<div class="wajhat-studio__history" data-studio-enhanced hidden>
			<button type="button" data-studio-undo disabled aria-label="تراجع" title="تراجع"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M15 4L21 10L15 16M21 10H10Q3 10 3 19"/></svg></button>
			<button type="button" data-studio-redo disabled aria-label="إعادة" title="إعادة"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 4L3 10L9 16M3 10H14Q21 10 21 19"/></svg></button>
		</div>
	</header>
	<div class="wajhat-studio__layout">
		<div class="wajhat-studio__stage" data-studio-enhanced hidden>
			<div class="wajhat-studio__art">
				<canvas data-studio-canvas width="600" height="840" aria-label="معاينة الدعوة"></canvas>
				<?php foreach ( [ 'title', 'names', 'message', 'date', 'venue' ] as $key ) : ?>
					<button class="wajhat-studio__hotspot wajhat-studio__hotspot--<?php echo esc_attr( $key ); ?>" type="button" data-focus-field="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( 'تعديل ' . $example_fields[ $key ]['label'] ); ?>"></button>
				<?php endforeach; ?>
			</div>
			<div class="wajhat-studio__stage-footer">
				<div data-zoom-bar>
					<input type="range" min="75" max="200" value="100" step="5" data-zoom aria-label="تكبير البطاقة">
					<button type="button" data-fit aria-label="إعادة التكبير إلى الحجم الأصلي">100%</button>
				</div>
				<span data-studio-hint>اضغط على النص لتعدّله</span>
				<button type="button" data-studio-enlarge>معاينة مكبّرة</button>
			</div>
			<p data-copy-warning role="status" hidden></p>
			<p class="wajhat-studio__error" data-studio-render-error role="status" hidden>تعذّر تحميل المعاينة. حدّث الصفحة وحاول مرة ثانية.</p>
		</div>
		<div class="wajhat-studio__panel">
			<?php if ( isset( $_GET['wj_draft'] ) && ! $entry ) : ?>
				<p role="alert">تعذّر فتح المسودة. تأكد من دخولك بالحساب الذي حفظتها فيه.</p>
			<?php endif; ?>
			<div data-progress role="status"></div>
			<button class="wajhat-studio__mini" type="button" data-studio-enlarge data-studio-enhanced hidden>
				<canvas data-studio-thumbnail width="65" height="91" aria-hidden="true"></canvas>
				<span>عرض المعاينة</span>
			</button>
			<input type="hidden" name="wajhat_template" value="<?php echo esc_attr( $design_id ); ?>">
			<?php wp_nonce_field( 'wajhat_card_' . $product->get_id(), 'wajhat_nonce' ); ?>
			<?php require __DIR__ . '/layout-tools.php'; ?>
			<div class="wajhat-studio__tabs" role="tablist" aria-label="أدوات التخصيص" data-studio-enhanced hidden>
				<button type="button" role="tab" aria-selected="true" aria-controls="<?php echo esc_attr( $prefix ); ?>-details" id="<?php echo esc_attr( $prefix ); ?>-details-tab" data-studio-tab="details">التفاصيل</button>
				<button type="button" role="tab" aria-selected="false" aria-controls="<?php echo esc_attr( $prefix ); ?>-library" id="<?php echo esc_attr( $prefix ); ?>-library-tab" data-studio-tab="library" tabindex="-1">التصاميم</button>
				<button type="button" role="tab" aria-selected="false" aria-controls="<?php echo esc_attr( $prefix ); ?>-style" id="<?php echo esc_attr( $prefix ); ?>-style-tab" data-studio-tab="style" tabindex="-1">المظهر</button>
			</div>
			<div class="wajhat-studio__fields" id="<?php echo esc_attr( $prefix ); ?>-details" data-studio-panel="details">
				<?php $demo = false; require __DIR__ . '/card-fields.php'; ?>
				<label class="wajhat-studio__wording" data-studio-enhanced hidden>
					<span>عبارات جاهزة</span>
					<select data-studio-wording>
						<option value="">اختر عبارة للدعوة</option>
						<option>بحضوركم تكتمل فرحتنا</option>
						<option>يسرّنا حضوركم ومشاركتكم فرحتنا</option>
						<option>بكل الحب ندعوكم لمشاركتنا أجمل لحظاتنا</option>
						<?php require __DIR__ . '/wording.php'; ?>
					</select>
				</label>
			</div>
			<?php require __DIR__ . '/library.php'; ?>
			<div class="wajhat-studio__fields" id="<?php echo esc_attr( $prefix ); ?>-style" data-studio-panel="style">
				<?php $library_panel = true; require __DIR__ . '/editor-controls.php'; unset( $library_panel ); ?>
				<?php require __DIR__ . '/switch-design.php'; ?>
			</div>
			<div class="wajhat-studio__draft" data-studio-enhanced hidden>
				<span data-studio-draft-status role="status">تُحفظ المسودة على جهازك.</span>
				<button type="button" data-studio-reset>إعادة ضبط التصميم</button>
			</div>
		</div>
	</div>
	<dialog class="wajhat-studio-review" data-studio-review aria-labelledby="<?php echo esc_attr( $prefix ); ?>-review">
		<header>
			<h2 id="<?php echo esc_attr( $prefix ); ?>-review" data-review-title>راجع دعوتك</h2>
			<button type="button" data-review-zoom aria-pressed="false">تكبير</button>
			<button type="button" data-studio-close autofocus>رجوع للتعديل</button>
		</header>
		<div class="wajhat-studio-review__art">
			<canvas data-review-canvas width="1200" height="1680" aria-label="معاينة الدعوة"></canvas>
		</div>
		<p role="status" data-review-status></p>
		<button class="button wajhat-studio-review__add" data-studio-confirm type="button">أضف البطاقة إلى السلة</button>
	</dialog>
</section>
