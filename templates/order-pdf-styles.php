<?php
/**
 * Order PDF template: the <style> block.
 *
 * Variables available: $order (WC_Order), $data (array).
 *
 * @var WC_Order $order
 * @var array    $data
 */

defined('ABSPATH') || exit;
?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 11px;
        color: #000;
        line-height: 1.4;
        padding: 20px 30px;
    }
    /* ── Header ── */
    .header {
        width: 100%;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 14px;
    }
    .header td {
        vertical-align: top;
    }
    .header h1 {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }
    .header .logo img {
        max-height: 40px;
        max-width: 160px;
    }
    .company-info {
        font-size: 10px;
        line-height: 1.5;
        padding: 0 16px;
    }
    .order-meta {
        text-align: right;
        font-size: 10px;
        white-space: nowrap;
    }
    .order-meta strong {
        font-size: 12px;
    }
    /* ── Addresses ── */
    .addresses {
        width: 100%;
        margin-bottom: 14px;
    }
    .addresses td {
        width: 50%;
        vertical-align: top;
        padding-right: 16px;
    }
    .addresses h3 {
        font-size: 9px;
        letter-spacing: 1px;
        margin-bottom: 4px;
        border-bottom: 1px solid #000;
        padding-bottom: 3px;
    }
    .addresses p {
        font-size: 11px;
        line-height: 1.5;
    }
    /* ── Items ── */
    table.items {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    table.items thead th {
        background: #f5f5f5;
        text-align: left;
        padding: 5px 8px;
        font-size: 9px;
        letter-spacing: 1px;
        border-bottom: 1px solid #000;
    }
    table.items thead th:nth-last-child(-n+2),
    table.items tbody td:nth-last-child(-n+2) {
        text-align: right;
    }
    table.items tbody td {
        padding: 6px 8px;
        border-bottom: 1px solid #000;
        font-size: 11px;
    }
    table.items .col-sku {
        font-size: 9px;
        white-space: nowrap;
    }
    /* ── Totals ── */
    .contact-info {
        font-size: 10px;
        margin-top: 4px;
    }
    .totals {
        width: 288px;
        margin-left: auto;
        margin-bottom: 14px;
    }
    .totals table {
        width: 100%;
        border-collapse: collapse;
    }
    .totals td {
        padding: 3px 0;
        font-size: 11px;
    }
    .totals td:last-child {
        text-align: right;
    }
    .totals .grand-total td {
        font-weight: 700;
        font-size: 13px;
        border-top: 2px solid #000;
        padding-top: 6px;
    }
    /* ── Note ── */
    .note {
        background: #fafafa;
        border-left: 3px solid #000;
        padding: 8px 12px;
        font-size: 10px;
        margin-bottom: 14px;
    }
    .note strong {
        display: block;
        margin-bottom: 2px;
    }
    .totals .subtotal-row td {
        border-bottom: 1px solid #000;
        padding-bottom: 6px;
    }
    /* @page outside @media print so DOMPDF applies it unconditionally */
    @page {
        margin: 0;
    }
    @media print {
        @page {
            margin: 0;
        }
    }
</style>
