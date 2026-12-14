<?php
/**
 * Plugin Name: Custom Cart and Checkout Info for WooCommerce
 * Plugin URI: https://wordpress.org/plugins/custom-cart-and-checkout-info-for-woocommerce/
 * Description: Add custom info to WooCommerce cart page, checkout page and/or mini cart.
 * Version: 2.1.0
 * Author: Algoritmika Ltd
 * Author URI: https://profiles.wordpress.org/algoritmika/
 * Requires PHP: 7.4
 * Requires at least: 4.4
 * Text Domain: custom-cart-and-checkout-info-for-woocommerce
 * Domain Path: /langs
 * WC tested up to: 11.3
 * Requires Plugins: woocommerce
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package Algoritmika\WC_Custom_Cart_and_Checkout_Info
 */

defined( 'ABSPATH' ) || exit;

if ( 'custom-cart-info-for-woocommerce.php' === basename( __FILE__ ) ) {
	if ( ! function_exists( 'alg_wc_ccci_is_pro_activated' ) ) {
		/**
		 * Check if Pro plugin version is activated.
		 *
		 * @version 2.1.0
		 * @since   1.4.0
		 */
		function alg_wc_ccci_is_pro_activated() {
			$plugin = 'custom-cart-info-for-woocommerce-pro/custom-cart-info-for-woocommerce-pro.php';
			return (
				in_array( $plugin, (array) get_option( 'active_plugins', array() ), true ) ||
				(
					is_multisite() &&
					array_key_exists( $plugin, (array) get_site_option( 'active_sitewide_plugins', array() ) )
				)
			);
		}
	}

	if ( alg_wc_ccci_is_pro_activated() ) {
		defined( 'ALG_WC_CCCI_FILE_FREE' ) || define( 'ALG_WC_CCCI_FILE_FREE', __FILE__ );
		return;
	}
}

/**
 * Plugin version.
 */
defined( 'ALG_WC_CCCI_VERSION' ) || define( 'ALG_WC_CCCI_VERSION', '2.1.0' );

/**
 * Plugin file.
 */
defined( 'ALG_WC_CCCI_FILE' ) || define( 'ALG_WC_CCCI_FILE', __FILE__ );

/**
 * Include main plugin class file.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-alg-wc-ccci.php';

if ( ! function_exists( 'alg_wc_ccci' ) ) {
	/**
	 * Returns the main instance of Alg_WC_CCCI to prevent the need to use globals.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	function alg_wc_ccci() {
		return Alg_WC_CCCI::instance();
	}
}

/**
 * Initialize plugin.
 */
add_action( 'plugins_loaded', 'alg_wc_ccci' );
