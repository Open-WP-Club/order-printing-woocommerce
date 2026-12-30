<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * @package Order_Printing_WooCommerce
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function opw_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'opw_keep_data' ) ) {
		return;
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'opw_' ) . '%' ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $wpdb->esc_like( '_transient_opw_bulk_' ) . '%', $wpdb->esc_like( '_transient_timeout_opw_bulk_' ) . '%' ) );

	delete_option( 'opw_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $opw_site_id ) {
		switch_to_blog( $opw_site_id );
		opw_uninstall_site();
		restore_current_blog();
	}
} else {
	opw_uninstall_site();
}
