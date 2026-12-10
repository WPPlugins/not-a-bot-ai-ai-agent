/*
 * not-a-bot.ai AI Agent: starts every chat iframe the plugin put on the page (the chat bubble, and the chats inside
 * pages from the block, the Elementor widget and the shortcode). Each iframe carries its settings:
 *   data-nab-chat-url    the chat's address (https://chat.not-a-bot.ai/?agent=…&color=…, perhaps with &mode=)
 *   data-nab-start-open  "1": open on every desktop page
 *   data-nab-homepage    "1" or "0": whether this page is the site's front page
 *   data-nab-inline      "1": a chat inside the page, which keeps its own size and starts near the screen
 *   data-nab-load-after  when the chat starts loading: load (default), delay, interaction or now
 *   data-nab-delay       seconds, for delay and as the fallback of interaction
 * Iframes added later (a popup, content loaded on demand) are started when they appear.
 */
(function () {
  'use strict';

  var SELECTOR = 'iframe[data-nab-chat-url]';

  function start(frame) {
    var url = frame.getAttribute('data-nab-chat-url');
    if (!url || typeof window.notABotChatRuntime !== 'function') return;
    var homepage = frame.getAttribute('data-nab-homepage');
    window.notABotChatRuntime({
      frame: frame,
      chatUrl: url,
      startOpen: frame.getAttribute('data-nab-start-open') === '1',
      homepage: homepage === null ? undefined : homepage === '1',
      inline: frame.getAttribute('data-nab-inline') === '1',
      loadAfter: frame.getAttribute('data-nab-load-after') || 'load',
      delay: Number(frame.getAttribute('data-nab-delay')) || 0
    });
  }

  function startAll(root) {
    if (root.matches && root.matches(SELECTOR)) start(root);
    if (!root.querySelectorAll) return;
    var frames = root.querySelectorAll(SELECTOR);
    for (var i = 0; i < frames.length; i++) start(frames[i]);
  }

  function run() {
    startAll(document);
    if (!window.MutationObserver) return;
    new MutationObserver(function (changes) {
      for (var i = 0; i < changes.length; i++) {
        var added = changes[i].addedNodes;
        for (var j = 0; j < added.length; j++) {
          if (added[j].nodeType === 1) startAll(added[j]);
        }
      }
    }).observe(document.documentElement, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
})();
