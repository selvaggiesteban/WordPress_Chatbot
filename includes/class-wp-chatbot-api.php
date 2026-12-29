<?php
class WP_Chatbot_API {
    private $api_key;
    private $system_prompt;

    public function __construct() {
        $settings = get_option('wp_chatbot_settings', array());
        $this->api_key = $settings['api_key'] ?? '';
        $this->system_prompt = $settings['custom_prompt'] ?? 'Eres un asistente virtual amable y profesional.';
    }

    public function get_response($message) {
        if (empty($this->api_key)) {
            error_log('WP Chatbot: API Key no configurada.');
            return 'Lo siento, el servicio de IA no está configurado correctamente (API Key faltante).';
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $this->api_key;
        
        $request_data = array(
            'contents' => array(
                array(
                    'role' => 'user',
                    'parts' => array(
                        array('text' => $message)
                    )
                )
            ),
            'system_instruction' => array(
                'parts' => array(
                    array('text' => $this->system_prompt)
                )
            ),
            'generationConfig' => array(
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 1024,
            )
        );

        $response = wp_remote_post($url, array(
            'headers' => array('Content-Type' => 'application/json'),
            'body' => json_encode($request_data),
            'timeout' => 45
        ));

        if (is_wp_error($response)) {
            error_log('WP Chatbot Error: ' . $response->get_error_message());
            return 'Lo siento, he tenido un problema de conexión con mi motor de IA. Por favor, intenta de nuevo.';
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($response_code !== 200) {
            $error_msg = $body['error']['message'] ?? 'Error desconocido de la API';
            error_log('WP Chatbot API Error (' . $response_code . '): ' . $error_msg);
            
            if ($response_code === 401 || $response_code === 403) {
                return 'Hay un problema con la autenticación de la IA. Por favor, revisa la API Key.';
            }
            return 'En este momento mi motor de IA está teniendo dificultades técnicas. ¿Podrías intentar con otra pregunta?';
        }

        if (!empty($body['candidates'][0]['content']['parts'][0]['text'])) {
            return $body['candidates'][0]['content']['parts'][0]['text'];
        }

        // Manejo de bloqueos por seguridad/filtro de Google
        if (isset($body['promptFeedback']['blockReason'])) {
            return 'Lo siento, no puedo responder a esa consulta por políticas de seguridad del contenido.';
        }

        return 'No he podido procesar tu solicitud. ¿Podrías reformular tu pregunta?';
    }
}

