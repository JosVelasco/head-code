<?php
/**
 * Removes the head code option when the plugin is deleted.
 *
 * @package head-code
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $head_code_site_id ) {
		switch_to_blog( $head_code_site_id );
		delete_option( 'head_code' );
		restore_current_blog();
	}
} else {
	delete_option( 'head_code' );
}
