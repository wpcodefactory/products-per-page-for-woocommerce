<?php
/**
 * Products per Page for WooCommerce - Core Class
 *
 * @version 3.0.1
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Products_Per_Page
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Products_Per_Page_Core' ) ) :

	/**
	 * Alg_WC_Products_Per_Page_Core class.
	 *
	 * @version 3.0.0
	 * @since   1.0.0
	 */
	class Alg_WC_Products_Per_Page_Core {

		/**
		 * ID counter.
		 *
		 * @version 2.2.0
		 * @since   2.2.0
		 *
		 * @var int
		 */
		public $id_counter;

		/**
		 * Shortcode loop props.
		 *
		 * @version 2.2.0
		 * @since   2.2.0
		 *
		 * @var array
		 */
		public $shortcode_loop_props;

		/**
		 * Loop props of the last `[products paginate="true"]` on the page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @var array
		 */
		public $page_loop = array();

		/**
		 * Is the form for a `[products]` shortcode that is somewhere else on the page?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @var bool
		 */
		protected $use_page_loop = false;

		/**
		 * Forms that wait for the products of the page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @var array
		 */
		protected $waiting_forms = array();

		/**
		 * Number of the last waiting form.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @var int
		 */
		protected $waiting_forms_number = 0;

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 *
		 * @todo (dev) Remove `get_option( 'alg_products_per_page_position_priority', 40 )`.
		 * @todo (feature) Option to redirect to last page num (i.e., instead of `get_pagenum_link()`)?
		 * @todo (dev) Use `shortcode_atts_products` instead of `woocommerce_shortcode_products_query`?
		 */
		public function __construct() {
			if ( 'yes' === get_option( 'alg_wc_products_per_page_enabled', 'yes' ) ) {
				// Session.
				if ( 'yes' === get_option( 'alg_wc_products_per_page_session_enabled', 'yes' ) ) {
					add_action( 'init', array( $this, 'set_session' ) );
				}

				// Cookie.
				if ( 'yes' === get_option( 'alg_wc_products_per_page_cookie_enabled', 'yes' ) ) {
					add_action( 'init', array( $this, 'set_cookie' ) );
				}

				// Set products per page.
				add_filter( 'loop_shop_per_page', array( $this, 'set_products_per_page' ), PHP_INT_MAX );
				add_filter( 'jet-woo-builder/shortcodes/jet-woo-products/query-args', array( $this, 'set_products_per_page_query_arg' ), PHP_INT_MAX );
				if ( 'yes' === get_option( 'alg_wc_products_per_page_wc_shortcode', 'yes' ) ) {
					add_filter( 'woocommerce_shortcode_products_query', array( $this, 'set_wc_shortcode_query_arg' ), PHP_INT_MAX, 2 );
					add_filter( 'woocommerce_shortcode_products_query_results', array( $this, 'save_wc_shortcode_results' ), PHP_INT_MAX, 2 );
				}

				// Frontend.
				$positions  = (array) get_option( 'alg_products_per_page_position', array( 'woocommerce_before_shop_loop' ) );
				$priorities = (array) get_option( 'alg_wc_products_per_page_position_priorities', array() );
				foreach ( $positions as $position ) {
					$priority = ( $priorities[ $position ] ?? get_option( 'alg_products_per_page_position_priority', 40 ) );
					add_action( $position, array( $this, 'add_products_per_page_form' ), $priority );
				}
				$custom_positions = get_option( 'alg_wc_products_per_page_position_custom', '' );
				if ( '' !== $custom_positions ) {
					$custom_positions = array_filter( $this->get_lines( $custom_positions ), 'strlen' );
					foreach ( $custom_positions as $position ) {
						$position = array_map( 'trim', explode( '|', $position ) );
						$priority = ( $position[1] ?? get_option( 'alg_products_per_page_position_priority', 40 ) );
						add_action( $position[0], array( $this, 'add_products_per_page_form' ), $priority );
					}
				}
				if (
					in_array( 'alg_wc_products_per_page_before_pagination', $positions, true ) ||
					in_array( 'alg_wc_products_per_page_after_pagination', $positions, true )
				) {
					add_filter( 'wc_get_template', array( $this, 'replace_pagination_template' ), PHP_INT_MAX, 2 );
				}

				// Shortcodes.
				add_shortcode( 'alg_wc_products_per_page', array( $this, 'form_shortcode' ) );
				add_shortcode( 'alg_wc_ppp_form', array( $this, 'form_shortcode' ) );
				add_shortcode( 'alg_wc_ppp_translate', array( $this, 'language_shortcode' ) );
				add_filter( 'the_content', array( $this, 'output_waiting_forms' ), 12 ); // After the shortcodes.
			}
		}

		/**
		 * Is it a store that started with version 3.0.0 or later?
		 *
		 * Stores with older settings keep the old behavior, unless they change it.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public static function is_new_store() {
			return ( '' !== get_option( 'alg_wc_products_per_page_first_version', '' ) );
		}

		/**
		 * Get default value of a setting.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $id Setting.
		 *
		 * @return mixed
		 */
		public static function get_setting_default( $id ) {
			$is_new = self::is_new_store();
			switch ( $id ) {
				case 'template':
					return (
						$is_new ?
						/* Translators: %dropdown%: Placeholder, do not translate. */
						__( 'Products per page %dropdown%', 'products-per-page-for-woocommerce' ) : // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
						__( 'Products <strong>%from% - %to%</strong> from <strong>%total%</strong>. Products on page %dropdown%', 'products-per-page-for-woocommerce' ) // phpcs:ignore WordPress.WP.I18n.UnorderedPlaceholdersText, WordPress.WP.I18n.MissingTranslatorsComment
					);
				case 'form_method':
					return ( $is_new ? 'GET' : 'POST' );
				case 'number':
					return ( $is_new ? self::get_store_number() : 10 );
				case 'select_options':
					if ( ! $is_new ) {
						return implode( PHP_EOL, array( '10|10', '25|25', '50|50', '100|100', 'All|-1' ) );
					}
					$number = self::get_store_number();
					$lines  = array();
					foreach ( array( 1, 2, 4 ) as $times ) {
						$lines[] = ( $number * $times ) . '|' . ( $number * $times );
					}
					return implode( PHP_EOL, $lines );
				case 'scopes_match':
					return ( $is_new ? 'any' : 'all' );
				default: // `listed_only`, `hide_small`, `paginated_only`.
					return ( $is_new ? 'yes' : 'no' );
			}
		}

		/**
		 * Get number of products per page of the store: columns x rows.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return int
		 */
		public static function get_store_number() {
			$number = (
				function_exists( 'wc_get_default_products_per_row' ) && function_exists( 'wc_get_default_product_rows_per_page' ) ?
				wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() :
				0
			);
			return ( $number > 0 ? $number : 16 );
		}

		/**
		 * Get lines of a text.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $text Text.
		 *
		 * @return array
		 */
		public function get_lines( $text ) {
			return array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) );
		}

		/**
		 * Get allowed form HTML.
		 *
		 * @version 3.0.0
		 * @since   2.5.0
		 */
		public function get_allowed_form_html() {
			$allowed_html = array(
				'form'   => array(
					'action'         => true,
					'accept'         => true,
					'accept-charset' => true,
					'enctype'        => true,
					'method'         => true,
					'name'           => true,
					'target'         => true,
					'class'          => true,
				),
				'input'  => array(
					'type'     => true,
					'id'       => true,
					'name'     => true,
					'class'    => true,
					'style'    => true,
					'value'    => true,
					'onchange' => true,
					'checked'  => true,
				),
				'select' => array(
					'id'         => true,
					'name'       => true,
					'class'      => true,
					'style'      => true,
					'onchange'   => true,
					'aria-label' => true,
				),
				'option' => array(
					'value'    => true,
					'selected' => true,
				),
			);
			return array_merge(
				wp_kses_allowed_html( 'post' ),
				$allowed_html
			);
		}

		/**
		 * Clean the form HTML, and add the button for browsers without JavaScript.
		 *
		 * The button is added last, because `wp_kses()` cuts the HTML at a `noscript` tag.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $html Form HTML.
		 *
		 * @return string
		 */
		public function clean_form( $html ) {
			return str_replace(
				'{alg_wc_ppp_apply}',
				'<noscript><button type="submit">' . esc_html__( 'Apply', 'products-per-page-for-woocommerce' ) . '</button></noscript>',
				wp_kses( $html, $this->get_allowed_form_html() )
			);
		}

		/**
		 * Replace pagination template.
		 *
		 * @version 2.1.1
		 * @since   2.0.0
		 *
		 * @param string $located       The located template.
		 * @param string $template_name The template name.
		 *
		 * @return string The template to use.
		 *
		 * @todo (feature) `loop/result-count.php`.
		 * @todo (feature) `loop/orderby.php`.
		 * @todo (dev) Check "Product Filters for WooCommerce" plugin filters (i.e., instead of overriding the pagination template)?
		 */
		public function replace_pagination_template( $located, $template_name ) {
			return (
				(
					'loop/pagination.php' === $template_name &&
					apply_filters( 'alg_wc_products_per_page_replace_pagination_template', true )
				) ?
				alg_wc_products_per_page()->plugin_path() . '/includes/templates/loop/pagination.php' :
				$located
			);
		}

		/**
		 * Language shortcode.
		 *
		 * @version 2.6.0
		 * @since   1.3.2
		 *
		 * @param array  $atts    Shortcode attributes.
		 * @param string $content Shortcode content.
		 *
		 * @return string
		 */
		public function language_shortcode( $atts, $content = '' ) {
			// E.g.: `[alg_wc_ppp_translate lang="EN,DE" lang_text="Text for EN & DE" not_lang_text="Text for other languages"]`.
			if (
				isset( $atts['lang_text'], $atts['not_lang_text'] ) &&
				! empty( $atts['lang'] )
			) {
				return (
					(
						! defined( 'ICL_LANGUAGE_CODE' ) ||
						! in_array(
							strtolower( ICL_LANGUAGE_CODE ),
							array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ),
							true
						)
					) ?
					wp_kses_post( $atts['not_lang_text'] ) :
					wp_kses_post( $atts['lang_text'] )
				);
			}

			// E.g.: `[alg_wc_ppp_translate lang="EN,DE"]Text for EN & DE[/alg_wc_ppp_translate][alg_wc_ppp_translate not_lang="EN,DE"]Text for other languages[/alg_wc_ppp_translate]`.
			return (
				(
					(
						! empty( $atts['lang'] ) &&
						(
							! defined( 'ICL_LANGUAGE_CODE' ) ||
							! in_array(
								strtolower( ICL_LANGUAGE_CODE ),
								array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ),
								true
							)
						)
					) ||
					(
						! empty( $atts['not_lang'] ) &&
						(
							defined( 'ICL_LANGUAGE_CODE' ) &&
							in_array(
								strtolower( ICL_LANGUAGE_CODE ),
								array_map( 'trim', explode( ',', strtolower( $atts['not_lang'] ) ) ),
								true
							)
						)
					)
				) ?
				'' :
				wp_kses_post( $content )
			);
		}

		/**
		 * Form shortcode.
		 *
		 * @version 3.0.1
		 * @since   1.5.0
		 *
		 * @param array  $atts    Shortcode attributes.
		 * @param string $content Shortcode content.
		 *
		 * @return string
		 *
		 * @todo (feature) Add `select_options` and `form_method` atts?
		 */
		public function form_shortcode( $atts, $content = '' ) {
			$default_atts = array(
				'template'     => get_option( 'alg_products_per_page_text', self::get_setting_default( 'template' ) ),
				'select_class' => get_option( 'alg_wc_products_per_page_select_class', 'sortby rounded_corners_class' ),
				'select_style' => get_option( 'alg_wc_products_per_page_select_style', '' ),
				'before_html'  => get_option( 'alg_wc_products_per_page_before_html', '<div class="clearfix"></div><div>' ),
				'after_html'   => get_option( 'alg_wc_products_per_page_after_html', '</div>' ),
				'radio_glue'   => get_option( 'alg_wc_products_per_page_radio_glue', ' ' ),
			);

			$html_atts = array_intersect( array( 'template', 'before_html', 'after_html', 'radio_glue' ), array_keys( (array) $atts ) );

			$atts = shortcode_atts( $default_atts, $atts, 'alg_wc_ppp_form' );

			$atts['template']    = str_replace( array( '{', '}' ), array( '[', ']' ), $atts['template'] );
			$atts['before_html'] = str_replace( array( '{', '}' ), array( '[', ']' ), $atts['before_html'] );
			$atts['after_html']  = str_replace( array( '{', '}' ), array( '[', ']' ), $atts['after_html'] );

			// Text from the post. WordPress before 7.1.5 can turn it into HTML after the post is saved.
			foreach ( $html_atts as $key ) {
				$atts[ $key ] = wp_kses_post( $atts[ $key ] );
			}

			if ( '' !== $content ) {
				$atts['template'] = $content;
			}

			$args = array_merge(
				$atts,
				array(
					'form_method'    => get_option( 'alg_wc_products_per_page_form_method', self::get_setting_default( 'form_method' ) ),
					'select_options' => get_option( 'alg_products_per_page_select_options', self::get_setting_default( 'select_options' ) ),
				)
			);

			if ( ! woocommerce_products_will_display() ) {
				// Not a shop page. It can be for a `[products paginate="true"]` before or after it.
				if ( doing_filter( 'the_content' ) ) {
					$token                         = '<!--alg-wc-ppp-form-' . ( ++$this->waiting_forms_number ) . '-->';
					$this->waiting_forms[ $token ] = $args;
					return $token;
				}
				return $this->get_page_loop_form( $args );
			}

			return $this->clean_form( $this->get_products_per_page_form( $args ) );
		}

		/**
		 * Get form for the `[products paginate="true"]` of the page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $args Form arguments.
		 *
		 * @return string
		 */
		public function get_page_loop_form( $args ) {
			if ( empty( $this->page_loop['total'] ) ) {
				return '';
			}
			$this->use_page_loop = true;
			$form                = $this->get_products_per_page_form( array_merge( $args, array( 'do_check_for_products' => false ) ) );
			$this->use_page_loop = false;
			return $this->clean_form( $form );
		}

		/**
		 * Output the forms that waited for the products of the page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $content Content.
		 *
		 * @return string
		 */
		public function output_waiting_forms( $content ) {
			foreach ( $this->waiting_forms as $token => $args ) {
				if ( false !== strpos( $content, $token ) ) {
					$content = str_replace( $token, $this->get_page_loop_form( $args ), $content );
					unset( $this->waiting_forms[ $token ] );
				}
			}
			return $content;
		}

		/**
		 * Get ID suffix.
		 *
		 * @version 1.5.0
		 * @since   1.5.0
		 */
		public function get_id_suffix() {
			if ( ! isset( $this->id_counter ) ) {
				$this->id_counter = 0;
			}
			++$this->id_counter;
			return ( $this->id_counter > 1 ? '_' . $this->id_counter : '' );
		}

		/**
		 * Save WC shortcode results.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param object $results   Query results.
		 * @param object $shortcode Shortcode.
		 *
		 * @return object
		 *
		 * @todo (dev) Do we really need this?
		 */
		public function save_wc_shortcode_results( $results, $shortcode = null ) {
			$attributes = ( is_object( $shortcode ) && method_exists( $shortcode, 'get_attributes' ) ? $shortcode->get_attributes() : array() );
			if ( ! empty( $attributes['paginate'] ) && wc_string_to_bool( $attributes['paginate'] ) && isset( $results->per_page ) ) {
				$this->page_loop = array(
					'per_page'     => $results->per_page,
					'current_page' => $results->current_page,
					'total'        => $results->total,
				);
			}

			$this->shortcode_loop_props['post_count']   = ( ! empty( $results->ids ) && is_array( $results->ids ) ? count( $results->ids ) : 0 );
			$this->shortcode_loop_props['found_posts']  = ( ! empty( $results->total ) ? $results->total : 0 );
			$this->shortcode_loop_props['current_page'] = ( ! empty( $results->current_page ) ? $results->current_page : 1 );
			return $results;
		}

		/**
		 * Get loop prop.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string $prop The loop property to get.
		 * @param array  $args Additional arguments for certain properties.
		 *
		 * @todo (dev) Do we really need this so complex? Maybe `wc_get_loop_prop()` would be good enough?
		 */
		public function get_loop_prop( $prop, $args = array() ) {
			global $wp_query;
			if ( $this->use_page_loop && isset( $this->page_loop[ $prop ] ) ) {
				return $this->page_loop[ $prop ];
			}
			switch ( $prop ) {
				case 'per_page':
					$value = wc_get_loop_prop( 'per_page' );
					if ( '' !== $value ) {
						return $value;
					} else {
						return $this->get_products_per_page();
					}

				case 'current_page':
					$value = wc_get_loop_prop( 'current_page' );
					if ( '' !== $value ) {
						return $value;
					} elseif ( ! empty( $this->shortcode_loop_props['current_page'] ) ) {
						return $this->shortcode_loop_props['current_page'];
					} elseif ( ! empty( $_GET['product-page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						return absint( $_GET['product-page'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					} elseif ( 0 !== (int) ( $paged = get_query_var( 'paged' ) ) ) { // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.FoundInControlStructure, Generic.CodeAnalysis.AssignmentInCondition.Found
						return $paged;
					} else {
						return 1;
					}

				case 'total':
					$value = wc_get_loop_prop( 'total' );
					if ( '' !== $value ) {
						return $value;
					} elseif ( ! empty( $this->shortcode_loop_props['found_posts'] ) ) {
						return $this->shortcode_loop_props['found_posts'];
					} else {
						return $wp_query->found_posts;
					}

				case 'from':
					return ( $args['per_page'] * $args['current'] ) - $args['per_page'] + 1;

				case 'to':
					if ( -1 === (int) $args['per_page'] ) {
						return $args['total'];
					} elseif ( ! in_array( '', $args ) ) { // phpcs:ignore WordPress.PHP.StrictInArray.MissingTrueStrict
						return min( $args['total'], $args['per_page'] * $args['current'] );
					} else {
						$post_count = (
							! empty( $this->shortcode_loop_props['post_count'] ) ?
							$this->shortcode_loop_props['post_count'] :
							$wp_query->post_count
						);
						return ( $args['per_page'] * $args['current'] ) - $args['per_page'] + $post_count;
					}
			}

			return '';
		}

		/**
		 * Parse options.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string $raw_options Raw options string.
		 *
		 * @return array Parsed options.
		 */
		public function parse_options( $raw_options ) {
			$parsed_options = array();
			foreach ( $this->get_lines( $raw_options ) as $option ) {
				$option = array_map( 'trim', explode( '|', $option, 2 ) );
				if ( 2 === count( $option ) ) {
					$parsed_options[ intval( $option[1] ) ] = wc_clean( $option[0] );
				}
			}
			return $parsed_options;
		}

		/**
		 * Get options for the selector.
		 *
		 * The current number is added when it is not in the list, so the selector never shows a wrong number.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int    $per_page    Current products per page.
		 * @param string $raw_options Raw options string.
		 *
		 * @return array
		 */
		public function get_selector_options( $per_page, $raw_options ) {
			$options  = $this->parse_options( $raw_options );
			$per_page = (int) $per_page;
			if ( empty( $options ) || 0 === $per_page || isset( $options[ $per_page ] ) ) {
				return $options;
			}
			$title  = ( $per_page < 0 ? __( 'All', 'products-per-page-for-woocommerce' ) : (string) $per_page );
			$result = array();
			foreach ( $options as $value => $option_title ) {
				if ( ! isset( $result[ $per_page ] ) && $per_page > 0 && ( $value < 0 || $value > $per_page ) ) {
					$result[ $per_page ] = $title;
				}
				$result[ $value ] = $option_title;
			}
			if ( ! isset( $result[ $per_page ] ) ) {
				$result[ $per_page ] = $title;
			}
			return $result;
		}

		/**
		 * Get radio.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param int   $per_page Current products per page.
		 * @param array $args     Arguments for the radio input.
		 *
		 * @return string Radio input HTML.
		 *
		 * @todo (feature) `$args['radio_template']` (defaults to `%input%%label%`).
		 */
		public function get_radio( $per_page, $args ) {
			$fields    = array();
			$id_prefix = 'alg_wc_products_per_page' . $this->get_id_suffix();
			foreach ( $this->get_selector_options( $per_page, $args['select_options'] ) as $value => $title ) {
				$id       = $id_prefix . '_' . ( $value < 0 ? 'all' : $value );
				$fields[] = '<input' .
					' type="radio"' .
					' id="' . $id . '"' .
					' name="alg_wc_products_per_page"' .
					' class="' . esc_attr( $args['select_class'] ) . '"' .
					' style="' . esc_attr( $args['select_style'] ) . '"' .
					' value="' . $value . '"' .
					' onchange="this.form.submit()"' .
					checked( $per_page, $value, false ) . '>' .
				'<label for="' . $id . '">' . $title . '</label>';
			}
			return implode( $args['radio_glue'], $fields );
		}

		/**
		 * Get select.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param int   $per_page Current products per page.
		 * @param array $args     Arguments for the select input.
		 *
		 * @return string Select input HTML.
		 */
		public function get_select( $per_page, $args ) {
			$options = '';
			foreach ( $this->get_selector_options( $per_page, $args['select_options'] ) as $value => $title ) {
				$options .= '<option value="' . $value . '"' . selected( $per_page, $value, false ) . '>' . $title . '</option>';
			}
			return '<select' .
				' name="alg_wc_products_per_page"' .
				' id="alg_wc_products_per_page' . $this->get_id_suffix() . '"' .
				' class="' . esc_attr( $args['select_class'] ) . '"' .
				' style="' . esc_attr( $args['select_style'] ) . '"' .
				' aria-label="' . esc_attr__( 'Products per page', 'products-per-page-for-woocommerce' ) . '"' .
				' onchange="this.form.submit()">' .
					$options .
			'</select>';
		}

		/**
		 * Get hidden fields.
		 *
		 * @version 3.0.1
		 * @since   2.0.0
		 *
		 * @param string $form_method Form method.
		 *
		 * @return string Hidden fields HTML.
		 *
		 * @todo (dev) Pass all `$_POST` params?
		 */
		public function get_hidden_fields( $form_method ) {
			$fields = '';
			if ( 'GET' === $form_method && ! empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				foreach ( wp_unslash( $_GET ) as $name => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized and escaped in `get_hidden_field()`.
					if ( ! in_array( $name, array( 'alg_wc_products_per_page', 'product-page', 'paged', 'add-to-cart' ), true ) ) {
						$fields .= $this->get_hidden_field( $name, $value );
					}
				}
			}
			return $fields;
		}

		/**
		 * Get hidden field. A parameter with many values gets many fields.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $name  Name.
		 * @param mixed  $value Value.
		 *
		 * @return string
		 */
		public function get_hidden_field( $name, $value ) {
			if ( is_array( $value ) ) {
				$fields = '';
				foreach ( $value as $key => $item ) {
					$fields .= $this->get_hidden_field( $name . '[' . $key . ']', $item );
				}
				return $fields;
			}
			return '<input type="hidden" name="' . esc_attr( wc_clean( $name ) ) . '" value="' . esc_attr( wc_clean( $value ) ) . '">';
		}

		/**
		 * Get products per page form.
		 *
		 * @version 3.0.1
		 * @since   1.5.0
		 *
		 * @param array $args Form arguments.
		 *
		 * @return string Products per page form HTML.
		 *
		 * @todo (feature) Separate templates for "Showing the single result" and "Showing all %d results" (see `woocommerce/.../result-count.php`).
		 * @todo (feature) `select2`.
		 * @todo (feature) Customizable HTML `name` attribute, and maybe change the default value from `alg_wc_products_per_page` to `alg_wc_ppp`, or `products_per_page`, or `ppp`.
		 * @todo (feature) Customizable HTML `id` attribute.
		 * @todo (dev) Check for `wc_get_loop_prop( 'is_paginated' )` (see https://github.com/woocommerce/woocommerce/blob/5.7.0/includes/wc-template-functions.php#L1424)?
		 * @todo (dev) `get_pagenum_link()`?
		 * @todo (feature) `%radio%`: fontawesome instead of standard radio buttons (same for the `%checkboxes%` if/when implemented)?
		 * @todo (feature) `%checkboxes%` (similar to `%radio%`)?
		 * @todo (feature) `%buttons%` (similar to "page numbers")?
		 * @todo (feature) `get_option()` for `do_check_for_products`?
		 * @todo (feature) `get_option()` for `do_apply_shortcodes`?
		 * @todo (dev) `do_apply_shortcodes`: Apply it to `template` only?
		 */
		public function get_products_per_page_form( $args ) {
			// Args.
			$default_args = array(
				'template'              => self::get_setting_default( 'template' ),
				'select_class'          => 'sortby rounded_corners_class',
				'select_style'          => '',
				'form_method'           => 'POST',
				'before_html'           => '<div class="clearfix"></div><div>',
				'after_html'            => '</div>',
				'radio_glue'            => ' ',
				'select_options'        => self::get_setting_default( 'select_options' ),
				'do_check_for_products' => true,
				'do_apply_shortcodes'   => true,
			);
			$args         = array_replace( $default_args, $args );

			// Loop props.
			if ( $args['do_check_for_products'] && ! woocommerce_products_will_display() ) {
				return '';
			}

			// The selector has no effect here.
			if (
				! $this->check_scope() ||
				( 'yes' !== get_option( 'alg_wc_products_per_page_wc_shortcode', 'yes' ) && wc_get_loop_prop( 'is_shortcode' ) )
			) {
				return '';
			}

			// List for this page.
			$rule = $this->get_rule();
			if ( ! empty( $rule['select_options'] ) ) {
				$args['select_options'] = $rule['select_options'];
			}

			$per_page = $this->get_loop_prop( 'per_page' );
			$current  = $this->get_loop_prop( 'current_page' );
			$total    = $this->get_loop_prop( 'total' );

			// All products fit on the page with the smallest number.
			if ( 'yes' === get_option( 'alg_wc_products_per_page_hide_small', self::get_setting_default( 'hide_small' ) ) ) {
				$numbers = array_filter(
					array_keys( $this->parse_options( $args['select_options'] ) ),
					function ( $number ) {
						return ( $number > 0 );
					}
				);
				if ( $numbers && $total <= min( $numbers ) ) {
					return '';
				}
			}

			// Placeholders.
			$placeholders                  = array(
				'%from%'     => $this->get_loop_prop(
					'from',
					array(
						'per_page' => $per_page,
						'current'  => $current,
					)
				),
				'%to%'       => $this->get_loop_prop(
					'to',
					array(
						'per_page' => $per_page,
						'current'  => $current,
						'total'    => $total,
					)
				),
				'%total%'    => $total,
				'%dropdown%' => $this->get_select( $per_page, $args ),
				'%radio%'    => $this->get_radio( $per_page, $args ),
			);
			$placeholders['%select_form%'] = $placeholders['%dropdown%']; // deprecated `%select_form%`.

			/**
			 * Filters the placeholders of the template.
			 *
			 * @since 3.0.0
			 *
			 * @param array $placeholders Placeholders and their HTML.
			 * @param array $options      Numbers and their titles.
			 * @param int   $per_page     Current number.
			 * @param array $args         Form arguments.
			 */
			$placeholders = apply_filters( 'alg_wc_products_per_page_placeholders', $placeholders, $this->get_selector_options( $per_page, $args['select_options'] ), (int) $per_page, $args );

			// Apply shortcodes in the `template` (e.g., `[alg_wc_ppp_translate]`).
			$args['template'] = do_shortcode( $args['template'] );

			// Final HTML.
			$content = str_replace( array_keys( $placeholders ), $placeholders, $args['template'] );
			$html    = $args['before_html'] . '{alg_wc_ppp_form_start}' . $content . '{alg_wc_ppp_form_end}' . $args['after_html'];
			if ( $args['do_apply_shortcodes'] ) {
				$html = do_shortcode( $html );
			}

			// The address of the page is added after the shortcodes, so text from the address never runs as a shortcode.
			// Without `add-to-cart`, or the product would be added to the cart again.
			$action = remove_query_arg( array( 'product-page', 'add-to-cart' ), get_pagenum_link( 1, false ) );
			return str_replace(
				array( '{alg_wc_ppp_form_start}', '{alg_wc_ppp_form_end}' ),
				array(
					'<form action="' . esc_url( $action ) . '" method="' . esc_attr( $args['form_method'] ) . '" class="alg-wc-products-per-page-form">',
					'{alg_wc_ppp_apply}' .
						$this->get_hidden_fields( $args['form_method'] ) .
					'</form>',
				),
				$html
			);
		}

		/**
		 * Add products per page form.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 */
		public function add_products_per_page_form() {
			$products_per_page_form = $this->get_products_per_page_form(
				array(
					'template'       => wp_kses_post(
						get_option( 'alg_products_per_page_text', self::get_setting_default( 'template' ) )
					),
					'select_class'   => esc_attr( get_option( 'alg_wc_products_per_page_select_class', 'sortby rounded_corners_class' ) ),
					'select_style'   => esc_attr( get_option( 'alg_wc_products_per_page_select_style', '' ) ),
					'form_method'    => esc_attr( get_option( 'alg_wc_products_per_page_form_method', self::get_setting_default( 'form_method' ) ) ),
					'before_html'    => wp_kses_post( get_option( 'alg_wc_products_per_page_before_html', '<div class="clearfix"></div><div>' ) ),
					'after_html'     => wp_kses_post( get_option( 'alg_wc_products_per_page_after_html', '</div>' ) ),
					'radio_glue'     => wp_kses_post( get_option( 'alg_wc_products_per_page_radio_glue', ' ' ) ),
					'select_options' => esc_html(
						get_option( 'alg_products_per_page_select_options', self::get_setting_default( 'select_options' ) )
					),
				)
			);
			echo $this->clean_form( $products_per_page_form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with `wp_kses()` in the function.
		}

		/**
		 * Set cookie.
		 *
		 * @version 3.0.0
		 * @since   1.2.0
		 */
		public function set_cookie() {
			if ( ! isset( $_REQUEST['alg_wc_products_per_page'] ) || headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}

			// Versions before 3.0.0 saved the cookie with a domain. Without this the shopper has two cookies, and the old one can win.
			$server_name = ( isset( $_SERVER['SERVER_NAME'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_NAME'] ) ) : '' );
			if ( isset( $_COOKIE['alg_wc_products_per_page'] ) && '' !== $server_name ) {
				setcookie( 'alg_wc_products_per_page', '', time() - YEAR_IN_SECONDS, '/', $server_name );
			}

			$seconds = (int) get_option( 'alg_wc_products_per_page_cookie_sec', 1209600 );
			setcookie(
				'alg_wc_products_per_page',
				(string) intval( $_REQUEST['alg_wc_products_per_page'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				array(
					'expires'  => time() + ( $seconds > 0 ? $seconds : 1209600 ),
					'path'     => '/',
					'secure'   => is_ssl(),
					'samesite' => 'Lax',
				)
			);
		}

		/**
		 * Set session.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function set_session() {
			if (
				isset( $_REQUEST['alg_wc_products_per_page'] ) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				! empty( WC()->session )
			) {
				if (
					! WC()->session->has_session() &&
					'yes' === get_option( 'alg_wc_products_per_page_session_force_start', 'yes' )
				) {
					WC()->session->set_customer_session_cookie( true );
				}
				WC()->session->set(
					'alg_wc_products_per_page',
					intval( $_REQUEST['alg_wc_products_per_page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				);
			}
		}

		/**
		 * Get scope functions.
		 *
		 * @version 2.5.6
		 * @since   2.5.6
		 */
		public static function get_scope_functions() {
			return array(
				'is_product_category' => __( 'Product category', 'products-per-page-for-woocommerce' ),
				'is_product_tag'      => __( 'Product tag', 'products-per-page-for-woocommerce' ),
				'is_product_taxonomy' => __( 'Product taxonomy', 'products-per-page-for-woocommerce' ),
				'is_shop'             => __( 'Shop', 'products-per-page-for-woocommerce' ),
				'is_archive'          => __( 'Archive', 'products-per-page-for-woocommerce' ),
				'is_home'             => __( 'Home', 'products-per-page-for-woocommerce' ),
				'is_front_page'       => __( 'Front page', 'products-per-page-for-woocommerce' ),
				'is_single'           => __( 'Single', 'products-per-page-for-woocommerce' ),
				'is_singular'         => __( 'Singular', 'products-per-page-for-woocommerce' ),
			);
		}

		/**
		 * Check scope.
		 *
		 * @version 3.0.0
		 * @since   2.1.0
		 */
		public function check_scope() {
			$scopes  = get_option( 'alg_wc_products_per_page_scopes', array() );
			$require = $this->get_scope_results( $scopes['require'] ?? array() );
			$exclude = $this->get_scope_results( $scopes['exclude'] ?? array() );

			if ( in_array( true, $exclude, true ) ) {
				return false;
			}

			if ( empty( $require ) ) {
				return true;
			}

			return (
				'any' === get_option( 'alg_wc_products_per_page_scopes_match', self::get_setting_default( 'scopes_match' ) ) ?
				in_array( true, $require, true ) :
				! in_array( false, $require, true )
			);
		}

		/**
		 * Check each function of a scope.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $functions Functions.
		 *
		 * @return array
		 */
		public function get_scope_results( $functions ) {
			$results = array();
			$allowed = array_keys( self::get_scope_functions() );
			foreach ( (array) $functions as $function ) {
				if ( in_array( $function, $allowed, true ) && function_exists( $function ) ) {
					$results[] = (bool) $function();
				}
			}
			return $results;
		}

		/**
		 * Set products per page.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param int $products_per_page Current products per page.
		 *
		 * @return int Modified products per page.
		 */
		public function set_products_per_page( $products_per_page ) {
			return ( $this->check_scope() ? $this->get_products_per_page() : $products_per_page );
		}

		/**
		 * Set products per page query arg.
		 *
		 * @version 2.1.0
		 * @since   1.6.0
		 *
		 * @param array $query_args Query arguments.
		 *
		 * @return array Modified query arguments.
		 */
		public function set_products_per_page_query_arg( $query_args ) {
			if ( $this->check_scope() ) {
				$query_args['posts_per_page'] = $this->get_products_per_page();
			}
			return $query_args;
		}

		/**
		 * Set products per page in the WooCommerce shortcodes, e.g., `[products]`.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $query_args Query arguments.
		 * @param array $attributes Shortcode attributes.
		 *
		 * @return array
		 */
		public function set_wc_shortcode_query_arg( $query_args, $attributes = array() ) {
			if ( 'yes' !== get_option( 'alg_wc_products_per_page_paginated_only', self::get_setting_default( 'paginated_only' ) ) ) {
				return $this->set_products_per_page_query_arg( $query_args );
			}

			// The shortcode keeps its own limit until the shopper picks a number.
			if ( ! empty( $attributes['paginate'] ) && wc_string_to_bool( $attributes['paginate'] ) && $this->check_scope() ) {
				$choice = $this->get_shopper_choice();
				if ( null !== $choice ) {
					$query_args['posts_per_page'] = $choice;
				}
			}
			return $query_args;
		}

		/**
		 * Get own list and default number of the current page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array Empty, or `select_options` (text) and `default` (number).
		 */
		public function get_rule() {
			/**
			 * Filters the list and the default number of the current page.
			 *
			 * @since 3.0.0
			 *
			 * @param array $rule Empty, or `select_options` (text, as in the settings) and `default` (number).
			 */
			return (array) apply_filters( 'alg_wc_products_per_page_rule', array() );
		}

		/**
		 * Get default number of the current page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return mixed
		 */
		public function get_default_number() {
			$rule = $this->get_rule();
			return ( ! empty( $rule['default'] ) ? $rule['default'] : get_option( 'alg_products_per_page_default', self::get_setting_default( 'number' ) ) );
		}

		/**
		 * Can the shopper use this number on the current page?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int $number Number.
		 *
		 * @return bool
		 */
		public function is_allowed_number( $number ) {
			$rule = $this->get_rule();
			if (
				empty( $rule['select_options'] ) &&
				'yes' !== get_option( 'alg_wc_products_per_page_listed_only', self::get_setting_default( 'listed_only' ) )
			) {
				return true;
			}
			$options = $this->parse_options(
				! empty( $rule['select_options'] ) ?
				$rule['select_options'] :
				get_option( 'alg_products_per_page_select_options', self::get_setting_default( 'select_options' ) )
			);
			return ( isset( $options[ $number ] ) || (int) $this->get_default_number() === $number );
		}

		/**
		 * Get number that the shopper picked.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return int|null
		 */
		public function get_shopper_choice() {
			$choices = array();
			if ( isset( $_REQUEST['alg_wc_products_per_page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$choices[] = intval( $_REQUEST['alg_wc_products_per_page'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
			if ( 'yes' === get_option( 'alg_wc_products_per_page_session_enabled', 'yes' ) && isset( WC()->session ) ) {
				$choices[] = intval( WC()->session->get( 'alg_wc_products_per_page' ) );
				if ( 0 === end( $choices ) ) {
					array_pop( $choices );
				}
			}
			if ( 'yes' === get_option( 'alg_wc_products_per_page_cookie_enabled', 'yes' ) && isset( $_COOKIE['alg_wc_products_per_page'] ) ) {
				$choices[] = intval( $_COOKIE['alg_wc_products_per_page'] );
			}
			foreach ( $choices as $choice ) {
				if ( $this->is_allowed_number( $choice ) ) {
					return $choice;
				}
			}
			return null;
		}

		/**
		 * Get products per page.
		 *
		 * @version 3.0.0
		 * @since   1.2.0
		 */
		public function get_products_per_page() {
			$choice = $this->get_shopper_choice();
			return ( null !== $choice ? $choice : $this->get_default_number() );
		}
	}

endif;

return new Alg_WC_Products_Per_Page_Core();
