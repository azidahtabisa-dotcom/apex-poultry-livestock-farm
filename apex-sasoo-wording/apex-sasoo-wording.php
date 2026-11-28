<?php
/**
 * Plugin Name: Apex Sasoo Wording
 * Description: Corrects legacy Sasoo labels in the public theme output.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function apex_sasoo_wording_start_buffer() {
	if ( is_admin() || is_feed() || wp_doing_ajax() ) {
		return;
	}

	ob_start( 'apex_sasoo_wording_replace_labels' );
}
add_action( 'template_redirect', 'apex_sasoo_wording_start_buffer', 0 );

function apex_sasoo_wording_replace_labels( $html ) {
	return str_replace(
		array(
			'Croilers breed birds at the farm',
			'Croilers (UGX 35,000 – 50,000)',
			'Day-Old Croiler & Broiler Chicks',
			'Day-Old Croiler &amp; Broiler Chicks',
		),
		array(
			'Sasoo breed birds at the farm',
			'Sasoo (UGX 35,000 – 50,000)',
			'Day-Old Sasoo & Broiler Chicks',
			'Day-Old Sasoo &amp; Broiler Chicks',
		),
		$html
	);
}
