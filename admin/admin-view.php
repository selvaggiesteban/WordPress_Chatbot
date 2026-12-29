<?php
if (!defined('ABSPATH')) exit;

$settings = get_option('wp_chatbot_settings');
$qa_pairs = get_option('wp_chatbot_qa_pairs', array());
?>

<div class="wrap wp-chatbot-admin">
    <h1><span class="dashicons dashicons-format-chat"></span> <?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <h2 class="nav-tab-wrapper">
        <a href="#general" class="nav-tab nav-tab-active" data-tab="general">General</a>
        <a href="#gemini" class="nav-tab" data-tab="gemini">IA Gemini</a>
        <a href="#knowledge" class="nav-tab" data-tab="knowledge">Base de Conocimientos</a>
        <a href="#design" class="nav-tab" data-tab="design">Diseño y UI</a>
    </h2>

    <form method="post" action="options.php">
        <?php
        settings_fields('wp_chatbot_settings_group');
        ?>

        <div class="wp-chatbot-content">
            <!-- Pestaña General -->
            <div id="tab-general" class="wp-chatbot-tab-content active">
                <div class="wp-chatbot-card">
                    <h3>Configuración General</h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Modo de Funcionamiento</th>
                            <td>
                                <select name="wp_chatbot_settings[mode]">
                                    <option value="hybrid" <?php selected($settings['mode'] ?? 'hybrid', 'hybrid'); ?>>Híbrido (IA + Q&A)</option>
                                    <option value="ai" <?php selected($settings['mode'] ?? '', 'ai'); ?>>Solo IA (Gemini)</option>
                                    <option value="manual" <?php selected($settings['mode'] ?? '', 'manual'); ?>>Solo Manual (Q&A)</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">WhatsApp (Fallback)</th>
                            <td>
                                <input type="text" name="wp_chatbot_settings[whatsapp_number]" value="<?php echo esc_attr($settings['whatsapp_number'] ?? ''); ?>" class="regular-text" placeholder="Ej: 5491112345678">
                                <p class="description">Número internacional sin símbolos (+ o espacios).</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Mensaje de Bienvenida</th>
                            <td>
                                <input type="text" name="wp_chatbot_settings[welcome_message]" value="<?php echo esc_attr($settings['welcome_message'] ?? ''); ?>" class="large-text">
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Pestaña Gemini -->
            <div id="tab-gemini" class="wp-chatbot-tab-content">
                <div class="wp-chatbot-card">
                    <h3>Configuración de Google Gemini</h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">API Key de Gemini</th>
                            <td>
                                <input type="password" name="wp_chatbot_settings[api_key]" value="<?php echo esc_attr($settings['api_key'] ?? ''); ?>" class="regular-text">
                                <p class="description">Consíguela en <a href="https://aistudio.google.com/app/apikey" target="_blank">Google AI Studio</a>.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Prompt del Sistema</th>
                            <td>
                                <textarea name="wp_chatbot_settings[custom_prompt]" rows="10" class="large-text"><?php echo esc_textarea($settings['custom_prompt'] ?? ''); ?></textarea>
                                <p class="description">Define la personalidad y reglas del chatbot.</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Pestaña Base de Conocimientos -->
            <div id="tab-knowledge" class="wp-chatbot-tab-content">
                <div class="wp-chatbot-card">
                    <h3>Gestión de Preguntas y Respuestas</h3>
                    <div id="qa-pairs-container">
                        <?php if (!empty($qa_pairs)): ?>
                            <?php foreach ($qa_pairs as $index => $pair): ?>
                                <div class="qa-pair-item">
                                    <div class="qa-pair-row">
                                        <input type="text" name="wp_chatbot_qa_pairs[<?php echo $index; ?>][topic]" value="<?php echo esc_attr($pair['topic']); ?>" placeholder="Tópico (ej: Envíos)">
                                        <input type="text" name="wp_chatbot_qa_pairs[<?php echo $index; ?>][question_label]" value="<?php echo esc_attr($pair['question_label']); ?>" placeholder="Pregunta corta (Botón)">
                                        <input type="text" name="wp_chatbot_qa_pairs[<?php echo $index; ?>][keywords]" value="<?php echo esc_attr($pair['keywords']); ?>" placeholder="Keywords (separadas por comas)">
                                    </div>
                                    <textarea name="wp_chatbot_qa_pairs[<?php echo $index; ?>][answer]" rows="3" placeholder="Respuesta del bot..."><?php echo esc_textarea($pair['answer']); ?></textarea>
                                    <button type="button" class="button remove-qa-pair">Eliminar</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="button button-secondary" id="add-qa-pair">Añadir Nuevo Par P&R</button>
                </div>
            </div>

            <!-- Pestaña Diseño -->
            <div id="tab-design" class="wp-chatbot-tab-content">
                <div class="wp-chatbot-card">
                    <h3>Diseño y Personalización</h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Título del Chat</th>
                            <td>
                                <input type="text" name="wp_chatbot_settings[chat_title]" value="<?php echo esc_attr($settings['chat_title'] ?? 'Asistente Virtual'); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Color Principal</th>
                            <td>
                                <input type="text" name="wp_chatbot_settings[primary_color]" value="<?php echo esc_attr($settings['primary_color'] ?? '#4285f4'); ?>" class="wp-color-picker">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Posición</th>
                            <td>
                                <select name="wp_chatbot_settings[position]">
                                    <option value="bottom-right" <?php selected($settings['position'] ?? 'bottom-right', 'bottom-right'); ?>>Derecha</option>
                                    <option value="bottom-left" <?php selected($settings['position'] ?? '', 'bottom-left'); ?>>Izquierda</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Avatar del Bot</th>
                            <td>
                                <select name="wp_chatbot_settings[bot_avatar]" id="bot_avatar_select">
                                    <option value="robot" <?php selected($settings['bot_avatar'] ?? 'robot', 'robot'); ?>>🤖 Robot</option>
                                    <option value="ai" <?php selected($settings['bot_avatar'] ?? '', 'ai'); ?>>🧠 IA</option>
                                    <option value="custom" <?php selected($settings['bot_avatar'] ?? '', 'custom'); ?>>Imagen Personalizada</option>
                                </select>
                                <div id="custom-avatar-wrapper" style="<?php echo (($settings['bot_avatar'] ?? '') == 'custom') ? '' : 'display:none;'; ?>">
                                    <input type="hidden" name="wp_chatbot_settings[custom_avatar_url]" id="custom_avatar_url" value="<?php echo esc_attr($settings['custom_avatar_url'] ?? ''); ?>">
                                    <button type="button" class="button" id="upload_avatar_btn">Seleccionar Imagen</button>
                                    <div id="avatar-preview" style="margin-top:10px;">
                                        <?php if (!empty($settings['custom_avatar_url'])): ?>
                                            <img src="<?php echo esc_url($settings['custom_avatar_url']); ?>" style="width:50px; height:50px; border-radius:50%;">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <?php submit_button(); ?>
    </form>
</div>

<script type="text/html" id="tmpl-qa-pair">
    <div class="qa-pair-item">
        <div class="qa-pair-row">
            <input type="text" name="wp_chatbot_qa_pairs[{{data.index}}][topic]" value="" placeholder="Tópico (ej: Envíos)">
            <input type="text" name="wp_chatbot_qa_pairs[{{data.index}}][question_label]" value="" placeholder="Pregunta corta (Botón)">
            <input type="text" name="wp_chatbot_qa_pairs[{{data.index}}][keywords]" value="" placeholder="Keywords (separadas por comas)">
        </div>
        <textarea name="wp_chatbot_qa_pairs[{{data.index}}][answer]" rows="3" placeholder="Respuesta del bot..."></textarea>
        <button type="button" class="button remove-qa-pair">Eliminar</button>
    </div>
</script>

