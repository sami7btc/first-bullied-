<?php
// Run with PHP CLI. Only exercises the pure validation routines.
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
class WP_Error {}
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }
require_once __DIR__ . '/../occasions-cards/includes/class-design.php';
require_once __DIR__ . '/../occasions-cards/includes/class-card-fields.php';

use Wajhat\Cards\Layers;
use Wajhat\Cards\Card_Fields;

$caption = [ 'kind'=>'caption', 'label'=>'أهلًا بكم', 'font'=>'amiri', 'x'=>600, 'y'=>771, 'size'=>360, 'angle'=>-10, 'ink'=>'#ab0088' ];
$raw = json_encode( [ 'text', $caption ] );
$result = Layers::validate( $raw, '' );
if ( ! is_array( $result ) || json_decode( $result['layers'], true )[1] !== $caption ) exit( 1 );
foreach ( [ [ 'label'=>'' ], [ 'label'=>'<b>' ], [ 'label'=>str_repeat('أ',49) ], [ 'ink'=>'#invalid' ], [ 'font'=>'invalid' ], [ 'angle'=>181 ] ] as $bad ) {
	if ( ! ( Layers::validate( json_encode( [ 'text', $bad + $caption ] ), '' ) instanceof WP_Error ) ) exit( 2 );
}
if ( ! Card_Fields::layout( '{"names":{"ink":"#112288"}}' ) || Card_Fields::layout( '{"names":{"ink":"invalid"}}' ) ) exit( 3 );
if ( ! Card_Fields::layout( '{"names":{"angle":-180}}' ) || Card_Fields::layout( '{"names":{"angle":181}}' ) ) exit( 4 );
echo "Caption validation passed.\n";
