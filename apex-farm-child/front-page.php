<?php
/** Home page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$has_catalog = function_exists( 'apex_items_query' );
$featured    = $has_catalog ? apex_items_query( array( 'featured' => true, 'limit' => 3 ) ) : array();
$posts       = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
?>
<section class="hero" style="background-image:url('<?php echo esc_url( apex_img( 'silage-area.jpg' ) ); ?>')">
	<div class="wrap hero-inner">
		<h1>Poultry and livestock, raised in Hima, Kasese.</h1>
		<p>Apex Poultry and Livestock Farm has been caring for animals and serving customers since 2022.</p>
		<div class="hero-actions">
			<a class="btn btn-maize" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Browse products</a>
			<a class="btn btn-ghost" href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Send an enquiry</a>
		</div>
	</div>
	<?php include get_stylesheet_directory() . '/template-parts/ridge.php'; ?>
</section>

<section class="facts">
	<div class="wrap facts-row">
		<p><strong>Established 2022</strong>Owner: Ssemaganda Charles</p>
		<p><strong>Hima, Kasese</strong>Uganda</p>
		<p><strong><a href="<?php echo esc_url( apex_phone_link() ); ?>"><?php echo esc_html( apex_phone() ); ?></a></strong>Call to ask about availability</p>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<h2 class="section-title">What we do</h2>
		<div class="split">
			<img src="<?php echo esc_url( apex_img( 'poultry-house.jpg' ) ); ?>" alt="The poultry house on the farm, with its timber gate and mountains behind" loading="lazy" width="800" height="450">
			<div>
				<h3>Poultry</h3>
				<p>Our poultry house is part of the working farm. See the poultry products and services we have listed, and ask us what is ready.</p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/poultry/' ) ); ?>">See poultry</a>
			</div>
		</div>
		<div class="split reverse">
			<img src="<?php echo esc_url( apex_img( 'cattle-in-shed.jpg' ) ); ?>" alt="Cattle looking out from the cow shed" loading="lazy" width="800" height="450">
			<div>
				<h3>Livestock</h3>
				<p>We keep cattle and goats in purpose-built sheds. Browse the livestock we have listed, or call to ask about what you need.</p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/livestock/' ) ); ?>">See livestock</a>
			</div>
		</div>
		<div class="split">
			<img src="<?php echo esc_url( apex_img( 'storage-house.jpg' ) ); ?>" alt="The farm storage house and farm vehicle" loading="lazy" width="800" height="450">
			<div>
				<h3>Products and services</h3>
				<p>Search the full list by name or category. Prices appear where the farm has confirmed them; for everything else, send an enquiry.</p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Open the product list</a>
			</div>
		</div>
	</div>
</section>

<section class="section band-video" id="farm-video">
	<div class="wrap">
		<h2 class="section-title">See our farm in action</h2>
		<div class="video-showcase-row">
			<!-- Container 1: The Video -->
			<div class="video-container">
				<video controls preload="metadata" playsinline poster="<?php echo esc_url( apex_img( 'chicks-feeding.jpg' ) ); ?>" class="farm-video-player">
					<source src="<?php echo esc_url( apex_video( 'two-months-old-chicks.mp4' ) ); ?>" type="video/mp4">
					<p>Your browser does not support HTML video. You can <a href="<?php echo esc_url( apex_video( 'two-months-old-chicks.mp4' ) ); ?>">download the video here</a>.</p>
				</video>
			</div>
			<!-- Container 2: The Description -->
			<div class="video-description">
				<span class="video-badge">Poultry Unit Video</span>
				<h3>Healthy 2-Month-Old Chicks at Apex Farm</h3>
				<p>Take a direct look inside our poultry unit at Apex Poultry and Livestock Farm in Hima, Kasese. At two months old, these chicks are energetic, well-feathered, and growing into sturdy, high-vitality birds.</p>
				<p>We care for them with balanced nutrition, clean water, and well-ventilated housing to ensure strong natural immunity and steady weight gain. Whether you are looking for growing stock, future layers, or quality farm birds, our flock is raised to thriving health standards.</p>
				<ul class="video-highlights">
					<li><strong>Age & stage:</strong> 2-month-old healthy grower chicks</li>
					<li><strong>Housing & hygiene:</strong> Clean, dry, airy pens with daily health monitoring</li>
					<li><strong>Feeding & nutrition:</strong> Formulated balanced grower feed and fresh water daily</li>
				</ul>
				<div class="video-actions">
					<a class="btn btn-maize" href="<?php echo esc_url( home_url( '/poultry/' ) ); ?>">See poultry stock</a>
					<a class="btn btn-ghost-dark" href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Ask about availability</a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( $featured ) : ?>
<section class="section band-white">
	<div class="wrap">
		<h2 class="section-title">Featured from the farm</h2>
		<?php echo do_shortcode( '[apex_catalog featured="yes" limit="3"]' ); ?>
	</div>
</section>
<?php endif; ?>

<section class="section band-white">
	<div class="wrap">
		<h2 class="section-title">Around the farm</h2>
		<div class="strip">
			<?php 
			$all_photos = apex_photos();
			$strip_keys = array( 'farm-main-entrance.jpg', 'poultry-house-front.jpg', 'chicks-feeding.jpg', 'calves.jpg', 'cattle-shed.jpg', 'goat-shed.jpg', 'farm-plantations.jpg', 'silage-preparation-area.jpg', 'water-tank-and-house.jpg', 'farm-storage-house.jpg' );
			foreach ( $strip_keys as $f ) :
				if ( ! isset( $all_photos[ $f ] ) ) { continue; }
			?>
				<figure><img src="<?php echo esc_url( apex_img( $f ) ); ?>" alt="<?php echo esc_attr( $all_photos[ $f ][0] ); ?>" loading="lazy" width="800" height="450"><figcaption><?php echo esc_html( $all_photos[ $f ][0] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section band-green">
	<div class="wrap narrow">
		<h2 class="section-title">Our journey and progress</h2>
		<p>The farm was established in 2022 in Hima, Kasese. Since then we have kept working on our facilities and on how well we look after our animals and our customers. We are a young farm, and we would rather show you the farm than claim figures we cannot prove.</p>
		<ul class="commit">
			<li><strong>Animal care.</strong> Shelter, feed, clean water and daily attention.</li>
			<li><strong>Customer service.</strong> Straight answers on availability and price.</li>
			<li><strong>Agricultural development.</strong> Doing our part to grow farming in Kasese.</li>
		</ul>
		<a class="btn btn-maize" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Read our story</a>
	</div>
</section>

<?php if ( $posts->have_posts() ) : ?>
<section class="section">
	<div class="wrap">
		<h2 class="section-title">From the blog</h2>
		<div class="post-grid">
		<?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
			<article class="post-card">
				<a href="<?php the_permalink(); ?>" class="post-card-img"><img src="<?php echo esc_url( has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : apex_img( 'cattle-shed.jpg' ) ); ?>" alt="" loading="lazy"></a>
				<div class="post-card-body">
					<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="cta-band">
	<div class="wrap cta-row">
		<h2>Want to know what is available today?</h2>
		<div>
			<a class="btn btn-green" href="<?php echo esc_url( apex_phone_link() ); ?>">Call <?php echo esc_html( apex_phone() ); ?></a>
			<a class="btn btn-ghost-dark" href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Send an enquiry</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
