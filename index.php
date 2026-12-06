<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice Generator</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js"></script>
</head>
<body>
    <div class="editor-toolbar">
        <div>
            <div class="toolbar-subtitle">Invoice Generator</div>
        </div>
        <div class="toolbar-actions">
            <button class="add-btn" type="button" onclick="addItem()">+ Add Item</button>
            <button class="pdf-btn" type="button" onclick="downloadPDF()">Download PDF</button>
        </div>
    </div>

    <div class="preview">
        <div class="container" id="invoice">
            <div class="header">
                <h1>INVOICE</h1>
                <h2 class="editable" contenteditable="true" data-field="company">COMPANY NAME</h2>
            </div>

            <div class="top-box">
                <div class="top-left">
                    <strong>Invoice No#:</strong>
                    <span contenteditable="true" class="editable" data-field="invoice_no">00001</span>
                    <br>
                    <strong>Invoice Date:</strong>
                    <span contenteditable="true" class="editable" data-field="invoice_date">Dec 6, 2026</span>
                </div>
                <div class="amount-due">
                    <h2 id="amountDue">$0.00</h2>
                    <strong>AMOUNT DUE</strong>
                </div>
            </div>

            <div class="section">
                <strong>BILL TO</strong><br>
                <div class="editable" contenteditable="true" data-field="bill_to">COMPANY NAME</div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th class="left">#</th>
                        <th class="left">ITEMS &amp; DESCRIPTION</th>
                        <th class="right">QTY/HRS</th>
                        <th class="right">PRICE</th>
                        <th class="right">AMOUNT($)</th>
                        <th class="row-actions"></th>
                    </tr>
                </thead>
                <tbody id="itemRows">
                    <tr class="item-row">
                        <td class="left row-number">1</td>
                        <td class="left editable" contenteditable="true" data-type="description">First Item</td>
                        <td class="right editable" contenteditable="true" data-type="qty">1</td>
                        <td class="right" data-type="price">$<span class="editable" contenteditable="true">0.00</span></td>
                        <td class="right row-amount">$0.00</td>
                        <td class="row-actions">
                            <button class="delete-btn" type="button" onclick="deleteItem(this)">×</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="total-box">
                <div><span>Subtotal</span><span id="subtotal">$0.00</span></div>
                <div><strong>TOTAL</strong><strong id="total">$0.00 USD</strong></div>
            </div>

            <div class="notes">
                <div class="editable" contenteditable="true" data-field="notes">Please click me to type a note</div>
            </div>
        </div>
    </div>

    <form method="POST" action="generate-pdf.php" id="pdfForm">
        <input type="hidden" name="invoice_data" id="invoiceData">
        <input type="hidden" name="generate_pdf" value="1">
    </form>
</body>
</html>