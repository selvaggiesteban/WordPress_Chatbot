<?php
if (!defined('ABSPATH')) exit;

$settings = get_option('wp_chatbot_settings');
$qa_pairs = get_option('wp_chatbot_qa_pairs', array());
$position = $settings['position'] ?? 'bottom-right';
$primary_color = $settings['primary_color'] ?? '#4285f4';

// Obtener tópicos únicos para los botones iniciales
$topics = array();
if (is_array($qa_pairs)) {
    foreach ($qa_pairs as $pair) {
        if (!empty($pair['topic'])) {
            $topics[] = $pair['topic'];
        }
    }
}
$unique_topics = array_unique($topics);
?>

<div id="wp-chatbot-container" class="wp-chatbot-pos-<?php echo esc_attr($position); ?>" style="--wp-chatbot-color: <?php echo esc_attr($primary_color); ?>;">
    <!-- FAB (Floating Action Button) -->
    <div id="wp-chatbot-fab">
        <span class="dashicons dashicons-format-chat"></span>
    </div>

    <!-- Chat Window -->
    <div id="wp-chatbot-window" class="wp-chatbot-hidden">
        <div id="wp-chatbot-header">
            <div class="wp-chatbot-header-info">
                <div class="wp-chatbot-avatar">
                    <?php if (($settings['bot_avatar'] ?? 'robot') === 'custom' && !empty($settings['custom_avatar_url'])): ?>
                        <img src="<?php echo esc_url($settings['custom_avatar_url']); ?>" alt="Bot">
                    <?php else: ?>
                        <span class="wp-chatbot-emoji-avatar">
                            <?php echo ($settings['bot_avatar'] ?? 'robot') === 'ai' ? '🧠' : '🤖'; ?>
                        </span>
                    <?php endif; ?>
                    <span class="wp-chatbot-status"></span>
                </div>
                <div class="wp-chatbot-title-group">
                    <strong><?php echo esc_html($settings['chat_title'] ?? 'Asistente Virtual'); ?></strong>
                    <span>En línea</span>
                </div>
            </div>
            <div class="wp-chatbot-header-actions">
                <?php if (!empty($settings['whatsapp_number'])): ?>
                    <a href="https://wa.me/<?php echo esc_attr($settings['whatsapp_number']); ?>" target="_blank" title="WhatsApp">
                        <span class="dashicons dashicons-whatsapp"></span>
                    </a>
                <?php endif; ?>
                <button id="wp-chatbot-close">&times;</button>
            </div>
        </div>

        <div id="wp-chatbot-messages">
            <div class="wp-chatbot-msg wp-chatbot-msg-bot">
                <div class="wp-chatbot-bubble">
                    <?php echo esc_html($settings['welcome_message'] ?? '¡Hola! ¿En qué puedo ayudarte?'); ?>
                </div>
            </div>

            <?php if (!empty($unique_topics)): ?>
                <div class="wp-chatbot-quick-replies">
                    <?php foreach ($unique_topics as $topic): ?>
                        <button class="wp-chatbot-topic-btn" data-topic="<?php echo esc_attr($topic); ?>">
                            <?php echo esc_html($topic); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="wp-chatbot-footer">
            <form id="wp-chatbot-form">
                <input type="text" id="wp-chatbot-input" placeholder="Escribe tu mensaje..." autocomplete="off">
                <button type="submit">
                    <span class="dashicons dashicons-paper-plane"></span>
                </button>
            </form>
        </div>
    </div>
</div>
