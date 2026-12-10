<?php
/**
 * Plugin Name:       not-a-bot.ai AI Agent
 * Plugin URI:        https://www.not-a-bot.ai/integrations/wordpress/
 * Description:       Puts your not-a-bot.ai AI agent on your website: a chat bubble on every page, or a chat inside a page with a block, an Elementor widget or a shortcode.
 * Version:           1.1.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            not-a-bot.ai
 * Author URI:        https://not-a-bot.ai/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       not-a-bot-ai-ai-agent
 *
 * @package NotABotAiAgent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NABAI_VERSION', '1.1.0' );
define( 'NABAI_FILE', __FILE__ );
define( 'NABAI_DIR', plugin_dir_path( __FILE__ ) );
define( 'NABAI_URL', plugin_dir_url( __FILE__ ) );

require_once NABAI_DIR . 'includes/class-nabai-connection.php';
require_once NABAI_DIR . 'includes/class-nabai-options.php';
require_once NABAI_DIR . 'includes/class-nabai-embed.php';
require_once NABAI_DIR . 'includes/class-nabai-frontend.php';
require_once NABAI_DIR . 'includes/class-nabai-compat.php';
require_once NABAI_DIR . 'includes/class-nabai-admin.php';
require_once NABAI_DIR . 'includes/class-nabai-block.php';
require_once NABAI_DIR . 'includes/class-nabai-elementor.php';

NABAI_Frontend::init();
NABAI_Compat::init();
NABAI_Admin::init();
NABAI_Block::init();
NABAI_Elementor::init();
