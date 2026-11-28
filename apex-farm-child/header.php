<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="topbar">
	<div class="wrap">
		<span>Hima, Kasese, Uganda</span>
		<span><a href="<?php echo esc_url( apex_phone_link() ); ?>"><?php echo esc_html( apex_phone() ); ?></a> &nbsp; <a href="mailto:<?php echo esc_attr( antispambot( apex_email() ) ); ?>"><?php echo esc_html( antispambot( apex_email() ) ); ?></a></span>
	</div>
</div>
<header class="site-header">
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( apex_img( 'logo.svg' ) ); ?>" alt="" width="44" height="44">
			<span>Apex Poultry<br>and Livestock Farm</span>
		</a>
		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav">Menu</button>
		<nav id="primary-nav" class="primary-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'menu', 'fallback_cb' => false ) ); ?>
			<a class="btn btn-maize nav-cta" href="<?php echo esc_url( apex_contact_page_url() ); ?>#enquiry">Send an enquiry</a>
		</nav>
	</div>
</header>
<main id="main">
