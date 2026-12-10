<?php
/**
 * Removes the plugin's settings when it is deleted (not when it is deactivated).
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Removes the settings and remembered agent checks of the current site.
 */
function nabai_uninstall_site() {
	delete_option( 'nabai_settings' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $nabai_site_id ) {
		switch_to_blog( $nabai_site_id );
		nabai_uninstall_site();
		restore_current_blog();
	}
} else {
	nabai_uninstall_site();
}
