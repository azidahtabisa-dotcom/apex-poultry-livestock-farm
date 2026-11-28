<?php
// Runs only when the plugin is DELETED from the Plugins screen.
// Tables are kept by default so enquiries are never lost by accident.
// To remove them too, add this line to wp-config.php first: define( 'APEX_FARM_DROP_TABLES', true );
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }
if ( defined( 'APEX_FARM_DROP_TABLES' ) && APEX_FARM_DROP_TABLES ) {
	global $wpdb;
	foreach ( array( 'enquiries', 'items', 'categories' ) as $t ) {
		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}apex_{$t}" ); // phpcs:ignore
	}
	delete_option( 'apex_db_version' );
	delete_option( 'apex_notify_email' );
}
