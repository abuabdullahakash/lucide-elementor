<?php
/**
 * Plugin Name:       Lucide Elementor Addon
 * Description:       Ultra-lightweight Lucide Icons (v1.89.0) integration for Elementor and JetEngine Iconpicker, plus a custom Elementor icon widget.
 * Version:           2.1.0
 * Requires at least: 5.8
 * Tested up to:      7.1
 * Requires PHP:      7.4
 * Author:            Abu Abdullah Akash
 * Author URI:        https://www.linkedin.com/in/akash-wpexpert
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lucide-elementor
 * Domain Path:       /languages
 *
 * Elementor tested up to: 3.28
 * Elementor Pro tested up to: 3.28
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUCIDE_ELEMENTOR_VERSION', '2.1.0' );
define( 'LUCIDE_ELEMENTOR_LUCIDE_VERSION', '1.89.0' );
define( 'LUCIDE_ELEMENTOR_FILE', __FILE__ );

final class Lucide_Elementor_Addon {

	const VERSION                   = '2.1.0';
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
	const MINIMUM_PHP_VERSION       = '7.4';

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		add_action( 'init', [ $this, 'load_textdomain' ] );
		add_action( 'plugins_loaded', [ $this, 'init' ], 20 );
	}

	public function load_textdomain() {
		load_plugin_textdomain(
			'lucide-elementor',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	public function init() {
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		$has_elementor = did_action( 'elementor/loaded' );
		$has_jetengine = class_exists( 'Jet_Engine' ) || function_exists( 'jet_engine' );

		if ( ! $has_elementor && ! $has_jetengine ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		if ( $has_elementor ) {
			if ( ! defined( 'ELEMENTOR_VERSION' ) || ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
				add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			} else {
				require_once __DIR__ . '/includes/class-plugin.php';
			}
		}

		if ( $has_jetengine ) {
			require_once __DIR__ . '/includes/class-jetengine-integration.php';
		}
	}

	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" or "%3$s" to be installed and activated.', 'lucide-elementor' ),
			'<strong>' . esc_html__( 'Lucide Elementor Addon', 'lucide-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'lucide-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'JetEngine', 'lucide-elementor' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
	}

	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'lucide-elementor' ),
			'<strong>' . esc_html__( 'Lucide Elementor Addon', 'lucide-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'lucide-elementor' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
	}

	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'lucide-elementor' ),
			'<strong>' . esc_html__( 'Lucide Elementor Addon', 'lucide-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'lucide-elementor' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
	}
}

Lucide_Elementor_Addon::instance();
