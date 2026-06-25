<?php

class ByteNota_GoogleAdsContentHooks {
	private static $content_hooks = array(
	
		'<!--gg_ads_link_content_hook_1-->' => '
<div class="gg_ads_ic_slot">
	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<!-- gg_ads_link_1 -->
	<ins class="adsbygoogle"
			 style="display:block"
			 data-ad-client="ca-pub-9628796683814293"
			 data-ad-slot="8204524390"
			 data-ad-format="link"></ins>
	<script>
	(adsbygoogle = window.adsbygoogle || []).push({});
	</script>
</div>
									',


									
		'<!--gg_ads_link_content_hook_2-->' => '
<div class="gg_ads_ic_slot">
	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<!-- gg_ads_link2 -->
	<ins class="adsbygoogle"
			 style="display:block"
			 data-ad-client="ca-pub-9628796683814293"
			 data-ad-slot="1624472471"
			 data-ad-format="link"></ins>
	<script>
	(adsbygoogle = window.adsbygoogle || []).push({});
	</script>
</div>
									',
									


		'<!--gg_ads_ic_img_content_hook_1-->' => '
<div class="gg_ads_ic_slot">
	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<!-- gg_ads_ic_img_1 -->
	<ins class="adsbygoogle gg_ads_ic_bottom_responsive_1"
			 style="display:inline-block"
			 data-full-width-responsive="true"
			 data-ad-client="ca-pub-9628796683814293"
			 data-ad-slot="2355617136"></ins>
	<script>
	(adsbygoogle = window.adsbygoogle || []).push({});
	</script>
</div>
									',
									
									
									
		'<!--gg_ads_ic_img_content_hook_2-->' => '
<div class="gg_ads_ic_slot">
	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<!-- gg_ads_ic_img_2 -->
	<ins class="adsbygoogle gg_ads_ic_bottom_responsive_1"
			 style="display:inline-block"
			 data-full-width-responsive="true"
			 data-ad-client="ca-pub-9628796683814293"
			 data-ad-slot="1344304242"></ins>
	<script>
	(adsbygoogle = window.adsbygoogle || []).push({});
	</script>
</div>
									',
	);

	public static function get_content_hooks() {
		return self::$content_hooks;
	}

	public static function is_hook_existed($content, $hook) {
		return ( strpos( $content, $hook ) !== false );
	}
}
