<?php
/** Shared hero for inner pages. Expects $apex_hero = array( 'title' =>, 'lead' =>, 'image' => ). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="page-hero" style="background-image:url('<?php echo esc_url( $apex_hero['image'] ); ?>')">
	<div class="wrap">
		<h1><?php echo esc_html( $apex_hero['title'] ); ?></h1>
		<?php if ( ! empty( $apex_hero['lead'] ) ) : ?><p><?php echo esc_html( $apex_hero['lead'] ); ?></p><?php endif; ?>
	</div>
	<?php include get_stylesheet_directory() . '/template-parts/ridge.php'; ?>
</section>
