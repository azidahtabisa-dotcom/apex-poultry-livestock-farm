<?php
/** Dashboard screens: Dashboard, Items, Categories, Enquiries. Admin-only, nonce-protected. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_menu_page( 'Apex Farm', 'Apex Farm', 'manage_options', 'apex-farm', 'apex_page_dashboard', 'dashicons-carrot', 26 );
	add_submenu_page( 'apex-farm', 'Dashboard', 'Dashboard', 'manage_options', 'apex-farm', 'apex_page_dashboard' );
	add_submenu_page( 'apex-farm', 'Items', 'Items', 'manage_options', 'apex-items', 'apex_page_items' );
	add_submenu_page( 'apex-farm', 'Categories', 'Categories', 'manage_options', 'apex-cats', 'apex_page_cats' );
	add_submenu_page( 'apex-farm', 'Enquiries', 'Enquiries', 'manage_options', 'apex-enquiries', 'apex_page_enquiries' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( false === strpos( $hook, 'apex-' ) ) { return; }
	wp_enqueue_media();
	wp_enqueue_style( 'apex-admin', APEX_FARM_URL . 'assets/admin.css', array(), APEX_FARM_VERSION );
	wp_enqueue_script( 'apex-admin', APEX_FARM_URL . 'assets/admin.js', array( 'jquery' ), APEX_FARM_VERSION, true );
} );

/* ---------- Helpers ---------- */
function apex_guard( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'You are not allowed to do this.', 403 ); }
	check_admin_referer( $action );
}
function apex_back( $page, $notice ) {
	wp_safe_redirect( add_query_arg( array( 'page' => $page, 'apex_notice' => $notice ), admin_url( 'admin.php' ) ) );
	exit;
}
function apex_notice() {
	$m = isset( $_GET['apex_notice'] ) ? sanitize_key( wp_unslash( $_GET['apex_notice'] ) ) : ''; // phpcs:ignore
	$map = array(
		'saved' => array( 'success', 'Saved.' ), 'deleted' => array( 'success', 'Deleted.' ),
		'error' => array( 'error', 'Something went wrong. Check the form and try again.' ),
		'has_items' => array( 'error', 'This category still has items. Move or delete those items first.' ),
	);
	if ( isset( $map[ $m ] ) ) {
		echo '<div class="notice notice-' . esc_attr( $map[ $m ][0] ) . ' is-dismissible"><p>' . esc_html( $map[ $m ][1] ) . '</p></div>';
	}
}
function apex_post( $key ) {
	return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore
}

/* ---------- Dashboard ---------- */
function apex_page_dashboard() {
	global $wpdb;
	$c = apex_table( 'categories' ); $i = apex_table( 'items' ); $e = apex_table( 'enquiries' );
	$new   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $e WHERE status = 'new'" ); // phpcs:ignore
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $e" ); // phpcs:ignore
	$items = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $i" ); // phpcs:ignore
	// JOIN + GROUP BY: how many items sit in each category.
	$per = $wpdb->get_results( "SELECT c.name, c.kind, COUNT(i.id) AS n FROM $c c LEFT JOIN $i i ON i.category_id = c.id GROUP BY c.id ORDER BY c.kind, c.name" ); // phpcs:ignore
	echo '<div class="wrap apex-wrap"><h1>Apex Farm</h1>';
	apex_notice();
	echo '<div class="apex-stats"><div><b>' . $new . '</b>New enquiries</div><div><b>' . $total . '</b>All enquiries</div><div><b>' . $items . '</b>Items listed</div></div>';
	echo '<h2>Items per category</h2><table class="widefat striped" style="max-width:520px"><thead><tr><th>Category</th><th>Group</th><th>Items</th></tr></thead><tbody>';
	foreach ( $per as $r ) {
		echo '<tr><td>' . esc_html( $r->name ) . '</td><td>' . esc_html( ucfirst( $r->kind ) ) . '</td><td>' . (int) $r->n . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<h2>Where enquiries are sent</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="apex_save_settings">';
	wp_nonce_field( 'apex_save_settings' );
	echo '<input type="email" name="notify_email" class="regular-text" value="' . esc_attr( apex_notify_email() ) . '"> ';
	echo '<button class="button button-primary">Save email</button>';
	echo '<p class="description">Each new enquiry is saved here and also emailed to this address. Email sending needs an SMTP plugin on a local WAMP site and works normally on cPanel hosting.</p></form>';
	echo '<p style="margin-top:24px"><a class="button" href="' . esc_url( admin_url( 'admin.php?page=apex-items&new=1' ) ) . '">Add an item</a> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=apex-enquiries' ) ) . '">Read enquiries</a></p></div>';
}
add_action( 'admin_post_apex_save_settings', function () {
	apex_guard( 'apex_save_settings' );
	$e = isset( $_POST['notify_email'] ) ? sanitize_email( wp_unslash( $_POST['notify_email'] ) ) : '';
	if ( ! is_email( $e ) ) { apex_back( 'apex-farm', 'error' ); }
	update_option( 'apex_notify_email', $e );
	apex_back( 'apex-farm', 'saved' );
} );

/* ---------- Categories ---------- */
function apex_page_cats() {
	$edit = isset( $_GET['edit'] ) ? apex_cat_get( absint( $_GET['edit'] ) ) : null; // phpcs:ignore
	echo '<div class="wrap apex-wrap"><h1>Categories</h1>';
	apex_notice();
	echo '<h2>' . ( $edit ? 'Edit category' : 'Add a category' ) . '</h2>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="apex-box">';
	echo '<input type="hidden" name="action" value="apex_save_cat"><input type="hidden" name="id" value="' . ( $edit ? (int) $edit->id : 0 ) . '">';
	wp_nonce_field( 'apex_save_cat' );
	echo '<p><label>Name<br><input type="text" name="name" required maxlength="120" class="regular-text" value="' . esc_attr( $edit ? $edit->name : '' ) . '"></label></p>';
	echo '<p><label>Group<br><select name="kind">';
	foreach ( apex_kinds() as $k => $l ) { echo '<option value="' . esc_attr( $k ) . '"' . selected( $edit ? $edit->kind : 'other', $k, false ) . '>' . esc_html( $l ) . '</option>'; }
	echo '</select></label></p>';
	echo '<p><label>Description (optional)<br><textarea name="description" rows="3" class="large-text">' . esc_textarea( $edit ? $edit->description : '' ) . '</textarea></label></p>';
	echo '<button class="button button-primary">Save category</button></form>';

	echo '<h2>All categories</h2><table class="widefat striped"><thead><tr><th>Name</th><th>Group</th><th>Items</th><th></th></tr></thead><tbody>';
	foreach ( apex_cats() as $c ) {
		$del = wp_nonce_url( admin_url( 'admin-post.php?action=apex_delete_cat&id=' . (int) $c->id ), 'apex_delete_cat_' . (int) $c->id );
		echo '<tr><td>' . esc_html( $c->name ) . '</td><td>' . esc_html( ucfirst( $c->kind ) ) . '</td><td>' . (int) apex_cat_count_items( $c->id ) . '</td><td>';
		echo '<a href="' . esc_url( admin_url( 'admin.php?page=apex-cats&edit=' . (int) $c->id ) ) . '">Edit</a> | <a href="' . esc_url( $del ) . '" onclick="return confirm(\'Delete this category?\')">Delete</a></td></tr>';
	}
	echo '</tbody></table></div>';
}
add_action( 'admin_post_apex_save_cat', function () {
	apex_guard( 'apex_save_cat' );
	$id   = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$name = apex_post( 'name' );
	$kind = apex_post( 'kind' );
	if ( strlen( $name ) < 2 || ! isset( apex_kinds()[ $kind ] ) ) { apex_back( 'apex-cats', 'error' ); }
	$slug = sanitize_title( $name );
	$other = apex_cat_by_slug( $slug );
	if ( $other && (int) $other->id !== $id ) { $slug .= '-' . wp_rand( 100, 999 ); }
	$desc = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
	$ok   = apex_cat_save( array( 'name' => $name, 'slug' => $slug, 'kind' => $kind, 'description' => $desc ), $id );
	apex_back( 'apex-cats', $ok ? 'saved' : 'error' );
} );
add_action( 'admin_post_apex_delete_cat', function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	apex_guard( 'apex_delete_cat_' . $id );
	apex_back( 'apex-cats', apex_cat_delete( $id ) ? 'deleted' : 'has_items' );
} );

/* ---------- Items ---------- */
function apex_page_items() {
	echo '<div class="wrap apex-wrap"><h1>Items <a class="page-title-action" href="' . esc_url( admin_url( 'admin.php?page=apex-items&new=1' ) ) . '">Add new</a></h1>';
	apex_notice();
	$editing = isset( $_GET['edit'] ) || isset( $_GET['new'] ); // phpcs:ignore
	if ( $editing ) {
		$it = isset( $_GET['edit'] ) ? apex_item_get( absint( $_GET['edit'] ) ) : null; // phpcs:ignore
		apex_item_form( $it );
		echo '</div>';
		return;
	}
	$rows = apex_items_query( array( 'only_published' => false, 'limit' => 500 ) );
	echo '<table class="widefat striped"><thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Type</th><th>Price</th><th>Status</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) { echo '<tr><td colspan="7">No items yet. Click "Add new" to list your first product or service.</td></tr>'; }
	foreach ( $rows as $r ) {
		$del = wp_nonce_url( admin_url( 'admin-post.php?action=apex_delete_item&id=' . (int) $r->id ), 'apex_delete_item_' . (int) $r->id );
		echo '<tr><td>' . ( $r->image_url ? '<img src="' . esc_url( $r->image_url ) . '" alt="" style="width:56px;height:42px;object-fit:cover">' : '' ) . '</td>';
		echo '<td><strong>' . esc_html( $r->title ) . '</strong>' . ( $r->is_featured ? ' (featured)' : '' ) . '</td><td>' . esc_html( $r->category_name ) . '</td>';
		echo '<td>' . esc_html( ucfirst( $r->item_type ) ) . '</td><td>' . esc_html( apex_price_text( $r ) ) . '</td>';
		echo '<td>' . ( $r->is_published ? 'Published' : 'Hidden' ) . '</td><td><a href="' . esc_url( admin_url( 'admin.php?page=apex-items&edit=' . (int) $r->id ) ) . '">Edit</a> | ';
		echo '<a href="' . esc_url( $del ) . '" onclick="return confirm(\'Delete this item?\')">Delete</a></td></tr>';
	}
	echo '</tbody></table></div>';
}
function apex_item_form( $it ) {
	$cats = apex_cats();
	if ( ! $cats ) { echo '<p>Create a category first.</p>'; return; }
	$g = function ( $f, $d = '' ) use ( $it ) { return $it && isset( $it->$f ) ? $it->$f : $d; };
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="apex-box">';
	echo '<input type="hidden" name="action" value="apex_save_item"><input type="hidden" name="id" value="' . (int) $g( 'id', 0 ) . '">';
	wp_nonce_field( 'apex_save_item' );
	echo '<p><label>Title<br><input type="text" name="title" required maxlength="200" class="large-text" value="' . esc_attr( $g( 'title' ) ) . '"></label></p>';
	echo '<p><label>Category<br><select name="category_id">';
	foreach ( $cats as $c ) { echo '<option value="' . (int) $c->id . '"' . selected( (int) $g( 'category_id' ), (int) $c->id, false ) . '>' . esc_html( $c->name ) . '</option>'; }
	echo '</select></label> &nbsp; <label>Type <select name="item_type">';
	foreach ( apex_types() as $k => $l ) { echo '<option value="' . esc_attr( $k ) . '"' . selected( $g( 'item_type', 'product' ), $k, false ) . '>' . esc_html( $l ) . '</option>'; }
	echo '</select></label> &nbsp; <label>Availability <select name="availability">';
	foreach ( apex_avail() as $k => $l ) { echo '<option value="' . esc_attr( $k ) . '"' . selected( $g( 'availability', 'available' ), $k, false ) . '>' . esc_html( $l ) . '</option>'; }
	echo '</select></label></p>';
	echo '<p><label>Description<br><textarea name="description" rows="5" class="large-text">' . esc_textarea( $g( 'description' ) ) . '</textarea></label></p>';
	echo '<p><label>Price in UGX (leave empty to show "Contact us for the price")<br><input type="number" step="0.01" min="0" name="price" value="' . esc_attr( null === $g( 'price', null ) ? '' : $g( 'price' ) ) . '"></label> ';
	echo '<label>Price note (optional, e.g. "per bird")<br><input type="text" name="price_note" maxlength="120" value="' . esc_attr( $g( 'price_note' ) ) . '"></label></p>';
	echo '<p><label>Photo<br><input type="url" name="image_url" id="apex_image_url" class="large-text" value="' . esc_attr( $g( 'image_url' ) ) . '"></label> <button type="button" class="button" id="apex_pick_image">Choose from Media Library</button></p>';
	echo '<p><label><input type="checkbox" name="is_featured" value="1"' . checked( (int) $g( 'is_featured', 0 ), 1, false ) . '> Feature on the home page</label> &nbsp; ';
	echo '<label><input type="checkbox" name="is_published" value="1"' . checked( (int) $g( 'is_published', 1 ), 1, false ) . '> Visible to visitors</label></p>';
	echo '<button class="button button-primary">Save item</button> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=apex-items' ) ) . '">Cancel</a></form>';
}
add_action( 'admin_post_apex_save_item', function () {
	apex_guard( 'apex_save_item' );
	$id    = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$title = apex_post( 'title' );
	$cat   = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;
	$type  = apex_post( 'item_type' );
	$av    = apex_post( 'availability' );
	if ( strlen( $title ) < 2 || ! apex_cat_get( $cat ) || ! isset( apex_types()[ $type ] ) || ! isset( apex_avail()[ $av ] ) ) { apex_back( 'apex-items', 'error' ); }
	$raw   = apex_post( 'price' );
	$price = ( '' !== $raw && is_numeric( $raw ) && (float) $raw >= 0 ) ? round( (float) $raw, 2 ) : null;
	$ok = apex_item_save( array(
		'category_id' => $cat, 'title' => $title, 'item_type' => $type, 'availability' => $av,
		'description' => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
		'price' => $price, 'price_note' => apex_post( 'price_note' ),
		'image_url' => isset( $_POST['image_url'] ) ? esc_url_raw( wp_unslash( $_POST['image_url'] ) ) : '',
		'is_featured' => empty( $_POST['is_featured'] ) ? 0 : 1, 'is_published' => empty( $_POST['is_published'] ) ? 0 : 1,
	), $id );
	apex_back( 'apex-items', $ok ? 'saved' : 'error' );
} );
add_action( 'admin_post_apex_delete_item', function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	apex_guard( 'apex_delete_item_' . $id );
	apex_back( 'apex-items', apex_item_delete( $id ) ? 'deleted' : 'error' );
} );

/* ---------- Enquiries ---------- */
function apex_page_enquiries() {
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore
	if ( ! isset( apex_statuses()[ $status ] ) ) { $status = ''; }
	echo '<div class="wrap apex-wrap"><h1>Enquiries</h1>';
	apex_notice();
	echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=apex-enquiries' ) ) . '">All</a>';
	foreach ( apex_statuses() as $k => $l ) { echo ' | <a href="' . esc_url( admin_url( 'admin.php?page=apex-enquiries&status=' . $k ) ) . '">' . esc_html( $l ) . '</a>'; }
	echo '</p><table class="widefat striped"><thead><tr><th>Date</th><th>From</th><th>About</th><th>Message</th><th>Status</th><th></th></tr></thead><tbody>';
	$rows = apex_enq_list( $status );
	if ( ! $rows ) { echo '<tr><td colspan="6">No enquiries yet.</td></tr>'; }
	foreach ( $rows as $r ) {
		$del = wp_nonce_url( admin_url( 'admin-post.php?action=apex_delete_enq&id=' . (int) $r->id ), 'apex_delete_enq_' . (int) $r->id );
		echo '<tr><td>' . esc_html( mysql2date( 'j M Y, H:i', $r->created_at ) ) . '</td>';
		echo '<td><strong>' . esc_html( $r->name ) . '</strong><br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . ( $r->phone ? '<br>' . esc_html( $r->phone ) : '' ) . '</td>';
		echo '<td>' . ( $r->item_title ? esc_html( $r->item_title . ' (' . $r->category_name . ')' ) : 'General enquiry' ) . ( $r->quantity ? '<br>Qty: ' . (int) $r->quantity : '' ) . '</td>';
		echo '<td style="max-width:360px">' . nl2br( esc_html( $r->message ) ) . ( $r->email_sent ? '' : '<br><em>Email notification was not sent.</em>' ) . '</td>';
		echo '<td><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="apex_enq_status"><input type="hidden" name="id" value="' . (int) $r->id . '">';
		wp_nonce_field( 'apex_enq_status_' . (int) $r->id );
		echo '<select name="status">';
		foreach ( apex_statuses() as $k => $l ) { echo '<option value="' . esc_attr( $k ) . '"' . selected( $r->status, $k, false ) . '>' . esc_html( $l ) . '</option>'; }
		echo '</select> <button class="button">Update</button></form></td>';
		echo '<td><a href="' . esc_url( $del ) . '" onclick="return confirm(\'Delete this enquiry?\')">Delete</a></td></tr>';
	}
	echo '</tbody></table></div>';
}
add_action( 'admin_post_apex_enq_status', function () {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	apex_guard( 'apex_enq_status_' . $id );
	$st = apex_post( 'status' );
	if ( ! isset( apex_statuses()[ $st ] ) ) { apex_back( 'apex-enquiries', 'error' ); }
	apex_back( 'apex-enquiries', apex_enq_update( $id, array( 'status' => $st ) ) ? 'saved' : 'error' );
} );
add_action( 'admin_post_apex_delete_enq', function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	apex_guard( 'apex_delete_enq_' . $id );
	apex_back( 'apex-enquiries', apex_enq_delete( $id ) ? 'deleted' : 'error' );
} );
