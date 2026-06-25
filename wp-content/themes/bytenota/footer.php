<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package ByteNota
 */
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">

		<div class="site-info">
			<div class="site-info-inside">

				<div class="container">
					<div id="footer-content" class="row">
						<div class="col-md-7 left-footer">
							<div class="copyright bytenota-copyright">&copy; <a href="<?php echo esc_url( home_url( '/' ) ); ?>">ByteNota</a> 2017 - 2024 &middot; All Rights Reserved.</div>
						</div>
						
						<div class="col right-footer">
							<a href="<?php echo esc_url( home_url( '/terms-of-use' ) ); ?>">Terms of Use</a> <span class="link-sep"> | </span>
							<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a> <span class="link-sep"> | </span>
							<a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a> <span class="link-sep"> | </span>
							<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact Us</a>
						</div><!-- .col -->
					</div><!-- .row -->
				</div><!-- .container -->

			</div><!-- .site-info-inside -->
		</div><!-- .site-info -->

	</footer><!-- #colophon -->

</div><!-- #page .site-wrapper -->

<?php wp_footer(); ?>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9628796683814293"
     crossorigin="anonymous"></script>
	 
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-110164852-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-110164852-1');
</script>

</body>
</html>
