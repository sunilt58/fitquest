<div class="chat-fab" id="chatFab">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
</div>

<div class="chat-window" id="chatWindow">
    <div class="chat-header">
        <div class="chat-header-title">
            <span class="chat-header-icon">&#9876;&#65039;</span>
            <span><?php echo t('chat_title'); ?></span>
        </div>
        <button type="button" class="chat-close" id="chatClose">&times;</button>
    </div>

    <div class="chat-messages" id="chatMessages">
        <div class="chat-msg chat-msg-bot">
            <?php echo t('chat_welcome'); ?>
        </div>
    </div>

    <div class="chat-input-row">
        <input type="text" id="chatInput" class="chat-input" placeholder="<?php echo t('chat_placeholder'); ?>">
        <button type="button" id="chatSend" class="chat-send-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="22" y1="2" x2="11" y2="13"/>
                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
        </button>
    </div>
</div>