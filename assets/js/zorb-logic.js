jQuery(document).ready(function($) {
    
    // Элементы
    const sendOrderBtn = $('#calc-submit-v2');
    const loginBtn = $('#zorb_do_login');

    /**
     * 1. ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
     */

    // Определение языка для Polylang
    function getCurrentLang() {
        const path = window.location.pathname;
        if (path.includes('/ru/')) return 'ru';
        if (path.includes('/en/')) return 'en';
        return 'lv'; 
    }

    // Сбор HTML-таблицы из калькулятора для Email и PDF
    function getOrderTableHtml() {
        let html = '<table style="width:100%; border-collapse:collapse; font-family:sans-serif; border:1px solid #eee;">';
        $('.calc_square .item').each(function() {
            const title = $(this).find('.item_title').text().trim();
            const price = $(this).find('.item_price').text().trim();
            if(title) {
                html += `<tr>
                            <td style="padding:8px; border-bottom:1px solid #eee;">${title}</td>
                            <td style="padding:8px; border-bottom:1px solid #eee; text-align:right; font-weight:bold;">${price}</td>
                         </tr>`;
            }
        });
        html += '</table>';
        return html;
    }

    /**
     * 2. ЛОГИКА БРОНИРОВАНИЯ (ОСНОВНОЙ ЗАКАЗ)
     */
    if (sendOrderBtn.length) {
        sendOrderBtn.on('click', function(e) {
            e.preventDefault();

            // Базовая валидация фронтенда
            if(!$('#email').val() || !$('#name').val()) {
                alert('Please fill in required fields: Name and Email');
                return;
            }

            sendOrderBtn.prop('disabled', true).text('Processing...');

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
                activity_name: $('.quiz-activity-title').first().text(),
                total_price: $('#total_price_val').text(),
                items_json: getOrderTableHtml()
            };

            $.ajax({
                url: zorb_v2_obj.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.data.redirect_url;
                    } else {
                        alert('Error: ' + response.data);
                        sendOrderBtn.prop('disabled', false).text('Try again');
                    }
                },
                error: function() {
                    alert('Server error. Please try again.');
                    sendOrderBtn.prop('disabled', false).text('Try again');
                }
            });
        });
    }

    /**
     * 3. ЛОГИКА БРОШЕННОЙ КОРЗИНЫ
     */
    $(document).on('blur', '#email', function() {
        const email = $(this).val();
        if (email.length > 5 && email.includes('@')) {
            $.ajax({
                url: zorb_v2_obj.ajax_url,
                type: 'POST',
                data: {
                    action: 'zorb_v2_save_abandoned',
                    security: zorb_v2_obj.nonce,
                    email: email,
                    name: $('#name').val(),
                    lang: getCurrentLang()
                }
            });
        }
    });

    /**
     * 4. ЛОГИКА ВХОДА В ЛИЧНЫЙ КАБИНЕТ
     */
    if (loginBtn.length) {
        loginBtn.on('click', function(e) {
            e.preventDefault();
            const emailInput = $('#zorb_email_login');
            const statusBox = $('#zorb_login_status');
            const email = emailInput.val();

            if (!email || !email.includes('@')) {
                statusBox.html('<p style="color:red;">Please enter a valid email.</p>');
                return;
            }

            loginBtn.prop('disabled', true).text('Sending...');
            statusBox.html('<p>Checking database...</p>');

            $.ajax({
                url: zorb_v2_obj.ajax_url,
                type: 'POST',
                data: {
                    action: 'zorb_v2_login',
                    security: zorb_v2_obj.nonce,
                    email: email
                },
                success: function(response) {
                    if (response.success) {
                        statusBox.html('<p style="color:green; font-weight:bold;">' + response.data + '</p>');
                        loginBtn.text('Email Sent');
                    } else {
                        statusBox.html('<p style="color:red;">' + response.data + '</p>');
                        loginBtn.prop('disabled', false).text('Login via Email');
                    }
                },
                error: function() {
                    statusBox.html('<p style="color:red;">Connection error.</p>');
                    loginBtn.prop('disabled', false).text('Login via Email');
                }
            });
        });
    }
});
