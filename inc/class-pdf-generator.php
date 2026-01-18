<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Подключаем автозагрузчик Dompdf
require_once ZORB_V2_PATH . 'inc/lib/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class Zorb_V2_PDF_Generator {

    public static function generate( $order_id ) {
        $order_data = get_post_meta( $order_id, '_zorb_order_data', true );
        $lang = get_post_meta( $order_id, '_zorb_lang', true );

        // 1. Настройка опций
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Для загрузки логотипа по URL
        $options->set('defaultFont', 'DejaVu Sans'); // Шрифт с поддержкой кириллицы и LV символов

        $dompdf = new Dompdf($options);

        // 2. Получаем HTML-верстку инвойса
        ob_start();
        include ZORB_V2_PATH . "templates/pdf-invoice-template.php";
        $html = ob_get_clean();

        // 3. Рендеринг
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 4. Сохранение файла
        $upload_dir = wp_upload_dir();
        $folder_path = $upload_dir['basedir'] . '/zorb_invoices';
        
        if ( ! file_exists( $folder_path ) ) {
            mkdir( $folder_path, 0755, true );
        }

        $filename = 'Invoice-' . $order_id . '.pdf';
        $file_path = $folder_path . '/' . $filename;

        file_put_contents( $file_path, $dompdf->output() );

        return $file_path;
    }
}
