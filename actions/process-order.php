<?php
/**
 * Krira - Process Order, Save to Firestore & Email Admin
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/firestore.php';
require_once __DIR__ . '/../includes/mailer.php';

$cart = new Cart();
$cartItems = $cart->getItems();

if (empty($cartItems)) {
    $_SESSION['checkout_error'] = 'Your shopping bag is empty. Please add a lehenga or gown before checking out.';
    header('Location: ../cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../checkout.php');
    exit;
}

$name    = strip_tags(trim($_POST['full_name'] ?? ''));
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone   = preg_replace('/[^0-9]/', '', trim($_POST['phone'] ?? ''));
$address = strip_tags(trim($_POST['address'] ?? ''));
$city    = strip_tags(trim($_POST['city'] ?? ''));
$state   = strip_tags(trim($_POST['state'] ?? ''));
$pincode = preg_replace('/[^0-9]/', '', trim($_POST['pincode'] ?? ''));
$notes   = strip_tags(trim($_POST['notes'] ?? ''));

if (empty($name) || empty($phone) || empty($address) || empty($city) || empty($pincode)) {
    $_SESSION['checkout_error'] = 'Please fill in all required delivery details (Name, Phone, Address, City, PIN Code).';
    header('Location: ../checkout.php');
    exit;
}

if (strlen($phone) < 10) {
    $_SESSION['checkout_error'] = 'Please provide a valid 10-digit mobile number for courier delivery.';
    header('Location: ../checkout.php');
    exit;
}

$subtotal    = $cart->getSubtotal();
$discount    = $cart->getDiscount();
$shipping    = $cart->getShippingFee();
$totalAmount = $cart->getTotal();
$coupon      = $cart->getCoupon();
$orderId     = 'KRIRA-ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

$auth        = new AuthService();
$currentUser = $auth->getCurrentUser();

$formattedItems = [];
foreach ($cartItems as $item) {
    $formattedItems[] = [
        'product_id' => (int) $item['product_id'],
        'name'       => (string) $item['name'],
        'category'   => (string) $item['category'],
        'size'       => (string) $item['size'],
        'unit_price' => (float) $item['price'],
        'quantity'   => (int) $item['quantity'],
        'subtotal'   => (float) ($item['price'] * $item['quantity']),
        'image'      => (string) $item['image'],
        'fabric'     => (string) ($item['fabric'] ?? 'Designer Couture Silk'),
    ];
}

$orderPayload = [
    'order_id'      => $orderId,
    'status'        => 'Ordered',
    'created_at'    => date('c'),
    'user_id'       => $currentUser['uid'] ?? 'guest',
    'customer_info' => [
        'full_name' => $name,
        'email'     => $email,
        'phone'     => $phone,
        'address'   => $address,
        'city'      => $city,
        'state'     => $state,
        'pincode'   => $pincode,
        'notes'     => $notes,
    ],
    'items'      => $formattedItems,
    'financials' => [
        'subtotal'       => (float) $subtotal,
        'discount'       => (float) $discount,
        'shipping'       => (float) $shipping,
        'total_amount'   => (float) $totalAmount,
        'currency'       => CURRENCY_CODE,
        'coupon_applied' => $coupon ? $coupon['code'] : null,
    ],
    'payment' => [
        'method' => 'Cash on Delivery (COD)',
        'status' => 'Pending Doorstep Payment',
    ],
];

$firestore = new FirestoreService();
$saveResult = $firestore->createOrder($orderPayload);

$mailer = new OrderMailer();
$mailResult = $mailer->sendOrderNotification($orderPayload);

$_SESSION['latest_order']           = $orderPayload;
$_SESSION['latest_order_storage']   = $saveResult['mode'] ?? 'local_fallback';
$_SESSION['latest_order_mail_sent'] = !empty($mailResult['success']);

$cart->clear();

header('Location: ../order-success.php?order_id=' . urlencode($orderId));
exit;
