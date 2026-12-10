<?php
/**
 * Elementor: the "not-a-bot.ai AI agent" widget, and no chat while a page is edited.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the widget when Elementor is active.
 */
class NABAI_Elementor {

	/**
	 * Hooks in.
	 */
	public static function init() {
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widget' ) );
	}

	/**
	 * Registers the widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor's widgets.
	 */
	public static function register_widget( $widgets_manager ) {
		require_once NABAI_DIR . 'includes/class-nabai-elementor-widget.php';
		$widgets_manager->register( new NABAI_Elementor_Widget() );
	}

	/**
	 * Whether the page is being edited in Elementor (the editor or its preview), where no chat starts.
	 *
	 * @return bool
	 */
	public static function is_editing() {
		if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
			return false;
		}
		$elementor = \Elementor\Plugin::$instance;
		if ( isset( $elementor->editor ) && $elementor->editor->is_edit_mode() ) {
			return true;
		}
		if ( isset( $elementor->preview ) && $elementor->preview->is_preview_mode() ) {
			return true;
		}
		// Elementor's preview frame, before its preview module decides (read only, no action taken).
		return isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
}
