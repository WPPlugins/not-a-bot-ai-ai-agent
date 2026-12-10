<?php
/**
 * The "not-a-bot.ai AI agent" Elementor widget: the agent's chat inside the page.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The widget. Loaded only when Elementor registers its widgets.
 */
class NABAI_Elementor_Widget extends \Elementor\Widget_Base {

	/**
	 * The widget's name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'nabai-agent-chat';
	}

	/**
	 * The widget's title in the panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'not-a-bot.ai AI agent', 'not-a-bot-ai-ai-agent' );
	}

	/**
	 * The widget's icon in the panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-comments';
	}

	/**
	 * The panel's sections the widget is in.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Words the panel's search finds the widget by.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'chat', 'ai', 'agent', 'not-a-bot', 'assistant' );
	}

	/**
	 * Elementor may leave out the widget's wrapper markup.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * The widget's settings.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'nabai_chat',
			array(
				'label' => __( 'Chat', 'not-a-bot-ai-ai-agent' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'agent',
			array(
				'label'       => __( 'Chat link or agent ID', 'not-a-bot-ai-ai-agent' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => __( 'The connected agent', 'not-a-bot-ai-ai-agent' ),
				'description' => __( 'Leave empty for the agent connected under Settings › not-a-bot.ai.', 'not-a-bot-ai-ai-agent' ),
				'ai'          => array( 'active' => false ),
			)
		);
		$this->add_control(
			'height',
			array(
				'label'      => __( 'Height', 'not-a-bot-ai-ai-agent' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => NABAI_Embed::MIN_HEIGHT,
						'max'  => NABAI_Embed::MAX_HEIGHT,
						'step' => 10,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => NABAI_Embed::DEFAULT_HEIGHT,
				),
			)
		);
		$this->add_control(
			'title',
			array(
				'label'       => __( 'Name for screen readers', 'not-a-bot-ai-ai-agent' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Chat with our AI agent', 'not-a-bot-ai-ai-agent' ),
				'ai'          => array( 'active' => false ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * The chat, or its placeholder while the page is edited.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$args     = array(
			'agent'  => isset( $settings['agent'] ) ? (string) $settings['agent'] : '',
			'height' => isset( $settings['height']['size'] ) ? $settings['height']['size'] : NABAI_Embed::DEFAULT_HEIGHT,
			'title'  => isset( $settings['title'] ) ? (string) $settings['title'] : '',
		);
		if ( NABAI_Elementor::is_editing() ) {
			NABAI_Embed::enqueue_style();
			echo wp_kses( NABAI_Embed::placeholder_html( $args ), NABAI_Embed::allowed_html() );
		} else {
			echo wp_kses( NABAI_Embed::inline_html( $args ), NABAI_Embed::allowed_html() );
		}
	}
}
