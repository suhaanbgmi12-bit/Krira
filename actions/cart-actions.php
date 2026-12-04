<?php
/**
 * Cart Actions Handler (Add, Update, Remove, Coupon, Clear)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/cart.php';

$cart   = new Cart();
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function respondCart(bool $isAjax, array $payload, string $redirectUrl): void {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }

    header('Location: ' . $redirectUrl);
    exit;
}

switch ($action) {
    case 'add':
        $result = $cart->add(
            (int) ($_POST['product_id'] ?? 0),
            trim($_POST['size'] ?? 'M'),
            (int) ($_POST['quantity'] ?? 1)
        );
        $target = !empty($_POST['redirect_to_checkout'])
            ? '../checkout.php'
            : ($_SERVER['HTTP_REFERER'] ?? '../index.php');
        respondCart($isAjax, $result, $target);

    case 'update':
        $result = $cart->update(
            trim($_POST['cart_key'] ?? ''),
            (int) ($_POST['quantity'] ?? 1)
        );
        respondCart($isAjax, $result, '../cart.php');

    case 'remove':
        $cartKey = trim($_POST['cart_key'] ?? $_GET['cart_key'] ?? '');
        $result = $cart->remove($cartKey);
        respondCart($isAjax, $result, '../cart.php');

    case 'coupon':
        $result = $cart->applyCoupon(trim($_POST['coupon_code'] ?? ''));
        if (!$isAjax) {
            $_SESSION['coupon_message'] = $result;
        }
        respondCart($isAjax, $result, '../cart.php');

    case 'remove_coupon':
        $cart->removeCoupon();
        respondCart($isAjax, ['success' => true, 'message' => 'Coupon removed.'], '../cart.php');

    case 'clear':
        $cart->clear();
        respondCart($isAjax, ['success' => true, 'message' => 'Bag emptied.'], '../cart.php');

    default:
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Invalid action specified.']);
        exit;
}
