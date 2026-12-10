<?php
/**
 * The "not-a-bot.ai AI agent" block.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the block and tells its editor script which agent is connected.
 */
class NABAI_Block {

	const NAME = 'not-a-bot-ai-ai-agent/agent-chat';

	/**
	 * Hooks in.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'editor_data' ) );
	}

	/**
	 * Registers the block from its block.json.
	 */
	public static function register() {
		register_block_type( NABAI_DIR . 'blocks/agent-chat' );
		$handle = generate_block_asset_handle( self::NAME, 'editorScript' );
		wp_set_script_translations( $handle, 'not-a-bot-ai-ai-agent' );
	}

	/**
	 * The connected agent, for the placeholder in the editor.
	 */
	public static function editor_data() {
		$options = NABAI_Options::get();
		$data    = array(
			'agentId'     => $options['agent_id'],
			'settingsUrl' => admin_url( 'options-general.php?page=' . NABAI_Admin::PAGE ),
		);
		wp_add_inline_script(
			generate_block_asset_handle( self::NAME, 'editorScript' ),
			'window.nabaiBlockEditor = ' . wp_json_encode( $data ) . ';',
			'before'
		);
	}
}
