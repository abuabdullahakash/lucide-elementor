<?php
/**
 * Plugin Main Class File.
 *
 * @package Lucide_Elementor_Addon
 */

namespace Lucide_Elementor_Addon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {

	public function __construct() {
		$this->add_actions();
	}

	private function add_actions() {
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_filter( 'elementor/icons_manager/additional_tabs', [ $this, 'add_lucide_icons_tab' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'add_editor_styles' ] );
		add_action( 'elementor/element/icon/section_style_icon/before_section_end', [ $this, 'inject_icon_border_controls' ], 10, 2 );
	}

	public function inject_icon_border_controls( $element, $args ) {
		if ( ! is_object( $element ) || ! method_exists( $element, 'add_control' ) ) {
			return;
		}

		$element->add_control(
			'lucide_custom_border_width',
			[
				'label' => esc_html__( 'Custom Border Width', 'lucide-elementor' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-icon' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
				],
			]
		);

		$element->start_controls_tabs( 'lucide_custom_border_tabs' );

		$element->start_controls_tab(
			'lucide_custom_border_normal_tab',
			[ 'label' => esc_html__( 'Normal', 'lucide-elementor' ) ]
		);

		$element->add_control(
			'lucide_custom_border_color',
			[
				'label' => esc_html__( 'Border Color', 'lucide-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .elementor-icon' => 'border-color: {{VALUE}};',
				],
			]
		);

		$element->end_controls_tab();

		$element->start_controls_tab(
			'lucide_custom_border_hover_tab',
			[ 'label' => esc_html__( 'Hover', 'lucide-elementor' ) ]
		);

		$element->add_control(
			'lucide_custom_border_color_hover',
			[
				'label' => esc_html__( 'Border Color', 'lucide-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .elementor-icon:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$element->end_controls_tab();

		$element->end_controls_tabs();
	}

	public function add_editor_styles() {
		wp_enqueue_style(
			'lucide-elementor-editor-fix',
			plugins_url( 'assets/editor.css', LUCIDE_ELEMENTOR_FILE ),
			[],
			LUCIDE_ELEMENTOR_VERSION
		);
	}

	public function add_lucide_icons_tab( $tabs = [] ) {
		$tabs['lucide_icons'] = [
			'name'          => 'lucide_icons',
			'label'         => esc_html__( 'Lucide Icons', 'lucide-elementor' ),
			'url'           => plugins_url( 'assets/lucide.css', LUCIDE_ELEMENTOR_FILE ),
			'enqueue'       => [],
			'prefix'        => 'icon-',
			'displayPrefix' => 'lucide',
			'labelIcon'     => 'lucide icon-sparkles',
			'ver'           => LUCIDE_ELEMENTOR_LUCIDE_VERSION,
			'fetchJson'     => plugins_url( 'assets/lucide.json', LUCIDE_ELEMENTOR_FILE ),
			'native'        => false,
		];
		return $tabs;
	}

	public function register_widgets( $widgets_manager ) {
		require_once __DIR__ . '/../widgets/class-icon-widget.php';
		$widgets_manager->register( new \Lucide_Elementor_Addon\Widgets\Icon_Widget() );
	}
}

new Plugin();
