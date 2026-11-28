<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$apex_hero = array( 'title' => 'Page not found', 'lead' => 'The page you wanted is not here.', 'image' => apex_hero_for( 'x' ) );
get_template_part( 'template-parts/page-hero' );
?>
<section class="section"><div class="wrap prose">
	<p>Try the menu above, or go back to the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">home page</a>.</p>
	<?php get_search_form(); ?>
</div></section>
<?php get_footer(); ?>
