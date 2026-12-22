<?php
// Run with PHP CLI to verify drafts can be incomplete without relaxing checkout.
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
class WP_Error { }
function sanitize_text_field( $s ) { return trim( strip_tags( $s ) ); }
function sanitize_textarea_field( $s ) { return sanitize_text_field( $s ); }
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }
function is_wp_error( $e ) { return $e instanceof WP_Error; }
require_once __DIR__ . '/../occasions-cards/includes/class-design.php';
require_once __DIR__ . '/../occasions-cards/includes/class-card-fields.php';
use Wajhat\Cards\Card_Fields;

$draft = [ 'names' => 'نورة', 'paper' => 'base', 'frame' => 'original', 'fit' => 'legacy' ];
if ( ! is_wp_error( Card_Fields::validate( $draft, 2 ) ) ) exit( 1 );
foreach ( [ 'lotus','butterfly','palm','rings','bow','crown','moonstar','lantern','rosette','cap','balloons','gift' ] as $kind ) {
	$draft['layers'] = json_encode( [ 'text', [ 'kind'=>$kind, 'x'=>600, 'y'=>750, 'angle'=>0, 'size'=>220, 'ink'=>'gold' ] ] );
	$result = Card_Fields::validate( $draft, 2, true );
	if ( is_wp_error( $result ) || array_diff_assoc( $draft, $result ) ) exit( 2 );
}
foreach ( [ 'date'=>'2027-02-30', 'layers'=>'invalid', 'time'=>'25:00', 'paper'=>'unknown' ] as $key => $value ) {
	if ( ! is_wp_error( Card_Fields::validate( [ $key=>$value ] + $draft, 2, true ) ) ) exit( 3 );
}
echo "Draft and checkout validation passed.\n";
