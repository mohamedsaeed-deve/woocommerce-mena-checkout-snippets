<?php
/**
 * WooCommerce MENA/GCC Checkout UX & Speed Snippets.
 *
 * @package WooCommerce_MENA_Snippets
 * @author  Mohamed ElSaeed <info@mohamedelsaeed.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Make billing & shipping postcodes optional for countries where street
 * addressing does not strictly require postal codes (e.g., Egypt, UAE, KSA).
 */
add_filter( 'woocommerce_default_address_fields', function ( $fields ) {
    if ( isset( $fields['postcode'] ) ) {
        $fields['postcode']['required'] = false;
    }
    return $fields;
} );

/**
 * Disable WooCommerce cart fragments JS on non-ecommerce pages to improve
 * mobile Time to Interactive (TTI) and Core Web Vitals.
 */
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) {
        return;
    }
    if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() ) {
        wp_dequeue_script( 'wc-cart-fragments' );
    }
}, 99 );
