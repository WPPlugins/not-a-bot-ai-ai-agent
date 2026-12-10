<?php
/**
 * Keeps caching and optimisation plugins from delaying, combining or rewriting the chat's scripts.
 * Each filter does nothing when its plugin is not installed.
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Exclusions for WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Optimizer and Cloudflare Rocket Loader.
 */
class NABAI_Compat {

	/** The plugin's script handles. */
	const HANDLES = array( 'nabai-chat-runtime', 'nabai-chat-embed' );

	/** What the exclusion lists match: the path of the plugin's scripts. */
	const SCRIPT_PATH = 'not-a-bot-ai-ai-agent/assets/js/';

	/**
	 * Hooks in.
	 */
	public static function init() {
		add_filter( 'script_loader_tag', array( __CLASS__, 'script_tag' ), 10, 2 );

		// WP Rocket: delay JavaScript, load JavaScript deferred, combine and minify.
		add_filter( 'rocket_delay_js_exclusions', array( __CLASS__, 'exclude' ) );
		add_filter( 'rocket_exclude_defer_js', array( __CLASS__, 'exclude' ) );
		add_filter( 'rocket_exclude_js', array( __CLASS__, 'exclude' ) );
		add_filter( 'rocket_minify_excluded_external_js', array( __CLASS__, 'exclude' ) );
		// LiteSpeed Cache: defer and delay.
		add_filter( 'litespeed_optm_js_defer_exc', array( __CLASS__, 'exclude' ) );
		add_filter( 'litespeed_optm_gm_js_exc', array( __CLASS__, 'exclude' ) );
		// Autoptimize: aggregate and defer (a comma-separated list).
		add_filter( 'autoptimize_filter_js_exclude', array( __CLASS__, 'exclude' ) );
		// SiteGround Optimizer: combine, defer and minify.
		add_filter( 'sgo_javascript_combine_exclude', array( __CLASS__, 'exclude_handles' ) );
		add_filter( 'sgo_js_async_exclude', array( __CLASS__, 'exclude_handles' ) );
		add_filter( 'sgo_js_minify_exclude', array( __CLASS__, 'exclude_handles' ) );
	}

	/**
	 * Marks the plugin's script tags so LiteSpeed, Cloudflare Rocket Loader and others leave them alone.
	 *
	 * @param string $tag    The script tag.
	 * @param string $handle The script's handle.
	 * @return string
	 */
	public static function script_tag( $tag, $handle ) {
		if ( ! in_array( $handle, self::HANDLES, true ) || false !== strpos( $tag, 'data-no-optimize' ) ) {
			return $tag;
		}
		return str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" data-pagespeed-no-defer ', $tag );
	}

	/**
	 * Adds the plugin's script path to an exclusion list.
	 *
	 * @param mixed $list The list.
	 * @return mixed
	 */
	public static function exclude( $list ) {
		if ( is_array( $list ) ) {
			$list[] = self::SCRIPT_PATH;
		} elseif ( is_string( $list ) ) {
			$list = ( '' === trim( $list ) ? '' : $list . ', ' ) . self::SCRIPT_PATH;
		}
		return $list;
	}

	/**
	 * Adds the plugin's script handles to an exclusion list.
	 *
	 * @param mixed $list The list.
	 * @return mixed
	 */
	public static function exclude_handles( $list ) {
		return is_array( $list ) ? array_merge( $list, self::HANDLES ) : $list;
	}
}
