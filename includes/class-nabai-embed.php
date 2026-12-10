<?php
/**
 * The chat iframes: the bubble on every page and the chats inside pages (block, Elementor widget, shortcode).
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the iframes and loads the script that starts them.
 */
class NABAI_Embed {

	/** The chat bubble's iframe id, as in the portal's embed snippet. */
	const BUBBLE_ID = 'nab-agent-chat';

	/** Heights of a chat inside a page, in pixels. */
	const MIN_HEIGHT     = 300;
	const MAX_HEIGHT     = 1200;
	const DEFAULT_HEIGHT = 600;

	/**
	 * When the chat starts loading (the setting "Load the chat"), as data attributes for chat-embed.js.
	 *
	 * @param array $options The settings.
	 * @return string
	 */
	public static function timing_attributes( $options ) {
		return sprintf(
			' data-nab-load-after="%s" data-nab-delay="%d"',
			esc_attr( NABAI_Options::clean_load_after( isset( $options['load_after'] ) ? $options['load_after'] : '' ) ),
			NABAI_Options::clean_load_delay( isset( $options['load_delay'] ) ? $options['load_delay'] : NABAI_Options::DEFAULT_LOAD_DELAY )
		);
	}

	/** Attributes that keep caching, optimisation and lazy-load plugins away from the iframe. */
	const KEEP_ATTRIBUTES = ' data-no-lazy="1" data-skip-lazy="1"';

	/** What the chat may use: the microphone for voice, autoplay for spoken answers. */
	const ALLOW = 'display-capture; microphone; autoplay';

	/** What the chat page may do inside the iframe. */
	const SANDBOX = 'allow-same-origin allow-scripts allow-popups allow-forms';

	/**
	 * Loads the chat's stylesheet, the runtime and the script that starts the iframes (scripts in the footer).
	 */
	public static function enqueue() {
		self::enqueue_style();
		wp_enqueue_script( 'nabai-chat-runtime', NABAI_URL . 'assets/js/chat-embed-runtime.js', array(), NABAI_VERSION, array( 'in_footer' => true ) );
		wp_enqueue_script( 'nabai-chat-embed', NABAI_URL . 'assets/js/chat-embed.js', array( 'nabai-chat-runtime' ), NABAI_VERSION, array( 'in_footer' => true ) );
	}

	/**
	 * Loads the stylesheet of the chat frames and of the editors' placeholder.
	 */
	public static function enqueue_style() {
		wp_enqueue_style( 'nabai-chat', NABAI_URL . 'assets/css/chat.css', array(), NABAI_VERSION );
	}

	/**
	 * What the plugin's markup may hold when it is printed (with wp_kses): its iframes and the placeholder, nothing else.
	 *
	 * @return array The allowed elements and attributes, for wp_kses.
	 */
	public static function allowed_html() {
		$iframe = array(
			'id'              => true,
			'class'           => true,
			'title'           => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'sandbox'         => true,
			'loading'         => true,
			'style'           => true,
			'data-*'          => true,
		);
		return array(
			'iframe' => $iframe,
			'div'    => array(
				'class' => true,
				'style' => true,
			),
			'p'      => array( 'class' => true ),
			'strong' => array(),
			'span'   => array(),
		);
	}

	/**
	 * The chat bubble's iframe, fixed at the bottom right of the page, as the portal's embed snippet.
	 *
	 * @param array $options The settings.
	 * @return string
	 */
	public static function bubble_html( $options ) {
		$mode = 'auto' === $options['mode'] ? '' : $options['mode'];
		$url  = NABAI_Connection::chat_url( $options['agent_id'], $options['color'], $mode );
		return sprintf(
			'<iframe id="%1$s" class="skip-lazy" title="%2$s" allowfullscreen allow="%3$s" sandbox="%4$s" loading="eager"%5$s data-nab-chat-url="%6$s" data-nab-start-open="%7$s" data-nab-homepage="%8$s"%9$s></iframe>',
			esc_attr( self::BUBBLE_ID ),
			esc_attr__( 'Chat', 'not-a-bot-ai-ai-agent' ),
			esc_attr( self::ALLOW ),
			esc_attr( self::SANDBOX ),
			self::KEEP_ATTRIBUTES,
			esc_attr( $url ),
			$options['start_open'] ? '1' : '0',
			is_front_page() ? '1' : '0',
			self::timing_attributes( $options )
		) . "\n";
	}

	/**
	 * A chat inside a page.
	 *
	 * @param array $args {
	 *     @type string $agent  The agent's chat link or ID; empty for the connected agent.
	 *     @type int    $height The height in pixels.
	 *     @type string $title  The iframe's accessible name.
	 * }
	 * @return string The iframe, or for editors a short notice when no agent can be shown; '' for visitors then.
	 */
	public static function inline_html( $args ) {
		$agent = self::resolve_agent( isset( $args['agent'] ) ? $args['agent'] : '' );
		if ( is_wp_error( $agent ) ) {
			return current_user_can( 'edit_posts' )
				? '<p class="nabai-notice">' . esc_html( $agent->get_error_message() ) . '</p>'
				: '';
		}
		self::enqueue();
		$height = self::clean_height( isset( $args['height'] ) ? $args['height'] : self::DEFAULT_HEIGHT );
		$title  = isset( $args['title'] ) && '' !== trim( (string) $args['title'] )
			? trim( (string) $args['title'] )
			: __( 'Chat with our AI agent', 'not-a-bot-ai-ai-agent' );
		return sprintf(
			'<iframe class="nabai-inline-chat skip-lazy" title="%1$s" allow="%2$s" sandbox="%3$s" loading="eager"%4$s data-nab-chat-url="%5$s" data-nab-inline="1"%7$s style="width: 100%%; height: %6$dpx; border: 0;"></iframe>',
			esc_attr( $title ),
			esc_attr( self::ALLOW ),
			esc_attr( self::SANDBOX ),
			self::KEEP_ATTRIBUTES,
			esc_attr( NABAI_Connection::chat_url( $agent['agent_id'], $agent['color'], 'full' ) ),
			$height,
			self::timing_attributes( NABAI_Options::get() )
		);
	}

	/**
	 * What an editor (Elementor) shows in place of a chat inside a page: no chat starts while the page is edited.
	 *
	 * @param array $args The same arguments as inline_html.
	 * @return string
	 */
	public static function placeholder_html( $args ) {
		$agent  = self::resolve_agent( isset( $args['agent'] ) ? $args['agent'] : '' );
		$height = self::clean_height( isset( $args['height'] ) ? $args['height'] : self::DEFAULT_HEIGHT );
		$line   = is_wp_error( $agent )
			? $agent->get_error_message()
			: sprintf(
				/* translators: 1: the agent's ID, 2: the chat's height in pixels */
				__( 'Agent %1$s. The chat shows here on the published page, %2$d px high.', 'not-a-bot-ai-ai-agent' ),
				$agent['agent_id'],
				$height
			);
		return sprintf(
			'<div class="nabai-placeholder" style="height: %1$dpx;"><strong>%2$s</strong><span>%3$s</span></div>',
			$height,
			esc_html__( 'not-a-bot.ai AI agent', 'not-a-bot-ai-ai-agent' ),
			esc_html( $line )
		);
	}

	/**
	 * The agent for a chat inside a page: the one given, else the connected agent.
	 *
	 * @param string $agent A chat link or agent ID, or ''.
	 * @return array{agent_id: string, color: string}|WP_Error
	 */
	public static function resolve_agent( $agent ) {
		$options = NABAI_Options::get();
		if ( '' === trim( (string) $agent ) ) {
			if ( '' === $options['agent_id'] ) {
				return new WP_Error( 'nabai_not_connected', __( 'not-a-bot.ai: connect your agent under Settings › not-a-bot.ai, or enter an agent here.', 'not-a-bot-ai-ai-agent' ) );
			}
			return array(
				'agent_id' => $options['agent_id'],
				'color'    => $options['color'],
			);
		}
		$parsed = NABAI_Connection::parse( $agent );
		if ( ! is_wp_error( $parsed ) && '' === $parsed['color'] && $parsed['agent_id'] === $options['agent_id'] ) {
			$parsed['color'] = $options['color'];
		}
		return $parsed;
	}

	/**
	 * A height in pixels within the limits.
	 *
	 * @param mixed $height The height.
	 * @return int
	 */
	public static function clean_height( $height ) {
		$height = is_numeric( $height ) ? (int) $height : self::DEFAULT_HEIGHT;
		return max( self::MIN_HEIGHT, min( self::MAX_HEIGHT, $height ) );
	}
}
