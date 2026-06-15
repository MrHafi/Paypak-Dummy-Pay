<?php
/**
 * Purpose: Runs once when the plugin is deactivated.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// deactivation function
function paypak_on_deactivate() {

    // flush rewrite rules on deactivate for cleanup
    flush_rewrite_rules();
}