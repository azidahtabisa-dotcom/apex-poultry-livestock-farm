<?php
/** Apex Farm Child: setup, assets, shortcodes, and one-time starter content. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'APEX_CHILD_VERSION', '1.0.0' );
require_once get_stylesheet_directory() . '/inc/content.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array( 'primary' => 'Primary menu', 'footer' => 'Footer menu' ) );
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	// Drop the parent's own styles: this child draws the whole interface itself.
	foreach ( array( 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer' ) as $h ) {
		wp_dequeue_style( $h );
	}
	wp_enqueue_style( 'apex-fonts', 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;700&family=Young+Serif&display=swap', array(), null );
	wp_enqueue_style( 'apex-main', get_stylesheet_directory_uri() . '/assets/css/main.css', array( 'apex-fonts' ), APEX_CHILD_VERSION );
	wp_enqueue_script( 'apex-theme', get_stylesheet_directory_uri() . '/assets/js/theme.js', array(), APEX_CHILD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 100 );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}, 10, 2 );

add_action( 'wp_head', function () {
	echo '<link rel="icon" href="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
}, 2 );

/* ---------- Images and Media ---------- */
function apex_img( $file ) {
	return get_stylesheet_directory_uri() . '/assets/img/' . $file;
}
function apex_video( $file ) {
	return get_stylesheet_directory_uri() . '/assets/videos/' . $file;
}
function apex_photos() {
	return array(
		// Poultry photos
		'poultry-house.jpg'           => array( 'The poultry house with its timber gate', array( 'all', 'poultry' ) ),
		'poultry-house-front.jpg'     => array( 'The front of the poultry house, with mountains behind', array( 'all', 'poultry' ) ),
		'lower-poultry-house.jpg'     => array( 'Lower poultry house facility', array( 'all', 'poultry' ) ),
		'upper-poultry-house.jpg'     => array( 'Upper poultry house unit', array( 'all', 'poultry' ) ),
		'poultry-feeding-house.jpg'   => array( 'Poultry feeding house and equipment', array( 'all', 'poultry' ) ),
		'poultry-pen-shelter.jpg'     => array( 'Poultry pen and sheltering enclosure', array( 'all', 'poultry' ) ),
		'poultry-flock-house.jpg'     => array( 'Poultry flock inside the housing unit', array( 'all', 'poultry' ) ),
		'chicks.jpg'                  => array( 'Young chicks in the brooding room', array( 'all', 'poultry' ) ),
		'little-chicks.jpg'           => array( 'Brooder chicks under warm care', array( 'all', 'poultry' ) ),
		'chicks-feeding.jpg'          => array( 'Chicks feeding at the poultry house', array( 'all', 'poultry' ) ),
		'broiler-chicks.jpg'          => array( 'Flock of young growing birds', array( 'all', 'poultry' ) ),
		'croilers.jpg'                => array( 'Sasoo breed birds at the farm', array( 'all', 'poultry' ) ),

		// Livestock & Dairy photos
		'cattle-in-shed.jpg'          => array( 'Cattle looking out from the cow shed', array( 'all', 'livestock' ) ),
		'cattle-shed.jpg'             => array( 'The cattle shed with its timber stairs and iron roof', array( 'all', 'livestock' ) ),
		'cow-shed-pen.jpg'            => array( 'Cattle shed and handling pen', array( 'all', 'livestock' ) ),
		'cow-shed-alternate.jpg'      => array( 'Cattle housing structure and yard', array( 'all', 'livestock' ) ),
		'calves.jpg'                  => array( 'Healthy young calves on the farm', array( 'all', 'livestock' ) ),
		'calves-in-pen.jpg'           => array( 'Calves in the sheltered holding pen', array( 'all', 'livestock' ) ),
		'goat-shed.jpg'               => array( 'The raised timber goat shed beside the water tank', array( 'all', 'livestock' ) ),
		'goat-shed-facility.jpg'      => array( 'Raised goat shed structure', array( 'all', 'livestock' ) ),
		'livestock-holding-pen.jpg'   => array( 'Livestock holding and handling pen', array( 'all', 'livestock' ) ),
		'cow-feeds.jpg'               => array( 'Cattle fodder and nutrition rations', array( 'all', 'livestock' ) ),
		'livestock-feeds.jpg'         => array( 'Nutrient-rich livestock feed mixes', array( 'all', 'livestock' ) ),
		'feed-supplies-storage.jpg'   => array( 'Feed supply storage bags', array( 'all', 'livestock' ) ),
		'storage-room-for-cow-feeds.jpg' => array( 'Designated cow feed storage facility', array( 'all', 'livestock' ) ),
		'silage-bunker-area.jpg'      => array( 'Farm silage pit and bunker area', array( 'all', 'livestock' ) ),
		'silage-prep-bay.jpg'         => array( 'Silage preparation bay', array( 'all', 'livestock' ) ),
		'silage-preparation-area.jpg' => array( 'The silage preparation area in the paddock', array( 'all', 'livestock' ) ),
		'silage-area.jpg'             => array( 'Silage pit area with forage crops', array( 'all', 'livestock' ) ),

		// Farm Infrastructure, Plantations & Facilities
		'farm-main-entrance.jpg'      => array( 'Main entrance to Apex Poultry and Livestock Farm', array( 'all', 'facilities' ) ),
		'farm-perimeter-fence.jpg'    => array( 'Perimeter security fencing around the farm', array( 'all', 'facilities' ) ),
		'farm-walkway-passage.jpg'    => array( 'Central farm walkway and passage between facilities', array( 'all', 'facilities' ) ),
		'underground-water-supply.jpg'=> array( 'Underground water supply network', array( 'all', 'facilities' ) ),
		'water-harvesting-tank.jpg'   => array( 'Rainwater harvesting and storage tank', array( 'all', 'facilities' ) ),
		'water-tank-and-house.jpg'    => array( 'The water tank beside the raised timber house', array( 'all', 'facilities' ) ),
		'farm-storage-house.jpg'      => array( 'Farm equipment and tool storage house', array( 'all', 'facilities' ) ),
		'storage-house.jpg'           => array( 'The farm storage house and farm vehicle', array( 'all', 'facilities' ) ),
		'farm-kitchen.jpg'            => array( 'Farm utility kitchen facility', array( 'all', 'facilities' ) ),
		'kitchen-and-raised-house.jpg'=> array( 'The farm kitchen and the raised timber house', array( 'all', 'facilities' ) ),
		'farm-resting-rooms.jpg'      => array( 'Resting quarters for farm workers', array( 'all', 'facilities' ) ),
		'resting-rooms.jpg'           => array( 'The resting rooms for farm workers', array( 'all', 'facilities' ) ),
		'farm-waiting-shed.jpg'       => array( 'Visitor and customer waiting shelter', array( 'all', 'facilities' ) ),
		'waiting-shed.jpg'            => array( 'The waiting shed at the farm', array( 'all', 'facilities' ) ),
		'raised-timber-house.jpg'     => array( 'A raised timber farm building with a water tank', array( 'all', 'facilities' ) ),
		'farm-plantations.jpg'        => array( 'Farm crop plantations', array( 'all', 'crops' ) ),
		'crop-plantations.jpg'        => array( 'Banana and crop plantations on farm grounds', array( 'all', 'crops' ) ),
		'farm-crops-field.jpg'        => array( 'Field crops and cultivation area', array( 'all', 'crops' ) ),
		'farm-forage-plants.jpg'      => array( 'Green forage plants and vegetation', array( 'all', 'crops' ) ),
		'farm-grounds-and-trees.jpg'  => array( 'Farm trees, floral landscape and natural grounds', array( 'all', 'crops' ) ),
		'farm-clearing-paddock.jpg'   => array( 'Farm paddock and pasture grounds', array( 'all', 'crops' ) ),
	);
}
// [apex_gallery set="all|poultry|livestock"]
add_shortcode( 'apex_gallery', function ( $atts ) {
	$a = shortcode_atts( array( 'set' => 'all' ), $atts, 'apex_gallery' );
	$out = '<div class="apex-gallery">';
	foreach ( apex_photos() as $file => $p ) {
		if ( ! in_array( $a['set'], $p[1], true ) ) { continue; }
		$out .= '<figure><img src="' . esc_url( apex_img( $file ) ) . '" alt="' . esc_attr( $p[0] ) . '" loading="lazy" width="800" height="450"><figcaption>' . esc_html( $p[0] ) . '</figcaption></figure>';
	}
	return $out . '</div>';
} );

// Hero photo per page (a page's Featured Image overrides this).
function apex_hero_for( $slug ) {
	$map = array(
		'about' => 'water-tank-and-house.jpg', 'poultry' => 'poultry-house.jpg', 'livestock' => 'cattle-shed.jpg',
		'products' => 'storage-house.jpg', 'services' => 'silage-preparation-area.jpg', 'contact' => 'waiting-shed.jpg',
		'privacy-policy' => 'silage-preparation-area.jpg', 'blog' => 'goat-shed.jpg',
	);
	return apex_img( isset( $map[ $slug ] ) ? $map[ $slug ] : 'silage-area.jpg' );
}

/* ---------- One-time starter content (runs when this theme is activated) ---------- */
add_action( 'after_switch_theme', 'apex_child_setup' );
function apex_child_setup() {
	$ids = array();
	foreach ( apex_child_pages() as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && 'trash' !== $existing->post_status && trim( $existing->post_content ) !== '' && 'draft' !== $existing->post_status ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$args = array( 'post_title' => $p['title'], 'post_name' => $slug, 'post_content' => $p['content'], 'post_excerpt' => $p['excerpt'], 'post_status' => 'publish', 'post_type' => 'page' );
		if ( $existing ) { $args['ID'] = $existing->ID; $ids[ $slug ] = wp_update_post( $args ); }
		else { $ids[ $slug ] = wp_insert_post( $args ); }
	}
	$home = get_page_by_path( 'home' );
	$home_id = $home ? $home->ID : wp_insert_post( array( 'post_title' => 'Home', 'post_name' => 'home', 'post_content' => '', 'post_status' => 'publish', 'post_type' => 'page' ) );
	$blog = get_page_by_path( 'blog' );
	$blog_id = $blog ? $blog->ID : wp_insert_post( array( 'post_title' => 'Blog and News', 'post_name' => 'blog', 'post_content' => '', 'post_status' => 'publish', 'post_type' => 'page' ) );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );
	update_option( 'blogname', 'Apex Poultry and Livestock Farm' );
	update_option( 'blogdescription', 'Poultry and livestock in Hima, Kasese, Uganda' );
	update_option( 'timezone_string', 'Africa/Kampala' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Remove WordPress sample content if untouched.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) { wp_delete_post( $sample->ID, true ); }
	$hello = get_posts( array( 'name' => 'hello-world', 'post_type' => 'post', 'numberposts' => 1 ) );
	if ( $hello ) { wp_delete_post( $hello[0]->ID, true ); }

	// First blog article (500+ words).
	if ( ! get_page_by_path( 'healthy-poultry-and-livestock-care-basics', OBJECT, 'post' ) ) {
		$art = apex_child_article();
		$pid = wp_insert_post( array( 'post_title' => $art['title'], 'post_name' => 'healthy-poultry-and-livestock-care-basics', 'post_content' => $art['content'], 'post_excerpt' => $art['excerpt'], 'post_status' => 'publish', 'post_type' => 'post' ) );
		if ( $pid && ! is_wp_error( $pid ) ) { update_post_meta( $pid, '_apex_meta_desc', $art['meta'] ); }
	}

	// Menus.
	$order = array( 'home' => $home_id, 'about' => $ids['about'], 'poultry' => $ids['poultry'], 'livestock' => $ids['livestock'], 'products' => $ids['products'], 'services' => $ids['services'], 'blog' => $blog_id, 'contact' => $ids['contact'] );
	$footer = array( 'privacy-policy' => $ids['privacy-policy'], 'contact' => $ids['contact'] );
	$locs = array();
	foreach ( array( 'Primary Menu' => array( 'primary', $order ), 'Footer Menu' => array( 'footer', $footer ) ) as $name => $def ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) { $mid = $menu->term_id; }
		else {
			$mid = wp_create_nav_menu( $name );
			if ( is_wp_error( $mid ) ) { continue; }
			foreach ( $def[1] as $pid ) {
				wp_update_nav_menu_item( $mid, 0, array( 'menu-item-object-id' => $pid, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
			}
		}
		$locs[ $def[0] ] = $mid;
	}
	set_theme_mod( 'nav_menu_locations', $locs );
	flush_rewrite_rules();
}

/* ---------- Small helpers used by templates ---------- */
function apex_phone_link() {
	return 'tel:+256' . ltrim( defined( 'APEX_FARM_PHONE' ) ? APEX_FARM_PHONE : '0753016676', '0' );
}
function apex_phone() { return defined( 'APEX_FARM_PHONE' ) ? APEX_FARM_PHONE : '0753016676'; }
function apex_phone_alt() { return defined( 'APEX_FARM_PHONE_ALT' ) ? APEX_FARM_PHONE_ALT : '0760208945'; }
function apex_email() { return function_exists( 'apex_notify_email' ) ? apex_notify_email() : 'ssemaganda256@gmail.com'; }
function apex_contact_page_url() { return home_url( '/contact/' ); }

// Ensure Google Map is displayed on the contact page
add_filter( 'the_content', function ( $content ) {
	if ( is_page( 'contact' ) ) {
		if ( false === strpos( $content, 'apex-map-card' ) && false === strpos( $content, 'apex_google_map' ) && function_exists( 'apex_render_google_map' ) ) {
			$pattern = '/<p><a class="btn btn-green"[^>]*>.*?<\/a><\/p>\s*<p class="apex-small">.*?<\/p>/s';
			$map_html = '<h2>Our Farm Location</h2>' . apex_render_google_map();
			if ( preg_match( $pattern, $content ) ) {
				$content = preg_replace( $pattern, $map_html, $content );
			} else {
				$content = str_replace( '<h2>Send an enquiry</h2>', $map_html . '<h2>Send an enquiry</h2>', $content );
			}
		}
	}
	return $content;
} );

// Add a notice in the dashboard if the plugin is missing.
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'apex_items_query' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p>Apex Farm Child needs the <strong>Apex Farm Manager</strong> plugin for the catalogue and enquiry form. Please install and activate it.</p></div>';
	}
} );
