/*
 * The "not-a-bot.ai AI agent" block in the block editor: settings in the sidebar, and a placeholder of the chat's
 * size in the page (no chat starts while the page is edited). The published page gets the chat from render.php.
 * Plain JavaScript on the editor's globals: no build step.
 */
(function (wp) {
  'use strict';

  var el = wp.element.createElement;
  var __ = wp.i18n.__;
  var sprintf = wp.i18n.sprintf;
  var be = wp.blockEditor;
  var c = wp.components;
  var editor = window.nabaiBlockEditor || { agentId: '', settingsUrl: '' };

  var MIN = 300, MAX = 1200;

  function agentLine(agent) {
    var value = (agent || '').trim();
    // translators: %s: the agent's chat link or ID
    if (value) return sprintf(__('Agent: %s', 'not-a-bot-ai-ai-agent'), value);
    // translators: %s: the agent's ID
    if (editor.agentId) return sprintf(__('Agent: %s (connected under Settings › not-a-bot.ai)', 'not-a-bot-ai-ai-agent'), editor.agentId);
    return __('No agent connected yet: connect one under Settings › not-a-bot.ai, or enter a chat link or agent ID in the block’s settings.', 'not-a-bot-ai-ai-agent');
  }

  wp.blocks.registerBlockType('not-a-bot-ai-ai-agent/agent-chat', {
    edit: function (props) {
      var a = props.attributes;
      var height = Math.max(MIN, Math.min(MAX, Number(a.height) || 600));
      var blockProps = be.useBlockProps({
        className: 'nabai-placeholder',
        style: {
          boxSizing: 'border-box', display: 'flex', flexDirection: 'column', justifyContent: 'center',
          alignItems: 'center', gap: '8px', height: height + 'px', padding: '24px', border: '2px dashed #8F6DFF',
          borderRadius: '12px', background: '#F6F4FF', color: '#2D2D3A', textAlign: 'center'
        }
      });

      return el(wp.element.Fragment, null,
        el(be.InspectorControls, null,
          el(c.PanelBody, { title: __('Chat', 'not-a-bot-ai-ai-agent') },
            el(c.TextControl, {
              label: __('Chat link or agent ID', 'not-a-bot-ai-ai-agent'),
              help: __('Leave empty for the agent connected under Settings › not-a-bot.ai.', 'not-a-bot-ai-ai-agent'),
              value: a.agent,
              onChange: function (value) { props.setAttributes({ agent: value }); },
              __nextHasNoMarginBottom: true
            }),
            el(c.RangeControl, {
              label: __('Height (px)', 'not-a-bot-ai-ai-agent'),
              min: MIN, max: MAX, step: 10,
              value: height,
              onChange: function (value) { props.setAttributes({ height: value || 600 }); },
              __nextHasNoMarginBottom: true
            }),
            el(c.TextControl, {
              label: __('Name for screen readers', 'not-a-bot-ai-ai-agent'),
              help: __('Default: “Chat with our AI agent”.', 'not-a-bot-ai-ai-agent'),
              value: a.title,
              onChange: function (value) { props.setAttributes({ title: value }); },
              __nextHasNoMarginBottom: true
            })
          )
        ),
        el('div', blockProps,
          el('strong', null, __('not-a-bot.ai AI agent', 'not-a-bot-ai-ai-agent')),
          el('span', null, agentLine(a.agent)),
          // translators: %d: the chat's height in pixels
          el('span', null, sprintf(__('The chat shows here on the published page, %d px high.', 'not-a-bot-ai-ai-agent'), height))
        )
      );
    },
    save: function () {
      return null;
    }
  });
})(window.wp);
