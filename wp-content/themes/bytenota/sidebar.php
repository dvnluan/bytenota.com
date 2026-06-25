<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package Bezel
 */

if ( ! bezel_has_sidebar() ) {
	return;
}
?>
<div id="site-sidebar" class="sidebar-area <?php bezel_layout_class( 'sidebar' ); ?>">
	<div id="secondary" class="sidebar widget-area">
	
		<aside class="widget widget_ads">
			<div class="ads-slot">
				<?php // bytenote_gg_ads_rs_1(); ?>
			</div>
			
			<div class="ads-slot">
				<?php // bytenote_gg_ads_rs_2(); ?>
			</div>
			
			<div class="ads-slot">
				<?php // bytenote_gg_ads_rs_2_2(); ?>
			</div>
		</aside>
		
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
		
		<aside id="sticky_ad3" class="widget widget_ads">
			<?php bytenote_gg_ads_rs_3(); ?>
		</aside>
		
	</div><!-- .sidebar -->
</div><!-- .col-* columns of main sidebar -->
