<?php
/**
 * Plugin Name: PayPak DummyPay
 * Plugin URI:  https://devbuggs.com
 * Description: A dummy WooCommerce payment gateway for learning purposes.
 * Version:     1.0.0
 * Author:      Hafi
 * Author URI:  https://devbuggs.com
 * Text Domain: paypak-dummypay
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// plugin constants
define( 'PAYPAK_VERSION', '1.0.0' );
define( 'PAYPAK_PATH',    plugin_dir_path( __FILE__ ) );
define( 'PAYPAK_URL',     plugin_dir_url( __FILE__ ) );


//---------------------- load activation and deactivation files-----------------------
require_once PAYPAK_PATH . 'hooks/activation.php';
require_once PAYPAK_PATH . 'hooks/deactivation.php';




//------------------- register activation and deactivation hooks directly-----------------------
register_activation_hook( __FILE__, 'paypak_on_activate' );
register_deactivation_hook( __FILE__, 'paypak_on_deactivate' );




//----------------------- load and start the loader class-----------------------
require_once PAYPAK_PATH . 'includes/class_paypak_loader.php';
PayPak_Loader::init();