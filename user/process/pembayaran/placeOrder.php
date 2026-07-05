<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once dirname(__FILE__) . '/midtrans-php-master/Midtrans.php';

// Configure Midtrans
\Midtrans\Config::$serverKey = 'SB-Mid-server-Wk2xWwhrfkMcIy4s-abbS4hv';
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// Validate required parameters
if (empty($_POST['total']) || empty($_POST['nopol']) || empty($_POST['kontak'])) {
    http_response_code(400);
    echo "Error: Missing required parameters";
    exit;
}

// Get merek & model or set default value
$merekmodel = $_POST['merekmodel'] ?? 'Kendaraan';

// Format the gross amount as integer
$gross_amount = (int)$_POST['total'];

// Create transaction parameters
$params = array(
    'transaction_details' => array(
        'order_id' => 'PARK-' . rand(), // Added prefix for better tracking
        'gross_amount' => $gross_amount,
    ),
    'customer_details' => array(
        'first_name' => $_SESSION['uname'] ?? 'Customer',
        'last_name' => 'parkir',
        'phone' => $_POST['kontak'],
    ),
    'item_details' => array(
        array(
            'id' => $_POST['nopol'],
            'price' => $gross_amount,
            'quantity' => 1,
            'name' => $merekmodel,
        )
    ),
);

try {
    // Generate Snap Token
    $snapToken = \Midtrans\Snap::getSnapToken($params);
    if (!empty($snapToken)) {
        echo $snapToken;
    } else {
        http_response_code(500);
        echo "Error: Snap token not generated";
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Midtrans error: " . $e->getMessage();
    error_log("Midtrans error: " . $e->getMessage());
}
