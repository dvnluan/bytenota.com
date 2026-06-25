<?php

function get_bytenota_search_form($form_id) {
	
	$form = '
<div id="' . $form_id . '" class="search-form-wrapper">
	<form role="search" method="get" class="search-form" action="' . esc_url( home_url( '/' ) ) . '">
		<label>
			<span class="screen-reader-text">' . esc_html_x( 'Search for:', 'label', 'bytenota' ) . '</span>
			<input type="search" class="search-field" placeholder="' . esc_attr_x( 'Search&hellip;', 'placeholder', 'bytenota' ) . '" value="' .  get_search_query() . '" name="s" title="' . esc_attr_x( 'Search for:', 'label', 'bytenota' ) . '" />
		</label>
		<button type="submit" class="search-submit">
			<span class="screen-reader-text">Search ' . esc_html_x( 'Search', 'submit button', 'bytenota' ) . '</span></button>
	</form>
</div><!-- #search-form-wrapper -->
';

	return $form;
	
}
