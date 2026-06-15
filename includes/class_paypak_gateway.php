<?php
/**
 * Purpose: Main gateway class for PayPak DummyPay.
 *          Extends WooCommerce base gateway class.
 *          Handles admin settings, checkout fields, and order processing.
 

* __construct() — sets gateway id, title, description, loads our settings from DB
* init_form_fields() — admin settings like enable/disable, title, description
* payment_fields() — fake card form customer sees on checkout
* process_payment() — marks order as processing, returns success
*/

if ( ! defined( 'ABSPATH' ) ) exit;

class PayPak_Gateway extends WC_Payment_Gateway {

    // setup gateway properties and load settings
    public function __construct() {

        // unique id for this gateway
        $this->id = 'paypak_dummypay';

        // title shown in admin and checkout
        $this->method_title = 'PayPak DummyPay';

        // description shown in admin payment settings
        $this->method_description = 'A dummy payment gateway for learning purposes.';

        // tells WC this gateway has fields on checkout
        $this->has_fields = true;

        // load admin form fields
        $this->init_form_fields();

        // load saved settings from DB into gateway properties
        $this->init_settings();

        // set properties from saved settings
        $this->title       = $this->get_option( 'title' );
        $this->description = $this->get_option( 'description' );
        $this->enabled     = $this->get_option( 'enabled' );

        // save settings when admin clicks save
        add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
    }

    // admin settings fields
    public function init_form_fields() {
        $this->form_fields = array(

            // enable or disable this gateway
            'enabled' => array(
                'title'   => 'Enable/Disable',
                'type'    => 'checkbox',
                'label'   => 'Enable PayPak DummyPay',
                'default' => 'yes'
            ),

            // gateway title shown on checkout
            'title' => array(
                'title'   => 'Title',
                'type'    => 'text',
                'default' => 'PayPak DummyPay'
            ),

            // gateway description shown on checkout
            'description' => array(
                'title'   => 'Description',
                'type'    => 'textarea',
                'default' => 'Pay using dummy card details for testing.'
            ),
        );
    }












    // fake card fields shown to customer on checkout
    public function payment_fields() {

        // show gateway description
        if ( $this->description ) {
            echo '<p>' . esc_html( $this->description ) . '</p>';
        }

        // show test credentials hint
        echo '<p style="background:#f8f8f8; padding:10px; border-left:3px solid #f0a500;">';
        echo '<strong>Test Credentials:</strong><br>';
        echo 'Card Number: 4111 1111 1111 1111<br>';
        echo 'Expiry: 12/12<br>';
        echo 'CVV: 123';
        echo '</p>';

        // fake card number field
        echo '<p>';
        echo '<label>' . __( 'Card Number', 'paypak-dummy-pay' ) . '</label>';
        echo '<input type="text" name="paypak_card_number" placeholder="4111 1111 1111 1111" maxlength="19" />';
        echo '</p>';

        // fake expiry date field
        echo '<p>';
        echo '<label>' . __( 'Expiry Date', 'paypak-dummy-pay' ) . '</label>';
        echo '<input type="text" name="paypak_expiry" placeholder="MM/YY" maxlength="5" />';
        echo '</p>';

        // fake cvv field
        echo '<p>';
        echo '<label>' . __( 'CVV', 'paypak-dummy-pay' ) . '</label>';
        echo '<input type="text" name="paypak_cvv" placeholder="123" maxlength="3" />';
        echo '</p>';
    }

    // runs when customer places order
    public function process_payment( $order_id ) {

        // static test credentials
        $valid_card   = '1111111111111111';
        $valid_expiry = '12/12';
        $valid_cvv    = '123';

        // get card details from checkout form
        $card_number = isset( $_POST['paypak_card_number'] ) ? sanitize_text_field( $_POST['paypak_card_number'] ) : '';
        $expiry      = isset( $_POST['paypak_expiry'] )      ? sanitize_text_field( $_POST['paypak_expiry'] )      : '';
        $cvv         = isset( $_POST['paypak_cvv'] )         ? sanitize_text_field( $_POST['paypak_cvv'] )         : '';

        // remove spaces from card number before comparing
        $card_number = str_replace( ' ', '', $card_number );

        // stop if any field is empty
        if ( empty( $card_number ) || empty( $expiry ) || empty( $cvv ) ) {
            wc_add_notice( 'Please fill in all card details.', 'error' );
            return;
        }

        // stop if credentials dont match static test values
        if ( $card_number !== $valid_card || $expiry !== $valid_expiry || $cvv !== $valid_cvv ) {
            wc_add_notice( 'Invalid card details. Please use the test credentials.', 'error' );
            return;
        }

        // get the order object
        $order = wc_get_order( $order_id );

        // mark order as processing
        $order->update_status( 'processing', 'PayPak Dummy Pay — payment received.' );

        // remove cart items after successful order
        WC()->cart->empty_cart();

        // redirect customer to thank you page
        return array(
            'result'   => 'success',
            'redirect' => $this->get_return_url( $order )
        );
    }

} // end class