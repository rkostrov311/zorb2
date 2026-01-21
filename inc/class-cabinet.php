<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Zorb_V2_Cabinet {

    public static function init() {
        add_shortcode('zorb_cabinet_v2', [ __CLASS__, 'render_cabinet' ]);
        
        // AJAX для входа
        add_action('wp_ajax_zorb_v2_login', [ __CLASS__, 'handle_login' ]);
        add_action('wp_ajax_nopriv_zorb_v2_login', [ __CLASS__, 'handle_login' ]);
        
        // Обработка выхода
        add_action('init', [ __CLASS__, 'handle_logout' ]);
    }

    /**
     * Обработка запроса на получение ссылки для входа
     */
    public static function handle_login() {
        check_ajax_referer('zorb_v2_secure', 'security');

        $email = sanitize_email($_POST['email']);
        
        if ( ! is_email($email) ) {
            wp_send_json_error('Неверный формат Email');
        }

        // Проверяем наличие заказов (ищем в мета-поле email)
        $orders = get_posts([
            'post_type'  => 'zorb_order',
            'meta_query' => [
                [
                    'key'     => '_zorb_order_data',
                    'value'   => $email,
                    'compare' => 'LIKE'
                ]
            ],
            'posts_per_page' => 1
        ]);

        if ( empty($orders) ) {
            wp_send_json_error('Заказы на этот Email не найдены. Сначала оформите бронирование.');
        }

        // Генерируем временный токен
        $token = wp_generate_password(32, false);
        set_transient('zorb_auth_' . $token, $email, HOUR_IN_SECONDS);

        // Формируем ссылку для входа
        $login_url = add_query_arg(['zorb_auth' => $token], get_permalink());
        
        $subject = 'Вход в личный кабинет Zorb.lv';
        $message = "Здравствуйте!\n\nДля входа в ваш личный кабинет и доступа к инвойсам перейдите по ссылке:\n" . $login_url . "\n\nСсылка действительна в течение 1 часа.";
        
        $sent = wp_mail($email, $subject, $message);

        if ($sent) {
            wp_send_json_success('Ссылка для входа отправлена на вашу почту.');
        } else {
            wp_send_json_error('Ошибка при отправке письма. Свяжитесь с администрацией.');
        }
    }

    /**
     * Логика выхода
     */
    public static function handle_logout() {
        if ( isset($_GET['zorb_logout']) ) {
            setcookie('zorb_v2_user_email', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN);
            wp_redirect(get_permalink());
            exit;
        }
    }

    /**
     * Основная функция шорткода
     */
    public static function render_cabinet() {
        // 1. Проверка входа по токену из URL
        if ( isset($_GET['zorb_auth']) ) {
            $token = sanitize_text_field($_GET['zorb_auth']);
            $email = get_transient('zorb_auth_' . $token);
            
            if ( $email ) {
                setcookie('zorb_v2_user_email', $email, time() + (DAY_IN_SECONDS * 30), COOKIEPATH, COOKIE_DOMAIN);
                delete_transient('zorb_auth_' . $token);
                $_COOKIE['zorb_v2_user_email'] = $email; // Для текущей сессии
            }
        }

        $user_email = isset($_COOKIE['zorb_v2_user_email']) ? sanitize_email($_COOKIE['zorb_v2_user_email']) : false;

        ob_start();
        echo '<div class="zorb-v2-cabinet">';

        if ( ! $user_email ) {
            self::render_login_form();
        } else {
            self::render_orders_list($user_email);
        }

        echo '</div>';
        return ob_get_clean();
    }

    private static function render_login_form() {
        ?>
        <div class="zorb-login-box">
            <h2>Личный кабинет</h2>
            <p>Введите Email, указанный при заказе, чтобы получить доступ к истории бронирований и инвойсам.</p>
            <div class="zorb-input-group">
                <input type="email" id="zorb_email_login" placeholder="Ваш Email">
                <button id="zorb_do_login" class="btn-submit">Войти через Email</button>
            </div>
            <div id="zorb_login_status"></div>
        </div>
        <?php
    }

    private static function render_orders_list($email) {
        $orders = get_posts([
            'post_type'  => 'zorb_order',
            'meta_query' => [
                [
                    'key'     => '_zorb_order_data',
                    'value'   => $email,
                    'compare' => 'LIKE'
                ]
            ],
            'posts_per_page' => -1
        ]);

        $logout_url = add_query_arg(['zorb_logout' => 1], get_permalink());
        ?>
        <div class="zorb-cabinet-header">
            <span>Вы вошли как: <strong><?php echo esc_html($email); ?></strong></span>
            <a href="<?php echo esc_url($logout_url); ?>" class="zorb-logout-link">Выйти</a>
        </div>

        <?php if ( empty($orders) ) : ?>
            <p>Заказы не найдены.</p>
        <?php else : ?>
            <table class="zorb-orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Активность</th>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Инвойс</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $post) : 
                        $data = get_post_meta($post->ID, '_zorb_order_data', true);
                        $upload_dir = wp_upload_dir();
                        $pdf_url = $upload_dir['baseurl'] . '/zorb_invoices/Invoice-' . $post->ID . '.pdf';
                    ?>
                        <tr>
                            <td>#<?php echo $post->ID; ?></td>
                            <td><?php echo esc_html($data['activity']); ?></td>
                            <td><?php echo esc_html($data['date']); ?></td>
                            <td><?php echo $data['amount']; ?> EUR</td>
                            <td><a href="<?php echo $pdf_url; ?>" target="_blank">PDF ↓</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif;
    }
}

Zorb_V2_Cabinet::init();
