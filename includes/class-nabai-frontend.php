<?php
/**
 * The chat bubble on the site's pages, and the shortcode.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Puts the chat bubble on the pages where it belongs.
 */
class NABAI_Frontend {

	/**
	 * Hooks in.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		// Before the footer scripts (priority 20), so the iframe is on the page when they run.
		add_action( 'wp_footer', array( __CLASS__, 'print_bubble' ), 5 );
		add_shortcode( 'notabot_agent', array( __CLASS__, 'shortcode' ) );
		add_filter( 'wp_resource_hints', array( __CLASS__, 'resource_hints' ), 10, 2 );
	}

	/**
	 * Lets the browser open the connection to the chat early on pages with the bubble, so the chat is quick once it
	 * starts loading.
	 *
	 * @param array  $urls          The hints of this type.
	 * @param string $relation_type The type: preconnect, dns-prefetch, …
	 * @return array
	 */
	public static function resource_hints( $urls, $relation_type ) {
		if ( 'preconnect' === $relation_type && self::shows_bubble() ) {
			$urls[] = 'https://' . NABAI_Connection::CHAT_HOST;
		}
		return $urls;
	}

	/**
	 * Whether this page gets the chat bubble.
	 *
	 * @return bool
	 */
	public static function shows_bubble() {
		$options = NABAI_Options::get();
		$show    = $options['bubble']
			&& '' !== $options['agent_id']
			&& ! is_admin()
			&& ! is_feed()
			&& ! is_embed()
			&& ! wp_doing_ajax()
			&& ! NABAI_Elementor::is_editing()
			&& self::page_allowed( $options );

		/**
		 * Whether this page gets the not-a-bot.ai chat bubble.
		 *
		 * @param bool  $show    Whether it shows, after the plugin's own settings.
		 * @param array $options The plugin's settings.
		 */
		return (bool) apply_filters( 'nabai_show_bubble', $show, $options );
	}

	/**
	 * Whether the page rules allow this page.
	 *
	 * @param array $options The settings.
	 * @return bool
	 */
	private static function page_allowed( $options ) {
		if ( 'all' === $options['show_on'] ) {
			return true;
		}
		$matches = NABAI_Options::page_matches( self::current_path(), self::current_query(), $options['pages'] );
		return 'only' === $options['show_on'] ? $matches : ! $matches;
	}

	/**
	 * The path of the page being shown, such as /contact/.
	 *
	 * @return string
	 */
	public static function current_path() {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
		$path = wp_parse_url( $uri, PHP_URL_PATH );
		return is_string( $path ) && '' !== $path ? $path : '/';
	}

	/**
	 * The query string of the page being shown, such as page_id=2 (only read, to know which page it is).
	 *
	 * @return string
	 */
	public static function current_query() {
		$uri   = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$query = wp_parse_url( $uri, PHP_URL_QUERY );
		return is_string( $query ) ? $query : '';
	}

	/**
	 * Loads the scripts when the page gets the bubble (chats inside pages load them themselves).
	 */
	public static function enqueue() {
		if ( self::shows_bubble() ) {
			NABAI_Embed::enqueue();
		} elseif ( NABAI_Elementor::is_editing() ) {
			// The placeholders of the chats inside the page.
			NABAI_Embed::enqueue_style();
		}
	}

	/**
	 * Prints the bubble's iframe.
	 */
	public static function print_bubble() {
		if ( ! self::shows_bubble() ) {
			return;
		}
		echo wp_kses( NABAI_Embed::bubble_html( NABAI_Options::get() ), NABAI_Embed::allowed_html() );
	}

	/**
	 * [notabot_agent agent="…" height="600" title="…"]: the agent's chat inside the page.
	 *
	 * @param array|string $atts The shortcode's attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'agent'  => '',
				'height' => NABAI_Embed::DEFAULT_HEIGHT,
				'title'  => '',
			),
			$atts,
			'notabot_agent'
		);
		if ( NABAI_Elementor::is_editing() ) {
			NABAI_Embed::enqueue_style();
			return NABAI_Embed::placeholder_html( $atts );
		}
		return NABAI_Embed::inline_html( $atts );
	}
}
