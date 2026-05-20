<div class="ai-chat-widget" id="aiChatWidget">
  <button class="ai-chat-toggle" id="aiChatToggle" type="button" aria-label="Open Quest AI">
    <span>AI</span>
  </button>

  <div class="ai-chat-box" id="aiChatBox">
    <div class="ai-chat-header">
      <div>
        <strong>Quest AI</strong>
        <span>Student Helper</span>
      </div>

      <button type="button" id="aiChatClose" aria-label="Close Quest AI">×</button>
    </div>

    <div class="ai-chat-body" id="aiChatBody">
      <div class="ai-message bot">
        <p>Hello! I’m Quest AI. I can help you explore computer parts, search topics, and understand each hardware lesson.</p>
      </div>

      <div class="ai-suggestion-list">
        <button type="button" class="ai-suggestion">How do I search for parts?</button>
        <button type="button" class="ai-suggestion">What happens when I click a part?</button>
        <button type="button" class="ai-suggestion">What topics can I explore?</button>
      </div>
    </div>

    <form class="ai-chat-form" id="aiChatForm">
      <input type="text" id="aiChatInput" placeholder="Ask Quest AI..." autocomplete="off" />
      <button type="submit">Send</button>
    </form>
  </div>
</div>