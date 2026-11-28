<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<h2>Apex Farm</h2>
			<p><strong>Apex Poultry and Livestock Farm</strong> was established in 2022 in Hima, Kasese, Uganda. We are committed to high animal health standards, honest pricing, and advancing modern farming across Western Uganda.</p>
			<p><strong>Owner &amp; Director:</strong> Ssemaganda Charles</p>
			<span class="footer-badge">Hima, Kasese &bull; Est. 2022</span>
		</div>
		<div>
			<h2>Quick Links</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'footer-menu', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
		<div>
			<h2>Farm Offerings</h2>
			<ul class="footer-offerings">
				<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Sasoo Chickens (UGX 3,200 – 50,000)</a></li>
				<li><a href="<?php echo esc_url( home_url( '/poultry/' ) ); ?>">Day-Old Sasoo &amp; Broiler Chicks</a></li>
				<li><a href="<?php echo esc_url( home_url( '/poultry/' ) ); ?>">Table-Ready Broiler Chickens</a></li>
				<li><a href="<?php echo esc_url( home_url( '/livestock/' ) ); ?>">Crossbred Dairy Cattle &amp; Heifers</a></li>
				<li><a href="<?php echo esc_url( home_url( '/livestock/' ) ); ?>">Weaned Dairy &amp; Bull Calves</a></li>
				<li><a href="<?php echo esc_url( home_url( '/livestock/' ) ); ?>">Meat Goats in Slatted Housing</a></li>
				<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Fresh Milk Supply (UGX 1,000 – 2,000 / litre)</a></li>
				<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Packed Chopped Maize Silage</a></li>
			</ul>
		</div>
		<div class="footer-contact-info">
			<h2>Contact &amp; Hours</h2>
			<p><strong>Telephone:</strong> <a href="tel:+256753016676">0753016676</a> / <a href="tel:+256760208945">0760208945</a></p>
			<p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( antispambot( apex_email() ) ); ?>"><?php echo esc_html( antispambot( apex_email() ) ); ?></a></p>
			<p><strong>Location:</strong> Hima, Kasese District (Near Hima Cement), Uganda</p>
			<div class="footer-hours">
				<p><strong>Farm Working Hours:</strong></p>
				<p>Mon &ndash; Sat: 7:00 AM &ndash; 6:00 PM</p>
				<p>Sunday: 8:00 AM &ndash; 2:00 PM</p>
			</div>
			<div class="footer-cta">
				<a class="btn btn-maize" href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Send an Enquiry</a>
			</div>
		</div>
	</div>
	<div class="wrap footer-base">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Apex Poultry and Livestock Farm. All rights reserved.</span>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-legal', 'depth' => 1, 'fallback_cb' => false ) ); ?>
	</div>
</footer>
<a class="call-fab" href="<?php echo esc_url( apex_phone_link() ); ?>" aria-label="Call the farm on <?php echo esc_attr( apex_phone() ); ?>">Call</a>
<?php wp_footer(); ?>
</body>
</html>
