<?php
/**
 * Snippet: Disable admin bar
 * Scope: front-end
 * Active: 0
 */
add_action( 'wp', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		show_admin_bar( false );
	}
} );
