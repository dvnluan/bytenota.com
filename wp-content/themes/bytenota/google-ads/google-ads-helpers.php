<?php

/**
 * The status of Google Adsense Ads: display or hide
 */
function bytenota_is_ads_enabled() {
	if ( current_user_can( 'editor' ) || current_user_can( 'administrator' ) ) {
		// we do not display Ads if logged-in user is editor or administrator
		return false;
	}
	return true;
}
