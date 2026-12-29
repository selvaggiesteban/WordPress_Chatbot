jQuery(document).ready(function($) {
    // Inicializar Color Picker
    $('.wp-color-picker').wpColorPicker();

    // Gestión de Pestañas
    $('.nav-tab-wrapper .nav-tab').on('click', function(e) {
        e.preventDefault();
        const tabId = $(this).data('tab');

        // Cambiar pestaña activa
        $('.nav-tab-wrapper .nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');

        // Mostrar contenido correspondiente
        $('.wp-chatbot-tab-content').removeClass('active');
        $('#tab-' + tabId).addClass('active');

        // Actualizar URL sin recargar (opcional, para mantener estado al refrescar)
        const newUrl = window.location.href.split('#')[0] + '#' + tabId;
        window.history.replaceState(null, null, newUrl);
    });

    // Mantener pestaña activa al recargar si hay un hash en la URL
    const hash = window.location.hash.replace('#', '');
    if (hash && $('.nav-tab[data-tab="' + hash + '"]').length) {
        $('.nav-tab[data-tab="' + hash + '"]').trigger('click');
    }

    // Gestión de Q&A Pairs
    let qaIndex = $('.qa-pair-item').length;

    $('#add-qa-pair').on('click', function() {
        const template = wp.template('qa-pair');
        $('#qa-pairs-container').append(template({index: qaIndex}));
        qaIndex++;
    });

    $(document).on('click', '.remove-qa-pair', function() {
        $(this).closest('.qa-pair-item').remove();
    });

    // Gestión de Avatar Personalizado
    $('#bot_avatar_select').on('change', function() {
        if ($(this).val() === 'custom') {
            $('#custom-avatar-wrapper').show();
        } else {
            $('#custom-avatar-wrapper').hide();
        }
    });

    $('#upload_avatar_btn').on('click', function(e) {
        e.preventDefault();
        const frame = wp.media({
            title: 'Seleccionar Avatar',
            button: { text: 'Usar imagen' },
            multiple: false
        });

        frame.on('select', function() {
            const attachment = frame.state().get('selection').first().toJSON();
            $('#custom_avatar_url').val(attachment.url);
            $('#avatar-preview').html('<img src="'+attachment.url+'" style="width:50px; height:50px; border-radius:50%;">');
        });

        frame.open();
    });
});

