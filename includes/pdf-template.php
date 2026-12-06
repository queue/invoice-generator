<?php
declare(strict_types=1);

use Dompdf\Dompdf;

/**
 * Build and stream the invoice PDF.
 *
 * @param array<string, mixed> $data Validated invoice data.
 */
function generate_invoice_pdf(array $data): never
{
    $subtotal = 0.0;
    $rows = '';

    foreach ($data['items'] as $index => $item) {
        $qty = max(0.0, (float) $item['qty']);
        $price = max(0.0, (float) $item['price']);
        $amount = $qty * $price;
        $subtotal += $amount;

        $rows .= "
        <tr>
            <td class='left'>" . ($index + 1) . "</td>
            <td class='left'>" . e($item['description']) . "</td>
            <td class='right'>" . e($qty) . "</td>
            <td class='right'>$" . money($price) . "</td>
            <td class='right'>$" . money($amount) . "</td>
        </tr>";
    }

    $formattedSubtotal = money($subtotal);
    $billTo = nl2br(e($data['bill_to']));
    $notes = nl2br(e($data['notes']));

    $html = "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: 'Source Sans Pro', Arial, sans-serif;
                background: #ffffff;
                color: #0b1b3f;
                font-size: 20px;
            }
            .container { width: 900px; margin: auto; }
            .header { text-align: right; }
            .header h1 { font-size: 48px; margin: 0; font-weight: 700; }
            .header h2 { margin: 0; font-weight: 700; }
            .top-box {
                background: #f0f0f0;
                width: 100%;
                margin-top: 20px;
                border-collapse: collapse;
            }
            .top-box td {
                height: 108px;
                padding: 12px 20px;
            }
            .top-box td:first-child {
                vertical-align: top;
            }
            .top-box td.amount-due {
                text-align: right;
                vertical-align: bottom;
            }
            .amount-due {
                text-align: right;
            }
            .amount-due h2 { margin: 0; font-size: 28px; }
            .section { margin-top: 25px; }
            .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            .table th {
                border-bottom: 2px solid #999;
                padding: 4px 5px;
                vertical-align: bottom;
                font-weight: 700;
            }
            .table td {
                padding: 10px 5px;
                border-bottom: 1px solid #999;
                vertical-align: bottom;
            }
            .right { text-align: right; }
            .left { text-align: left; }
            .total-box {
                width: 300px;
                margin-left: auto;
                margin-top: 15px;
                border-collapse: collapse;
            }
            .total-box td { padding: 4px 0; border-bottom: 1px solid #ddd; }
            .total-box td.right { text-align: right; }
            .notes { margin-top: 30px; line-height: 1.3; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>INVOICE</h1>
                <h2>" . e($data['company']) . "</h2>
            </div>

            <table class='top-box' width='100%' cellspacing='0'>
                <tr>
                    <td valign='top'>
                        <strong>Invoice No#:</strong> " . e($data['invoice_no']) . "<br>
                        <strong>Invoice Date:</strong> " . e($data['invoice_date']) . "
                    </td>
                    <td class='amount-due' valign='bottom'>
                        <h2>\$" . $formattedSubtotal . "</h2>
                        <strong>AMOUNT DUE</strong>
                    </td>
                </tr>
            </table>

            <div class='section'>
                <strong>BILL TO</strong><br>
                " . $billTo . "
            </div>

            <table class='table'>
                <thead>
                    <tr>
                        <th class='left'>#</th>
                        <th class='left'>ITEMS &amp; DESCRIPTION</th>
                        <th class='right'>QTY/HRS</th>
                        <th class='right'>PRICE</th>
                        <th class='right'>AMOUNT($)</th>
                    </tr>
                </thead>
                <tbody>" . $rows . "</tbody>
            </table>

            <table class='total-box'>
                <tr>
                    <td>Subtotal</td>
                    <td class='right'>\$" . $formattedSubtotal . "</td>
                </tr>
                <tr>
                    <td><strong>TOTAL</strong></td>
                    <td class='right'><strong>\$" . $formattedSubtotal . " USD</strong></td>
                </tr>
            </table>

            <div class='notes'>" . $notes . "</div>
        </div>
    </body>
    </html>";

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper([0, 0, 750, 1000], 'portrait');
    $dompdf->render();
    $dompdf->stream('invoice.pdf', ['Attachment' => true]);
    exit;
}