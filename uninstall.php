<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * @package Client_Fluent_Submissions
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function cfs_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'cfs_keep_data' ) ) {
		return;
	}

	delete_option( 'cfs_forms_config' );
	delete_option( 'cfs_notify_email' );

	// Statuses and internal notes added to Fluent Forms entries. The entries themselves belong to Fluent Forms and stay.
	$meta_table = $wpdb->prefix . 'fluentform_submission_meta';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $meta_table ) ) ) === $meta_table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$meta_table} WHERE meta_key IN ( %s, %s )", '_cfs_client_status', '_cfs_internal_notes' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	foreach ( wp_roles()->role_objects as $role ) {
		$role->remove_cap( 'cfs_view_submissions' );
		$role->remove_cap( 'cfs_manage_submissions' );
	}

	delete_option( 'cfs_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $cfs_site_id ) {
		switch_to_blog( $cfs_site_id );
		cfs_uninstall_site();
		restore_current_blog();
	}
} else {
	cfs_uninstall_site();
}
