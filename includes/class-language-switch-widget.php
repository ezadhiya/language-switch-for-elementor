<?php
namespace LSFE;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Language Switch" widget: buttons that show/hide page elements
 * based on CSS classes (e.g. lang-en / lang-zh).
 */
class Language_Switch_Widget extends Widget_Base {

	public function get_name() {
		return 'lsfe-language-switch';
	}

	public function get_title() {
		return esc_html__( 'Language Switch', 'lsfe' );
	}

	public function get_icon() {
		return 'eicon-globe';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'language', 'bahasa', 'bilingual', 'switch', 'toggle', 'lang', 'translate', '语言' );
	}

	public function get_script_depends() {
		return array( 'lsfe-core', 'lsfe-language-switch' );
	}

	public function get_style_depends() {
		return array( 'lsfe-language-switch' );
	}

	protected function register_controls() {

		/* ---------- CONTENT: languages ---------- */
		$this->start_controls_section(
			'section_languages',
			array(
				'label' => esc_html__( 'Languages', 'lsfe' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Button text', 'lsfe' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'EN',
			)
		);

		$repeater->add_control(
			'code',
			array(
				'label'       => esc_html__( 'Language code', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'en',
				'description' => esc_html__( 'Lowercase, no spaces, e.g. en, zh, ms. Used in links (?lang=zh).', 'lsfe' ),
			)
		);

		$repeater->add_control(
			'target_class',
			array(
				'label'       => esc_html__( 'Content class', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'lang-en',
				'description' => esc_html__( 'CSS class on this language\'s sections/elements, without the dot. Elements with other language classes are hidden.', 'lsfe' ),
			)
		);

		$repeater->add_control(
			'html_lang',
			array(
				'label'       => esc_html__( 'HTML lang code', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'en',
				'description' => esc_html__( 'For the <html lang> attribute, e.g. en, zh-Hans, zh-Hant, ms, id.', 'lsfe' ),
			)
		);

		$repeater->add_control(
			'tooltip',
			array(
				'label'       => esc_html__( 'Tooltip (optional)', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Shown on hover, e.g. English or 中文.', 'lsfe' ),
			)
		);

		$this->add_control(
			'languages',
			array(
				'label'       => esc_html__( 'Language list', 'lsfe' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}} — {{{ code }}}',
				'default'     => array(
					array(
						'label'        => 'EN',
						'code'         => 'en',
						'target_class' => 'lang-en',
						'html_lang'    => 'en',
						'tooltip'      => 'English',
					),
					array(
						'label'        => '中文',
						'code'         => 'zh',
						'target_class' => 'lang-zh',
						'html_lang'    => 'zh-Hans',
						'tooltip'      => '中文',
					),
				),
			)
		);

		$this->end_controls_section();

		/* ---------- CONTENT: behaviour ---------- */
		$this->start_controls_section(
			'section_behavior',
			array(
				'label' => esc_html__( 'Settings', 'lsfe' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'default_lang',
			array(
				'label'       => esc_html__( 'Default language', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'en',
				'description' => esc_html__( 'Use one of the language codes above.', 'lsfe' ),
			)
		);

		$this->add_control(
			'remember',
			array(
				'label'        => esc_html__( 'Remember visitor choice', 'lsfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'The last chosen language is reused on other pages and return visits.', 'lsfe' ),
			)
		);

		$this->add_control(
			'url_param_enable',
			array(
				'label'        => esc_html__( 'Read language from URL', 'lsfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'url_param',
			array(
				'label'       => esc_html__( 'Parameter name', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'lang',
				'description' => esc_html__( 'Example: site.com/?lang=zh opens the page in zh.', 'lsfe' ),
				'condition'   => array( 'url_param_enable' => 'yes' ),
			)
		);

		$this->add_control(
			'update_url',
			array(
				'label'        => esc_html__( 'Update URL on switch', 'lsfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'The address bar updates, so shared links open in the same language.', 'lsfe' ),
				'condition'    => array( 'url_param_enable' => 'yes' ),
			)
		);

		$this->add_control(
			'set_html_lang',
			array(
				'label'        => esc_html__( 'Update <html lang> attribute', 'lsfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Helps browsers pick the right fonts and screen readers pronounce text correctly.', 'lsfe' ),
			)
		);

		$this->add_control(
			'apply_in_editor',
			array(
				'label'        => esc_html__( 'Apply in editor', 'lsfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'When off, all languages stay visible in the Elementor editor for easy editing.', 'lsfe' ),
			)
		);

		$this->add_control(
			'group_label',
			array(
				'label'       => esc_html__( 'Accessible label', 'lsfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Language / 语言',
				'description' => esc_html__( 'Announced by screen readers for this button group.', 'lsfe' ),
			)
		);

		$this->end_controls_section();

		/* ---------- STYLE: container ---------- */
		$this->start_controls_section(
			'section_style_wrap',
			array(
				'label' => esc_html__( 'Container', 'lsfe' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'lsfe' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'lsfe' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'lsfe' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'lsfe' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}}' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'wrap_bg',
			array(
				'label'     => esc_html__( 'Background color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .lsfe' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrap_padding',
			array(
				'label'      => esc_html__( 'Padding', 'lsfe' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Button gap', 'lsfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'wrap_border',
				'selector' => '{{WRAPPER}} .lsfe',
			)
		);

		$this->add_responsive_control(
			'wrap_radius',
			array(
				'label'      => esc_html__( 'Border radius', 'lsfe' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'wrap_shadow',
				'selector' => '{{WRAPPER}} .lsfe',
			)
		);

		$this->end_controls_section();

		/* ---------- STYLE: buttons ---------- */
		$this->start_controls_section(
			'section_style_btn',
			array(
				'label' => esc_html__( 'Buttons', 'lsfe' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .lsfe .lsfe-btn',
			)
		);

		$this->add_responsive_control(
			'btn_padding',
			array(
				'label'      => esc_html__( 'Padding', 'lsfe' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe .lsfe-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_min_width',
			array(
				'label'      => esc_html__( 'Min width', 'lsfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe .lsfe-btn' => 'min-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_min_height',
			array(
				'label'      => esc_html__( 'Min height', 'lsfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe .lsfe-btn' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => esc_html__( 'Border radius', 'lsfe' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe .lsfe-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'btn_tabs' );

		// Normal
		$this->start_controls_tab( 'btn_tab_normal', array( 'label' => esc_html__( 'Normal', 'lsfe' ) ) );
		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Text color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Background color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab( 'btn_tab_hover', array( 'label' => esc_html__( 'Hover', 'lsfe' ) ) );
		$this->add_control(
			'btn_color_hover',
			array(
				'label'     => esc_html__( 'Text color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn:hover, {{WRAPPER}} .lsfe .lsfe-btn:focus' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'btn_bg_hover',
			array(
				'label'     => esc_html__( 'Background color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn:hover, {{WRAPPER}} .lsfe .lsfe-btn:focus' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		// Active
		$this->start_controls_tab( 'btn_tab_active', array( 'label' => esc_html__( 'Active', 'lsfe' ) ) );
		$this->add_control(
			'btn_color_active',
			array(
				'label'     => esc_html__( 'Text color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn.is-active, {{WRAPPER}} .lsfe .lsfe-btn.is-active:hover, {{WRAPPER}} .lsfe .lsfe-btn.is-active:focus' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'btn_bg_active',
			array(
				'label'     => esc_html__( 'Background color', 'lsfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lsfe .lsfe-btn.is-active, {{WRAPPER}} .lsfe .lsfe-btn.is-active:hover, {{WRAPPER}} .lsfe .lsfe-btn.is-active:focus' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'btn_shadow_active',
				'selector' => '{{WRAPPER}} .lsfe .lsfe-btn.is-active',
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'btn_transition',
			array(
				'label'      => esc_html__( 'Transition duration (s)', 'lsfe' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'before',
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1,
						'step' => 0.05,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .lsfe .lsfe-btn' => 'transition-duration: {{SIZE}}s;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Core JS source, inlined so the language is applied before content paints.
	 */
	private static function core_js() {
		static $js = null;
		if ( null === $js ) {
			$file = LSFE_PATH . 'assets/js/lsfe-core.js';
			$js   = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
		return $js;
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$langs = array();

		foreach ( (array) ( $s['languages'] ?? array() ) as $item ) {
			$code = sanitize_key( $item['code'] ?? '' );
			if ( '' === $code ) {
				continue;
			}
			$langs[] = array(
				'code'    => $code,
				'label'   => (string) ( $item['label'] ?? $code ),
				'cls'     => sanitize_html_class( $item['target_class'] ?? '' ),
				'html'    => preg_replace( '/[^A-Za-z0-9-]/', '', (string) ( $item['html_lang'] ?? '' ) ),
				'tooltip' => (string) ( $item['tooltip'] ?? '' ),
			);
		}

		if ( empty( $langs ) ) {
			return;
		}

		$codes   = wp_list_pluck( $langs, 'code' );
		$default = sanitize_key( $s['default_lang'] ?? '' );
		if ( ! in_array( $default, $codes, true ) ) {
			$default = $codes[0];
		}

		$use_param = ( 'yes' === ( $s['url_param_enable'] ?? '' ) );

		$config = array(
			'langs'     => array_map(
				static function ( $l ) {
					return array(
						'code' => $l['code'],
						'cls'  => $l['cls'],
						'html' => $l['html'],
					);
				},
				$langs
			),
			'def'       => $default,
			'remember'  => ( 'yes' === ( $s['remember'] ?? '' ) ),
			'param'     => $use_param ? sanitize_key( $s['url_param'] ?? 'lang' ) : '',
			'updateUrl' => $use_param && ( 'yes' === ( $s['update_url'] ?? '' ) ),
			'htmlLang'  => ( 'yes' === ( $s['set_html_lang'] ?? '' ) ),
			'editor'    => ( 'yes' === ( $s['apply_in_editor'] ?? '' ) ),
		);

		$json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
		$label      = (string) ( $s['group_label'] ?? '' );
		?>
		<div class="lsfe" role="group"<?php echo '' !== $label ? ' aria-label="' . esc_attr( $label ) . '"' : ''; ?> data-lsfe-config="<?php echo esc_attr( wp_json_encode( $config, $json_flags ) ); ?>">
			<?php foreach ( $langs as $l ) : ?>
				<?php $active = ( $l['code'] === $default ); ?>
				<button type="button" class="lsfe-btn<?php echo $active ? ' is-active' : ''; ?>" data-lsfe-code="<?php echo esc_attr( $l['code'] ); ?>" aria-pressed="<?php echo $active ? 'true' : 'false'; ?>"<?php echo '' !== $l['html'] ? ' lang="' . esc_attr( $l['html'] ) . '"' : ''; ?><?php echo '' !== $l['tooltip'] ? ' title="' . esc_attr( $l['tooltip'] ) . '"' : ''; ?>><?php echo esc_html( $l['label'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<script>
		<?php
		// Core + boot run while the HTML is parsed, hiding other-language content before it can show.
		echo self::core_js(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin's own bundled file
		echo "\nwindow.lsfeCore.boot(" . wp_json_encode( $config, $json_flags ) . ");\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with JSON_HEX_TAG
		?>
		</script>
		<?php
	}
}
