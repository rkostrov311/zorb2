<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Zorb_V2_Ajax_Handler {

    public static function init() {
        // Регистрируем обработчики для авторизованных и неавторизованных пользователей
        add_action( 'wp_ajax_zorb_v2_submit_order', [ __CLASS__, 'handle_order' ] );
        add_action( 'wp_ajax_nopriv_zorb_v2_submit_order', [ __CLASS__, 'handle_order' ] );
    }

    public static function handle_order() {
        // 1. Проверка безопасности (Nonce)
        check_ajax_referer( 'zorb_v2_secure', 'security' );

        // 2. Сбор и очистка данных
        // Мы берем язык напрямую из запроса, чтобы он не терялся
        $lang = sanitize_text_field( $_POST['current_lang'] ?? 'lv' );
        
        $order_data = [
            'name'     => sanitize_text_field( $_POST['name'] ),
            'email'    => sanitize_email( $_POST['email'] ),
            'phone'    => sanitize_text_field( $_POST['phone'] ),
            'date'     => sanitize_text_field( $_POST['date'] ),
            'time'     => sanitize_text_field( $_POST['time'] ),
            'people'   => intval( $_POST['people'] ),
            'activity' => sanitize_text_field( $_POST['activity_name'] ),
            'amount'   => floatval( $_POST['total_price'] ),
            'items'    => $_POST['items_json'], // JSON со списком из калькулятора
            'status'   => 'pending' // Начальный статус
        ];

        // 3. Создание записи заказа в нашей новой базе
        $post_id = wp_insert_post([
            'post_type'   => 'zorb_order',
            'post_title'  => 'Order ' . date('Y-m-d H:i') . ' - ' . $order_data['name'],
            'post_status' => 'publish',
        ]);

        if ( is_wp_error( $post_id ) ) {
            wp_send_json_error( 'Database error' );
        }

        // 4. Сохраняем все данные в мета-поля
        update_post_meta( $post_id, '_zorb_order_data', $order_data );
        update_post_meta( $post_id, '_zorb_lang', $lang );

        // 5. Генерируем идентификатор для Личного кабинета (Cookie)
        self::set_user_cookie( $order_data['email'] );

        // 6. Инициируем отправку писем (Логику пропишем в Шаге 3)
        // Zorb_V2_Email_Manager::send_emails( $post_id );

        // 7. Формируем URL страницы успеха с учетом языка
        $redirect_url = self::get_thank_you_url( $lang, $post_id );

        wp_send_json_success([
            'redirect_url' => $redirect_url,
            'order_id'     => $post_id
        ]);
    }

    private static function set_user_cookie( $email ) {
        if ( ! isset( $_COOKIE['zorb_v2_user'] ) ) {
            setcookie( 'zorb_v2_user', md5( $email ), time() + ( DAY_IN_SECONDS * 30 ), COOKIEPATH, COOKIE_DOMAIN );
        }
    }

    private static function get_thank_you_url( $lang, $order_id ) {
        // Базовый путь в зависимости от языка
        $base = home_url();
        if ( $lang === 'ru' ) $base .= '/ru';
        if ( $lang === 'en' ) $base .= '/en';
        
        return add_query_arg( [
            'status'   => 'success',
            'order_no' => $order_id
        ], $base . '/thank-you/' );
    }
}

// Инициализируем
Zorb_V2_Ajax_Handler::init();

add_action( 'wp_ajax_zorb_v2_save_abandoned', [ __CLASS__, 'save_abandoned' ] );
add_action( 'wp_ajax_nopriv_zorb_v2_save_abandoned', [ __CLASS__, 'save_abandoned' ] );

public static function save_abandoned() {
    check_ajax_referer( 'zorb_v2_secure', 'security' );
    
    $email = sanitize_email($_POST['email']);
    $name = sanitize_text_field($_POST['name']);
    $lang = sanitize_text_field($_POST['lang']);

    // Создаем заказ со статусом 'abandoned'
    // Если такой email уже бросал корзину недавно, можно просто обновлять
    $post_id = wp_insert_post([
        'post_type'   => 'zorb_order',
        'post_title'  => '[Abandoned] ' . $email,
        'post_status' => 'draft', // Черновик, чтобы не путать с готовыми
    ]);

    update_post_meta($post_id, '_zorb_status', 'abandoned');
    update_post_meta($post_id, '_zorb_order_data', ['email' => $email, 'name' => $name]);
    update_post_meta($post_id, '_zorb_lang', $lang);
    
    wp_send_json_success();
}
