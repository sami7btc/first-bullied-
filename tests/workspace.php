<?php
// Run with PHP CLI, save HTML next to this file and open in a browser with #test.
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
$root = dirname( __DIR__ ) . '/occasions-cards/';
foreach ( [ 'design', 'blueprints', 'card-fields' ] as $name ) require $root . "includes/class-$name.php";
function get_posts($args) { return [10002]; }
function wp_kses_post($v) { return $v; }
function esc_url($v) { return esc_attr($v); }
function wc_get_product($id) { return new WC_Product(); }
class WC_Product {
	public function is_type($type) { return $type === 'simple'; }
	public function get_meta($key) { return 'graduation'; }
	public function get_id() { return 10002; }
	public function is_visible() { return true; }
	public function is_purchasable() { return true; }
	public function is_in_stock() { return true; }
	public function get_name() { return 'فرحة التخرج'; }
	public function get_price_html() { return '39 ر.س'; }
	public function get_permalink() { return '#target'; }
}
function esc_attr($v) { return htmlspecialchars($v); }
function esc_html($v) { return esc_attr($v); }
function esc_textarea($v) { return esc_attr($v); }
function wp_unique_id($v) { return $v . '1'; }
function wp_json_encode($v) { return json_encode($v); }
function wp_nonce_field() {}
function checked($v,$other) { if ($v === $other) echo 'checked'; }
$product = new class {
	public function get_meta($key) {
		global $argv;
		$paper = $argv[1] ?? 'base';
		return $key === \Wajhat\Cards\Design::PAPER_META ? $paper : ( \Wajhat\Cards\Design::stationery()[$paper][1] ?? 'wedding-noor' );
	}
	public function get_id() { return 10001; }
};
?>
<!doctype html><html dir="rtl" lang="ar"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php foreach ( [ 'card-fonts','customizer','editor','layers','workspace','library' ] as $file ) : ?>
<link rel="stylesheet" href="../occasions-cards/assets/<?= $file ?>.css">
<?php endforeach; ?>
<style>body,button,input,select,textarea{font:16px 'Wajhat Tajawal',sans-serif}</style>
<form class="cart"><?php require $root . 'templates/customize.php'; ?>
<div class="wajhat-purchase-bar"><span>39 ر.س</span><button class="single_add_to_cart_button">مراجعة</button></div>
</form>
<script src="../occasions-cards/templates/cards/wedding-noor/v2/render.js"></script>
<script>
if (location.hash === '#test') {
	localStorage.setItem('wajhat-card:10001-wedding-noor-2', JSON.stringify({names:'مسودة'}));
	sessionStorage.setItem('wajhat:transfer:1', JSON.stringify({ to:'10001-wedding-noor',values:{names:'جديد'},expires:Date.now()+120000 }));
}
</script>
<?php foreach ( [ 'draft','layers','layout','editor','workspace','designs','library' ] as $file ) : ?>
<script src="../occasions-cards/assets/<?= $file ?>.js"></script>
<?php endforeach; ?>
<output id="result">waiting</output>
<script>
const get = s => document.querySelector(s);
const result = get('#result');
const check = (ok, label) => { if (!ok) throw Error(label); };
const wait = () => new Promise(resolve => setTimeout(resolve, 250));
async function run() {
	const dialog = get('.wj-workspace');
	const field = get('[data-card-field=names]');
	check(field.value === 'مسودة','existing draft');
	get('.wj-transfer button').click();
	check(field.value === 'جديد','import');
	get('[data-studio-undo]').click();
	check(field.value === 'مسودة','undo import');
	get('[data-studio-reset]').click();
	get('[data-workspace]').click();
	await wait();
	check(dialog.open && dialog.scrollWidth <= dialog.clientWidth + 1, 'workspace width');
	check(get('[data-studio-render-error]').hidden && get('[data-studio-canvas]').clientHeight > 80, 'canvas');
	get('[data-focus-field=names]').click();
	check(document.activeElement === field, 'quick focus');
	for (const [key, value] of Object.entries({names:'ريم وخالد',date:'2028-10-01',venue:'الرياض'})) {
		const control = get('[data-card-field='+key+']');
		control.value = value;
		control.dispatchEvent(new Event('input',{bubbles:true}));
		control.dispatchEvent(new Event('change',{bubbles:true}));
	}
	get('[data-studio-undo]').click();
	check(!get('[data-card-field=venue]').value,'undo');
	get('[data-studio-redo]').click();
	get('[data-studio-tab=library]').click();
	for (let i = 0; i < 30 && document.querySelectorAll('[data-state=ready]').length !== 30; i++) await wait();
	check(document.querySelectorAll('[data-state=ready]').length === 30, 'gallery loaded');
	const filters = get('.wj-gallery__filters');
	check(filters.scrollWidth <= filters.clientWidth + 1, 'gallery filter width');
	get('[data-occasion=eid]').click();
	check(document.querySelectorAll('[data-paper-group]:not([hidden])').length === 6, 'filter');
	get('[value=crescent]').click();
	check(get('[data-card-field=title]').value === 'دعوة العيد' && field.value === 'ريم وخالد', 'eid title');
	check(get('[data-phrase=graduation]').disabled && !get('[data-phrase=eid]').disabled,'wording');
	get('[data-studio-undo]').click();
	check(get('[value=base]').checked, 'undo paper');
	get('[data-studio-redo]').click();
	check(get('[value=crescent]').checked, 'redo paper');
	get('[data-paper-reset]').click();
	check(get('[value=base]').checked && get('[data-card-field=title]').value === '', 'reset paper');
	get('[data-occasion=all]').click();
	get('[value=orchid]').click();
	check(new FormData(get('form')).get('wajhat_card[paper]') === 'orchid','posted paper');
	get('[data-studio-tab=style]').click();
	await wait();
	check(get('[data-font-sample=amiri]').textContent === field.value,'font preview');
	for (const font of ['amiri','ruqaa']) {
		get('[value='+font+'][type=radio]').click();
		for (const frame of ['sprig','arch','minimal']) {
			get('[value='+frame+'][type=radio]').click();
			const data = { names:'عبدالله بن عبدالعزيز وآلاء بنت عبدالرحمن',font,frame,fit:'balanced' };
			const preview = await window.wajhatRenderCard(data,{preview:true});
			const full = await window.wajhatRenderCard(data);
			check(JSON.stringify(preview.regions) === JSON.stringify(full.regions),'layout parity');
		}
	}
	await wait();
	check(!get('[data-frame=arch]').hidden && field.value === 'ريم وخالد', 'frame preview and names');
	get('[data-mode=advanced]').click();
	get('[data-focus-field=names]').click();
	check(get('[data-layout-copy]').contains(field), 'advanced selection');
	get('[data-size-step="5"]').click();
	check(get('[data-property=size]').value === '105','size');
	get('[data-center-text]').click();
	get('[data-mode=quick]').click();
	let submitted = 0;
	get('form').addEventListener('submit', e => { e.preventDefault(); submitted++; });
	get('.single_add_to_cart_button').click();
	await wait();
	check(get('[data-studio-review]').open && !submitted, 'review');
	get('[data-review-zoom]').click();
	check(get('[data-studio-review]').classList.contains('is-magnified') && get('[data-review-canvas]').width===1200, 'full review');
	get('[data-review-zoom]').click();
	get('[data-studio-confirm]').click();
	check(submitted === 1,'single confirmation');
	get('[data-workspace]').click();
	await wait();
	check(get('form').contains(field) && !dialog.contains(field) && field.value === 'ريم وخالد','preservation ' + dialog.contains(field) + field.value);
	get('[data-switch-to]').click();
	const transfer = JSON.parse(sessionStorage.getItem('wajhat:transfer:1'));
	check(transfer.to === '10002-graduation' && transfer.values.names === 'ريم وخالد' && !transfer.values.photo, 'transfer');
	sessionStorage.removeItem('wajhat:transfer:1');
	get('[data-studio-reset]').click();
	result.textContent = 'PASS';
}
if (location.hash === '#paper') {
	const original = get('[data-studio-panel=library] input[checked]').value;
	get('[data-workspace]').click();
	get('[data-studio-tab=library]').click();
	get(original === 'orchid' ? '[value=peony]' : '[value=orchid]').click();
	get('[data-paper-reset]').click();
	result.textContent = new FormData(get('form')).get('wajhat_card[paper]') === original ? 'PASS '+original : 'FAIL';
}
if(location.hash === '#test') run().catch(e => result.textContent = 'FAIL ' + e.message);
</script></html>
