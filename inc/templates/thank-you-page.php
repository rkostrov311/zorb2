<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$order_id = isset($_GET['order_no']) ? intval($_GET['order_no']) : 0;
$order_data = get_post_meta($order_id, '_zorb_order_data', true);
$lang = get_post_meta($order_id, '_zorb_lang', true);

if (!$order_data) {
    echo "Order not found.";
    return;
}

// Ссылка на PDF (который мы создали в Шаге 4)
$upload_dir = wp_upload_dir();
$pdf_url = $upload_dir['baseurl'] . '/zorb_invoices/Invoice-' . $order_id . '.pdf';
?>

<div class="zorb-thank-you-v2">
    <div class="success-icon">✅</div>
    <h1>
        <?php 
        echo ($lang == 'ru') ? 'Спасибо за заказ!' : (($lang == 'lv') ? 'Paldies par pasūtījumu!' : 'Thank you for your order!'); 
        ?>
    </h1>
    <p>
        <?php 
        echo ($lang == 'ru') ? 'Номер вашего заказа:' : (($lang == 'lv') ? 'Jūsu pasūtījuma numurs:' : 'Your order number:'); 
        ?> 
        <strong>#<?php echo $order_id; ?></strong>
    </p>

    <div class="order-summary-box">
        <h3><?php echo $order_data['activity']; ?></h3>
        <p>📅 <?php echo $order_data['date']; ?> | ⏰ <?php echo $order_data['time']; ?></p>
        <div class="items-list">
            <?php echo $order_data['items']; // Таблица из калькулятора ?>
        </div>
        <div class="total-price">
            Total: <?php echo $order_data['amount']; ?> EUR
        </div>
    </div>

    <div class="actions">
        <a href="<?php echo esc_url($pdf_url); ?>" class="btn-download" target="_blank">
            <?php echo ($lang == 'ru') ? 'Скачать инвойс (PDF)' : 'Download Invoice (PDF)'; ?>
        </a>
    </div>
</div>
