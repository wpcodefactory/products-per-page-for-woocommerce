<?php
/**
 * Products per Page for WooCommerce - General Section Settings
 *
 * @version 3.0.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Products_Per_Page\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Products_Per_Page_Settings_General' ) ) :

	/**
	 * Alg_WC_Products_Per_Page_Settings_General class.
	 *
	 * @version 2.5.5
	 * @since   1.0.0
	 */
	class Alg_WC_Products_Per_Page_Settings_General extends Alg_WC_Products_Per_Page_Settings_Section {

		/**
		 * Constructor.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function __construct() {
			$this->id   = '';
			$this->desc = __( 'General', 'products-per-page-for-woocommerce' );
			parent::__construct();
		}

		/**
		 * Get positions.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function get_positions() {
			return array(
				'woocommerce_before_main_content' => __( 'Before main content', 'products-per-page-for-woocommerce' ),
				'woocommerce_archive_description' => __( 'In archive description', 'products-per-page-for-woocommerce' ),
				'woocommerce_before_shop_loop'    => __( 'Before shop loop', 'products-per-page-for-woocommerce' ),
				'woocommerce_after_shop_loop'     => __( 'After shop loop', 'products-per-page-for-woocommerce' ),
				'woocommerce_after_main_content'  => __( 'After main content', 'products-per-page-for-woocommerce' ),
				'alg_wc_products_per_page_before_pagination' => __( 'Before pagination', 'products-per-page-for-woocommerce' ),
				'alg_wc_products_per_page_after_pagination' => __( 'After pagination', 'products-per-page-for-woocommerce' ),
			);
		}

		/**
		 * Get settings.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 *
		 * @todo (desc) Split this into separate sections, e.g., "General", "Template", etc.?
		 * @todo (desc) Position priority: List "known priorities"?
		 */
		public function get_settings() {
			$positions = $this->get_positions();

			$settings = array(
				// Plugin options.
				array(
					'title' => __( 'Products per Page Options', 'products-per-page-for-woocommerce' ),
					'type'  => 'title',
					'id'    => 'alg_wc_products_per_page_plugin_options',
				),
				array(
					'title'   => __( 'Products per Page', 'products-per-page-for-woocommerce' ),
					'desc'    => '<strong>' . __( 'Enable plugin', 'products-per-page-for-woocommerce' ) . '</strong>',
					'id'      => 'alg_wc_products_per_page_enabled',
					'default' => 'yes',
					'type'    => 'checkbox',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_products_per_page_plugin_options',
				),

				// Position Options.
				array(
					'title' => __( 'Position Options', 'products-per-page-for-woocommerce' ),
					'type'  => 'title',
					'id'    => 'alg_wc_products_per_page_position_options',
				),
				array(
					'title'   => __( 'Position(s)', 'products-per-page-for-woocommerce' ),
					'desc'    => (
						__( 'Where the selector shows on the shop, category, tag and search pages.', 'products-per-page-for-woocommerce' ) . ' ' .
						sprintf(
							/* Translators: %s: Shortcode. */
							__( 'For another place, use the %s shortcode.', 'products-per-page-for-woocommerce' ),
							'<code>[alg_wc_products_per_page]</code>'
						)
					),
					'id'      => 'alg_products_per_page_position',
					'default' => array( 'woocommerce_before_shop_loop' ),
					'type'    => 'multiselect',
					'class'   => 'chosen_select',
					'options' => $positions,
				),
			);
			$selected_positions = array_filter( (array) get_option( 'alg_products_per_page_position', array( 'woocommerce_before_shop_loop' ) ) );
			foreach ( $selected_positions as $position ) {
				$settings = array_merge(
					$settings,
					array(
						array(
							'desc'     => sprintf(
								/* Translators: %s: Position name. */
								__( 'Position priority: %s', 'products-per-page-for-woocommerce' ),
								'<em>' . ( $positions[ $position ] ?? $position ) . '</em>'
							),
							'desc_tip' => __( 'Used to fine-tune the Position.', 'products-per-page-for-woocommerce' ) . ' ' . __( 'A smaller number shows the selector earlier, a larger number later.', 'products-per-page-for-woocommerce' ),
							'id'       => "alg_wc_products_per_page_position_priorities[{$position}]",
							'default'  => get_option( 'alg_products_per_page_position_priority', 40 ),
							'type'     => 'number',
						),
					)
				);
			}
			$settings = array_merge(
				$settings,
				array(
					array(
						'title'    => __( 'Custom position(s)', 'products-per-page-for-woocommerce' ),
						'desc_tip' => (
							__( 'You can list custom WordPress actions here.', 'products-per-page-for-woocommerce' ) . ' ' .
							__( 'One per line.', 'products-per-page-for-woocommerce' ) . ' ' .
							sprintf(
								/* Translators: %s: Example. */
								__( 'If you want to set the priority for the action, use vertical bar symbol, e.g.: %s', 'products-per-page-for-woocommerce' ),
								'your_custom_action|40'
							)
						),
						'id'       => 'alg_wc_products_per_page_position_custom',
						'type'     => 'textarea',
						'default'  => '',
						'css'      => 'height:100px;',
					),
					array(
						'title'             => __( 'Widget', 'products-per-page-for-woocommerce' ),
						'desc'              => (
							__( 'Enable', 'products-per-page-for-woocommerce' ) .
							apply_filters( 'alg_wc_products_per_page_settings', ' ' . $this->get_pro_badge_html() )
						),
						'desc_tip'          => sprintf(
							/* Translators: %1$s: Widget name, %2$s: Link. */
							__( 'Will add "%1$s" widget to %2$s.', 'products-per-page-for-woocommerce' ),
							__( 'Products per Page', 'products-per-page-for-woocommerce' ),
							'<a href="' . admin_url( 'widgets.php' ) . '">' . __( 'Appearance > Widgets', 'products-per-page-for-woocommerce' ) . '</a>'
						),
						'id'                => 'alg_wc_products_per_page_widget_enabled',
						'default'           => 'no',
						'type'              => 'checkbox',
						'custom_attributes' => apply_filters( 'alg_wc_products_per_page_settings', array( 'disabled' => 'disabled' ) ),
					),
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_products_per_page_position_options',
					),

					// Template Options.
					array(
						'title' => __( 'Template Options', 'products-per-page-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_products_per_page_template_options',
					),
					array(
						'title'   => __( 'Template', 'products-per-page-for-woocommerce' ),
						'desc'    => sprintf(
							/* Translators: %s: Placeholder list. */
							__( 'Available placeholders: %s.', 'products-per-page-for-woocommerce' ),
							'<code>' . implode(
								'</code>, <code>',
								array(
									'%from%',
									'%to%',
									'%total%',
									'%dropdown%',
									'%radio%',
								)
							) . '</code>'
						),
						'id'      => 'alg_products_per_page_text',
						'default' => Alg_WC_Products_Per_Page_Core::get_setting_default( 'template' ),
						'type'    => 'textarea',
						'css'     => 'width:100%;',
					),
					array(
						'title'   => __( 'Selector class', 'products-per-page-for-woocommerce' ),
						'desc'    => sprintf(
							/* Translators: %1$s: Placeholder name, %2$s: HTML tag, %3$s: Placeholder name, %4$s: HTML tag. */
							__( 'In case of %1$s it is applied to each %2$s tag. In case of %3$s it is applied to the %4$s tag.', 'products-per-page-for-woocommerce' ),
							'<code>%radio%</code>',
							'<code>' . esc_html( '<input>' ) . '</code>',
							'<code>%dropdown%</code>',
							'<code>' . esc_html( '<select>' ) . '</code>'
						),
						'id'      => 'alg_wc_products_per_page_select_class',
						'default' => 'sortby rounded_corners_class',
						'type'    => 'text',
						'css'     => 'width:100%;',
					),
					array(
						'title'   => __( 'Selector style', 'products-per-page-for-woocommerce' ),
						'desc'    => sprintf(
							/* Translators: %1$s: Placeholder name, %2$s: HTML tag, %3$s: Placeholder name, %4$s: HTML tag. */
							__( 'In case of %1$s it is applied to each %2$s tag. In case of %3$s it is applied to the %4$s tag.', 'products-per-page-for-woocommerce' ),
							'<code>%radio%</code>',
							'<code>' . esc_html( '<input>' ) . '</code>',
							'<code>%dropdown%</code>',
							'<code>' . esc_html( '<select>' ) . '</code>'
						),
						'id'      => 'alg_wc_products_per_page_select_style',
						'default' => '',
						'type'    => 'text',
						'css'     => 'width:100%;',
					),
					array(
						'title'   => __( 'Before HTML', 'products-per-page-for-woocommerce' ),
						'desc'    => __( 'HTML code before the selector. Close the tags you open here in "After HTML".', 'products-per-page-for-woocommerce' ),
						'id'      => 'alg_wc_products_per_page_before_html',
						'default' => '<div class="clearfix"></div><div>',
						'type'    => 'textarea',
						'css'     => 'width:100%;',
					),
					array(
						'title'   => __( 'After HTML', 'products-per-page-for-woocommerce' ),
						'id'      => 'alg_wc_products_per_page_after_html',
						'default' => '</div>',
						'type'    => 'textarea',
						'css'     => 'width:100%;',
					),
					array(
						'title'               => __( 'Radio glue', 'products-per-page-for-woocommerce' ),
						'desc'                => sprintf(
							/* Translators: %s: Placeholder name. */
							__( 'This is used for the %s placeholder - to "glue" the radio buttons.', 'products-per-page-for-woocommerce' ),
							'<code>%radio%</code>'
						) . ' ' .
						sprintf(
							/* Translators: %s: HTML tag. */
							__( 'For example, %s puts each radio button on its own line.', 'products-per-page-for-woocommerce' ),
							'<code>' . esc_html( '<br>' ) . '</code>'
						),
						'id'                  => 'alg_wc_products_per_page_radio_glue',
						'default'             => ' ',
						'type'                => 'text',
						'css'                 => 'width:100%;',
						'alg_wc_ppp_sanitize' => 'wp_kses_post',
					),
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_products_per_page_template_options',
					),

					// Select Options.
					array(
						'title' => __( 'Select Options', 'products-per-page-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_products_per_page_select_options',
					),
					array(
						'title'   => __( 'Select options', 'products-per-page-for-woocommerce' ),
						'desc'    => sprintf(
							/* Translators: %1$s: Format description, %2$s: Code. */
							__( 'Enter one option per line in %1$s format. Use %2$s for "all products".', 'products-per-page-for-woocommerce' ),
							'<code>' . __( 'Title', 'products-per-page-for-woocommerce' ) . '|' . __( 'Number', 'products-per-page-for-woocommerce' ) . '</code>',
							'<code>-1</code>'
						) . ' ' . __( 'In a store with many products, "all products" makes a slow page.', 'products-per-page-for-woocommerce' ),
						'id'      => 'alg_products_per_page_select_options',
						'default' => Alg_WC_Products_Per_Page_Core::get_setting_default( 'select_options' ),
						'type'    => 'textarea',
						'css'     => 'height:200px;',
					),
					array(
						'title'             => __( 'Default option', 'products-per-page-for-woocommerce' ),
						'desc'              => __( 'Products per page until the shopper picks another number. It replaces the number of your theme.', 'products-per-page-for-woocommerce' ),
						'id'                => 'alg_products_per_page_default',
						'default'           => Alg_WC_Products_Per_Page_Core::get_setting_default( 'number' ),
						'type'              => 'number',
						'custom_attributes' => array( 'min' => -1 ),
					),
					array(
						'title'    => __( 'Only these options', 'products-per-page-for-woocommerce' ),
						'desc'     => __( 'Enable', 'products-per-page-for-woocommerce' ),
						'desc_tip' => __( 'Ignore any other number in the address of a page. This protects your site from links that load all products at once.', 'products-per-page-for-woocommerce' ),
						'id'       => 'alg_wc_products_per_page_listed_only',
						'default'  => Alg_WC_Products_Per_Page_Core::get_setting_default( 'listed_only' ),
						'type'     => 'checkbox',
					),
					array(
						'title'    => __( 'Hide when not needed', 'products-per-page-for-woocommerce' ),
						'desc'     => __( 'Enable', 'products-per-page-for-woocommerce' ),
						'desc_tip' => __( 'Do not show the selector when all products fit on the page with the smallest option.', 'products-per-page-for-woocommerce' ),
						'id'       => 'alg_wc_products_per_page_hide_small',
						'default'  => Alg_WC_Products_Per_Page_Core::get_setting_default( 'hide_small' ),
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_products_per_page_select_options',
					),

				)
			);

			return $settings;
		}
	}

endif;

return new Alg_WC_Products_Per_Page_Settings_General();
