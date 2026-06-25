<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package Bezel
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon-16x16.ico" />
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />

<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-9628796683814293",
    enable_page_level_ads: true
  });
</script>

<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div id="page" class="site-wrapper site">

	<header id="main-header">
		<nav id="site-navigation" class="main-navigation">
			<div class="container">
				<div id="header-content" class="row">
				
					<div class="col-xs-3 site-log-wrapper">
						<?php echo get_bytenota_header_logo_link(); ?>
					</div>
				
					<div class="col">

						<div class="right-header-content">
							
							<?php echo get_bytenota_search_form('search-form-wrapper-01'); ?>

							<div id="toggle-menu-control">
								<a href="#" class="toggle-menu-icon"><span class="screen-reader-text">Menu</span></a>
							</div>

						</div><!-- .right-header-content -->

					</div><!-- .col-xxl-12 -->
				</div><!-- .row -->
			</div><!-- .container -->
		</nav><!-- .main-navigation -->
	</header>
	
	<div id="top-site-navigation">
		<div class="container">
		
			<nav>
				<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'bezel' ); ?></a>

				<?php
					wp_nav_menu( apply_filters( 'bezel_primary_menu_args', array(
						'container'       => 'div',
						'container_class' => 'site-primary-menu',
						'theme_location'  => 'primary',
						'menu_class'      => 'primary-menu sf-menu',
						'depth'           => 3,
					) ) );
				?>
			</nav>
			
			
			<?php echo get_bytenota_search_form('search-form-wrapper-02'); ?>

		</div> <!-- .container -->
	</div> <!-- #top-site-navigation-->

	<div id="content" class="site-content">
	
		<div id="extra-top-content" class="container ads-top-style1">
			<?php bytenote_gg_ads_top_1(); ?>
		</div><!--end #ads-top-style1-->
