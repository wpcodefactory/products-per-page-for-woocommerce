<?php
/**
 * Products per Page for WooCommerce - Section Settings
 *
 * @version 3.0.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Products_Per_Page\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Products_Per_Page_Settings_Section' ) ) :

	/**
	 * Alg_WC_Products_Per_Page_Settings_Section class.
	 *
	 * @version 2.2.0
	 * @since   1.0.0
	 */
	class Alg_WC_Products_Per_Page_Settings_Section {

		/**
		 * ID.
		 *
		 * @version 2.2.0
		 * @since   2.2.0
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @version 2.2.0
		 * @since   2.2.0
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Constructor.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_filter(
				'woocommerce_get_sections_alg_wc_products_per_page',
				array( $this, 'settings_section' )
			);
			add_filter(
				'woocommerce_get_settings_alg_wc_products_per_page_' . $this->id,
				array( $this, 'get_settings' ),
				PHP_INT_MAX
			);
		}

		/**
		 * Settings section.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param array $sections Array of existing sections.
		 *
		 * @return array Modified array of sections.
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = $this->desc;
			return $sections;
		}

		/**
		 * Get "Pro" badge HTML.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function get_pro_badge_html() {
			return '<a class="alg-wc-ppp-pro-badge" target="_blank" href="https://wpfactory.com/item/products-per-page-woocommerce/">' .
				esc_html__( 'Pro', 'products-per-page-for-woocommerce' ) .
			'</a>';
		}
	}

endif;
