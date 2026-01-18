<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Zorb_V2_Email_Manager {

    public static function send_emails( $order_id ) {
        $order_data = get_post_meta( $order_id, '_zorb_order_data', true );
        $lang = get_post_meta( $order_id, '_zorb_lang', true );

        // 1. Формируем тему письма (Order %, Название, Дата, Время, Игроки)
        $subject = self::get_subject( $order_id, $order_data, $lang );

        // 2. Устанавливаем заголовки для борьбы со SPAM
        // Важно: Email в 'From' должен быть на домене сайта (например, info@zorb.lv)
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: Zorb.lv <info@zorb.lv>',
            'Reply-To: info@zorb.lv'
        ];

        // 3. Генерируем PDF 
        $attachments = [ Zorb_V2_PDF_Generator::generate( $order_id ) ];

        // 4. Получаем HTML тело письма
        $message = self::get_email_html( $order_data, $lang, $order_id );

        // 5. Отправка клиенту
        wp_mail( $order_data['email'], $subject, $message, $headers, $attachments );

        // 6. Отправка администратору (такое же письмо)
        $admin_email = get_option( 'admin_email' );
        wp_mail( $admin_email, 'ADMIN COPY: ' . $subject, $message, $headers, $attachments );
    }

    private static function get_subject( $id, $data, $lang ) {
        $order_prefix = [
            'ru' => 'Заказ',
            'en' => 'Order',
            'lv' => 'Pasūtījums'
        ];
        $prefix = $order_prefix[$lang] ?? 'Order';

        // Формат: Order #123, Activity Name, 20.10.2023, 14:00, 5 players
        return sprintf(
            "%s #%d, %s, %s, %s, %d чел.",
            $prefix, $id, $data['activity'], $data['date'], $data['time'], $data['people']
        );
    }

    private static function get_email_html( $data, $lang, $order_id ) {
        // Загружаем HTML шаблон из папки templates
        ob_start();
        $template_file = ZORB_V2_PATH . "templates/email-template-{$lang}.php";
        
        if ( file_exists( $template_file ) ) {
            include $template_file;
        } else {
            include ZORB_V2_PATH . "templates/email-template-en.php";
        }
        
        return ob_get_clean();
    }
}
