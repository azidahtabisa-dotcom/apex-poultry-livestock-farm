<?php
/** SEO: meta descriptions, Open Graph, LocalBusiness schema, robots.txt, sitemap tweaks. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function apex_default_description() {
	return 'Apex Poultry and Livestock Farm in Hima, Kasese, Uganda. Poultry, livestock and farm services. Call ' . APEX_FARM_PHONE . ' or send an enquiry.';
}

// Per-page meta description box (editors see it under Pages and Posts).
add_action( 'add_meta_boxes', function () {
	foreach ( array( 'page', 'post' ) as $pt ) {
		add_meta_box( 'apex_meta', 'SEO: meta description', 'apex_meta_box', $pt, 'normal', 'default' );
	}
} );
function apex_meta_box( $post ) {
	wp_nonce_field( 'apex_meta_save', 'apex_meta_nonce' );
	$v = get_post_meta( $post->ID, '_apex_meta_desc', true );
	echo '<p>Shown in Google results. Aim for 120 to 155 characters. Leave empty to use the excerpt.</p>';
	echo '<textarea name="apex_meta_desc" rows="3" style="width:100%" maxlength="200">' . esc_textarea( $v ) . '</textarea>';
}
add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['apex_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['apex_meta_nonce'] ) ), 'apex_meta_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$v = isset( $_POST['apex_meta_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apex_meta_desc'] ) ) : '';
	update_post_meta( $post_id, '_apex_meta_desc', $v );
} );

function apex_current_description() {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		$m  = get_post_meta( $id, '_apex_meta_desc', true );
		if ( $m ) { return $m; }
		$ex = get_the_excerpt( $id );
		if ( $ex ) { return wp_trim_words( wp_strip_all_tags( $ex ), 28, '' ); }
	}
	return apex_default_description();
}

add_action( 'wp_head', function () {
	$desc  = apex_current_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( '/' );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="Apex Poultry and Livestock Farm">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( is_front_page() ) {
		$schema = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'LocalBusiness',
			'name'         => 'Apex Poultry and Livestock Farm',
			'url'          => home_url( '/' ),
			'telephone'    => '+256' . ltrim( APEX_FARM_PHONE, '0' ),
			'email'        => apex_notify_email(),
			'foundingDate' => '2022',
			'address'      => array( '@type' => 'PostalAddress', 'addressLocality' => 'Hima', 'addressRegion' => 'Kasese', 'addressCountry' => 'UG' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 5 );

// robots.txt (virtual file served by WordPress) + point crawlers at the core sitemap.
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public ) { return $output; }
	return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /wp-login.php\n\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}, 10, 2 );

// Keep author pages out of the XML sitemap.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
