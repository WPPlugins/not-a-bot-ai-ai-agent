=== not-a-bot.ai AI Agent ===
Contributors: notabotai
Tags: ai agent, chat, live chat, elementor, customer service
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Put your not-a-bot.ai AI agent on your website: a chat bubble on every page, or a chat inside a page with a block, an Elementor widget or a shortcode.

== Description ==

not-a-bot.ai builds AI agents that answer your visitors from your own website and documents, day and night, and pass on leads and requests to your team. This plugin puts your agent on your WordPress website, without touching code.

**What you get**

* **A chat bubble on your pages.** At the bottom right, on every page or only the pages you choose. It starts closed, or open on the home page, as you prefer.
* **A chat inside a page.** Add the "not-a-bot.ai AI agent" block in the block editor, drag the widget in Elementor, or use the `[notabot_agent]` shortcode in any other page builder.
* **Connected in one step.** Paste your agent's chat link from the not-a-bot.ai portal. The plugin checks the agent and shows its name and picture.
* **Fast pages.** The chat loads in its own frame, after your page has loaded, or at the visitor's first move if you prefer. Chats inside a page start only when they come near the screen. The plugin asks WP Rocket, LiteSpeed Cache, Autoptimize and SiteGround Optimizer to leave it alone.
* **Your analytics.** The chat's events (a conversation opened, a lead passed on) reach your page's Google Tag Manager data layer, without personal data.

You need a not-a-bot.ai account and an agent. Your first agent is free to try: [create one at not-a-bot.ai](https://portal.not-a-bot.ai/register). The plugin works with every not-a-bot.ai plan.

== Installation ==

1. Install and activate the plugin from Plugins › Add New.
2. In the [not-a-bot.ai portal](https://portal.not-a-bot.ai/agents), open your agent, choose **Share** and copy the chat link.
3. In WordPress, go to **Settings › not-a-bot.ai**, paste the link and save. The chat bubble shows on your pages.
4. Optional: choose where the bubble shows, or add the chat inside a page with the block, the Elementor widget or the shortcode.

== Frequently Asked Questions ==

= Where do I find my chat link? =

In the not-a-bot.ai portal: open your agent, choose Share and copy the chat link. You can also paste the website code from "Add to website…", or only the agent ID.

= Can I show the chat on some pages only? =

Yes. Under Settings › not-a-bot.ai, choose "Only on these pages" or "Every page except these" and enter the pages' addresses, one per line, such as `/contact`. End an address with `*` for a page and everything under it, such as `/shop/*`. If your site uses plain addresses (`?page_id=2`), paste each page's full address from the browser instead.

= How do I put the chat inside a page? =

Block editor: add the "not-a-bot.ai AI agent" block. Elementor: drag the "not-a-bot.ai AI agent" widget onto the page. Other page builders: use the shortcode `[notabot_agent height="600"]`. Each one uses the connected agent, unless you enter another chat link or agent ID in it. While you edit the page, a placeholder shows where the chat goes.

= Can I use a different agent on one page? =

Yes. Enter that agent's chat link or ID in the block or the widget, or in the shortcode: `[notabot_agent agent="your-agent-id"]`.

= My agent answers only me. Why? =

An agent in test mode answers only its owners, on its test link. It answers your visitors once it is live in the portal.

= Does the chat slow my site down? =

No. By default the chat starts loading once your page has loaded, in its own frame, so your page never waits for it. Under Settings › not-a-bot.ai, "Load the chat", you can also start it a few seconds later, or at the visitor's first scroll, tap, mouse move or key press: the best choice for speed scores. Chats inside a page start only when they come near the screen. The plugin's own scripts are small and load at the end of the page.

= Does the plugin set cookies? =

The plugin itself sets none. The chat, which runs on chat.not-a-bot.ai, sets a functional cookie that keeps a visitor's conversation together. Under Settings › Privacy you find suggested text for your privacy policy.

= Can I hide the bubble on some pages with code? =

Yes, with the `nabai_show_bubble` filter: `add_filter( 'nabai_show_bubble', function ( $show ) { return $show && ! is_checkout(); } );`

== Screenshots ==

1. Connect your agent: paste the chat link from the not-a-bot.ai portal and the plugin checks the connection.
2. The chat bubble on a website, here on a phone, with the agent's name beside it.
3. Choose when the chat loads, its colour and the pages where it shows.
4. Elementor: drag the "not-a-bot.ai AI agent" widget onto a page to show the chat inside it.

== External services ==

This plugin connects your website to not-a-bot.ai, the service that runs your AI agent. It is needed for the plugin to do anything.

* **The chat (chat.not-a-bot.ai).** On the pages where the chat shows, the visitor's browser loads the chat from `https://chat.not-a-bot.ai/` in a frame. It sends your agent's ID, the colour you chose and the address of the page the visitor is on. When the visitor chats, what they type and any file they send go to not-a-bot.ai to answer them. The chat sets a functional cookie to keep the conversation together.
* **The agent check (api.not-a-bot.ai).** When you open Settings › not-a-bot.ai, your website asks `https://api.not-a-bot.ai/` for your agent's name and picture, sending only your agent's ID. No visitor data is sent.

The service is provided by not-a-bot.ai (BASOK bv, Belgium): [terms](https://not-a-bot.ai/terms/), [privacy statement](https://not-a-bot.ai/privacy/).

== Changelog ==

= 1.1.0 =
* "Load the chat": the chat starts once the page has loaded (new default), a few seconds later, at the visitor's first move, or right away.
* Chats inside a page start when they come near the screen.
* The bubble's frame lets clicks through until the chat has appeared, and the browser connects to the chat early.

= 1.0.0 =
* First release: the chat bubble with page rules, the block, the Elementor widget and the shortcode.

== Upgrade Notice ==

= 1.1.0 =
The chat now loads after your page by default, so your pages load faster.

= 1.0.0 =
First release.
