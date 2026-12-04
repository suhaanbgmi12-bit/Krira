<?php
/**
 * Shopping Cart Manager (Session-based)
 */

require_once __DIR__ . '/products_data.php';

class Cart {
    public function __construct() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['coupon'])) {
            $_SESSION['coupon'] = null;
        }
    }

    private function getCartKey(int $productId, string $size): string {
        return $productId . '_' . strtoupper(trim($size));
    }

    public function add(int $productId, string $size = 'M', int $quantity = 1): array {
        $product = getProductById($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        $size = in_array(strtoupper($size), $product['sizes'], true)
            ? strtoupper($size)
            : ($product['sizes'][0] ?? 'M');
        $key = $this->getCartKey($productId, $size);

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += max(1, $quantity);
        } else {
            $_SESSION['cart'][$key] = [
                'cart_key'   => $key,
                'product_id' => $productId,
                'name'       => $product['name'],
                'category'   => $product['category'],
                'price'      => $product['price'],
                'image'      => $product['image'],
                'fabric'     => $product['fabric'],
                'size'       => $size,
                'quantity'   => max(1, $quantity),
            ];
        }

        return [
            'success'    => true,
            'message'    => 'Added ' . htmlspecialchars($product['name']) . ' (Size ' . $size . ') to your bag!',
            'cart_count' => $this->getTotalCount(),
            'cart_total' => $this->getTotal(),
            'item'       => $_SESSION['cart'][$key],
        ];
    }

    public function update(string $cartKey, int $quantity): array {
        if ($quantity <= 0) {
            return $this->remove($cartKey);
        }

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] = $quantity;
            return [
                'success'    => true,
                'cart_count' => $this->getTotalCount(),
                'subtotal'   => $this->getSubtotal(),
                'discount'   => $this->getDiscount(),
                'total'      => $this->getTotal(),
                'item_total' => $_SESSION['cart'][$cartKey]['price'] * $quantity,
            ];
        }

        return ['success' => false, 'message' => 'Item not found in cart.'];
    }

    public function remove(string $cartKey): array {
        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);
            return [
                'success'    => true,
                'message'    => 'Item removed from bag.',
                'cart_count' => $this->getTotalCount(),
                'subtotal'   => $this->getSubtotal(),
                'total'      => $this->getTotal(),
            ];
        }

        return ['success' => false, 'message' => 'Item not in cart.'];
    }

    public function clear(): void {
        $_SESSION['cart']   = [];
        $_SESSION['coupon'] = null;
    }

    public function getItems(): array {
        return $_SESSION['cart'] ?? [];
    }

    public function getTotalCount(): int {
        $count = 0;
        foreach ($this->getItems() as $item) {
            $count += (int) $item['quantity'];
        }
        return $count;
    }

    public function getSubtotal(): float {
        $subtotal = 0.0;
        foreach ($this->getItems() as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }
        return $subtotal;
    }

    public function applyCoupon(string $code): array {
        $code = strtoupper(trim($code));
        if ($code === 'UTSAV20') {
            $_SESSION['coupon'] = [
                'code'        => 'UTSAV20',
                'type'        => 'percent',
                'value'       => 20,
                'description' => 'Festive 20% Off',
            ];
            return ['success' => true, 'message' => 'Coupon UTSAV20 applied! You saved 20%.'];
        }

        if ($code === 'KRIRA500') {
            $_SESSION['coupon'] = [
                'code'        => 'KRIRA500',
                'type'        => 'fixed',
                'value'       => 500,
                'description' => 'Flat ₹500 Off',
            ];
            return ['success' => true, 'message' => 'Coupon KRIRA500 applied! Flat ₹500 off.'];
        }

        return ['success' => false, 'message' => 'Invalid coupon code. Try "UTSAV20" or "KRIRA500".'];
    }

    public function removeCoupon(): void {
        $_SESSION['coupon'] = null;
    }

    public function getCoupon(): ?array {
        return $_SESSION['coupon'] ?? null;
    }

    public function getDiscount(): float {
        $coupon = $this->getCoupon();
        if (!$coupon) return 0.0;

        $subtotal = $this->getSubtotal();
        if ($coupon['type'] === 'percent') {
            return round(($subtotal * $coupon['value']) / 100, 2);
        }
        if ($coupon['type'] === 'fixed') {
            return min($subtotal, (float) $coupon['value']);
        }
        return 0.0;
    }

    public function getShippingFee(): float {
        $subtotal = $this->getSubtotal();
        return ($subtotal <= 0 || $subtotal >= 999) ? 0.0 : 99.0;
    }

    public function getTotal(): float {
        $subtotal = $this->getSubtotal();
        if ($subtotal <= 0) return 0.0;

        return max(0, $subtotal - $this->getDiscount() + $this->getShippingFee());
    }
}
