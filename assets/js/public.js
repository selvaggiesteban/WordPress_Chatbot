jQuery(document).ready(function($) {
    const $container = $('#wp-chatbot-container');
    const $window = $('#wp-chatbot-window');
    const $fab = $('#wp-chatbot-fab');
    const $close = $('#wp-chatbot-close');
    const $messages = $('#wp-chatbot-messages');
    const $form = $('#wp-chatbot-form');
    const $input = $('#wp-chatbot-input');

    // Abrir/Cerrar Chat
    $fab.on('click', function() {
        $window.toggleClass('wp-chatbot-hidden');
        if (!$window.hasClass('wp-chatbot-hidden')) {
            $input.focus();
            scrollToBottom();
        }
    });

    $close.on('click', function() {
        $window.addClass('wp-chatbot-hidden');
    });

    // Enviar Mensaje
    $form.on('submit', function(e) {
        e.preventDefault();
        const message = $input.val().trim();
        if (!message) return;

        appendMessage('user', message);
        $input.val('');
        
        processQuery({ message: message });
    });

    // Botones de Tópico
    $(document).on('click', '.wp-chatbot-topic-btn', function() {
        const topic = $(this).data('topic');
        appendMessage('user', topic);
        $('.wp-chatbot-quick-replies').fadeOut();
        
        processQuery({ topic: topic });
    });

    function processQuery(data) {
        showTypingIndicator();

        $.ajax({
            url: wpChatbotData.ajax_url,
            type: 'POST',
            data: {
                action: 'wp_chatbot_query',
                nonce: wpChatbotData.nonce,
                ...data
            },
            success: function(response) {
                removeTypingIndicator();
                if (response.success) {
                    if (response.data.type === 'qa_list') {
                        appendMessage('bot', 'He encontrado varias opciones sobre ese tema. ¿Cuál te interesa?');
                        appendQuickReplies(response.data.questions);
                    } else {
                        appendMessage('bot', response.data.message);
                    }
                } else {
                    appendMessage('bot', 'Lo siento, ha ocurrido un error al procesar tu mensaje.');
                }
            },
            error: function() {
                removeTypingIndicator();
                appendMessage('bot', 'No he podido conectar con el servidor. Inténtalo de nuevo.');
            }
        });
    }

    function appendMessage(role, text) {
        const msgHtml = `
            <div class="wp-chatbot-msg wp-chatbot-msg-${role}">
                <div class="wp-chatbot-bubble">${text}</div>
            </div>
        `;
        $messages.append(msgHtml);
        scrollToBottom();
    }

    function appendQuickReplies(questions) {
        let buttonsHtml = '<div class="wp-chatbot-quick-replies">';
        questions.forEach(q => {
            buttonsHtml += `<button class="wp-chatbot-qa-btn" data-id="${q.id}">${q.question}</button>`;
        });
        buttonsHtml += '</div>';
        $messages.append(buttonsHtml);
        scrollToBottom();
    }

    // Handler para preguntas específicas de una lista de Q&A
    $(document).on('click', '.wp-chatbot-qa-btn', function() {
        const id = $(this).data('id');
        const text = $(this).text();
        appendMessage('user', text);
        $(this).parent().fadeOut();
        
        processQuery({ question_id: id });
    });

    function showTypingIndicator() {
        const indicator = `
            <div id="wp-chatbot-typing" class="wp-chatbot-msg wp-chatbot-msg-bot">
                <div class="wp-chatbot-bubble">...</div>
            </div>
        `;
        $messages.append(indicator);
        scrollToBottom();
    }

    function removeTypingIndicator() {
        $('#wp-chatbot-typing').remove();
    }

    function scrollToBottom() {
        $messages.scrollTop($messages[0].scrollHeight);
    }
});
