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
<body><script src="../occasions-cards/vendor/jspdf/jspdf.umd.min.js"></script><script>
(async () => {
	for (const [paper, fields] of Object.entries(<?= json_encode($examples) ?>)) {
		const art = await wajhatRenderCard(fields);
		if (location.hash === '#export') {
			const proof = await wajhatRenderCard(fields,{preview:true, fullSize:true});
			if (JSON.stringify(proof.regions)!==JSON.stringify(art.regions)) throw Error('Layout '+paper);
			const pdf = new window.jspdf.jsPDF({unit:'mm',format:[100,140],compress:true});
			pdf.addImage(art.toDataURL('image/png'),'PNG',0,0,100,140,undefined,'FAST');
			if (pdf.output('blob').size < 10000) throw Error(paper);
		}
		const cover = document.createElement('canvas');
		cover.width = 650;
		cover.height = 910;
		cover.getContext('2d').drawImage(art, 0, 0, cover.width, cover.height);
		const image = new Image();
		image.alt = paper;
		image.src = cover.toDataURL('image/jpeg', .82);
		document.body.append(image);
	}
	document.title='PASS '+document.images.length;
})().catch(e=>document.title='FAIL '+e.message);
</script>
