<?php
/**
 * Krira - Custom Instant Checkout Page (Cash on Delivery Only)
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/auth.php';

$cart  = new Cart();
$items = $cart->getItems();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$auth        = new AuthService();
$currentUser = $auth->getCurrentUser();

$subtotal     = $cart->getSubtotal();
$discount     = $cart->getDiscount();
$shipping     = $cart->getShippingFee();
$total        = $cart->getTotal();
$activeCoupon = $cart->getCoupon();

$pageTitle = 'Custom Checkout | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="bg-beige-100/70 border-b border-beige-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="font-serif text-2xl font-bold text-beige-950">Custom Delivery Checkout</h1>
                <p class="text-xs text-beige-700 mt-0.5">Provide your delivery details to confirm your Cash on Delivery couture order</p>
            </div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-beige-500">
                <span class="text-emerald-700"><i class="fa-solid fa-circle-check"></i> Bag</span>
                <span>→</span>
                <span class="text-beige-950 underline font-bold">Delivery &amp; COD</span>
                <span>→</span>
                <span>Confirmation</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

    <?php if (!empty($_SESSION['checkout_error'])): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between gap-3">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-base shrink-0"></i>
                <span><?= htmlspecialchars($_SESSION['checkout_error']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 shrink-0">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <?php unset($_SESSION['checkout_error']); ?>
    <?php endif; ?>

    <?php if (!$currentUser): ?>
        <div class="mb-8 p-4 rounded-2xl bg-beige-100 border border-beige-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center space-x-3 text-beige-900">
                <div class="w-8 h-8 rounded-full bg-beige-200 text-beige-900 flex items-center justify-center font-bold shrink-0">
                    <i class="fa-regular fa-user"></i>
                </div>
                <div>
                    <strong>Checking out as a Guest?</strong>
                    <span class="text-beige-700 block sm:inline"> Complete your order directly, or sign in to auto-fill your details.</span>
                </div>
            </div>
            <div class="flex items-center space-x-2 flex-shrink-0">
                <a href="login.php?redirect=checkout.php" class="px-4 py-2 rounded-xl bg-beige-900 text-beige-50 font-bold hover:bg-beige-950 transition-colors">
                    Log In
                </a>
                <a href="signup.php?redirect=checkout.php" class="px-4 py-2 rounded-xl border border-beige-800 text-beige-900 font-bold hover:bg-white transition-colors">
                    Sign Up
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-2 text-xs text-emerald-900">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>Logged in as <strong><?= htmlspecialchars($currentUser['name'] ?: $currentUser['email']) ?></strong>. Your details have been auto-filled.</span>
            </div>
            <a href="logout.php" class="text-beige-900 font-bold underline hover:text-beige-950">Switch Account</a>
        </div>
    <?php endif; ?>

    <form action="actions/process-order.php" method="POST" id="checkout-form">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            <!-- Left: Delivery Address & COD Info -->
            <div class="lg:col-span-7 min-w-0 space-y-8">
                <div class="bg-white rounded-2xl border border-beige-200 p-5 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center space-x-3 border-b border-beige-200 pb-4">
                        <span class="w-8 h-8 rounded-full bg-beige-100 text-beige-900 border border-beige-300 flex items-center justify-center font-bold text-xs shrink-0">1</span>
                        <div>
                            <h2 class="font-serif text-lg font-bold text-beige-950">Customer Delivery Information</h2>
                            <p class="text-[11px] text-beige-600">All fields marked with * are required for courier delivery</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-beige-900 mb-1">Full Name *</label>
                            <input
                                type="text"
                                name="full_name"
                                value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>"
                                placeholder="e.g. Ananya Verma"
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                                required
                            >
                        </div>

                        <div>
                            <label class="block font-bold text-beige-900 mb-1">10-Digit Mobile Number *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-3 text-beige-500 font-medium">+91</span>
                                <input
                                    type="tel"
                                    name="phone"
                                    pattern="[0-9]{10}"
                                    value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                                    placeholder="9876543210"
                                    class="w-full pl-12 pr-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-beige-900 mb-1">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>"
                                placeholder="ananya@example.com"
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-beige-900 mb-1">Flat / House No. / Street / Landmark *</label>
                            <textarea
                                name="address"
                                rows="2"
                                placeholder="House / Flat No., Building Name, Street Area, Landmark"
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950 resize-none"
                                required
                            ></textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-beige-900 mb-1">City / Town *</label>
                            <input
                                type="text"
                                name="city"
                                placeholder="e.g. New Delhi"
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                                required
                            >
                        </div>

                        <div>
                            <label class="block font-bold text-beige-900 mb-1">State *</label>
                            <select
                                name="state"
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                                required
                            >
                                <option value="Delhi" selected>Delhi</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Other">Other Indian State</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-beige-900 mb-1">PIN Code (6 digits) *</label>
                            <input
                                type="text"
                                name="pincode"
                                pattern="[0-9]{6}"
                                placeholder="e.g. 110006"
                                class="w-full sm:w-1/2 px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                                required
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-beige-900 mb-1">Special Fitting / Delivery Instructions (Optional)</label>
                            <input
                                type="text"
                                name="notes"
                                placeholder="e.g. Slight blouse sleeve adjustment, call before delivery..."
                                class="w-full px-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                            >
                        </div>
                    </div>
                </div>

                <!-- Payment Method: COD Only -->
                <div class="bg-white rounded-2xl border border-beige-200 p-5 sm:p-8 shadow-sm space-y-4">
                    <div class="flex items-center space-x-3 border-b border-beige-200 pb-4">
                        <span class="w-8 h-8 rounded-full bg-beige-100 text-beige-900 border border-beige-300 flex items-center justify-center font-bold text-xs shrink-0">2</span>
                        <div>
                            <h2 class="font-serif text-lg font-bold text-beige-950">Payment Option</h2>
                            <p class="text-[11px] text-beige-600">Pay safely in cash or UPI when your order arrives</p>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl border-2 border-beige-800 bg-beige-100/60 flex items-start space-x-4">
                        <input
                            type="radio"
                            name="payment_method"
                            value="Cash on Delivery (COD)"
                            checked
                            class="mt-1 text-beige-900 focus:ring-beige-800 h-4 w-4 shrink-0"
                        >
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-sm text-beige-950 flex items-center space-x-2">
                                    <i class="fa-solid fa-hand-holding-dollar text-beige-700"></i>
                                    <span>Cash on Delivery (COD)</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase tracking-wider">
                                    Zero Extra Fee
                                </span>
                            </div>
                            <p class="text-xs text-beige-700 leading-relaxed">
                                No advance card or gateway needed. Pay the exact order sum in cash or via UPI directly to the delivery courier at your doorstep.
                            </p>
                            <div class="flex flex-wrap items-center gap-3 pt-1 text-[11px] text-beige-600">
                                <span><i class="fa-solid fa-truck-fast text-beige-700 mr-1"></i> Pan-India Express Delivery</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-box-open text-beige-700 mr-1"></i> Open &amp; Inspect Parcel</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3.5 rounded-xl bg-beige-100 border border-beige-200 text-[11px] text-beige-800 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center space-x-2 min-w-0">
                            <i class="fa-solid fa-envelope-circle-check text-beige-700 text-sm shrink-0"></i>
                            <span class="break-all">Order details will be auto-mailed to <strong><?= ADMIN_ORDER_EMAIL ?></strong></span>
                        </div>
                        <span class="text-emerald-700 font-bold shrink-0">Automation Active</span>
                    </div>
                </div>
            </div>

            <!-- Right: Sticky Order Summary -->
            <div class="lg:col-span-5 min-w-0 space-y-6">
                <div class="bg-white rounded-2xl border border-beige-200 p-6 shadow-md lg:sticky lg:top-24 space-y-5">
                    <h3 class="font-serif text-lg font-bold text-beige-950 border-b border-beige-200 pb-3">
                        Order Summary (<?= $cart->getTotalCount() ?> <?= $cart->getTotalCount() === 1 ? 'Piece' : 'Pieces' ?>)
                    </h3>

                    <div class="max-h-64 overflow-y-auto divide-y divide-beige-100 pr-1">
                        <?php foreach ($items as $item): ?>
                            <div class="py-3 flex items-center space-x-3">
                                <div class="w-12 h-14 rounded-lg overflow-hidden bg-beige-100 flex-shrink-0 border border-beige-200">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-xs text-beige-950 truncate"><?= htmlspecialchars($item['name']) ?></h4>
                                    <div class="text-[11px] text-beige-600">
                                        Size: <strong class="text-beige-900"><?= htmlspecialchars($item['size']) ?></strong> | Qty: <?= $item['quantity'] ?>
                                    </div>
                                </div>
                                <div class="text-right text-xs font-bold text-beige-950 shrink-0">
                                    ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="space-y-2.5 pt-3 border-t border-beige-200 text-xs">
                        <div class="flex justify-between text-beige-700">
                            <span>Subtotal</span>
                            <span class="font-bold text-beige-950">₹<?= number_format($subtotal) ?></span>
                        </div>

                        <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-emerald-700 font-medium">
                                <span>Coupon (<?= htmlspecialchars($activeCoupon['code']) ?>)</span>
                                <span>-₹<?= number_format($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-beige-700">
                            <span>Express Shipping</span>
                            <span>
                                <?php if ($shipping === 0.0): ?>
                                    <span class="text-emerald-700 font-bold uppercase text-[10px]">Free Delivery</span>
                                <?php else: ?>
                                    <span class="font-bold text-beige-950">₹<?= number_format($shipping) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="flex justify-between text-beige-700">
                            <span>Payment Surcharge</span>
                            <span class="text-emerald-700 font-bold uppercase text-[10px]">₹0 (Free COD)</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-beige-200 flex items-baseline justify-between gap-2">
                        <div>
                            <span class="font-serif text-base font-bold text-beige-950 block">Total Payable at Doorstep</span>
                            <span class="text-[10px] text-beige-500">All taxes included</span>
                        </div>
                        <span class="font-serif text-2xl sm:text-3xl font-extrabold text-beige-950 shrink-0">
                            ₹<?= number_format($total) ?>
                        </span>
                    </div>

                    <button
                        type="submit"
                        id="submit-order-btn"
                        class="w-full py-4 px-6 rounded-xl bg-espresso-gradient hover:opacity-95 text-beige-50 font-bold text-sm tracking-wide shadow-xl transition-all flex items-center justify-center space-x-2"
                    >
                        <i class="fa-solid fa-lock text-beige-300 text-xs"></i>
                        <span>Confirm Cash on Delivery Order (₹<?= number_format($total) ?>)</span>
                    </button>

                    <p class="text-[10px] text-center text-beige-500 leading-relaxed">
                        By placing this order, you agree to inspect the parcel upon delivery and pay the exact sum of ₹<?= number_format($total) ?> to the courier.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('checkout-form').addEventListener('submit', function () {
    const btn = document.getElementById('submit-order-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Placing Order &amp; Sending Notification...';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
