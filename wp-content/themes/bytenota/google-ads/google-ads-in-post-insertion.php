<?php

function bytenota_insert_post_ads( $original_content ) {

	$result_content = '';

	$ads_content_hooks = ByteNota_GoogleAdsContentHooks::get_content_hooks();

	foreach ($ads_content_hooks as $hook => $ads) {

		$new_content = ! empty( $result_content ) ? $result_content : $original_content;
		$pattern = "/" . $hook . "/i";

		if ( ByteNota_GoogleAdsContentHooks::is_hook_existed( $new_content, $hook ) ) {
			$replacement = $ads;
			$result_content = preg_replace($pattern, $replacement, $new_content);
		}
	}
 
  return ! empty( $result_content ) ? $result_content : $original_content;
}


function bytenota_process_post_content( $content ) {

    if ( bytenota_is_ads_enabled() && is_single() && ! is_admin() ) {
    	return bytenota_insert_post_ads( $content );
    }
 
    return $content;
}

add_filter( 'the_content', 'bytenota_process_post_content' );

