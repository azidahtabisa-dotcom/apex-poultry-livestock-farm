<?php
/** Front-end: catalogue shortcode, enquiry form and its secure handler, contact details. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function apex_contact_url( $item_id = 0 ) {
	$p   = get_page_by_path( 'contact' );
	$url = $p ? get_permalink( $p ) : home_url( '/contact/' );
	if ( $item_id ) { $url = add_query_arg( 'item', (int) $item_id, $url ); }
	return $url . '#enquiry';
}
function apex_price_text( $it ) {
	if ( null !== $it->price && '' !== $it->price ) {
		$t = 'UGX ' . number_format( (float) $it->price );
		if ( $it->price_note ) { $t .= ' ' . $it->price_note; }
		return $t;
	}
	return 'Contact us for the price';
}
function apex_tel() { return 'tel:+256' . ltrim( APEX_FARM_PHONE, '0' ); }

/* ---------- [apex_catalog] ---------- */
add_shortcode( 'apex_catalog', function ( $atts ) {
	$a = shortcode_atts( array(
		'kind' => '', 'type' => '', 'category' => '', 'featured' => 'no',
		'filter' => 'no', 'limit' => 60, 'columns' => 3,
	), $atts, 'apex_catalog' );

	$q   = isset( $_GET['apex_q'] ) ? sanitize_text_field( wp_unslash( $_GET['apex_q'] ) ) : ''; // phpcs:ignore
	$cat = isset( $_GET['apex_cat'] ) ? absint( $_GET['apex_cat'] ) : 0; // phpcs:ignore
	if ( $a['category'] ) {
		$c = apex_cat_by_slug( sanitize_title( $a['category'] ) );
		if ( $c ) { $cat = (int) $c->id; }
	}
	$items = apex_items_query( array(
		'search' => 'yes' === $a['filter'] ? $q : '', 'category' => $cat, 'type' => in_array( $a['type'], array( 'product', 'service' ), true ) ? $a['type'] : '',
		'kind' => $a['kind'] ? sanitize_key( $a['kind'] ) : '', 'featured' => 'yes' === $a['featured'], 'limit' => absint( $a['limit'] ),
	) );

	ob_start();
	if ( 'yes' === $a['filter'] ) {
		$cats = apex_cats( $a['kind'] ? sanitize_key( $a['kind'] ) : '' );
		echo '<form class="apex-filter" method="get" action="' . esc_url( get_permalink() ) . '">';
		echo '<label class="screen-reader-text" for="apex_q">Search</label>';
		echo '<input id="apex_q" type="search" name="apex_q" value="' . esc_attr( $q ) . '" placeholder="Search products">';
		echo '<label class="screen-reader-text" for="apex_cat">Category</label><select id="apex_cat" name="apex_cat"><option value="0">All categories</option>';
		foreach ( $cats as $c ) {
			echo '<option value="' . (int) $c->id . '"' . selected( $cat, (int) $c->id, false ) . '>' . esc_html( $c->name ) . '</option>';
		}
		echo '</select><button type="submit" class="btn btn-green">Filter</button></form>';
	}
	if ( ! $items ) {
		if ( 'yes' === $a['featured'] ) { return ''; }
		echo '<p class="apex-empty">Nothing is listed here yet. Call <a href="' . esc_url( apex_tel() ) . '">' . esc_html( APEX_FARM_PHONE ) . '</a> or <a href="' . esc_url( apex_contact_url() ) . '">send an enquiry</a> to ask what is available.</p>';
		return ob_get_clean();
	}
	echo '<div class="apex-grid cols-' . (int) $a['columns'] . '">';
	foreach ( $items as $it ) {
		echo '<article class="apex-card">';
		if ( $it->image_url ) {
			echo '<img src="' . esc_url( $it->image_url ) . '" alt="' . esc_attr( $it->title . ' (' . $it->category_name . ')' ) . '" loading="lazy">';
		}
		echo '<div class="apex-card-body"><p class="apex-tag">' . esc_html( $it->category_name ) . '</p>';
		echo '<h3>' . esc_html( $it->title ) . '</h3>';
		if ( $it->description ) { echo '<p>' . esc_html( wp_trim_words( $it->description, 28 ) ) . '</p>'; }
		echo '<p class="apex-price">' . esc_html( apex_price_text( $it ) ) . '</p>';
		$av = apex_avail();
		echo '<p class="apex-avail is-' . esc_attr( $it->availability ) . '">' . esc_html( isset( $av[ $it->availability ] ) ? $av[ $it->availability ] : '' ) . '</p>';
		echo '<a class="btn btn-green" href="' . esc_url( apex_contact_url( $it->id ) ) . '">Enquire about this</a></div></article>';
	}
	echo '</div>';
	return ob_get_clean();
} );

/* ---------- [apex_contact_details] ---------- */
add_shortcode( 'apex_contact_details', function () {
	ob_start();
	$alt_phone = defined( 'APEX_FARM_PHONE_ALT' ) ? APEX_FARM_PHONE_ALT : '0760208945';
	echo '<ul class="apex-contact-list">';
	echo '<li><strong>Telephone</strong><a href="' . esc_url( apex_tel() ) . '">' . esc_html( APEX_FARM_PHONE ) . '</a> &bull; <a href="tel:+256' . ltrim( $alt_phone, '0' ) . '">' . esc_html( $alt_phone ) . '</a></li>';
	echo '<li><strong>Email</strong><a href="mailto:' . esc_attr( antispambot( apex_notify_email() ) ) . '">' . esc_html( antispambot( apex_notify_email() ) ) . '</a></li>';
	echo '<li><strong>Location</strong>Hima, Kasese District (Near Hima Cement), Uganda</li>';
	echo '</ul>';
	return ob_get_clean();
} );

/* ---------- [apex_google_map] ---------- */
add_shortcode( 'apex_google_map', 'apex_render_google_map' );
function apex_render_google_map() {
	ob_start();
	?>
	<div class="apex-map-card" style="margin: 25px 0; border: 1px solid #dcdad0; border-radius: 8px; overflow: hidden; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
		<div style="background: #204128; color: #fff; padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
			<div style="display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 0.95rem;">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
				<span>Apex Farm Location &bull; Near Hima Cement, Hima, Kasese District</span>
			</div>
			<a href="https://www.google.com/maps/search/?api=1&amp;query=Hima+Cement+Kasese+District+Uganda" target="_blank" rel="noopener" style="color: #ffde59; text-decoration: underline; font-size: 0.88rem; font-weight: 600;">Open in Google Maps &rarr;</a>
		</div>
		<div style="position: relative; width: 100%; height: 380px; background: #e8ece9;">
			<iframe 
				title="Google Map showing Apex Poultry and Livestock Farm location near Hima Cement, Kasese District, Uganda"
				src="https://maps.google.com/maps?q=Hima+Cement,+Kasese,+Uganda&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed" 
				width="100%" 
				height="100%" 
				style="border: 0; display: block;" 
				loading="lazy" 
				allowfullscreen 
				referrerpolicy="no-referrer-when-downgrade">
			</iframe>
		</div>
		<div style="padding: 10px 18px; background: #fbfaf8; border-top: 1px solid #ebe9e1; font-size: 0.85rem; color: #555; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px;">
			<span><strong>Directions:</strong> Located off the main Fort Portal &ndash; Kasese Highway in Hima, in close proximity to Hima Cement Works.</span>
			<a class="btn btn-green" style="padding: 4px 12px; font-size: 0.8rem; margin: 0;" href="https://www.google.com/maps/dir/?api=1&amp;destination=Hima+Cement+Kasese+District+Uganda" target="_blank" rel="noopener">Get Driving Directions</a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/* ---------- [apex_enquiry_form] ---------- */
add_shortcode( 'apex_enquiry_form', function () {
	$msg  = isset( $_GET['apex_msg'] ) ? sanitize_key( wp_unslash( $_GET['apex_msg'] ) ) : ''; // phpcs:ignore
	$pre  = isset( $_GET['item'] ) ? absint( $_GET['item'] ) : 0; // phpcs:ignore
	$text = array(
		'sent'    => array( 'ok', 'Thank you. Your enquiry has been received and we will reply as soon as we can.' ),
		'invalid' => array( 'err', 'Please check the form. Name, a valid email and a message of at least 10 characters are required.' ),
		'slow'    => array( 'err', 'That was too fast. Please wait a few seconds and send again.' ),
		'limit'   => array( 'err', 'Too many enquiries from this connection. Please try again later or call us.' ),
		'expired' => array( 'err', 'The form expired. Please reload the page and try again.' ),
	);
	$items = apex_items_query( array( 'limit' => 200 ) );
	ob_start();
	echo '<div id="enquiry" class="apex-form-wrap">';
	if ( isset( $text[ $msg ] ) ) {
		echo '<p class="apex-notice ' . esc_attr( $text[ $msg ][0] ) . '" role="alert">' . esc_html( $text[ $msg ][1] ) . '</p>';
	}
	echo '<form class="apex-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate>';
	echo '<input type="hidden" name="action" value="apex_enquiry">';
	wp_nonce_field( 'apex_enquiry', 'apex_nonce' );
	echo '<input type="hidden" name="ts" value="' . esc_attr( time() ) . '">';
	echo '<input type="hidden" name="back" value="' . esc_url( get_permalink() ) . '">';
	echo '<p class="apex-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>';
	echo '<p><label for="ap_name">Your name</label><input id="ap_name" name="name" type="text" required maxlength="120" autocomplete="name"></p>';
	echo '<p><label for="ap_email">Email</label><input id="ap_email" name="email" type="email" required maxlength="150" autocomplete="email"></p>';
	echo '<p><label for="ap_phone">Phone (optional)</label><input id="ap_phone" name="phone" type="tel" maxlength="20" autocomplete="tel"></p>';
	echo '<p><label for="ap_item">What is this about?</label><select id="ap_item" name="item_id"><option value="0">General enquiry</option>';
	foreach ( $items as $it ) {
		echo '<option value="' . (int) $it->id . '"' . selected( $pre, (int) $it->id, false ) . '>' . esc_html( $it->title . ' (' . $it->category_name . ')' ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="ap_qty">Quantity (optional)</label><input id="ap_qty" name="quantity" type="number" min="1" max="100000"></p>';
	echo '<p><label for="ap_msg">Message</label><textarea id="ap_msg" name="message" rows="5" required minlength="10" maxlength="2000"></textarea></p>';
	echo '<p class="apex-small">We use these details only to reply to you. See our <a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">Privacy Policy</a>.</p>';
	echo '<button type="submit" class="btn btn-maize">Send enquiry</button></form></div>';
	return ob_get_clean();
} );

/* ---------- Form handler (visitors and logged-in users) ---------- */
add_action( 'admin_post_nopriv_apex_enquiry', 'apex_handle_enquiry' );
add_action( 'admin_post_apex_enquiry', 'apex_handle_enquiry' );

function apex_back_url( $flag ) {
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : ''; // phpcs:ignore
	$back = wp_validate_redirect( $back, home_url( '/contact/' ) );
	return add_query_arg( 'apex_msg', $flag, $back ) . '#enquiry';
}

function apex_handle_enquiry() {
	// 1. CSRF: the nonce proves the form came from our own page.
	if ( empty( $_POST['apex_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['apex_nonce'] ) ), 'apex_enquiry' ) ) {
		wp_safe_redirect( apex_back_url( 'expired' ) );
		exit;
	}
	// 2. Spam trap: bots fill the hidden field. Pretend success, store nothing.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( apex_back_url( 'sent' ) );
		exit;
	}
	// 3. Too fast to be human.
	$ts = isset( $_POST['ts'] ) ? absint( $_POST['ts'] ) : 0;
	if ( ! $ts || ( time() - $ts ) < 3 ) {
		wp_safe_redirect( apex_back_url( 'slow' ) );
		exit;
	}
	// 4. Rate limit: 5 enquiries per hour per visitor. Only a salted hash of the IP is kept.
	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash = hash( 'sha256', $ip . wp_salt() );
	$rk      = 'apex_enq_' . substr( $ip_hash, 0, 20 );
	if ( (int) get_transient( $rk ) >= 5 ) {
		wp_safe_redirect( apex_back_url( 'limit' ) );
		exit;
	}
	// 5. Validate and sanitise every field.
	$name    = sanitize_text_field( wp_unslash( isset( $_POST['name'] ) ? $_POST['name'] : '' ) );
	$email   = sanitize_email( wp_unslash( isset( $_POST['email'] ) ? $_POST['email'] : '' ) );
	$phone   = sanitize_text_field( wp_unslash( isset( $_POST['phone'] ) ? $_POST['phone'] : '' ) );
	$message = sanitize_textarea_field( wp_unslash( isset( $_POST['message'] ) ? $_POST['message'] : '' ) );
	$qty     = isset( $_POST['quantity'] ) && '' !== $_POST['quantity'] ? absint( $_POST['quantity'] ) : null;
	$item_id = isset( $_POST['item_id'] ) ? absint( $_POST['item_id'] ) : 0;

	$bad = ( strlen( $name ) < 2 ) || ! is_email( $email ) || ( strlen( $message ) < 10 )
		|| ( '' !== $phone && ! preg_match( '/^[0-9+\s()\-]{7,20}$/', $phone ) )
		|| ( null !== $qty && ( $qty < 1 || $qty > 100000 ) );
	$item = null;
	if ( $item_id ) {
		$item = apex_item_get( $item_id );
		if ( ! $item || ! (int) $item->is_published ) { $bad = true; }
	}
	if ( $bad ) {
		wp_safe_redirect( apex_back_url( 'invalid' ) );
		exit;
	}
	// 6. Save, then email the business. A mail failure never loses the enquiry.
	$id = apex_enq_insert( array(
		'item_id' => $item_id ? $item_id : null, 'name' => $name, 'email' => $email,
		'phone' => $phone ? $phone : null, 'quantity' => $qty, 'message' => $message, 'ip_hash' => $ip_hash,
	) );
	set_transient( $rk, (int) get_transient( $rk ) + 1, HOUR_IN_SECONDS );

	if ( $id ) {
		$body  = "New enquiry from the Apex Farm website\n\n";
		$body .= "Name: $name\nEmail: $email\nPhone: " . ( $phone ? $phone : '-' ) . "\n";
		$body .= 'About: ' . ( $item ? $item->title : 'General enquiry' ) . "\nQuantity: " . ( null !== $qty ? $qty : '-' ) . "\n\n$message\n";
		$sent  = wp_mail(
			apex_notify_email(),
			'New website enquiry from ' . $name,
			$body,
			array( 'Reply-To: ' . $name . ' <' . $email . '>' )
		);
		apex_enq_update( $id, array( 'email_sent' => $sent ? 1 : 0 ) );
	}
	wp_safe_redirect( apex_back_url( $id ? 'sent' : 'invalid' ) );
	exit;
}
