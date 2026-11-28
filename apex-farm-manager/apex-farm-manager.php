<?php
/**
 * Plugin Name: Apex Farm Manager
 * Description: Catalogue (products, services, poultry, livestock), enquiry management, SEO and security tools for Apex Poultry and Livestock Farm, Hima, Kasese.
 * Version: 1.0.0
 * Author: TABISA AZIDAH (Reg No: 2025/U/MMU/BCS/01708)
 * Text Domain: apex-farm
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'APEX_FARM_VERSION', '1.0.0' );
define( 'APEX_FARM_DIR', plugin_dir_path( __FILE__ ) );
define( 'APEX_FARM_URL', plugin_dir_url( __FILE__ ) );
define( 'APEX_FARM_DEFAULT_EMAIL', 'ssemaganda256@gmail.com' );
define( 'APEX_FARM_PHONE', '0753016676' );
define( 'APEX_FARM_PHONE_ALT', '0760208945' );

require_once APEX_FARM_DIR . 'includes/db.php';
require_once APEX_FARM_DIR . 'includes/security.php';
require_once APEX_FARM_DIR . 'includes/seo.php';
require_once APEX_FARM_DIR . 'includes/public.php';
if ( is_admin() ) {
	require_once APEX_FARM_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'apex_db_install' );

// Re-run table creation if the stored schema version is older than the plugin.
add_action( 'plugins_loaded', function () {
	if ( get_option( 'apex_db_version' ) !== APEX_FARM_VERSION ) {
		apex_db_install();
	}
} );
