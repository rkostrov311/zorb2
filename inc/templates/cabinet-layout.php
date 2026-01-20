<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="zorb-cabinet-wrapper">
    <h2><?php echo pll__('Мои бронирования'); ?></h2>
    
    <?php if ( empty($orders) ) : ?>
        <p><?php echo pll__('У вас пока нет активных заказов.'); ?></p>
    <?php else : ?>
        <div class="zorb-orders-table-container">
            <table class="zorb-orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?php echo pll__('Активность'); ?></th>
                        <th><?php echo pll__('Дата / Время'); ?></th>
                        <th><?php echo pll__('Сумма'); ?></th>
                        <th><?php echo pll__('Инвойс'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $orders as $order ) : 
                        $data = get_post_meta($order->ID, '_zorb_order_data', true);
                        $upload_dir = wp_upload_dir();
                        $pdf_url = $upload_dir['baseurl'] . '/zorb_invoices/Invoice-' . $order->ID . '.pdf';
                    ?>
                        <tr>
                            <td>#<?php echo $order->ID; ?></td>
                            <td><strong><?php echo esc_html($data['activity']); ?></strong></td>
                            <td><?php echo esc_html($data['date']); ?><br><small><?php echo esc_html($data['time']); ?></small></td>
                            <td><?php echo number_format($data['amount'], 2); ?> EUR</td>
                            <td>
                                <a href="<?php echo esc_url($pdf_url); ?>" class="zorb-download-link" target="_blank">
                                    PDF ↓
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
    .zorb-orders-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .zorb-orders-table th, .zorb-orders-table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
    .zorb-orders-table th { background: #f8f8f8; font-weight: 600; }
    .zorb-download-link { color: #f39c12; text-decoration: none; font-weight: bold; }
    .zorb-download-link:hover { text-decoration: underline; }
    @media (max-width: 600px) {
        .zorb-orders-table { font-size: 14px; }
        .zorb-orders-table th:nth-child(1), .zorb-orders-table td:nth-child(1) { display: none; }
    }
</style>
