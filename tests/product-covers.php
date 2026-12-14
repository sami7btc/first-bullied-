<?php
// Render through the same local HTTP origin as the plugin assets.
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
require __DIR__ . '/../occasions-cards/includes/class-design.php';
require __DIR__ . '/../occasions-cards/includes/class-blueprints.php';
use Wajhat\Cards\Design;
use Wajhat\Cards\Blueprints;
$examples = [];
foreach ( Design::stationery() as $paper => [ $name, $group ] ) {
	$examples[ $paper ] = Blueprints::find( $group ) + [ 'paper' => $paper, 'fit' => 'balanced', 'venue' => 'الرياض', 'date' => '2027-03-12' ];
}
?>
<!doctype html><meta charset="utf-8">
<link rel="stylesheet" href="../occasions-cards/assets/card-fonts.css">
<script src="../occasions-cards/templates/cards/wedding-noor/v2/render.js"></script>
<style>body{margin:0;display:grid;grid-template-columns:repeat(4,1fr);gap:8px} img{width:100%}</style>
<body><script>
(async () => {
	for (const [paper, fields] of Object.entries(<?= json_encode($examples) ?>)) {
		const art = await wajhatRenderCard(fields);
		const image = new Image();
		image.alt = paper;
		image.src = art.toDataURL('image/jpeg', .91);
		document.body.append(image);
	}
})();
</script>
