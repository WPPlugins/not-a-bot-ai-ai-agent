<?php
/**
 * Reading what the site owner pastes to connect an agent, and building the chat's address.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The agent's chat link, embed snippet or ID, turned into an agent ID and a colour.
 */
class NABAI_Connection {

	/** The chat's host: not-a-bot.ai only. */
	const CHAT_HOST = 'chat.not-a-bot.ai';

	/** The API that answers the agent check. */
	const API_URL = 'https://api.not-a-bot.ai/api/';

	/** The chat's colour when none is set or the one set is too light (the portal's default). */
	const DEFAULT_COLOR = '8F6DFF';

	/** Where a new customer signs up. */
	const SIGNUP_URL = 'https://portal.not-a-bot.ai/register';

	/** The portal, where the agent's chat link is copied. */
	const PORTAL_URL = 'https://portal.not-a-bot.ai/agents';

	/** The service's terms and privacy statement. */
	const TERMS_URL   = 'https://not-a-bot.ai/terms/';
	const PRIVACY_URL = 'https://not-a-bot.ai/privacy/';

	/** The longest agent ID accepted. */
	const MAX_AGENT_ID_LENGTH = 100;

	/**
	 * Reads a chat link (https://chat.not-a-bot.ai/?agent=…&color=…), an embed snippet holding one, or an agent ID.
	 *
	 * @param string $input What the site owner pasted.
	 * @return array{agent_id: string, color: string}|WP_Error The agent ID and the colour (six hex digits, or '').
	 */
	public static function parse( $input ) {
		$input = trim( (string) $input );
		if ( '' === $input ) {
			return new WP_Error( 'nabai_empty', __( 'Paste your agent’s chat link or agent ID.', 'not-a-bot-ai-ai-agent' ) );
		}

		// An embed snippet: take the chat address out of it.
		if ( false !== strpos( $input, '<' ) || false !== stripos( $input, 'CHAT_URL' ) ) {
			if ( ! preg_match( '#https?://[^\s\'"<>]+#i', $input, $match ) ) {
				return new WP_Error( 'nabai_no_link', __( 'This code holds no chat link. Copy the chat link from the portal instead.', 'not-a-bot-ai-ai-agent' ) );
			}
			$input = $match[0];
		}

		if ( preg_match( '#^[a-z][a-z0-9+.-]*://#i', $input ) || 0 === stripos( $input, 'chat.' ) ) {
			return self::parse_link( $input );
		}

		$agent_id = self::clean_agent_id( $input );
		if ( is_wp_error( $agent_id ) ) {
			return $agent_id;
		}
		return array(
			'agent_id' => $agent_id,
			'color'    => '',
		);
	}

	/**
	 * Reads a chat link.
	 *
	 * @param string $link The link.
	 * @return array{agent_id: string, color: string}|WP_Error
	 */
	private static function parse_link( $link ) {
		if ( 0 === stripos( $link, 'chat.' ) ) {
			$link = 'https://' . $link;
		}
		$parts = wp_parse_url( html_entity_decode( $link, ENT_QUOTES ) );
		$host  = isset( $parts['host'] ) ? strtolower( $parts['host'] ) : '';
		if ( self::CHAT_HOST !== $host ) {
			return new WP_Error(
				'nabai_other_host',
				/* translators: %s: the chat's host name, chat.not-a-bot.ai */
				sprintf( __( 'This link is not a not-a-bot.ai chat link. It should start with https://%s/.', 'not-a-bot-ai-ai-agent' ), self::CHAT_HOST )
			);
		}
		$query = array();
		if ( isset( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
		}
		$agent_id = isset( $query['agent'] ) && is_string( $query['agent'] ) ? self::clean_agent_id( $query['agent'] ) : '';
		if ( '' === $agent_id ) {
			return new WP_Error( 'nabai_no_agent', __( 'This link names no agent. Copy the chat link again from the portal.', 'not-a-bot-ai-ai-agent' ) );
		}
		if ( is_wp_error( $agent_id ) ) {
			return $agent_id;
		}
		$color = isset( $query['color'] ) && is_string( $query['color'] ) ? self::clean_color( $query['color'] ) : '';
		return array(
			'agent_id' => $agent_id,
			'color'    => $color,
		);
	}

	/**
	 * An agent ID as the portal shows it (it may hold spaces, as "Bernard Lenssens"): no spaces at either end, no
	 * line breaks or tabs, no markup characters, at most 100 characters.
	 *
	 * @param string $value The agent ID.
	 * @return string|WP_Error
	 */
	public static function clean_agent_id( $value ) {
		$value = trim( (string) $value );
		$valid = '' !== $value
			&& strlen( $value ) <= self::MAX_AGENT_ID_LENGTH
			&& ! preg_match( '/[\x00-\x1F\x7F<>"\'`\\\\]/', $value );
		if ( ! $valid ) {
			return new WP_Error( 'nabai_bad_agent', __( 'This is not a valid agent ID. Copy the chat link from the portal instead.', 'not-a-bot-ai-ai-agent' ) );
		}
		return $value;
	}

	/**
	 * A colour as six hex digits in capitals, or '' when it is missing, malformed or too light to read white text on.
	 *
	 * @param string $value The colour, with or without '#'.
	 * @return string
	 */
	public static function clean_color( $value ) {
		$hex = strtoupper( ltrim( trim( (string) $value ), '#' ) );
		if ( ! preg_match( '/^[0-9A-F]{6}$/', $hex ) || ! self::is_usable_color( $hex ) ) {
			return '';
		}
		return $hex;
	}

	/**
	 * Whether white text on this colour has a contrast of at least 3:1 (the portal's rule).
	 *
	 * @param string $hex Six hex digits.
	 * @return bool
	 */
	public static function is_usable_color( $hex ) {
		$luminance = 0.0;
		$weights   = array( 0.2126, 0.7152, 0.0722 );
		foreach ( array( 0, 2, 4 ) as $i => $offset ) {
			$channel    = hexdec( substr( $hex, $offset, 2 ) ) / 255;
			$channel    = $channel <= 0.04045 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 );
			$luminance += $channel * $weights[ $i ];
		}
		return 1.05 / ( $luminance + 0.05 ) >= 3;
	}

	/**
	 * The chat's address for an agent, without parentUrl (the page adds it).
	 *
	 * @param string $agent_id The agent ID.
	 * @param string $color    Six hex digits, or '' for the default.
	 * @param string $mode     'full' for a chat inside a page, 'bubble', 'compact' or 'open', or '' for automatic.
	 * @return string
	 */
	public static function chat_url( $agent_id, $color = '', $mode = '' ) {
		$color = self::clean_color( $color );
		$url   = 'https://' . self::CHAT_HOST . '/?agent=' . rawurlencode( $agent_id ) . '&color=' . ( '' !== $color ? $color : self::DEFAULT_COLOR );
		if ( in_array( $mode, array( 'bubble', 'compact', 'open', 'full' ), true ) ) {
			$url .= '&mode=' . $mode;
		}
		return $url;
	}

	/**
	 * The address the agent check reads: the agent's name and picture, without starting a chat.
	 *
	 * @param string $agent_id The agent ID.
	 * @return string
	 */
	public static function bubble_url( $agent_id ) {
		return self::API_URL . 'chats/' . rawurlencode( $agent_id ) . '/bubble';
	}
}
