<?php
class WP_Chatbot_Admin {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function add_menu() {
        add_menu_page(
            'WordPress Chatbot',
            'Chatbot',
            'manage_options',
            'wp-chatbot',
            array($this, 'render_page'),
            'dashicons-format-chat',
            30
        );
    }

    public function register_settings() {
        register_setting(
            'wp_chatbot_settings_group',
            'wp_chatbot_settings',
            array($this, 'sanitize_settings')
        );
        
        // Registrar base de conocimientos (Q&A) por separado para facilitar su gestión
        register_setting(
            'wp_chatbot_settings_group',
            'wp_chatbot_qa_pairs',
            array($this, 'sanitize_qa_pairs')
        );
    }

    public function sanitize_settings($input) {
        $sanitized = array();
        $sanitized['mode'] = sanitize_text_field($input['mode'] ?? 'hybrid');
        $sanitized['chat_title'] = sanitize_text_field($input['chat_title'] ?? 'Asistente Virtual');
        $sanitized['welcome_message'] = sanitize_text_field($input['welcome_message'] ?? '');
        $sanitized['whatsapp_number'] = sanitize_text_field($input['whatsapp_number'] ?? '');
        $sanitized['api_key'] = sanitize_text_field($input['api_key'] ?? '');
        $sanitized['custom_prompt'] = wp_kses_post($input['custom_prompt'] ?? '');
        $sanitized['primary_color'] = sanitize_hex_color($input['primary_color'] ?? '#4285f4');
        $sanitized['position'] = sanitize_text_field($input['position'] ?? 'bottom-right');
        $sanitized['bot_avatar'] = sanitize_text_field($input['bot_avatar'] ?? 'robot');
        $sanitized['custom_avatar_url'] = esc_url_raw($input['custom_avatar_url'] ?? '');
        return $sanitized;
    }

    public function sanitize_qa_pairs($input) {
        if (!is_array($input)) return array();
        $sanitized = array();
        foreach ($input as $key => $pair) {
            if (!empty($pair['answer'])) {
                $sanitized[$key] = array(
                    'topic' => sanitize_text_field($pair['topic'] ?? ''),
                    'question_label' => sanitize_text_field($pair['question_label'] ?? ''),
                    'keywords' => sanitize_text_field($pair['keywords'] ?? ''),
                    'answer' => wp_kses_post($pair['answer'] ?? '')
                );
            }
        }
        return $sanitized;
    }

    public function enqueue_assets($hook) {
        if ('toplevel_page_wp-chatbot' !== $hook) return;
        wp_enqueue_style('wp-chatbot-admin', WP_CHATBOT_URL . 'assets/css/admin.css', array(), WP_CHATBOT_VERSION);
        wp_enqueue_script('wp-chatbot-admin', WP_CHATBOT_URL . 'assets/js/admin.js', array('jquery'), WP_CHATBOT_VERSION, true);
        wp_enqueue_media();
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');
    }

    public function render_page() {
        include WP_CHATBOT_ADMIN . 'admin-view.php';
    }
}
