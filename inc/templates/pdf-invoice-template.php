<?php
/**
 * Переменные $order_data, $order_id, $lang доступны из контекста
 */
?>
<html>
<head>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: right; margin-bottom: 40px; }
        .invoice-title { font-size: 24px; color: #f39c12; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details-table th, .details-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .footer { margin-top: 50px; font-size: 10px; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
        .total { font-size: 16px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="invoice-title">INVOICE #<?php echo $order_id; ?></div>
        <p>Date: <?php echo date('d.m.Y'); ?></p>
    </div>

    <table class="details-table">
        <tr>
            <td><strong>Client:</strong></td>
            <td><?php echo esc_html($order_data['name']); ?> (<?php echo esc_html($order_data['email']); ?>)</td>
        </tr>
        <tr>
            <td><strong>Activity:</strong></td>
            <td><?php echo esc_html($order_data['activity']); ?></td>
        </tr>
        <tr>
            <td><strong>Booking Date:</strong></td>
            <td><?php echo esc_html($order_data['date']); ?> @ <?php echo esc_html($order_data['time']); ?></td>
        </tr>
    </table>

    <h3>Order Summary:</h3>
    <div>
        <?php echo $order_data['items']; // Таблица из калькулятора ?>
    </div>

    <div class="total">
        Total: <?php echo number_format($order_data['amount'], 2); ?> EUR
    </div>

    <div class="footer">
        <p>SIA "ZORB LATVIA" | Reg.nr: 40000000000 | Address: Riga, Latvia</p>
        <p>This invoice is generated automatically and is valid without a signature.</p>
    </div>
</body>
</html>