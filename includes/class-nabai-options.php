<?php
/**
 * The plugin's settings: one option, nabai_settings.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads and cleans the settings.
 */
class NABAI_Options {

	const OPTION = 'nabai_settings';

	/** Modes of the chat bubble. 'auto': open on the desktop front page, a bubble elsewhere. */
	const BUBBLE_MODES = array( 'auto', 'bubble', 'compact', 'open' );

	/**
	 * When the chat starts loading, so the site's own page loads first: once the page has loaded (default), a few
	 * seconds later, at the visitor's first move (or a few seconds after the page has loaded), or right away.
	 */
	const LOAD_AFTER = array( 'load', 'delay', 'interaction', 'now' );

	/** Seconds for 'delay', and the fallback of 'interaction' (0: only on a move). */
	const MAX_LOAD_DELAY     = 30;
	const DEFAULT_LOAD_DELAY = 3;

	/** Where the chat bubble shows. */
	const SHOW_ON = array( 'all', 'only', 'except' );

	/** The most page rules kept. */
	const MAX_RULES = 50;

	/**
	 * The settings when nothing is saved yet.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'agent_id'   => '',
			'color'      => '',
			'bubble'     => true,
			'mode'       => 'auto',
			'start_open' => false,
			'show_on'    => 'all',
			'pages'      => array(),
			'load_after' => 'load',
			'load_delay' => self::DEFAULT_LOAD_DELAY,
		);
	}

	/**
	 * The saved settings, completed with the defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Whether an agent is connected.
	 *
	 * @return bool
	 */
	public static function connected() {
		$options = self::get();
		return '' !== $options['agent_id'];
	}

	/**
	 * Cleans the settings form before it is saved (register_setting's sanitize_callback).
	 *
	 * @param mixed $input The submitted settings.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$old   = self::get();
		$input = is_array( $input ) ? $input : array();

		// Settings already saved (WordPress cleans a new option a second time, and other code may save it):
		// checked again field by field, without the form's connection field.
		if ( ! array_key_exists( 'connection', $input ) && array_key_exists( 'agent_id', $input ) ) {
			return self::sanitize_saved( $input );
		}

		$clean = $old;
		// Whether a new chat link was taken: its colour then wins, unless the colour field was changed too.
		$new_link = false;

		// The connection: a new link or ID replaces the agent; an empty field disconnects it.
		if ( array_key_exists( 'connection', $input ) ) {
			$connection = trim( wp_unslash( (string) $input['connection'] ) );
			if ( '' === $connection ) {
				$clean['agent_id'] = '';
				$clean['color']    = '';
			} elseif ( self::connection_label( $old ) !== $connection ) {
				$parsed = NABAI_Connection::parse( $connection );
				if ( is_wp_error( $parsed ) ) {
					add_settings_error( self::OPTION, $parsed->get_error_code(), $parsed->get_error_message() );
				} else {
					$clean['agent_id'] = $parsed['agent_id'];
					$clean['color']    = $parsed['color'];
					$new_link          = true;
				}
			}
		}

		// The colour field. With a new link it counts only when it was changed too: else the link's colour stays.
		if ( array_key_exists( 'color', $input ) ) {
			$color   = trim( (string) $input['color'] );
			$changed = strtoupper( ltrim( $color, '#' ) ) !== $old['color'];
			if ( ! $new_link || $changed ) {
				if ( '' === $color ) {
					$clean['color'] = '';
				} elseif ( '' !== NABAI_Connection::clean_color( $color ) ) {
					$clean['color'] = NABAI_Connection::clean_color( $color );
				} else {
					add_settings_error( self::OPTION, 'nabai_color', __( 'This colour is too light for white text, or not a colour like #8F6DFF. The previous colour is kept.', 'not-a-bot-ai-ai-agent' ) );
				}
			}
		}

		$clean['bubble']     = ! empty( $input['bubble'] );
		$clean['start_open'] = ! empty( $input['start_open'] );
		$clean['load_after'] = self::clean_load_after( isset( $input['load_after'] ) ? $input['load_after'] : '' );
		$clean['load_delay'] = self::clean_load_delay( isset( $input['load_delay'] ) ? $input['load_delay'] : self::DEFAULT_LOAD_DELAY );
		$clean['mode']       = isset( $input['mode'] ) && in_array( $input['mode'], self::BUBBLE_MODES, true ) ? $input['mode'] : 'auto';
		$clean['show_on']    = isset( $input['show_on'] ) && in_array( $input['show_on'], self::SHOW_ON, true ) ? $input['show_on'] : 'all';
		$clean['pages']      = self::clean_rules( isset( $input['pages'] ) && is_string( $input['pages'] ) ? wp_unslash( $input['pages'] ) : '' );

		if ( 'all' !== $clean['show_on'] && empty( $clean['pages'] ) ) {
			add_settings_error( self::OPTION, 'nabai_pages', __( 'Add at least one page address, or choose “Every page”.', 'not-a-bot-ai-ai-agent' ) );
		}
		return $clean;
	}

	/**
	 * Saved settings, checked again.
	 *
	 * @param array $input The settings.
	 * @return array
	 */
	private static function sanitize_saved( $input ) {
		$agent_id = NABAI_Connection::clean_agent_id( (string) $input['agent_id'] );
		$pages    = isset( $input['pages'] ) && is_array( $input['pages'] ) ? implode( "\n", array_filter( $input['pages'], 'is_string' ) ) : '';
		return array(
			'agent_id'   => is_wp_error( $agent_id ) ? '' : $agent_id,
			'color'      => isset( $input['color'] ) ? NABAI_Connection::clean_color( (string) $input['color'] ) : '',
			'bubble'     => ! empty( $input['bubble'] ),
			'mode'       => isset( $input['mode'] ) && in_array( $input['mode'], self::BUBBLE_MODES, true ) ? $input['mode'] : 'auto',
			'start_open' => ! empty( $input['start_open'] ),
			'show_on'    => isset( $input['show_on'] ) && in_array( $input['show_on'], self::SHOW_ON, true ) ? $input['show_on'] : 'all',
			'pages'      => self::clean_rules( $pages ),
			'load_after' => self::clean_load_after( isset( $input['load_after'] ) ? $input['load_after'] : '' ),
			'load_delay' => self::clean_load_delay( isset( $input['load_delay'] ) ? $input['load_delay'] : self::DEFAULT_LOAD_DELAY ),
		);
	}

	/**
	 * When the chat loads: one of LOAD_AFTER, else 'load'.
	 *
	 * @param mixed $value The choice.
	 * @return string
	 */
	public static function clean_load_after( $value ) {
		return is_string( $value ) && in_array( $value, self::LOAD_AFTER, true ) ? $value : 'load';
	}

	/**
	 * Seconds, 0 to 30.
	 *
	 * @param mixed $value The seconds.
	 * @return int
	 */
	public static function clean_load_delay( $value ) {
		return is_numeric( $value ) ? max( 0, min( self::MAX_LOAD_DELAY, (int) round( (float) $value ) ) ) : self::DEFAULT_LOAD_DELAY;
	}

	/**
	 * What the connection field shows for saved settings: the agent's chat link.
	 *
	 * @param array $options The settings.
	 * @return string
	 */
	public static function connection_label( $options ) {
		if ( '' === $options['agent_id'] ) {
			return '';
		}
		return NABAI_Connection::chat_url( $options['agent_id'], $options['color'] );
	}

	/**
	 * The address parameters that name a page on a site with plain permalinks (/?page_id=2, /?p=5, /?product=chair).
	 * Other parameters (utm_source, ref, …) never change which page it is.
	 */
	const CONTENT_VARS = array( 'p', 'page_id', 'attachment_id', 'cat', 'tag', 'm', 'author', 'name', 'pagename', 'post_type', 's', 'year', 'monthnum', 'day', 'product', 'product_cat' );

	/**
	 * Page rules, one per line: a path such as /contact, a path ending in * for a whole section (/shop/*), or a full
	 * address on this site. On a site with plain permalinks a page is its address parameters: /?page_id=2.
	 * Kept as paths starting with /, followed by the parameters that name a page, if any.
	 *
	 * @param string $text The rules as typed.
	 * @return string[]
	 */
	public static function clean_rules( $text ) {
		$rules = array();
		foreach ( preg_split( '/[\r\n,]+/', (string) $text ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$query = '';
			if ( preg_match( '#^https?://#i', $line ) ) {
				$parts = wp_parse_url( $line );
				$path  = isset( $parts['path'] ) && '' !== $parts['path'] ? $parts['path'] : '/';
				$query = isset( $parts['query'] ) ? $parts['query'] : '';
			} else {
				$pieces = explode( '?', $line, 2 );
				$path   = $pieces[0];
				$query  = isset( $pieces[1] ) ? $pieces[1] : '';
			}
			$path = '/' . ltrim( $path, '/' );
			$path = preg_replace( '#[^A-Za-z0-9/_\-.~%*]#', '', $path );
			if ( '/' !== $path && '*' !== substr( $path, -1 ) ) {
				$path = untrailingslashit( $path );
			}
			// A section (ending in *) is a path only; a page keeps the parameters that name it.
			$params = '*' === substr( $path, -1 ) ? array() : self::content_params( $query );
			$rule   = $path . ( $params ? '?' . http_build_query( $params, '', '&', PHP_QUERY_RFC3986 ) : '' );
			if ( ! in_array( $rule, $rules, true ) ) {
				$rules[] = $rule;
			}
			if ( count( $rules ) >= self::MAX_RULES ) {
				break;
			}
		}
		return $rules;
	}

	/**
	 * The parameters of an address that name a page, in a fixed order, in lower case.
	 *
	 * @param string|array $query The query string, or its parameters.
	 * @return array<string, string>
	 */
	public static function content_params( $query ) {
		if ( is_string( $query ) ) {
			$parsed = array();
			parse_str( $query, $parsed );
			$query = $parsed;
		}
		$params = array();
		foreach ( self::CONTENT_VARS as $name ) {
			if ( isset( $query[ $name ] ) && is_scalar( $query[ $name ] ) ) {
				$value = strtolower( preg_replace( '/[^A-Za-z0-9_\-.%]/', '', (string) $query[ $name ] ) );
				if ( '' !== $value ) {
					$params[ $name ] = $value;
				}
			}
		}
		return $params;
	}

	/**
	 * Whether a page matches one of the rules.
	 *
	 * A rule ending in * matches its section by path. Another rule matches the page with that path and, on a site
	 * with plain permalinks, the parameters that name the page: /?page_id=2 is not the same page as / or /?page_id=3.
	 *
	 * @param string       $path  The page's path, such as /contact/.
	 * @param string|array $query The page's query string, or its parameters.
	 * @param string[]     $rules The rules.
	 * @return bool
	 */
	public static function page_matches( $path, $query, $rules ) {
		$path    = '/' . ltrim( (string) $path, '/' );
		$path    = '/' === $path ? '/' : untrailingslashit( $path );
		$path    = strtolower( rawurldecode( $path ) );
		$current = self::content_params( $query );
		foreach ( $rules as $rule ) {
			$pieces    = explode( '?', strtolower( $rule ), 2 );
			$rule_path = rawurldecode( $pieces[0] );
			if ( '*' === substr( $rule_path, -1 ) ) {
				$prefix = rtrim( substr( $rule_path, 0, -1 ), '/' );
				if ( '' === $prefix || $path === $prefix || 0 === strpos( $path, $prefix . '/' ) ) {
					return true;
				}
				continue;
			}
			if ( $path !== $rule_path ) {
				continue;
			}
			$wanted = self::content_params( isset( $pieces[1] ) ? $pieces[1] : '' );
			if ( $wanted ? array_intersect_assoc( $wanted, $current ) === $wanted : array() === $current ) {
				return true;
			}
		}
		return false;
	}
}
