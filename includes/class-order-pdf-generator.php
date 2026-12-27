<?php

namespace Screeen\OrderPrinting;

use Dompdf\Dompdf;
use Dompdf\Options;

defined('ABSPATH') || exit;

readonly class Order_PDF_Generator {

    public function __construct(private \WC_Order $order) {
    }

    /**
     * Stream the PDF directly to the browser.
     */
    public function stream(): void {
        $html = $this->render_html();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = sprintf('order-%s.pdf', $this->order->get_order_number());
        $dompdf->stream($filename, ['Attachment' => false]);
    }

    /**
     * Print the full HTML document (inline preview).
     *
     * The template escapes every value where it prints it.
     */
    public function output_html(): void {
        $this->output_template('order-pdf-template.php');
    }

    /**
     * Print only the <style> block of the template (bulk print <head>).
     */
    public function output_styles(): void {
        $this->output_template('order-pdf-styles.php');
    }

    /**
     * Print only the body content of the template (one order in bulk print).
     */
    public function output_body(): void {
        $this->output_template('order-pdf-body.php');
    }

    /**
     * Build the HTML for the PDF from the template.
     */
    private function render_html(): string {
        ob_start();
        $this->output_template('order-pdf-template.php');
        return ob_get_clean();
    }

    /**
     * Include a template file with $order and $data in scope.
     */
    private function output_template(string $file): void {
        $order = $this->order;
        $data  = $this->gather_order_data();

        include OPW_PLUGIN_DIR . 'templates/' . $file;
    }

    /**
     * Collect all order data needed by the template.
     */
    private function gather_order_data(): array {
        $order = $this->order;

        // Line prices are shown before discounts, as WooCommerce shows them,
        // so unit price x quantity matches the line; discounts are a total row.
        $incl_tax = 'incl' === get_option('woocommerce_tax_display_cart');
        $currency = ['currency' => $order->get_currency()];

        $items = [];
        foreach ($order->get_items() as $item) {
            $product  = $item->get_product();
            $items[] = [
                'name'       => $item->get_name(),
                'sku'        => $product ? $product->get_sku() : '',
                'quantity'   => $item->get_quantity(),
                'unit_price' => wc_price($order->get_item_subtotal($item, $incl_tax, true), $currency),
                'total'      => $order->get_formatted_line_subtotal($item),
            ];
        }

        // The rows WooCommerce prints under an order in emails and My Account:
        // subtotal, discount, shipping, fees, taxes, refunds and total.
        $totals = [];
        foreach ($order->get_order_item_totals() as $key => $row) {
            if ('payment_method' === $key) {
                continue;
            }
            $totals[] = [
                'key'   => $key,
                'label' => rtrim(wp_strip_all_tags($row['label']), ':'),
                'value' => $row['value'],
            ];
        }

        $logo_uri = '';
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $logo_path = get_attached_file($custom_logo_id);
            if ($logo_path && file_exists($logo_path)) {
                $mime          = wp_check_filetype($logo_path)['type'] ?: 'image/png';
                $file_contents = file_get_contents($logo_path);
                if (false !== $file_contents) {
                    $logo_uri = 'data:' . $mime . ';base64,' . base64_encode($file_contents);
                }
            }
        }

        return [
            'logo'            => $logo_uri,
            'company_info'    => get_option('opw_company_info', ''),
            'order_number'    => $order->get_order_number(),
            'order_date'      => wc_format_datetime($order->get_date_created()),
            'status'          => wc_get_order_status_name($order->get_status()),
            'payment_method'  => $order->get_payment_method_title(),
            'billing'         => $order->get_formatted_billing_address(),
            'billing_phone'   => $order->get_billing_phone(),
            'billing_email'   => $order->get_billing_email(),
            'shipping'        => $order->get_formatted_shipping_address(),
            'items'           => $items,
            'subtotal'        => $order->get_subtotal_to_display(),
            'shipping_total'  => $order->get_shipping_to_display(),
            'tax_total'       => wc_price($order->get_total_tax(), $currency),
            'total'           => $order->get_formatted_order_total(),
            'totals'          => $totals,
            'customer_note'   => $order->get_customer_note(),
        ];
    }
}
