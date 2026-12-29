<?php
/**
 * Plugin Name: WordPress Chatbot
 * Plugin URI: https://tudominio.com
 * Description: Un chatbot híbrido que combina Google Gemini AI, base de conocimientos Q&A y soporte por WhatsApp.
 * Version: 1.0.0
 * Author: Esteban Selvaggi
 * Text Domain: wordpress-chatbot
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('WP_CHATBOT_VERSION', '1.0.0');
define('WP_CHATBOT_PATH', plugin_dir_path(__FILE__));
define('WP_CHATBOT_URL', plugin_dir_url(__FILE__));
define('WP_CHATBOT_INC', WP_CHATBOT_PATH . 'includes/');
define('WP_CHATBOT_ADMIN', WP_CHATBOT_PATH . 'admin/');
define('WP_CHATBOT_ASSETS', WP_CHATBOT_URL . 'assets/');

/**
 * Clase principal del plugin - Patrón Singleton
 */
class WordPress_Chatbot {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        // Cargaremos las clases lógicas aquí
        require_once WP_CHATBOT_INC . 'class-wp-chatbot-admin.php';
        require_once WP_CHATBOT_INC . 'class-wp-chatbot-public.php';
        require_once WP_CHATBOT_INC . 'class-wp-chatbot-api.php';
        require_once WP_CHATBOT_INC . 'class-wp-chatbot-qa.php';
    }

    private function init_hooks() {
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        add_action('plugins_loaded', array($this, 'init_plugin'));
    }

    public function activate() {
        // Crear directorio para PDFs
        $upload_dir = wp_upload_dir();
        $pdf_dir = $upload_dir['basedir'] . '/wp-chatbot-docs';
        if (!file_exists($pdf_dir)) {
            wp_mkdir_p($pdf_dir);
            file_put_contents($pdf_dir . '/.htaccess', "Options -Indexes\n<Files *.pdf>\nOrder Deny,Allow\nDeny from all\n</Files>");
        }

        // Opciones por defecto
        if (!get_option('wp_chatbot_settings')) {
            $defaults = array(
                'mode' => 'hybrid',
                'chat_title' => 'Asistente Virtual',
                'welcome_message' => '¡Hola! ¿En qué puedo ayudarte hoy?',
                'whatsapp_number' => '',
                'primary_color' => '#4285f4',
                'position' => 'bottom-right',
                'bot_avatar' => 'robot',
                'api_key' => '',
                'custom_prompt' => 'Eres un asistente virtual amable y profesional.',
            );
            add_option('wp_chatbot_settings', $defaults);
        }
    }

    public function deactivate() {
        // Limpieza si es necesaria
    }

    public function init_plugin() {
        // Inicializar componentes
        new WP_Chatbot_Admin();
        new WP_Chatbot_Public();
    }
}

// Iniciar el plugin
function wp_chatbot_init() {
    return WordPress_Chatbot::get_instance();
}
wp_chatbot_init();
