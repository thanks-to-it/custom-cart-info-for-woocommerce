<?php
/**
 * Custom Cart Info for WooCommerce - Main Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd.
 *
 * @package Algoritmika\WC_Custom_Cart_and_Checkout_Info
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_CCCI' ) ) :

	/**
	 * Alg_WC_CCCI class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	final class Alg_WC_CCCI {

		/**
		 * Plugin version.
		 *
		 * @since 1.0.0
		 *
		 * @var string
		 */
		public $version = ALG_WC_CCCI_VERSION;

		/**
		 * Core.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var Alg_WC_CCCI_Core
		 */
		public $core;

		/**
		 * The single instance of the class.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @var Alg_WC_CCCI
		 */
		protected static $instance = null;

		/**
		 * Main Alg_WC_CCCI Instance.
		 *
		 * Ensures only one instance of Alg_WC_CCCI is loaded or can be loaded.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @static
		 *
		 * @return Alg_WC_CCCI
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Alg_WC_CCCI Constructor.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @access public
		 */
		public function __construct() {
			// Check for active WooCommerce plugin.
			if ( ! function_exists( 'WC' ) ) {
				return;
			}

			// Set up localization.
			add_action( 'init', array( $this, 'localize' ) );

			// Declare compatibility with custom order tables for WooCommerce.
			add_action( 'before_woocommerce_init', array( $this, 'wc_declare_compatibility' ) );

			// Pro.
			if ( 'custom-cart-info-for-woocommerce-pro.php' === basename( ALG_WC_CCCI_FILE ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'pro/class-alg-wc-ccci-pro.php';
			}

			// Include required files.
			$this->includes();

			// Admin.
			if ( is_admin() ) {
				$this->admin();
			}
		}

		/**
		 * Localize.
		 *
		 * @version 1.4.0
		 * @since   1.3.0
		 */
		public function localize() {
			load_plugin_textdomain(
				'custom-cart-and-checkout-info-for-woocommerce',
				false,
				dirname( plugin_basename( ALG_WC_CCCI_FILE ) ) . '/langs/'
			);
		}

		/**
		 * WC declare compatibility.
		 *
		 * @version 2.0.0
		 * @since   1.4.0
		 *
		 * @see https://developer.woocommerce.com/docs/hpos-extension-recipe-book/
		 */
		public function wc_declare_compatibility() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				$files = (
					defined( 'ALG_WC_CCCI_FILE_FREE' ) ?
					array( ALG_WC_CCCI_FILE, ALG_WC_CCCI_FILE_FREE ) :
					array( ALG_WC_CCCI_FILE )
				);
				foreach ( $files as $file ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
						'custom_order_tables',
						$file,
						true
					);
				}
			}
		}

		/**
		 * Include required core files used in admin and on the frontend.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function includes() {
			// Core.
			$this->core = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-ccci-core.php';
		}

		/**
		 * Admin.
		 *
		 * @version 1.4.0
		 * @since   1.2.0
		 */
		public function admin() {
			// Action links.
			add_filter(
				'plugin_action_links_' . plugin_basename( ALG_WC_CCCI_FILE ),
				array( $this, 'action_links' )
			);

			// Settings.
			add_filter( 'woocommerce_get_settings_pages', array( $this, 'add_woocommerce_settings_tab' ) );

			// Version update.
			if ( get_option( 'alg_wc_custom_cart_info_version', '' ) !== $this->version ) {
				add_action( 'admin_init', array( $this, 'version_updated' ) );
			}
		}

		/**
		 * Show action links on the plugin screen.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @param mixed $links Action links for the plugin.
		 *
		 * @return array Modified action links for the plugin.
		 */
		public function action_links( $links ) {
			$custom_links = array();

			$custom_links[] = '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=alg_wc_custom_cart_info' ) . '">' .
				__( 'Settings', 'custom-cart-and-checkout-info-for-woocommerce' ) .
			'</a>';

			return array_merge( $custom_links, $links );
		}

		/**
		 * Add Custom Cart Info settings tab to WooCommerce settings.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param array $settings Existing WooCommerce settings.
		 *
		 * @return array Modified WooCommerce settings.
		 */
		public function add_woocommerce_settings_tab( $settings ) {
			$settings[] = require_once plugin_dir_path( __FILE__ ) . 'settings/class-alg-wc-ccci-settings.php';
			return $settings;
		}

		/**
		 * Version updated.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 */
		public function version_updated() {
			update_option( 'alg_wc_custom_cart_info_version', $this->version );
		}

		/**
		 * Get the plugin url.
		 *
		 * @version 1.4.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_url() {
			return untrailingslashit( plugin_dir_url( ALG_WC_CCCI_FILE ) );
		}

		/**
		 * Get the plugin path.
		 *
		 * @version 1.4.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_path() {
			return untrailingslashit( plugin_dir_path( ALG_WC_CCCI_FILE ) );
		}
	}

endif;
