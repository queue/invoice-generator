<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$autoload = __DIR__ . '/dompdf/autoload.inc.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit(
        'PDF dependencies are not installed. Run ' .
        '<code>composer install</code> from the project root.'
    );
}

require_once $autoload;
require_once __DIR__ . '/includes/pdf-template.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['generate_pdf'])) {
    http_response_code(405);
    exit('Method not allowed.');
}

$data = json_decode((string) ($_POST['invoice_data'] ?? ''), true);

$requiredFields = ['company', 'invoice_no', 'invoice_date', 'bill_to', 'notes'];
if (
    !is_array($data) ||
    !is_array($data['items'] ?? null) ||
    count($data['items']) < 1
) {
    http_response_code(400);
    exit('Invalid invoice data.');
}

foreach ($requiredFields as $field) {
    if (!isset($data[$field]) || !is_scalar($data[$field])) {
        http_response_code(400);
        exit('Invalid invoice data.');
    }
}

$items = [];
foreach ($data['items'] as $item) {
    if (!is_array($item)) {
        http_response_code(400);
        exit('Invalid invoice item.');
    }

    $description = trim((string) ($item['description'] ?? ''));
    $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_FLOAT);
    $price = filter_var($item['price'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($qty === false || $price === false || !is_finite((float) $qty) || !is_finite((float) $price)) {
        http_response_code(400);
        exit('Invalid quantity or price.');
    }

    $items[] = [
        'description' => $description,
        'qty' => max(0, (float) $qty),
        'price' => max(0, (float) $price),
    ];
}

$data['items'] = $items;
foreach ($requiredFields as $field) {
    $data[$field] = (string) $data[$field];
}

generate_invoice_pdf($data);
