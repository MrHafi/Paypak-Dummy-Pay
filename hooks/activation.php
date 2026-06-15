<?php
/**
 * Purpose: Runs once when the plugin is activated.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// activation function
function paypak_on_activate() {

    // save activation date only on first activation
    if ( ! get_option( 'paypak_activated_on' ) ) {
        add_option( 'paypak_activated_on', current_time( 'mysql' ) );
    }

    // save plugin version for future upgrade checks
    update_option( 'paypak_version', PAYPAK_VERSION );

    // flush rewrite rules for woocommerce endpoints
    flush_rewrite_rules();
}