<?php
/*
Plugin Name: Zorb Booking System V2
Description: Новая система квиза с PDF инвойсами, мультиязычностью и защитой от спама.
Version: 1.0
Author: Gemini Development
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// Определяем пути
define( 'ZORB_V2_PATH', plugin_dir_path( __FILE__ ) );
define( 'ZORB_V2_URL', plugin_dir_url( __FILE__ ) );

// 1. Регистрация нового типа записей "Заказы" (CPT)
add_action( 'init', function() {
    register_post_type( 'zorb_order', [
        'labels' => [
            'name' => 'Заказы Zorb V2',
            'singular_name' => 'Заказ',
            'add_new' => 'Добавить заказ',
            'edit_item' => 'Редактировать заказ',
        ],
        'public' => false, // Не индексируем в поиске
        'show_ui' => true,  // Показываем в админке
        'capability_type' => 'post',
        'has_archive' => false,
        'hierarchical' => false,
        'menu_icon' => 'dashicons-cart',
        'supports' => [ 'title', 'custom-fields' ],
    ]);
});

// 2. Подключаем вспомогательные файлы (создадим их на следующих этапах)
require_once ZORB_V2_PATH . 'includes/class-ajax-handler.php';
require_once ZORB_V2_PATH . 'includes/class-email-manager.php';
require_once ZORB_V2_PATH . 'includes/class-pdf-generator.php';
require_once ZORB_V2_PATH . 'includes/shortcodes.php';

// 3. Подключение стилей и скриптов (только для нашего шорткода)
add_action( 'wp_enqueue_scripts', function() {
    wp_register_style( 'zorb-v2-css', ZORB_V2_URL . 'assets/css/zorb-style.css' );
    wp_register_script( 'zorb-v2-js', ZORB_V2_URL . 'assets/js/zorb-logic.js', ['jquery'], '1.0', true );
    
    // Передаем данные в JS
    wp_localize_script( 'zorb-v2-js', 'zorb_v2_obj', [
        'ajax_url' => admin_url( 'wp-admin/admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'zorb_v2_secure' )
    ]);
});
