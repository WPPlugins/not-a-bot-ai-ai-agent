/*
 * Settings › not-a-bot.ai: shows the connected agent's name and picture, read from not-a-bot.ai through the site
 * (GET /wp-json/nabai/v1/check), so a wrong link or ID shows at once.
 */
(function () {
  'use strict';

  var __ = window.wp.i18n.__;
  var apiFetch = window.wp.apiFetch;
  var box = document.getElementById('nabai-agent-check');
  var field = document.getElementById('nabai-connection');
  if (!box || !field) return;

  var agentId = field.getAttribute('data-agent-id') || '';

  function show(state, title, text, image) {
    box.hidden = false;
    box.className = 'nabai-agent nabai-agent--' + state;
    box.textContent = '';
    if (image) {
      var img = document.createElement('img');
      img.src = image;
      img.alt = '';
      img.width = 48;
      img.height = 48;
      box.appendChild(img);
    }
    var body = document.createElement('div');
    var strong = document.createElement('strong');
    strong.textContent = title;
    body.appendChild(strong);
    if (text) {
      var p = document.createElement('span');
      p.textContent = text;
      body.appendChild(p);
    }
    box.appendChild(body);
    if (state !== 'loading') {
      var again = document.createElement('button');
      again.type = 'button';
      again.className = 'button button-secondary';
      again.textContent = __('Check again', 'not-a-bot-ai-ai-agent');
      again.addEventListener('click', check);
      box.appendChild(again);
    }
  }

  function check(event) {
    if (!agentId) return;
    // "Check again" asks not-a-bot.ai again; opening the page may use the last answer (5 minutes)
    var fresh = event && event.type === 'click' ? '&fresh=1' : '';
    show('loading', __('Checking your agent…', 'not-a-bot-ai-ai-agent'));
    apiFetch({ path: '/nabai/v1/check?agent=' + encodeURIComponent(agentId) + fresh })
      .then(function (result) {
        if (result.status === 'ok') {
          show('ok', result.name || agentId, __('Connected. Your agent is on the pages you chose below.', 'not-a-bot-ai-ai-agent'), result.image);
        } else if (result.status === 'not_found') {
          show('error', __('Agent not found', 'not-a-bot-ai-ai-agent'), __('not-a-bot.ai has no agent with this ID. Copy the chat link again from the portal.', 'not-a-bot-ai-ai-agent'));
        } else {
          show('warning', __('Could not reach not-a-bot.ai', 'not-a-bot-ai-ai-agent'), __('The agent could not be checked just now. The chat still works if the link is right.', 'not-a-bot-ai-ai-agent'));
        }
      })
      .catch(function () {
        show('warning', __('Could not check the agent', 'not-a-bot-ai-ai-agent'), __('Try again in a moment.', 'not-a-bot-ai-ai-agent'));
      });
  }

  check();
})();
