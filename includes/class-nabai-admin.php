<?php
/**
 * The settings page (Settings › not-a-bot.ai), the agent check and the privacy policy text.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The plugin's admin.
 */
class NABAI_Admin {

	const PAGE = 'not-a-bot-ai-ai-agent';

	/** How long an agent check is remembered, in seconds. */
	const CHECK_CACHE = 300;

	/**
	 * Hooks in.
	 */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_init', array( __CLASS__, 'privacy_policy' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( NABAI_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Registers the setting.
	 */
	public static function register() {
		register_setting(
			'nabai',
			NABAI_Options::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'NABAI_Options', 'sanitize' ),
				'default'           => NABAI_Options::defaults(),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Settings › not-a-bot.ai.
	 */
	public static function menu() {
		add_options_page(
			__( 'not-a-bot.ai AI Agent', 'not-a-bot-ai-ai-agent' ),
			__( 'not-a-bot.ai', 'not-a-bot-ai-ai-agent' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * "Settings" beside Deactivate on the Plugins page.
	 *
	 * @param string[] $links The links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'not-a-bot-ai-ai-agent' ) )
		);
		return $links;
	}

	/**
	 * The settings page's style and script.
	 *
	 * @param string $hook The admin page.
	 */
	public static function assets( $hook ) {
		if ( 'settings_page_' . self::PAGE !== $hook ) {
			return;
		}
		wp_enqueue_style( 'nabai-admin', NABAI_URL . 'assets/css/admin.css', array(), NABAI_VERSION );
		wp_enqueue_script( 'nabai-admin', NABAI_URL . 'assets/js/admin.js', array( 'wp-api-fetch', 'wp-i18n' ), NABAI_VERSION, array( 'in_footer' => true ) );
		wp_set_script_translations( 'nabai-admin', 'not-a-bot-ai-ai-agent' );
	}

	/**
	 * GET /wp-json/nabai/v1/check?agent=…: the agent's name and picture, read by the site from not-a-bot.ai (no
	 * chat starts). Administrators only.
	 */
	public static function routes() {
		register_rest_route(
			'nabai/v1',
			'/check',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'check' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => array(
					'agent' => array(
						'type'     => 'string',
						'required' => true,
					),
					'fresh' => array(
						'type'    => 'boolean',
						'default' => false,
					),
				),
			)
		);
	}

	/**
	 * Checks that the agent exists on not-a-bot.ai.
	 *
	 * @param WP_REST_Request $request The request.
	 * @return WP_REST_Response
	 */
	public static function check( $request ) {
		$agent_id = NABAI_Connection::clean_agent_id( (string) $request->get_param( 'agent' ) );
		if ( is_wp_error( $agent_id ) ) {
			return new WP_REST_Response( array( 'status' => 'invalid' ), 200 );
		}
		$key    = 'nabai_check_' . md5( $agent_id );
		$cached = $request->get_param( 'fresh' ) ? false : get_transient( $key );
		if ( is_array( $cached ) ) {
			return new WP_REST_Response( $cached, 200 );
		}
		$result = self::fetch_agent( $agent_id );
		if ( 'unreachable' !== $result['status'] ) {
			set_transient( $key, $result, self::CHECK_CACHE );
		}
		return new WP_REST_Response( $result, 200 );
	}

	/**
	 * Reads the agent's name and picture from not-a-bot.ai.
	 *
	 * @param string $agent_id The agent ID.
	 * @return array{status: string, name?: string, image?: string}
	 */
	public static function fetch_agent( $agent_id ) {
		$response = wp_remote_get(
			NABAI_Connection::bubble_url( $agent_id ),
			array(
				'timeout' => 8,
				'headers' => array( 'Accept' => 'application/json' ),
			)
		);
		if ( is_wp_error( $response ) ) {
			return array( 'status' => 'unreachable' );
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 404 === $code ) {
			return array( 'status' => 'not_found' );
		}
		if ( 200 !== $code ) {
			return array( 'status' => 'unreachable' );
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		// An unknown ID can be answered with the platform's default agent: only the agent asked for counts.
		if ( ! is_array( $body ) || ! isset( $body['agentId'] ) || 0 !== strcasecmp( (string) $body['agentId'], $agent_id ) ) {
			return array( 'status' => 'not_found' );
		}
		$image = isset( $body['assistantImage'] ) ? (string) $body['assistantImage'] : '';
		return array(
			'status' => 'ok',
			'name'   => isset( $body['assistantName'] ) ? sanitize_text_field( (string) $body['assistantName'] ) : '',
			'image'  => 0 === strpos( $image, 'https://' ) ? esc_url_raw( $image ) : '',
		);
	}

	/**
	 * Suggested text for the site's privacy policy (Settings › Privacy).
	 */
	public static function privacy_policy() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		$content = '<p class="privacy-policy-tutorial">' . esc_html__( 'This text describes the not-a-bot.ai chat on your site. Adapt it to how you use the AI agent.', 'not-a-bot-ai-ai-agent' ) . '</p>'
			. '<p><strong class="privacy-policy-tutorial">' . esc_html__( 'Suggested text:', 'not-a-bot-ai-ai-agent' ) . ' </strong>'
			. esc_html__( 'This website offers a chat with an AI agent, provided by not-a-bot.ai. The chat runs in a frame loaded from chat.not-a-bot.ai. It sets a functional cookie that keeps your conversation together while you visit the site. What you type in the chat, and any file you send, is processed by not-a-bot.ai to answer you and is kept for a limited time. Do not share sensitive personal data in the chat.', 'not-a-bot-ai-ai-agent' )
			/* translators: %s: link to the not-a-bot.ai privacy statement */
			. ' ' . sprintf( esc_html__( 'More in the %s.', 'not-a-bot-ai-ai-agent' ), '<a href="' . esc_url( NABAI_Connection::PRIVACY_URL ) . '">' . esc_html__( 'not-a-bot.ai privacy statement', 'not-a-bot-ai-ai-agent' ) . '</a>' )
			. '</p>';
		wp_add_privacy_policy_content( __( 'not-a-bot.ai AI Agent', 'not-a-bot-ai-ai-agent' ), wp_kses_post( $content ) );
	}

	/**
	 * The settings page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$options = NABAI_Options::get();
		$name    = NABAI_Options::OPTION;
		$host    = wp_parse_url( home_url(), PHP_URL_HOST );
		require NABAI_DIR . 'includes/views/settings-page.php';
	}
}
