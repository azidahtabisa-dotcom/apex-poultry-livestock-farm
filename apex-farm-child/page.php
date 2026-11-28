<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	$slug  = get_post_field( 'post_name', get_the_ID() );
	$image = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : apex_hero_for( $slug );
	$apex_hero = array( 'title' => get_the_title(), 'lead' => has_excerpt() ? get_the_excerpt() : '', 'image' => $image );
	get_template_part( 'template-parts/page-hero' );
	?>
	<section class="section">
		<div class="wrap prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
