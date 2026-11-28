<?php
/**
 * Database layer: table creation and all CRUD helpers.
 * Tables (prefix + "apex_"):
 *   categories  1 ---- *  items  1 ---- *  enquiries
 * Every query that uses outside values goes through $wpdb->prepare() or the
 * $wpdb->insert/update/delete helpers, which prepare their values safely.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function apex_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'apex_' . $name;
}

function apex_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$cs = $wpdb->get_charset_collate();
	$c  = apex_table( 'categories' );
	$i  = apex_table( 'items' );
	$e  = apex_table( 'enquiries' );

	dbDelta( "CREATE TABLE $c (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  slug varchar(140) NOT NULL,
  kind varchar(20) NOT NULL DEFAULT 'other',
  description text NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY slug (slug)
) $cs;" );

	dbDelta( "CREATE TABLE $i (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  category_id bigint(20) unsigned NOT NULL,
  title varchar(200) NOT NULL,
  item_type varchar(20) NOT NULL DEFAULT 'product',
  description text NULL,
  price decimal(12,2) NULL,
  price_note varchar(120) NULL,
  image_url varchar(500) NULL,
  availability varchar(20) NOT NULL DEFAULT 'available',
  is_featured tinyint(1) NOT NULL DEFAULT 0,
  is_published tinyint(1) NOT NULL DEFAULT 1,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY category_id (category_id),
  KEY is_published (is_published)
) $cs;" );

	dbDelta( "CREATE TABLE $e (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  item_id bigint(20) unsigned NULL,
  name varchar(120) NOT NULL,
  email varchar(150) NOT NULL,
  phone varchar(40) NULL,
  quantity int(10) unsigned NULL,
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  email_sent tinyint(1) NOT NULL DEFAULT 0,
  ip_hash char(64) NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY item_id (item_id),
  KEY status (status)
) $cs;" );

	// Starter categories. The owner can rename, add or delete them in the dashboard.
	if ( ! (int) $wpdb->get_var( "SELECT COUNT(*) FROM $c" ) ) { // phpcs:ignore
		$seed = array(
			array( 'Poultry', 'poultry', 'poultry' ),
			array( 'Cattle', 'cattle', 'livestock' ),
			array( 'Goats', 'goats', 'livestock' ),
		);
		foreach ( $seed as $r ) {
			$wpdb->insert( $c, array( 'name' => $r[0], 'slug' => $r[1], 'kind' => $r[2], 'created_at' => current_time( 'mysql' ) ) );
		}
	}
	update_option( 'apex_db_version', APEX_FARM_VERSION );
}

/* ---------- Helpers ---------- */
function apex_types()  { return array( 'product' => 'Product', 'service' => 'Service' ); }
function apex_kinds()  { return array( 'poultry' => 'Poultry', 'livestock' => 'Livestock', 'other' => 'Other' ); }
function apex_avail()  { return array( 'available' => 'Available', 'limited' => 'Limited stock', 'unavailable' => 'Not available' ); }
function apex_statuses() { return array( 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'closed' => 'Closed' ); }
function apex_notify_email() {
	$e = get_option( 'apex_notify_email' );
	return is_email( $e ) ? $e : APEX_FARM_DEFAULT_EMAIL;
}

/* ---------- Categories: CRUD ---------- */
function apex_cats( $kind = '' ) {
	global $wpdb;
	$t = apex_table( 'categories' );
	if ( $kind ) {
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE kind = %s ORDER BY name", $kind ) ); // phpcs:ignore
	}
	return $wpdb->get_results( "SELECT * FROM $t ORDER BY kind, name" ); // phpcs:ignore
}
function apex_cat_get( $id ) {
	global $wpdb;
	$t = apex_table( 'categories' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ) ); // phpcs:ignore
}
function apex_cat_by_slug( $slug ) {
	global $wpdb;
	$t = apex_table( 'categories' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE slug = %s", $slug ) ); // phpcs:ignore
}
function apex_cat_save( $data, $id = 0 ) {
	global $wpdb;
	$t = apex_table( 'categories' );
	if ( $id ) {
		return false !== $wpdb->update( $t, $data, array( 'id' => $id ) );
	}
	$data['created_at'] = current_time( 'mysql' );
	return (bool) $wpdb->insert( $t, $data );
}
function apex_cat_count_items( $id ) {
	global $wpdb;
	$t = apex_table( 'items' );
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE category_id = %d", $id ) ); // phpcs:ignore
}
function apex_cat_delete( $id ) {
	global $wpdb;
	if ( apex_cat_count_items( $id ) > 0 ) { return false; } // protects the relationship
	return (bool) $wpdb->delete( apex_table( 'categories' ), array( 'id' => $id ), array( '%d' ) );
}

/* ---------- Items: CRUD (reads use a JOIN with categories) ---------- */
function apex_items_query( $a = array() ) {
	global $wpdb;
	$a = wp_parse_args( $a, array(
		'search' => '', 'category' => 0, 'type' => '', 'kind' => '',
		'only_published' => true, 'featured' => false, 'limit' => 100, 'offset' => 0,
	) );
	$i = apex_table( 'items' );
	$c = apex_table( 'categories' );
	$where = array( '1=1' );
	$args  = array();
	if ( $a['only_published'] ) { $where[] = 'i.is_published = 1'; }
	if ( $a['featured'] )       { $where[] = 'i.is_featured = 1'; }
	if ( $a['category'] )       { $where[] = 'i.category_id = %d'; $args[] = (int) $a['category']; }
	if ( $a['type'] )           { $where[] = 'i.item_type = %s';   $args[] = $a['type']; }
	if ( $a['kind'] )           { $where[] = 'c.kind = %s';        $args[] = $a['kind']; }
	if ( '' !== $a['search'] ) {
		$like    = '%' . $wpdb->esc_like( $a['search'] ) . '%';
		$where[] = '(i.title LIKE %s OR i.description LIKE %s)';
		$args[]  = $like;
		$args[]  = $like;
	}
	$sql = "SELECT i.*, c.name AS category_name, c.slug AS category_slug, c.kind AS category_kind
	        FROM $i i INNER JOIN $c c ON c.id = i.category_id
	        WHERE " . implode( ' AND ', $where ) . '
	        ORDER BY i.is_featured DESC, i.created_at DESC LIMIT %d OFFSET %d';
	$args[] = (int) $a['limit'];
	$args[] = (int) $a['offset'];
	return $wpdb->get_results( $wpdb->prepare( $sql, $args ) ); // phpcs:ignore
}
function apex_item_get( $id ) {
	global $wpdb;
	$t = apex_table( 'items' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ) ); // phpcs:ignore
}
function apex_item_save( $data, $id = 0 ) {
	global $wpdb;
	$t = apex_table( 'items' );
	$data['updated_at'] = current_time( 'mysql' );
	if ( $id ) {
		return false !== $wpdb->update( $t, $data, array( 'id' => $id ) );
	}
	$data['created_at'] = current_time( 'mysql' );
	return (bool) $wpdb->insert( $t, $data );
}
function apex_item_delete( $id ) {
	global $wpdb;
	// Keep old enquiries but detach them from the deleted item.
	$wpdb->update( apex_table( 'enquiries' ), array( 'item_id' => null ), array( 'item_id' => $id ) );
	return (bool) $wpdb->delete( apex_table( 'items' ), array( 'id' => $id ), array( '%d' ) );
}

/* ---------- Enquiries: CRUD (list uses two LEFT JOINs) ---------- */
function apex_enq_list( $status = '' ) {
	global $wpdb;
	$e = apex_table( 'enquiries' );
	$i = apex_table( 'items' );
	$c = apex_table( 'categories' );
	$sql = "SELECT e.*, i.title AS item_title, c.name AS category_name
	        FROM $e e LEFT JOIN $i i ON i.id = e.item_id LEFT JOIN $c c ON c.id = i.category_id";
	if ( $status ) {
		return $wpdb->get_results( $wpdb->prepare( $sql . ' WHERE e.status = %s ORDER BY e.created_at DESC LIMIT 500', $status ) ); // phpcs:ignore
	}
	return $wpdb->get_results( $sql . ' ORDER BY e.created_at DESC LIMIT 500' ); // phpcs:ignore
}
function apex_enq_insert( $data ) {
	global $wpdb;
	$data['created_at'] = current_time( 'mysql' );
	$ok = $wpdb->insert( apex_table( 'enquiries' ), $data );
	return $ok ? (int) $wpdb->insert_id : 0;
}
function apex_enq_update( $id, $data ) {
	global $wpdb;
	return false !== $wpdb->update( apex_table( 'enquiries' ), $data, array( 'id' => $id ) );
}
function apex_enq_delete( $id ) {
	global $wpdb;
	return (bool) $wpdb->delete( apex_table( 'enquiries' ), array( 'id' => $id ), array( '%d' ) );
}
