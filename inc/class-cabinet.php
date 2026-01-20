<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Zorb_V2_Cabinet {

    public static function init() {
        add_shortcode('zorb_cabinet_v2', [ __CLASS__, 'render_cabinet' ]);
    }

    public static function render_cabinet() {
        // Ищем идентификатор (Email из куки или текущий залогиненный юзер)
        $user_email = self::get_current_user_email();

        if ( ! $user_email ) {
            return '<div class="zorb-not-logged">' . 
                    pll__('Пожалуйста, оформите заказ, чтобы увидеть историю бронирований.') . 
                   '</div>';
        }

        // Запрос заказов из нашей новой базы
        $orders = get_posts([
            'post_type'  => 'zorb_order',
            'meta_query' => [
                [
                    'key'     => '_zorb_order_data',
                    'value'   => $user_email,
                    'compare' => 'LIKE'
                ]
            ],
            'posts_per_page' => -1
        ]);

        ob_start();
        include ZORB_V2_PATH . 'templates/cabinet-layout.php';
        return ob_get_clean();
    }

    private static function get_current_user_email() {
        if ( is_user_logged_in() ) {
            return wp_get_current_user()->user_email;
        }
        // Если не залогинен, проверяем куку, которую мы поставили в Шаге 2
        return isset($_COOKIE['zorb_v2_user_email']) ? sanitize_email($_COOKIE['zorb_v2_user_email']) : false;
    }
}

Zorb_V2_Cabinet::init();
