<?php
add_shortcode('zorb_quiz_v2', 'zorb_v2_render_quiz');

function zorb_v2_render_quiz($atts) {
    // Подключаем стили и скрипты только когда шорткод вызван
    wp_enqueue_style('zorb-v2-css');
    wp_enqueue_script('zorb-v2-js');

    ob_start();
    // Здесь мы будем подключать новый файл верстки
    include ZORB_V2_PATH . 'templates/quiz-layout.php';
    return ob_get_clean();
}
