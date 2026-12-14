<?php
/**
 * Custom Cart Info for WooCommerce - Cart Shortcode Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd.
 *
 * @package Algoritmika\WC_Custom_Cart_and_Checkout_Info\Shortcodes
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_CCCI_Shortcodes_Cart' ) ) :

	/**
	 * Alg_WC_CCCI_Shortcodes_Cart class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	class Alg_WC_CCCI_Shortcodes_Cart {

		/**
		 * Constructor.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_shortcode( 'alg_wc_cart_info', array( $this, 'alg_wc_cart_info' ) );
		}

		/**
		 * Cart info.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param array $atts Shortcode attributes.
		 *
		 * @return string Cart info.
		 *
		 * @todo (v2.0.0) Escape `$info`?
		 */
		public function alg_wc_cart_info( $atts ) {
			$info = $this->get_alg_wc_cart_info( $atts );
			if ( '' !== (string) $info ) {
				return (
					( isset( $atts['before'] ) ? wp_kses_post( $atts['before'] ) : '' ) .
					$info .
					( isset( $atts['after'] ) ? wp_kses_post( $atts['after'] ) : '' )
				);
			}
		}

		/**
		 * Get cart info.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param array $atts Shortcode attributes.
		 *
		 * @return string Cart info.
		 *
		 * @todo (check) `discount_tax`: `$_cart->get_cart_discount_tax_total( )` // Get the total of all cart tax discounts (used for discounts on tax inclusive prices).
		 * @todo (check) `discount_total`: `$_cart->get_cart_discount_total( )` // Get the total of all cart discounts.
		 * @todo (check) `subtotal`: `$_cart->get_displayed_subtotal()`.
		 * @todo (check) `subtotal`: `$_cart->get_subtotal()`.
		 * @todo (check) `shipping_total`: `$_cart->get_shipping_total()`.
		 * @todo (check) `shipping_tax`: `$_cart->get_shipping_tax_amount( string $tax_rate_id )` // Get a tax amount.
		 * @todo (check) `tax`: `$_cart->get_total_tax()`.
		 * @todo (check) `tax`: `$_cart->get_cart_contents_tax()`.
		 * @todo (check) `tax`: `$_cart->get_tax_amount( string $tax_rate_id )` // Get a tax amount.
		 * @todo (check) `tax`: `$_cart->get_taxes_total( boolean $compound = true, boolean $display = true )` // Get tax row amounts with or without compound taxes includes.
		 * @todo (check) `total`: ! `$_cart->get_total( string $context = 'view' )` // Gets cart total after calculation.
		 * @todo (dev) Add `$atts['add_to']` to all cases.
		 * @todo (dev) `function`: add `$atts['function_args']`.
		 * @todo (dev) Add `$atts['multiply_by']` to all cases.
		 * @todo (dev) `subtotal`: `get_cart_subtotal( boolean $compound = false )` (i.e. add `$atts['compound']`).
		 */
		public function get_alg_wc_cart_info( $atts ) {
			if ( ! isset( $atts['data'] ) ) {
				return '';
			}

			$_cart = WC()->cart;
			if ( ! $_cart ) {
				return '';
			}

			switch ( $atts['data'] ) {
				case 'fee_tax':
					return wc_price( $_cart->get_fee_tax() );

				case 'fee_total':
					return wc_price( $_cart->get_fee_total() );

				case 'discount_tax':
					return wc_price( $_cart->get_discount_tax() );

				case 'discount_total':
					return wc_price( $_cart->get_discount_total() );

				case 'total_quantity':
				case 'items_total_quantity':
				case 'contents_count':
					return $_cart->get_cart_contents_count();

				case 'total_weight':
				case 'items_total_weight':
				case 'contents_weight':
					return $_cart->get_cart_contents_weight();

				case 'subtotal':
					return $_cart->get_cart_subtotal();

				case 'subtotal_tax':
					return wc_price( $_cart->get_subtotal_tax() );

				case 'shipping_total':
					return $_cart->get_cart_shipping_total();

				case 'shipping_tax':
					return $_cart->get_shipping_tax();

				case 'total_ex_tax':
					return $_cart->get_total_ex_tax();

				case 'tax':
					return $_cart->get_cart_tax();

				case 'function':
					return (
						isset( $atts['function_name'] ) && '' !== (string) $atts['function_name'] ?
						$_cart->{$atts['function_name']}() :
						''
					);

				case 'total':
					return (
						isset( $atts['multiply_by'] ) ?
						wc_price(
							$atts['multiply_by'] *
							(
								wc_prices_include_tax() ?
								$_cart->get_cart_contents_total() + $_cart->get_cart_contents_tax() :
								$_cart->get_cart_contents_total()
							)
						) :
						$_cart->get_cart_total()
					);
			}
		}
	}

endif;

return new Alg_WC_CCCI_Shortcodes_Cart();
