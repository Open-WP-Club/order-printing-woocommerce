<?php
/**
 * Order PDF template: the document body content.
 *
 * Variables available: $order (WC_Order), $data (array).
 *
 * @var WC_Order $order
 * @var array    $data
 */

defined('ABSPATH') || exit;
?>

<table class="header">
    <tr>
        <td>
            <?php if (!empty($data['logo'])) : ?>
                <div class="logo"><img src="<?php echo esc_attr($data['logo']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></div>
            <?php else : ?>
                <h1><?php echo esc_html(get_bloginfo('name')); ?></h1>
            <?php endif; ?>
        </td>
        <?php if (!empty($data['company_info'])) : ?>
        <td class="company-info">
            <?php echo nl2br(esc_html($data['company_info'])); ?>
        </td>
        <?php endif; ?>
        <td class="order-meta">
            <strong><?php
                /* translators: %s: order number */
                printf(esc_html__('Order #%s', 'order-printing-woocommerce'), esc_html($data['order_number']));
            ?></strong><br>
            <?php echo esc_html($data['order_date']); ?><br>
            <?php echo esc_html($data['status']); ?><br>
            <?php echo esc_html($data['payment_method']); ?>
        </td>
    </tr>
</table>

<table class="addresses">
    <tr>
        <td>
            <h3><?php esc_html_e('Billing Address', 'order-printing-woocommerce'); ?></h3>
            <p><?php echo wp_kses_post($data['billing']); ?></p>
            <?php if (!empty($data['billing_phone']) || !empty($data['billing_email'])) : ?>
            <div class="contact-info">
                <?php if (!empty($data['billing_phone'])) : ?>
                    <?php echo esc_html($data['billing_phone']); ?><br>
                <?php endif; ?>
                <?php if (!empty($data['billing_email'])) : ?>
                    <?php echo esc_html($data['billing_email']); ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </td>
        <?php if (!empty($data['shipping'])) : ?>
        <td>
            <h3><?php esc_html_e('Shipping Address', 'order-printing-woocommerce'); ?></h3>
            <p><?php echo wp_kses_post($data['shipping']); ?></p>
        </td>
        <?php endif; ?>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th><?php esc_html_e('SKU', 'order-printing-woocommerce'); ?></th>
            <th><?php esc_html_e('Product', 'order-printing-woocommerce'); ?></th>
            <th><?php esc_html_e('Qty', 'order-printing-woocommerce'); ?></th>
            <th><?php esc_html_e('Unit Price', 'order-printing-woocommerce'); ?></th>
            <th><?php esc_html_e('Total', 'order-printing-woocommerce'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['items'] as $item) : ?>
        <tr>
            <td class="col-sku"><?php echo esc_html($item['sku']); ?></td>
            <td><?php echo esc_html($item['name']); ?></td>
            <td><?php echo esc_html($item['quantity']); ?></td>
            <td><?php echo wp_kses_post($item['unit_price']); ?></td>
            <td><?php echo wp_kses_post($item['total']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="totals">
    <table>
        <tr class="subtotal-row">
            <td><?php esc_html_e('Subtotal', 'order-printing-woocommerce'); ?></td>
            <td><?php echo wp_kses_post($data['subtotal']); ?></td>
        </tr>
        <tr>
            <td><?php esc_html_e('Shipping', 'order-printing-woocommerce'); ?></td>
            <td><?php echo wp_kses_post($data['shipping_total']); ?></td>
        </tr>
        <?php if ($order->get_total_tax() > 0) : ?>
        <tr>
            <td><?php esc_html_e('Tax', 'order-printing-woocommerce'); ?></td>
            <td><?php echo wp_kses_post($data['tax_total']); ?></td>
        </tr>
        <?php endif; ?>
        <tr class="grand-total">
            <td><?php esc_html_e('Total', 'order-printing-woocommerce'); ?></td>
            <td><?php echo wp_kses_post($data['total']); ?></td>
        </tr>
    </table>
</div>

<?php if (!empty($data['customer_note'])) : ?>
<div class="note">
    <strong><?php esc_html_e('Customer Note', 'order-printing-woocommerce'); ?></strong>
    <?php echo nl2br(esc_html($data['customer_note'])); ?>
</div>
<?php endif; ?>
