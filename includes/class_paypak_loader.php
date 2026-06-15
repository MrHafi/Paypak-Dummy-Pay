<?php
/**
 * Purpose: Boots the plugin in OOP way.
 *          Loads all required classes.
 *          Registers PayPak gateway with WooCommerce.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class PayPak_Loader {


// LOAD WOOCOMMERCE GATEWAY AND THEN RUN load_gateway FUNCTION
    public static function init() {
        add_action( 'plugins_loaded', array( __CLASS__, 'load_gateway' ) ); //default wp thing to load this after all plugins are loaded
    }

    // runs after all plugins are loaded
    public static function load_gateway() { 

        // skip if WooCommerce not found
        if ( ! class_exists( 'WooCommerce' ) ) return;

        // bring in the gateway class
        require_once PAYPAK_PATH . 'includes/class_paypak_gateway.php';

        // tell WooCommerce about our gateway
        add_filter( 'woocommerce_payment_gateways', array( __CLASS__, 'register_gateway' ) );
    }

    // WC passes its gateways list, we add ours and return it

    public static function register_gateway( $gateways ) {
        $gateways[] = 'PayPak_Gateway';
        return $gateways;
    }

}