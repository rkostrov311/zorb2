jQuery(document).ready(function($) {
    const quizForm = $('#quiz-form-v2');
    const sendButton = $('#calc-submit-v2');

    // Функция определения текущего языка на основе URL
    function getCurrentLang() {
        const path = window.location.pathname;
        if (path.includes('/ru/')) return 'ru';
        if (path.includes('/en/')) return 'en';
        return 'lv'; // По умолчанию
    }

    // Собираем таблицу товаров для письма и PDF
    function getOrderTableHtml() {
        let html = '<table style="width:100%; border:1px solid #eee;">';
        // Находим все выбранные опции в вашем калькуляторе
        $('.calc_square .item').each(function() {
            const title = $(this).find('.item_title').text();
            const price = $(this).find('.item_price').text();
            if(title) {
                html += `<tr><td style="padding:5px; border-bottom:1px solid #eee;">${title}</td><td style="text-align:right; padding:5px; border-bottom:1px solid #eee;">${price}</td></tr>`;
            }
        });
        html += '</table>';
        return html;
    }

    function sendOrder(e) {
        e.preventDefault();

        // Блокируем кнопку, чтобы избежать дублей
        sendButton.prop('disabled', true).text('Sending...');

        const formData = {
            action: 'zorb_v2_submit_order',
            security: zorb_v2_obj.nonce,
            current_lang: getCurrentLang(),
            name: $('#name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            date: $('#date').val(),
            time: $('#time').val(),
            people: $('.select-people').val(),
            activity_name: $('.quiz-activity-title').text(),
            total_price: $('#total_price_val').text(), // берем из итоговой суммы
            items_json: getOrderTableHtml() // Передаем готовую верстку таблицы
        };

        $.ajax({
            url: zorb_v2_obj.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    // Редирект на страницу успеха (URL придет из PHP)
                    window.location.href = response.data.redirect_url;
                } else {
                    alert('Error: ' + response.data);
                    sendButton.prop('disabled', false).text('Try again');
                }
            },
            error: function() {
                alert('Server error. Please try again later.');
                sendButton.prop('disabled', false).text('Try again');
            }
        });
    }

    if (sendButton.length) {
        sendButton.on('click', sendOrder);
    }
});

// Отправка данных при потере фокуса с поля email
$('#email').on('blur', function() {
    const email = $(this).val();
    if (email.length > 5 && email.includes('@')) {
        $.ajax({
            url: zorb_v2_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'zorb_v2_save_abandoned',
                email: email,
                name: $('#name').val(),
                lang: getCurrentLang(), // функция из Шага 5
                security: zorb_v2_obj.nonce
            }
        });
    }
});