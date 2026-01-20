<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Zorb_V2_Polylang {

    public static function init() {
        // Регистрируем строки при инициализации админки
        add_action( 'init', [ __CLASS__, 'register_strings' ] );
    }

    public static function register_strings() {
        if ( ! function_exists( 'pll_register_string' ) ) return;

        $group = 'Zorb Booking V2';

        // 1. Вводные тексты
        pll_register_string( 'quiz_intro_title', 'Забронируйте ваше приключение', $group );
        pll_register_string( 'quiz_intro_desc', 'Выберите дату и время, чтобы проверить доступность.', $group );

        // 2. Юридическая информация (поддерживает HTML)
        pll_register_string( 'legal_info_footer', 'SIA ZORB LATVIA, Рег. № 400000000, Рига, ул. Примерная 1. <a href="/terms">Условия и правила</a>', $group, true );

        // 3. Тексты в письмах
        pll_register_string( 'email_thank_you', 'Спасибо за ваше бронирование!', $group );
        pll_register_string( 'email_footer_text', 'Если у вас есть вопросы, свяжитесь с нами по телефону +371...', $group );
        
        // 4. Кнопки
        pll_register_string( 'btn_book_now', 'Забронировать сейчас', $group );
        pll_register_string( 'btn_download_invoice', 'Скачать инвойс', $group );
    }

    // Вспомогательная функция для вывода перевода
    public static function get_text( $string ) {
        if ( function_exists( 'pll__' ) ) {
            return pll__( $string );
        }
        return $string; // Возвращает оригинал, если Polylang выключен
    }
}

Zorb_V2_Polylang::init();
