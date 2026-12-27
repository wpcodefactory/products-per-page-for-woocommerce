<?php
/**
 * Products per Page for WooCommerce - Settings
 *
 * @version 3.0.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Products_Per_Page\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Settings_Products_Per_Page' ) ) :

	/**
	 * Alg_WC_Settings_Products_Per_Page class.
	 *
	 * @version 2.4.0
	 * @since   1.0.0
	 */
	class Alg_WC_Settings_Products_Per_Page extends WC_Settings_Page {

		/**
		 * Constructor.
		 *
		 * @version 2.4.0
		 * @since   1.0.0
		 */
		public function __construct() {
			$this->id    = 'alg_wc_products_per_page';
			$this->label = __( 'Products per Page', 'products-per-page-for-woocommerce' );

			parent::__construct();

			add_filter(
				'woocommerce_admin_settings_sanitize_option',
				array( $this, 'alg_wc_ppp_sanitize' ),
				PHP_INT_MAX,
				3
			);

			// Sections.
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-products-per-page-settings-section.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-products-per-page-settings-general.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-products-per-page-settings-advanced.php';

			// Design.
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
			add_action( 'all_admin_notices', array( $this, 'output_header' ), 0 );
			add_action( 'woocommerce_admin_field_alg_wc_ppp_card_start', array( $this, 'output_card_start' ) );
			add_action( 'woocommerce_admin_field_alg_wc_ppp_card_end', array( $this, 'output_card_end' ) );
			add_action( 'woocommerce_admin_field_alg_wc_ppp_pro_card', array( $this, 'output_pro_card' ) );

			/**
			 * Runs after the settings sections are loaded.
			 *
			 * @since 3.0.0
			 */
			do_action( 'alg_wc_products_per_page_settings_loaded' );
		}

		/**
		 * Is it the plugin's settings tab?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public function is_plugin_tab() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			return (
				isset( $_GET['page'], $_GET['tab'] ) &&
				'wc-settings' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) &&
				$this->id === sanitize_text_field( wp_unslash( $_GET['tab'] ) )
			);
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Enqueue admin scripts.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $hook The current admin page hook.
		 */
		public function enqueue_admin_scripts( $hook ) {
			if ( 'woocommerce_page_wc-settings' !== $hook || ! $this->is_plugin_tab() ) {
				return;
			}

			// Styles.
			wp_enqueue_style(
				'alg-wc-products-per-page-admin',
				alg_wc_products_per_page()->plugin_url() . '/assets/css/alg-wc-products-per-page-admin.css',
				array(),
				alg_wc_products_per_page()->version . '.' . filemtime( alg_wc_products_per_page()->plugin_path() . '/assets/css/alg-wc-products-per-page-admin.css' ) // Caches must not serve an older file.
			);

			// Scripts.
			wp_register_script(
				'alg-wc-products-per-page-admin',
				false,
				array( 'jquery' ),
				alg_wc_products_per_page()->version,
				true
			);

			wp_enqueue_script( 'alg-wc-products-per-page-admin' );

			wp_add_inline_script(
				'alg-wc-products-per-page-admin',
				"jQuery( document ).ready( function () {
					jQuery( '.alg-wc-ppp-header nav' ).each( function () {
						var current = this.querySelector( '.current' );
						if ( current && this.scrollWidth > this.clientWidth ) {
							var a = this.getBoundingClientRect(), b = current.getBoundingClientRect();
							this.scrollLeft += b.left + b.width / 2 - a.left - a.width / 2;
						}
					} );
				} );"
			);
		}

		/**
		 * Output the bar at the top of the settings: logo, name, version, links and sections.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function output_header() {
			if ( ! $this->is_plugin_tab() ) {
				return;
			}
			global $current_section;

			$this->remove_library_title();

			$sections = $this->get_sections();
			$has_tabs = ( count( $sections ) > 1 );
			?>
			<?php // The second class is for the scroll script of the WPFactory admin menu library. ?>
			<div class="alg-wc-ppp-header wpfam-woocommerce-layout__header<?php echo ( $has_tabs ? ' has-tabs' : '' ); ?>">
				<div class="alg-wc-ppp-header__top">
					<img src="<?php echo esc_url( alg_wc_products_per_page()->plugin_url() . '/assets/images/icon.svg' ); ?>" alt="" width="40" height="40">
					<div class="alg-wc-ppp-header__name">
						<h1><?php esc_html_e( 'Number of Products per Page - Pagination Manager for WooCommerce', 'products-per-page-for-woocommerce' ); ?></h1>
						<span>
							<?php
							/* Translators: %s: Version number. */
							echo esc_html( sprintf( __( 'Version %s', 'products-per-page-for-woocommerce' ), alg_wc_products_per_page()->version ) );
							?>
						</span>
					</div>
					<div class="alg-wc-ppp-header__links">
						<a href="https://wpfactory.com/docs/products-per-page/" target="_blank"><?php esc_html_e( 'Documentation', 'products-per-page-for-woocommerce' ); ?></a>
						<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'products-per-page-for-woocommerce' ); ?></a>
					</div>
				</div>
				<?php if ( $has_tabs ) : ?>
					<nav class="alg-wc-ppp-header__tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'products-per-page-for-woocommerce' ); ?>">
						<?php foreach ( $sections as $id => $label ) : ?>
							<a href="<?php echo esc_url( $this->get_section_url( $id ) ); ?>"<?php echo ( (string) $id === (string) $current_section ? ' class="current" aria-current="page"' : '' ); ?>><?php echo esc_html( $label ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Get URL of a settings section.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $id Section ID.
		 *
		 * @return string
		 */
		public function get_section_url( $id ) {
			return admin_url( 'admin.php?page=wc-settings&tab=' . $this->id . '&section=' . sanitize_title( $id ) );
		}

		/**
		 * Remove the logo and title that the WPFactory admin menu library prints. For the plugin's settings tab only.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function remove_library_title() {
			global $wp_filter;
			if ( empty( $wp_filter['all_admin_notices'] ) ) {
				return;
			}
			foreach ( $wp_filter['all_admin_notices']->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $callback ) {
					$function = $callback['function'];
					if (
						is_array( $function ) &&
						is_a( $function[0], 'WPFactory\\WPFactory_Admin_Menu\\WC_Settings_Menu_Item_Swapper' ) &&
						'add_page_title' === $function[1]
					) {
						remove_action( 'all_admin_notices', $function, $priority );
					}
				}
			}
		}

		/**
		 * Output sections.
		 *
		 * The sections are tabs in the header.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @see Alg_WC_Settings_Products_Per_Page::output_header()
		 */
		public function output_sections() {}

		/**
		 * Output.
		 *
		 * Each settings section is printed as a card. The settings themselves are not changed.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function output() {
			global $current_section;

			$fields = array();
			foreach ( $this->get_settings() as $field ) {
				if ( 'title' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_ppp_card_start' );
				}
				$fields[] = $field;
				if ( 'sectionend' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_ppp_card_end' );
				}
			}

			// Pro version.
			$pro_box = apply_filters( 'alg_wc_products_per_page_settings', $this->get_pro_box_html() );
			if ( '' !== $pro_box ) {
				$fields = $this->add_pro_card( $fields, (string) $current_section );
			}

			echo '<div class="alg-wc-ppp' . ( '' !== $pro_box ? ' has-pro-box' : '' ) . '">';
			echo wp_kses_post( $pro_box );
			echo '<div class="alg-wc-ppp-main">';
			WC_Admin_Settings::output_fields( $fields );
			echo '</div></div>';
		}

		/**
		 * Output card start.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function output_card_start() {
			echo '<div class="alg-wc-ppp-card">';
		}

		/**
		 * Output card end.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function output_card_end() {
			echo '</div>';
		}

		/**
		 * Get URL of the Pro version.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function get_pro_url() {
			return 'https://wpfactory.com/item/products-per-page-woocommerce/';
		}

		/**
		 * Get "Do more with Pro" box HTML.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function get_pro_box_html() {
			$features = array(
				__( 'Other numbers on phones, for faster pages', 'products-per-page-for-woocommerce' ),
				__( 'Other numbers for a category, tag or brand', 'products-per-page-for-woocommerce' ),
				__( 'New products without reloading the page', 'products-per-page-for-woocommerce' ),
				__( 'A row of buttons or links in place of the dropdown', 'products-per-page-for-woocommerce' ),
				__( '"Products per Page" widget for the sidebar', 'products-per-page-for-woocommerce' ),
			);
			return '<div class="alg-wc-ppp-card alg-wc-ppp-pro-box">' .
				'<h2>' . esc_html__( 'Do more with Pro', 'products-per-page-for-woocommerce' ) . '</h2>' .
				'<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $features ) ) . '</li></ul>' .
				'<a class="button button-primary" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' . esc_html__( 'Get the Pro version', 'products-per-page-for-woocommerce' ) . '</a>' .
			'</div>';
		}

		/**
		 * Output a card that is only in the Pro version.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $field Field.
		 */
		public function output_pro_card( $field ) {
			?>
			<div class="alg-wc-ppp-card is-pro">
				<div class="alg-wc-ppp-pro-head">
					<div>
						<h2><?php echo esc_html( $field['title'] ); ?> <span class="alg-wc-ppp-pro-badge"><?php esc_html_e( 'Pro', 'products-per-page-for-woocommerce' ); ?></span></h2>
						<?php if ( '' !== $field['desc'] ) : ?>
							<p><?php echo esc_html( $field['desc'] ); ?></p>
						<?php endif; ?>
					</div>
					<a class="button" target="_blank" href="<?php echo esc_url( $this->get_pro_url() ); ?>"><?php esc_html_e( 'Unlock with Pro', 'products-per-page-for-woocommerce' ); ?></a>
				</div>
				<?php if ( ! empty( $field['rows'] ) ) : ?>
					<table class="form-table">
						<?php foreach ( $field['rows'] as $title => $desc ) : ?>
							<tr>
								<th scope="row" class="titledesc"><?php echo esc_html( $title ); ?></th>
								<td class="forminp forminp-checkbox"><label><input type="checkbox" disabled> <?php echo esc_html( $desc ); ?></label></td>
							</tr>
						<?php endforeach; ?>
					</table>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Add the card that shows what is in the Pro version. It has no fields to save.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array  $fields  Fields.
		 * @param string $section Section ID.
		 *
		 * @return array
		 */
		public function add_pro_card( $fields, $section ) {
			if ( '' !== $section ) {
				return $fields;
			}
			$card = array(
				'type'  => 'alg_wc_ppp_pro_card',
				'title' => __( 'More for your shoppers', 'products-per-page-for-woocommerce' ),
				'desc'  => __( 'For example, 8 products on a phone and 24 on a computer, or 48 in a category with small items.', 'products-per-page-for-woocommerce' ),
				'rows'  => array(
					__( 'Phones', 'products-per-page-for-woocommerce' ) => __( 'Own options and default number for phones.', 'products-per-page-for-woocommerce' ),
					__( 'Categories, tags and brands', 'products-per-page-for-woocommerce' ) => __( 'Own options and default number for each of them.', 'products-per-page-for-woocommerce' ),
					__( 'No page reload', 'products-per-page-for-woocommerce' ) => __( 'Show the new number of products without loading the page again.', 'products-per-page-for-woocommerce' ),
					__( 'Buttons or links', 'products-per-page-for-woocommerce' ) => __( 'Show the options in a row: 12, 24, 48.', 'products-per-page-for-woocommerce' ),
				),
			);

			$result = array();
			foreach ( $fields as $field ) {
				if ( 'title' === $field['type'] && $this->id . '__reset_options' === $field['id'] ) {
					$card_start = array_pop( $result );
					$result[]   = $card;
					$result[]   = $card_start;
				}
				$result[] = $field;
			}
			return $result;
		}

		/**
		 * Sanitize.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param mixed $value     The sanitized value.
		 * @param array $option    The option array.
		 * @param mixed $raw_value The raw value.
		 *
		 * @return mixed The sanitized value.
		 */
		public function alg_wc_ppp_sanitize( $value, $option, $raw_value ) {
			if ( ! empty( $option['alg_wc_ppp_sanitize'] ) ) {
				switch ( $option['alg_wc_ppp_sanitize'] ) {
					case 'textarea':
						return wp_kses_post( trim( $raw_value ) );
					default:
						$func = $option['alg_wc_ppp_sanitize'];
						return ( function_exists( $func ) ? $func( $raw_value ) : $value );
				}
			}
			return $value;
		}

		/**
		 * Get settings.
		 *
		 * @version 1.3.0
		 * @since   1.0.0
		 */
		public function get_settings() {
			global $current_section;
			$settings = apply_filters( 'woocommerce_get_settings_' . $this->id . '_' . $current_section, array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound

			/**
			 * Filters the settings of a section.
			 *
			 * @since 3.0.0
			 *
			 * @param array  $settings Settings.
			 * @param string $section  Section ID. Empty for "General".
			 */
			$settings = apply_filters( 'alg_wc_products_per_page_section_settings', $settings, (string) $current_section );

			return array_merge(
				$settings,
				array(
					array(
						'title' => __( 'Reset Settings', 'products-per-page-for-woocommerce' ),
						'type'  => 'title',
						'id'    => $this->id . '_' . $current_section . '_reset_options',
					),
					array(
						'title'    => __( 'Reset section settings', 'products-per-page-for-woocommerce' ),
						'desc'     => '<strong>' . __( 'Reset', 'products-per-page-for-woocommerce' ) . '</strong>',
						'desc_tip' => __( 'Check the box and save changes to reset.', 'products-per-page-for-woocommerce' ),
						'id'       => $this->id . '_' . $current_section . '_reset',
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => $this->id . '_' . $current_section . '_reset_options',
					),
				)
			);
		}

		/**
		 * Maybe reset settings.
		 *
		 * @version 1.3.0
		 * @since   1.1.0
		 */
		public function maybe_reset_settings() {
			global $current_section;
			if ( 'yes' === get_option( 'alg_wc_products_per_page_' . $current_section . '_reset', 'no' ) ) {
				foreach ( $this->get_settings() as $value ) {
					if ( isset( $value['id'] ) ) {
						$id = explode( '[', $value['id'] );
						delete_option( $id[0] );
					}
				}
				if ( method_exists( 'WC_Admin_Settings', 'add_message' ) ) {
					WC_Admin_Settings::add_message(
						__( 'Your settings have been reset.', 'products-per-page-for-woocommerce' )
					);
				} else {
					add_action( 'admin_notices', array( $this, 'admin_notice_settings_reset' ) );
				}
			}
		}

		/**
		 * Admin notice settings reset.
		 *
		 * @version 2.4.0
		 * @since   1.2.0
		 */
		public function admin_notice_settings_reset() {
			echo '<div class="notice notice-warning is-dismissible"><p><strong>' .
				esc_html__( 'Your settings have been reset.', 'products-per-page-for-woocommerce' ) .
			'</strong></p></div>';
		}

		/**
		 * Save settings.
		 *
		 * @version 1.1.0
		 * @since   1.1.0
		 */
		public function save() {
			parent::save();
			$this->maybe_reset_settings();
		}
	}

endif;

return new Alg_WC_Settings_Products_Per_Page();
