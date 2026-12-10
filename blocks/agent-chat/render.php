<?php
/**
 * The "not-a-bot.ai AI agent" block on the published page.
 *
 * @package NotABotAiAgent
 *
 * @var array $attributes The block's settings: agent, height, title.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nabai_chat = NABAI_Embed::inline_html( $attributes );
if ( '' !== $nabai_chat ) {
	echo '<div ' . wp_kses_data( get_block_wrapper_attributes() ) . '>' . wp_kses( $nabai_chat, NABAI_Embed::allowed_html() ) . '</div>';
}
