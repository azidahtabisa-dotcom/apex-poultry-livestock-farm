<?php
/** Hardening: file-edit lock, login throttling, header and endpoint tightening. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// 1. Disable the theme/plugin code editor in the dashboard.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) { define( 'DISALLOW_FILE_EDIT', true ); }

// 2. Limit repeated login attempts: 5 failures = 15 minute lock per visitor.
function apex_login_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	return 'apex_login_' . md5( $ip );
}
add_filter( 'authenticate', function ( $user ) {
	$tries = (int) get_transient( apex_login_key() );
	if ( $tries >= 5 ) {
		return new WP_Error( 'apex_locked', 'Too many failed logins. Please wait 15 minutes and try again.' );
	}
	return $user;
}, 30 );
add_action( 'wp_login_failed', function () {
	$k = apex_login_key();
	set_transient( $k, (int) get_transient( $k ) + 1, 15 * MINUTE_IN_SECONDS );
} );
add_action( 'wp_login', function () {
	delete_transient( apex_login_key() );
} );

// 3. Do not reveal whether the username or the password was wrong.
add_filter( 'login_errors', function ( $msg ) {
	return 'Login failed. Check your details and try again.';
} );

// 4. Remove version leaks and the XML-RPC attack surface.
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 5. Stop username discovery (?author=1 and the REST users list) for visitors.
add_action( 'template_redirect', function () {
	if ( isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// 6. Basic security headers.
add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

// 7. Warn the administrator about the default "admin" username.
add_action( 'admin_notices', function () {
	if ( current_user_can( 'manage_options' ) && username_exists( 'admin' ) ) {
		echo '<div class="notice notice-warning"><p><strong>Security:</strong> a user named "admin" exists. Create a new administrator with a different username, log in as it, and delete "admin".</p></div>';
	}
} );
