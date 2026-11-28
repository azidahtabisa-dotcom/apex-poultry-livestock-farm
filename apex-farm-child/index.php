<?php
/** Blog and News list (also the fallback template). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$apex_hero = array( 'title' => 'Blog and News', 'lead' => 'Farm updates and practical advice on poultry and livestock care.', 'image' => apex_hero_for( 'blog' ) );
get_template_part( 'template-parts/page-hero' );
?>
<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'post-card' ); ?>>
					<a href="<?php the_permalink(); ?>" class="post-card-img">
						<img src="<?php echo esc_url( has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : apex_img( 'cattle-shed.jpg' ) ); ?>" alt="" loading="lazy">
					</a>
					<div class="post-card-body">
						<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
						<a class="text-link" href="<?php the_permalink(); ?>">Read the article</a>
					</div>
				</article>
			<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p>No articles have been published yet.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
