<?php
// Run with PHP CLI, save HTML next to this file and open in a browser with #test.
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
$root = dirname( __DIR__ ) . '/occasions-cards/';
foreach ( [ 'design', 'blueprints', 'card-fields' ] as $name ) require $root . "includes/class-$name.php";
function esc_attr($v) { return htmlspecialchars($v); }
function esc_html($v) { return esc_attr($v); }
function esc_textarea($v) { return esc_attr($v); }
function wp_unique_id($v) { return $v . '1'; }
function wp_json_encode($v) { return json_encode($v); }
function wp_nonce_field() {}
function checked($v,$other) { if ($v === $other) echo 'checked'; }
$product = new class {
	public function get_meta($key) { return 'wedding-noor'; }
	public function get_id() { return 10001; }
};
?>
<!doctype html><html dir="rtl" lang="ar"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php foreach ( [ 'card-fonts','customizer','editor','layers','workspace' ] as $file ) : ?>
<link rel="stylesheet" href="../occasions-cards/assets/<?= $file ?>.css">
<?php endforeach; ?>
<style>body,button,input,select,textarea{font:16px 'Wajhat Tajawal',sans-serif}</style>
<form class="cart"><?php require $root . 'templates/customize.php'; ?>
<div class="wajhat-purchase-bar"><span>39 ر.س</span><button class="single_add_to_cart_button">مراجعة</button></div>
</form>
<script src="../occasions-cards/templates/cards/wedding-noor/v2/render.js"></script>
<?php foreach ( [ 'draft','layers','layout','editor','workspace' ] as $file ) : ?>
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
	get('[data-mode=advanced]').click();
	get('[data-focus-field=names]').click();
	check(get('[data-layout-copy]').contains(field), 'advanced selection');
	get('[data-mode=quick]').click();
	let submitted = 0;
	get('form').addEventListener('submit', e => { e.preventDefault(); submitted++; });
	get('.single_add_to_cart_button').click();
	await wait();
	check(get('[data-studio-review]').open && !submitted, 'review');
	get('[data-studio-confirm]').click();
	check(submitted === 1,'single confirmation');
	get('[data-workspace]').click();
	await wait();
	check(get('form').contains(field) && !dialog.contains(field) && field.value === 'ريم وخالد','preservation ' + dialog.contains(field) + field.value);
	get('[data-studio-reset]').click();
	result.textContent = 'PASS';
}
if(location.hash === '#test') run().catch(e => result.textContent = 'FAIL ' + e.message);
</script></html>
