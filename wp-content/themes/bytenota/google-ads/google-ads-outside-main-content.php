<?php

// Ads Position: Top - below menu
function bytenote_gg_ads_top_1() {
	$ads = '
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- gg_ads_top_1 -->
<ins class="adsbygoogle gg-ads-top-responsive"
		 style="display:inline-block"
		 data-full-width-responsive="true"
		 data-ad-client="ca-pub-9628796683814293"
		 data-ad-slot="6038172852"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
';
	
	if ( bytenota_is_ads_enabled() ) {
		echo $ads;
	}
}


// Ads Position: SideBar - top of sidebar
function bytenote_gg_ads_rs_1() {
	$ads = '
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- gg_ads_rs_1 -->
<ins class="adsbygoogle gg-ads-rs-top-responsive"
		 style="display:inline-block"
		 data-full-width-responsive="true"
		 data-ad-client="ca-pub-9628796683814293"
		 data-ad-slot="3148818463"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
';
	
	if ( bytenota_is_ads_enabled() ) {
		echo $ads;
	}
}



// Ads Position: SideBar - middle of sidebar (diplayed on home page only)
function bytenote_gg_ads_rs_2() {
	$ads = '
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- gg_ads_rs_2.1 -->
<ins class="adsbygoogle gg-ads-rs-top-responsive"
     style="display:inline-block"
	 data-full-width-responsive="true"
     data-ad-client="ca-pub-9628796683814293"
     data-ad-slot="2935769275"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
';
	
	if ( bytenota_is_ads_enabled() ) {
		echo $ads;
	}
}



// Ads Position: SideBar - middle of sidebar (diplayed on home page only)
function bytenote_gg_ads_rs_2_2() {
	$ads = '
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- gg_ads_rs_2.2 -->
<ins class="adsbygoogle gg-ads-rs-top-responsive"
     style="display:inline-block"
	 data-full-width-responsive="true"
     data-ad-client="ca-pub-9628796683814293"
     data-ad-slot="1193872808"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
';
	
	if ( bytenota_is_ads_enabled() && !is_single() ) {
		echo $ads;
	}
}



// Ads Position: SideBar - bottom of sidebar
function bytenote_gg_ads_rs_3() {
	$ads = '
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- gg_ads_rs_3 -->
<ins class="adsbygoogle gg-ads-rs-bottom-responsive"
		 style="display:inline-block"
		 data-full-width-responsive="true"
		 data-ad-client="ca-pub-9628796683814293"
		 data-ad-slot="8397275718"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
';
	
	if ( bytenota_is_ads_enabled() ) {
		echo $ads;
	}
}
