<?php
/**
 * Krira - Shopping Bag / Cart Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/cart.php';
$pageTitle = 'Shopping Bag | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$cart         = new Cart();
$items        = $cart->getItems();
$subtotal     = $cart->getSubtotal();
$discount     = $cart->getDiscount();
$shipping     = $cart->getShippingFee();
$total        = $cart->getTotal();
$activeCoupon = $cart->getCoupon();
?>

<div class="bg-beige-100/70 border-b border-beige-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-beige-950">Your Shopping Bag</h1>
        <p class="text-xs text-beige-700 mt-1">Review your selected lehengas &amp; designer gowns before proceeding to Cash on Delivery checkout</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?php if (empty($items)): ?>
        <div class="bg-white rounded-2xl border border-beige-200 p-8 sm:p-12 text-center max-w-lg mx-auto shadow-sm">
            <div class="w-20 h-20 rounded-full bg-beige-100 text-beige-700 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-beige-950 mb-2">Your Bag is Empty</h2>
            <p class="text-xs text-beige-600 leading-relaxed mb-6">
                You haven't added any lehengas or designer gowns to your bag yet. Explore our bridal &amp; reception couture collection!
            </p>
            <a href="index.php" class="inline-flex items-center space-x-2 px-8 py-3.5 rounded-full bg-espresso-gradient text-beige-50 text-xs font-bold tracking-wide shadow-lg hover:scale-105 transition-all">
                <span>Explore Lehengas &amp; Gowns</span>
                <i class="fa-solid fa-arrow-right text-[10px] text-beige-300"></i>
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            <!-- Left: Items List -->
            <div class="lg:col-span-8 min-w-0 space-y-4">
                <div class="bg-white rounded-2xl border border-beige-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-beige-200 flex items-center justify-between gap-2">
                        <span id="cart-items-heading" class="text-sm font-bold text-beige-950">
                            Bag Items (<?= $cart->getTotalCount() ?> <?= $cart->getTotalCount() === 1 ? 'Piece' : 'Pieces' ?>)
                        </span>
                        <a href="actions/cart-actions.php?action=clear" class="text-xs text-red-700 hover:underline font-medium shrink-0">
                            Clear Bag
                        </a>
                    </div>

                    <div class="divide-y divide-beige-200">
                        <?php foreach ($items as $key => $item): ?>
                            <div id="cart-row-<?= htmlspecialchars($key) ?>" class="p-4 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

                                <div class="flex items-center space-x-4 min-w-0 w-full sm:w-auto">
                                    <div class="w-20 h-24 rounded-xl overflow-hidden bg-beige-100 border border-beige-200 flex-shrink-0">
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="space-y-1 min-w-0 flex-1">
                                        <span class="text-[10px] font-bold text-beige-600 uppercase tracking-wider block truncate"><?= htmlspecialchars($item['category']) ?></span>
                                        <h3 class="font-serif font-bold text-sm text-beige-950 truncate">
                                            <a href="product.php?id=<?= $item['product_id'] ?>" class="hover:text-beige-700">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </a>
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-x-2 text-xs text-beige-600">
                                            <span>Size: <strong class="text-beige-950"><?= htmlspecialchars($item['size']) ?></strong></span>
                                            <span>•</span>
                                            <span class="truncate"><?= htmlspecialchars($item['fabric'] ?? 'Designer Silk') ?></span>
                                        </div>
                                        <div class="item-total-<?= htmlspecialchars($key) ?> font-bold text-sm text-beige-950 sm:hidden">
                                            ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-4 sm:gap-6 shrink-0">
                                    <div class="flex items-center border border-beige-300 rounded-lg bg-beige-50 p-1">
                                        <button
                                            type="button"
                                            class="cart-qty-btn w-7 h-7 rounded text-beige-800 hover:bg-white font-bold text-sm transition-colors"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="decrease"
                                        >-</button>
                                        <span id="qty-<?= htmlspecialchars($key) ?>" class="w-8 text-center text-xs font-bold text-beige-950">
                                            <?= $item['quantity'] ?>
                                        </span>
                                        <button
                                            type="button"
                                            class="cart-qty-btn w-7 h-7 rounded text-beige-800 hover:bg-white font-bold text-sm transition-colors"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="increase"
                                        >+</button>
                                    </div>

                                    <div class="hidden sm:block text-right min-w-[90px]">
                                        <div class="item-total-<?= htmlspecialchars($key) ?> font-bold text-sm text-beige-950">
                                            ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                        </div>
                                        <div class="text-[11px] text-beige-500">
                                            (₹<?= number_format($item['price']) ?> / pc)
                                        </div>
                                    </div>

                                    <a
                                        href="actions/cart-actions.php?action=remove&cart_key=<?= urlencode($key) ?>"
                                        class="text-beige-400 hover:text-red-700 p-2 text-xs"
                                        title="Remove Item"
                                    >
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="index.php" class="inline-flex items-center space-x-2 text-xs font-bold text-beige-800 hover:underline">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Continue Shopping for Lehengas &amp; Gowns</span>
                    </a>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-4 min-w-0 space-y-6">
                <div class="bg-white rounded-2xl border border-beige-200 p-6 shadow-sm space-y-4">
                    <h2 class="font-serif text-lg font-bold text-beige-950 border-b border-beige-200 pb-3">
                        Order Summary
                    </h2>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-beige-700">
                            <span>Bag Subtotal</span>
                            <span id="cart-subtotal-val" class="font-bold text-beige-950">₹<?= number_format($subtotal) ?></span>
                        </div>

                        <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-emerald-700 font-medium">
                                <span>Coupon (<?= htmlspecialchars($activeCoupon['code']) ?>)</span>
                                <span id="cart-discount-val">-₹<?= number_format($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-beige-700">
                            <span>Delivery Across India</span>
                            <span>
                                <?php if ($shipping === 0.0): ?>
                                    <span class="text-emerald-700 font-bold uppercase text-[11px]">Free Shipping</span>
                                <?php else: ?>
                                    <span class="font-bold text-beige-950">₹<?= number_format($shipping) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="flex justify-between text-beige-700">
                            <span>Payment Mode</span>
                            <span class="text-emerald-700 font-bold uppercase text-[11px]">Cash on Delivery</span>
                        </div>
                    </div>

                    <div class="border-t border-b border-beige-200 py-3">
                        <?php if ($activeCoupon): ?>
                            <div class="flex items-center justify-between bg-emerald-50 text-emerald-800 px-3 py-2 rounded-lg text-xs">
                                <div class="flex items-center space-x-2">
                                    <i class="fa-solid fa-tag text-emerald-600"></i>
                                    <span>Applied: <strong><?= htmlspecialchars($activeCoupon['code']) ?></strong></span>
                                </div>
                                <a href="actions/cart-actions.php?action=remove_coupon" class="text-red-600 font-bold hover:underline">Remove</a>
                            </div>
                        <?php else: ?>
                            <form action="actions/cart-actions.php" method="POST" class="flex gap-2">
                                <input type="hidden" name="action" value="coupon">
                                <input
                                    type="text"
                                    name="coupon_code"
                                    placeholder="Code (e.g. UTSAV20)"
                                    class="flex-1 min-w-0 text-xs px-3 py-2 bg-beige-50 border border-beige-300 rounded-lg uppercase tracking-wider font-semibold text-beige-950 focus:outline-none focus:ring-1 focus:ring-beige-700"
                                    required
                                >
                                <button type="submit" class="px-3.5 py-2 bg-beige-900 hover:bg-beige-950 text-beige-50 rounded-lg text-xs font-bold transition-colors shrink-0">
                                    Apply
                                </button>
                            </form>
                            <span class="text-[10px] text-beige-700 block mt-1.5 font-medium">Use code <strong>UTSAV20</strong> for 20% off or <strong>KRIRA500</strong> for ₹500 off.</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex justify-between items-baseline pt-1">
                        <div>
                            <span class="font-serif text-base font-bold text-beige-950 block">Total Payable (COD)</span>
                            <span class="text-[10px] text-beige-500">Pay at doorstep upon delivery</span>
                        </div>
                        <span id="cart-total-val" class="font-serif text-2xl font-extrabold text-beige-950">
                            ₹<?= number_format($total) ?>
                        </span>
                    </div>

                    <div class="pt-3">
                        <a
                            href="checkout.php"
                            class="w-full py-4 px-6 rounded-xl bg-espresso-gradient hover:opacity-95 text-beige-50 font-bold text-sm tracking-wide shadow-lg transition-all flex items-center justify-center space-x-2 text-center"
                        >
                            <span>Proceed to Cash on Delivery</span>
                            <i class="fa-solid fa-arrow-right text-xs text-beige-300"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-beige-100/80 rounded-xl p-4 border border-beige-200 text-xs text-beige-800 space-y-2">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-hand-holding-dollar text-beige-700 shrink-0"></i>
                        <span>Zero upfront payment: Pay in cash or UPI when delivered</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-envelope text-beige-700 shrink-0"></i>
                        <span>Order details instantly dispatched to Krira boutique</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
