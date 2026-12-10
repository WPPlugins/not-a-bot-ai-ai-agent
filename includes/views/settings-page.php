<?php
/**
 * Settings › not-a-bot.ai.
 *
 * @package NotABotAiAgent
 *
 * @var array  $options The settings.
 * @var string $name    The option's name, for the fields.
 * @var string $host    This site's host name.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nabai_connected = '' !== $options['agent_id'];
$nabai_modes     = array(
	'auto'    => __( 'Automatic: open on the desktop home page, a bubble on other pages', 'not-a-bot-ai-ai-agent' ),
	'bubble'  => __( 'Bubble: starts closed; on a desktop with the agent’s name beside it', 'not-a-bot-ai-ai-agent' ),
	'compact' => __( 'Compact: starts closed, as a small bubble on every screen', 'not-a-bot-ai-ai-agent' ),
	'open'    => __( 'Open: starts open on every page', 'not-a-bot-ai-ai-agent' ),
);
$nabai_load_after = array(
	'load'        => __( 'After the page has loaded (recommended): your page comes first, the chat follows when the browser is idle', 'not-a-bot-ai-ai-agent' ),
	'delay'       => __( 'A few seconds after the page has loaded', 'not-a-bot-ai-ai-agent' ),
	'interaction' => __( 'At the visitor’s first move (scroll, tap, mouse or key), or a few seconds after the page has loaded: best for speed scores', 'not-a-bot-ai-ai-agent' ),
	'now'         => __( 'Right away, together with the page', 'not-a-bot-ai-ai-agent' ),
);
$nabai_show_on   = array(
	'all'    => __( 'Every page', 'not-a-bot-ai-ai-agent' ),
	'only'   => __( 'Only on these pages', 'not-a-bot-ai-ai-agent' ),
	'except' => __( 'Every page except these', 'not-a-bot-ai-ai-agent' ),
);
?>
<div class="wrap nabai-settings">
	<h1><?php esc_html_e( 'not-a-bot.ai AI Agent', 'not-a-bot-ai-ai-agent' ); ?></h1>
	<p class="nabai-lead"><?php esc_html_e( 'Put your AI agent on this website: a chat bubble on your pages, or a chat inside a page.', 'not-a-bot-ai-ai-agent' ); ?></p>

	<form method="post" action="options.php" novalidate>
		<?php settings_fields( 'nabai' ); ?>

		<div class="nabai-card">
			<h2><?php esc_html_e( '1. Connect your agent', 'not-a-bot-ai-ai-agent' ); ?></h2>
			<p>
				<label for="nabai-connection"><strong><?php esc_html_e( 'Chat link or agent ID', 'not-a-bot-ai-ai-agent' ); ?></strong></label>
			</p>
			<input type="text" id="nabai-connection" class="large-text code" name="<?php echo esc_attr( $name ); ?>[connection]"
				value="<?php echo esc_attr( NABAI_Options::connection_label( $options ) ); ?>"
				placeholder="https://chat.not-a-bot.ai/?agent=…" autocomplete="off" spellcheck="false"
				aria-describedby="nabai-connection-help" data-agent-id="<?php echo esc_attr( $options['agent_id'] ); ?>">
			<p class="description" id="nabai-connection-help">
				<?php
				echo wp_kses_post(
					sprintf(
					/* translators: %s: link to the not-a-bot.ai portal */
					esc_html__( 'In the %s, open your agent, choose Share and copy the chat link. You can also paste the website code, or only the agent ID. Empty the field to disconnect.', 'not-a-bot-ai-ai-agent' ),
					'<a href="' . esc_url( NABAI_Connection::PORTAL_URL ) . '" target="_blank" rel="noopener">' . esc_html__( 'not-a-bot.ai portal', 'not-a-bot-ai-ai-agent' ) . '</a>'
					)
				);
				?>
			</p>

			<div id="nabai-agent-check" class="nabai-agent" aria-live="polite" <?php echo $nabai_connected ? '' : 'hidden'; ?>></div>

			<?php if ( ! $nabai_connected ) : ?>
				<p class="nabai-signup">
					<?php esc_html_e( 'No agent yet?', 'not-a-bot-ai-ai-agent' ); ?>
					<a href="<?php echo esc_url( NABAI_Connection::SIGNUP_URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Create one at not-a-bot.ai', 'not-a-bot-ai-ai-agent' ); ?></a>
				</p>
			<?php endif; ?>
		</div>

		<div class="nabai-card">
			<h2><?php esc_html_e( '2. Chat bubble', 'not-a-bot-ai-ai-agent' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Show the chat bubble', 'not-a-bot-ai-ai-agent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[bubble]" value="1" <?php checked( $options['bubble'] ); ?>>
							<?php esc_html_e( 'Show the chat bubble at the bottom right of the pages', 'not-a-bot-ai-ai-agent' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'How it starts', 'not-a-bot-ai-ai-agent' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'How it starts', 'not-a-bot-ai-ai-agent' ); ?></legend>
							<?php foreach ( $nabai_modes as $nabai_value => $nabai_label ) : ?>
								<label class="nabai-choice">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[mode]" value="<?php echo esc_attr( $nabai_value ); ?>" <?php checked( $options['mode'], $nabai_value ); ?>>
									<?php echo esc_html( $nabai_label ); ?>
								</label>
							<?php endforeach; ?>
							<label class="nabai-choice nabai-sub">
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[start_open]" value="1" <?php checked( $options['start_open'] ); ?>>
								<?php esc_html_e( 'Automatic: open on every desktop page, not only the home page', 'not-a-bot-ai-ai-agent' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'On a phone the chat always starts as a bubble, except in Open.', 'not-a-bot-ai-ai-agent' ); ?></p>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Load the chat', 'not-a-bot-ai-ai-agent' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Load the chat', 'not-a-bot-ai-ai-agent' ); ?></legend>
							<?php foreach ( $nabai_load_after as $nabai_value => $nabai_label ) : ?>
								<label class="nabai-choice">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[load_after]" value="<?php echo esc_attr( $nabai_value ); ?>" <?php checked( $options['load_after'], $nabai_value ); ?>>
									<?php echo esc_html( $nabai_label ); ?>
								</label>
							<?php endforeach; ?>
							<p>
								<label for="nabai-load-delay"><?php esc_html_e( 'Seconds', 'not-a-bot-ai-ai-agent' ); ?></label>
								<input type="number" id="nabai-load-delay" class="small-text" min="0" max="<?php echo esc_attr( (string) NABAI_Options::MAX_LOAD_DELAY ); ?>" step="1"
									name="<?php echo esc_attr( $name ); ?>[load_delay]" value="<?php echo esc_attr( (string) $options['load_delay'] ); ?>" aria-describedby="nabai-load-delay-help">
							</p>
							<p class="description" id="nabai-load-delay-help"><?php esc_html_e( 'For “A few seconds after”, and for “At the visitor’s first move” when the visitor does not move (0: wait for a move). The chat loads in its own frame, so your page never waits for it. Chats inside a page also start only when they come near the screen.', 'not-a-bot-ai-ai-agent' ); ?></p>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="nabai-color"><?php esc_html_e( 'Colour', 'not-a-bot-ai-ai-agent' ); ?></label></th>
					<td>
						<input type="text" id="nabai-color" class="regular-text code" name="<?php echo esc_attr( $name ); ?>[color]"
							value="<?php echo esc_attr( '' !== $options['color'] ? '#' . $options['color'] : '' ); ?>" placeholder="#8F6DFF" maxlength="7" aria-describedby="nabai-color-help">
						<p class="description" id="nabai-color-help"><?php esc_html_e( 'Taken from the chat link. Leave empty for the default. White text must be readable on it.', 'not-a-bot-ai-ai-agent' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Where it shows', 'not-a-bot-ai-ai-agent' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Where it shows', 'not-a-bot-ai-ai-agent' ); ?></legend>
							<?php foreach ( $nabai_show_on as $nabai_value => $nabai_label ) : ?>
								<label class="nabai-choice">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[show_on]" value="<?php echo esc_attr( $nabai_value ); ?>" <?php checked( $options['show_on'], $nabai_value ); ?>>
									<?php echo esc_html( $nabai_label ); ?>
								</label>
							<?php endforeach; ?>
							<p>
								<label for="nabai-pages"><?php esc_html_e( 'Pages, one per line', 'not-a-bot-ai-ai-agent' ); ?></label>
							</p>
							<textarea id="nabai-pages" class="large-text code" rows="4" name="<?php echo esc_attr( $name ); ?>[pages]" aria-describedby="nabai-pages-help" placeholder="/contact&#10;/shop/*"><?php echo esc_textarea( implode( "\n", $options['pages'] ) ); ?></textarea>
							<p class="description" id="nabai-pages-help"><?php esc_html_e( 'The page’s address on this site, such as /contact. End with * for a page and everything under it, such as /shop/*.', 'not-a-bot-ai-ai-agent' ); ?></p>
							<?php if ( '' === get_option( 'permalink_structure' ) ) : ?>
								<p class="description"><?php esc_html_e( 'This site uses plain addresses (?page_id=…): paste each page’s full address from the browser, such as /?page_id=2. Sections with * need other permalinks (Settings › Permalinks).', 'not-a-bot-ai-ai-agent' ); ?></p>
							<?php endif; ?>
						</fieldset>
					</td>
				</tr>
			</table>
		</div>

		<?php submit_button(); ?>
	</form>

	<div class="nabai-card">
		<h2><?php esc_html_e( '3. A chat inside a page', 'not-a-bot-ai-ai-agent' ); ?></h2>
		<p><?php esc_html_e( 'To show the chat inside a page instead of, or besides, the bubble:', 'not-a-bot-ai-ai-agent' ); ?></p>
		<ul class="nabai-list">
			<li><?php esc_html_e( 'Block editor: add the “not-a-bot.ai AI agent” block.', 'not-a-bot-ai-ai-agent' ); ?></li>
			<li><?php esc_html_e( 'Elementor: drag the “not-a-bot.ai AI agent” widget onto the page.', 'not-a-bot-ai-ai-agent' ); ?></li>
			<li>
				<?php esc_html_e( 'Any other page builder: use the shortcode', 'not-a-bot-ai-ai-agent' ); ?>
				<code>[notabot_agent height="600"]</code>
			</li>
		</ul>
		<p class="description"><?php esc_html_e( 'Each one uses the agent connected above, unless you enter another chat link or agent ID in it.', 'not-a-bot-ai-ai-agent' ); ?></p>
	</div>

	<div class="nabai-card">
		<h2><?php esc_html_e( 'Good to know', 'not-a-bot-ai-ai-agent' ); ?></h2>
		<ul class="nabai-list">
			<li>
				<?php
				echo wp_kses_post(
					sprintf(
					/* translators: %s: this website's host name, such as example.com */
					esc_html__( 'Using a welcome message per page or chat events in Google Tag Manager? In the portal, add %s to the “Web site domain whitelist” in your agent’s settings (Welcome & chat).', 'not-a-bot-ai-ai-agent' ),
					'<code>' . esc_html( (string) $host ) . '</code>'
					)
				);
				?>
			</li>
			<li><?php esc_html_e( 'An agent in test mode answers only you, on its test link. It answers your visitors once it is live.', 'not-a-bot-ai-ai-agent' ); ?></li>
			<li>
				<?php
				echo wp_kses_post(
					sprintf(
					/* translators: %s: link to Settings › Privacy */
					esc_html__( 'The chat sets a functional cookie to keep a conversation together. Mention the chat in your privacy policy: see the suggested text under %s.', 'not-a-bot-ai-ai-agent' ),
					'<a href="' . esc_url( admin_url( 'options-privacy.php?tab=policyguide' ) ) . '">' . esc_html__( 'Settings › Privacy', 'not-a-bot-ai-ai-agent' ) . '</a>'
					)
				);
				?>
			</li>
			<li><?php esc_html_e( 'Caching plugin? The plugin asks WP Rocket, LiteSpeed Cache, Autoptimize and SiteGround Optimizer to leave the chat alone. With another one, exclude “not-a-bot-ai-ai-agent” from delaying and combining JavaScript.', 'not-a-bot-ai-ai-agent' ); ?></li>
		</ul>
	</div>
</div>
