<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	$apex_hero = array( 'title' => get_the_title(), 'lead' => get_the_date(), 'image' => has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : apex_hero_for( 'blog' ) );
	get_template_part( 'template-parts/page-hero' );
	?>
	<section class="section">
		<div class="wrap prose">
			<?php the_content(); ?>
			<hr>
			<p><a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Back to all articles</a></p>
			<p class="apex-small">Questions about poultry or livestock from our farm? <a href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Send us an enquiry</a> or call <a href="<?php echo esc_url( apex_phone_link() ); ?>"><?php echo esc_html( apex_phone() ); ?></a>.</p>
		</div>
	</section>
	<?php
endwhile;
get_footer();
