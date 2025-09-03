<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('sk_test_51S3IYxFxT62Tt3hAHaFE0cfwrWf5shDIPEGga47ml78ianx97CH62XOJEIOCicAu2KTKJ0NSk5gWSevguc2UrcN600NWfWIxNE'); // ใส่คีย์จริงของคุณ

session_start();

// ตรวจสอบว่ามีราคาหรือยัง
if (!isset($_SESSION['total_price'])) {
    die("ไม่พบราคาสินค้าใน session");
}

$amount_baht = $_SESSION['total_price']; // เช่น 500.00
$amount_satang = $amount_baht * 100; // Stripe ต้องการสตางค์ เช่น 50000

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'thb',
            'product_data' => [
                'name' => 'สินค้าเทส',
            ],
            'unit_amount' => $amount_satang, // <-- ต้องไม่เป็น 0!
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => 'https://yourdomain.com/success.html',
    'cancel_url' => 'https://yourdomain.com/cancel.html',
]);

header("Location: " . $session->url);
exit;
