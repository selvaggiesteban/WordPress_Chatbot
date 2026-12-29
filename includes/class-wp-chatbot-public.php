<?php
class WP_Chatbot_Public {
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_footer', array($this, 'render_widget'));
        
        // Handlers AJAX
        add_action('wp_ajax_wp_chatbot_query', array($this, 'handle_query'));
        add_action('wp_ajax_nopriv_wp_chatbot_query', array($this, 'handle_query'));
    }

    public function enqueue_assets() {
        wp_enqueue_style('dashicons');
        wp_enqueue_style('wp-chatbot-public', WP_CHATBOT_URL . 'assets/css/public.css', array(), WP_CHATBOT_VERSION);
        wp_enqueue_script('wp-chatbot-public', WP_CHATBOT_URL . 'assets/js/public.js', array('jquery'), WP_CHATBOT_VERSION, true);
        
        $settings = get_option('wp_chatbot_settings');
        wp_localize_script('wp-chatbot-public', 'wpChatbotData', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_chatbot_nonce'),
            'settings' => $settings
        ));
    }

    public function render_widget() {
        include WP_CHATBOT_INC . 'chatbot-widget.php';
    }

    public function handle_query() {
        check_ajax_referer('wp_chatbot_nonce', 'nonce');

        $settings = get_option('wp_chatbot_settings');
        $mode = $settings['mode'] ?? 'hybrid';
        $qa = new WP_Chatbot_QA();
        $api = new WP_Chatbot_API();

        // 1. Respuesta por ID directo (selección de pregunta)
        if (isset($_POST['question_id'])) {
            $answer = $qa->get_answer(sanitize_key($_POST['question_id']));
            wp_send_json_success(array('message' => $answer));
        }

        // 2. Búsqueda por Tópico (clic en botón)
        if (isset($_POST['topic'])) {
            $topic = sanitize_text_field($_POST['topic']);
            $questions = $qa->find_by_topic($topic);
            wp_send_json_success(array('type' => 'qa_list', 'questions' => $questions));
        }

        // 3. Búsqueda por Mensaje (texto libre)
        if (isset($_POST['message'])) {
            $message = sanitize_text_field($_POST['message']);

            // Si no es "Solo IA", buscar en Q&A local (coincidencia de palabras clave)
            if ($mode !== 'ai') {
                $topic_found = $qa->find_by_keywords($message);
                if ($topic_found) {
                    $questions = $qa->find_by_topic($topic_found);
                    // Solo enviamos la lista si hay preguntas asociadas, de lo contrario seguimos a la IA
                    if (!empty($questions)) {
                        wp_send_json_success(array('type' => 'qa_list', 'questions' => $questions));
                    }
                }
            }

            // Si el modo es "Manual" y no encontramos nada arriba, enviamos mensaje por defecto
            if ($mode === 'manual') {
                wp_send_json_success(array('message' => 'No he encontrado información exacta en mi base de conocimientos, pero puedes consultarnos por WhatsApp.'));
            }

            // Consultar a Gemini (Híbrido o IA)
            // Aquí entra el uso "libre": si no hubo match exacto arriba, la IA responde
            $response = $api->get_response($message);
            wp_send_json_success(array('message' => $response));
        }

        wp_send_json_error(array('message' => 'Solicitud no válida.'));
    }
}
