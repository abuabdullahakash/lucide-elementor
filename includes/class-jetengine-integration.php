<?php
/**
 * JetEngine Iconpicker Integration.
 *
 * @package Lucide_Elementor_Addon
 */

namespace Lucide_Elementor_Addon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JetEngine_Integration {

	/**
	 * Request-scoped cache for parsed Lucide icon slugs.
	 *
	 * @var array|null
	 */
	private static $cached_icons = null;

	public function __construct() {
		// Priority 20 replaces JetEngine's Elementor wrapper lookup cleanly and prevents duplicates.
		add_filter( 'jet-engine/icons-manager/icons-data', [ $this, 'register_lucide_library' ], 20 );
	}

	/**
	 * Register Lucide Icons in JetEngine's Iconpicker Icon Library registry.
	 *
	 * @param mixed $icons_data Registered JetEngine icon libraries.
	 * @return array
	 */
	public function register_lucide_library( $icons_data ) {
		if ( ! is_array( $icons_data ) ) {
			$icons_data = [];
		}

		$icons_data['lucide_icons'] = [
			'name'         => 'lucide-icons',
			'label'        => esc_html__( 'Lucide Icons', 'lucide-elementor' ),
			'icon_base'    => 'lucide',
			'icon_prefix'  => 'icon-',
			'icon_css'     => esc_url_raw( plugins_url( 'assets/lucide.css', LUCIDE_ELEMENTOR_FILE ) ),
			'icon_depends' => [],
			'icons'        => [ $this, 'get_icons_list' ],
			'version'      => LUCIDE_ELEMENTOR_LUCIDE_VERSION,
		];

		return $icons_data;
	}

	/**
	 * Lazy-load and strictly validate Lucide icon slugs from bundled JSON.
	 *
	 * @return array
	 */
	public function get_icons_list() {
		if ( is_array( self::$cached_icons ) ) {
			return self::$cached_icons;
		}

		$json_path = plugin_dir_path( LUCIDE_ELEMENTOR_FILE ) . 'assets/lucide.json';
		if ( ! file_exists( $json_path ) || ! is_readable( $json_path ) ) {
			self::$cached_icons = [];
			return [];
		}

		$raw = file_get_contents( $json_path );
		if ( false === $raw ) {
			self::$cached_icons = [];
			return [];
		}

		$decoded = json_decode( $raw, true );
		if ( ! is_array( $decoded ) || empty( $decoded['icons'] ) || ! is_array( $decoded['icons'] ) ) {
			self::$cached_icons = [];
			return [];
		}

		$validated = array_values(
			array_filter(
				$decoded['icons'],
				static function ( $slug ) {
					return is_string( $slug ) && 1 === preg_match( '/^[a-z0-9-]+$/', $slug );
				}
			)
		);

		self::$cached_icons = $validated;
		return self::$cached_icons;
	}
}

new JetEngine_Integration();
