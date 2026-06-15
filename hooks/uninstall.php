<?php
/**
 * Purpose: Runs once when the plugin is deleted from WordPress.
 *          Cleans up all plugin data from the database.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

// delete activation date from db
delete_option( 'paypak_activated_on' );

// delete saved plugin version from db
delete_option( 'paypak_version' );