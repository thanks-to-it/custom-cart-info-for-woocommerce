<?php
/**
 * Custom Cart Info for WooCommerce - Core Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd.
 *
 * @package Algoritmika\WC_Custom_Cart_and_Checkout_Info
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_CCCI_Core' ) ) :

	/**
	 * Alg_WC_CCCI_Core class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	class Alg_WC_CCCI_Core {

		/**
		 * Blocks.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var array
		 */
		public $blocks;

		/**
		 * Constructor.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @todo (dev) Shortcodes: Add `alg_wc_output_shortcode()` function (`before`, `after` etc.).
		 * @todo (feature) Shortcodes: Add `lang` and other common atts.
		 * @todo (feature) Shortcodes: Order.
		 * @todo (feature) Shortcodes: Customer.
		 */
		public function __construct() {
			// Cart items table custom info.
			if ( 'yes' === get_option( 'alg_wc_custom_cart_info_item_enabled', 'yes' ) ) {
				add_filter(
					'woocommerce_cart_item_name',
					array( $this, 'add_custom_info_to_cart_item_name' ),
					PHP_INT_MAX,
					2
				);
			}

			// Cart custom info.
			if ( 'yes' === get_option( 'alg_wc_custom_cart_info_enabled', 'yes' ) ) {
				$this->blocks = $this->get_blocks();
				foreach ( $this->blocks as $block ) {
					add_action(
						$block['hook'],
						array( $this, 'add_cart_custom_info' ),
						$block['hook_priority']
					);
				}
			}

			// Shortcodes.
			require_once plugin_dir_path( __FILE__ ) . 'shortcodes/class-alg-wc-ccci-shortcodes-cart.php';
			require_once plugin_dir_path( __FILE__ ) . 'shortcodes/class-alg-wc-ccci-shortcodes-products.php';
		}

		/**
		 * Add custom info to cart item name.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param string $product_title Product title.
		 * @param array  $cart_item     Cart item data.
		 *
		 * @return string Modified product title.
		 *
		 * @todo (dev) `wc_setup_product_data( $post );`.
		 */
		public function add_custom_info_to_cart_item_name( $product_title, $cart_item ) {
			$custom_content_before = get_option( 'alg_wc_custom_cart_info_item_before', '' );
			$custom_content_after  = get_option( 'alg_wc_custom_cart_info_item_after', '' );

			if (
				'' !== (string) $custom_content_before ||
				'' !== (string) $custom_content_after
			) {
				global $post;
				$post = get_post( $cart_item['product_id'] ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $post );
				$product_title = (
					do_shortcode( $custom_content_before ) .
					$product_title .
					do_shortcode( $custom_content_after )
				);
				wp_reset_postdata();
			}

			return $product_title;
		}

		/**
		 * Get blocks.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 */
		public function get_blocks() {
			$blocks   = array();
			$content  = get_option( 'alg_wc_custom_cart_info_content', array() );
			$hook     = get_option( 'alg_wc_custom_cart_info_hook', array() );
			$priority = get_option( 'alg_wc_custom_cart_info_priority', array() );

			$total = get_option( 'alg_wc_custom_cart_info_total_number', 1 );
			for ( $i = 1; $i <= $total; $i++ ) {
				$_content  = ( $content[ $i ] ?? '' );
				$_hook     = ( $hook[ $i ] ?? 'woocommerce_after_cart_totals' );
				$_priority = ( $priority[ $i ] ?? 10 );
				if ( '' !== $_content ) {
					$blocks[] = array(
						'hook'          => $_hook,
						'hook_priority' => $_priority,
						'content'       => $_content,
					);
				}
			}

			return $blocks;
		}

		/**
		 * Get current filter priority.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function get_current_filter_priority() {
			global $wp_filter;
			$current_filter_data = $wp_filter[ current_filter() ];
			return (
				class_exists( 'WP_Hook' ) && is_a( $current_filter_data, 'WP_Hook' ) ?
				$current_filter_data->current_priority() : // Since  WordPress v4.7.
				key( $current_filter_data )                // Before WordPress v4.7.
			);
		}

		/**
		 * Add cart custom info.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @todo (v2.0.0) Escape output?
		 */
		public function add_cart_custom_info() {
			$current_filter          = current_filter();
			$current_filter_priority = $this->get_current_filter_priority();

			foreach ( $this->blocks as $block ) {
				if (
					$current_filter === $block['hook'] &&
					(int) $current_filter_priority === (int) $block['hook_priority']
				) {
					echo do_shortcode( $block['content'] );
				}
			}
		}
	}

endif;

return new Alg_WC_CCCI_Core();
